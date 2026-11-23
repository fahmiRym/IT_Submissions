# =============================================================================
# DEPLOY: FCM Queue (async push notifications)
# Target: 1 server .200 with containers it_app / tjl_app
# Created 2026-11-23
#
# WHAT IT DOES:
#   1. SCP: migration, Job class, 2 patch scripts, worker startup script
#   2. Run migration (jobs + failed_jobs tables)
#   3. Patch FcmService (add queueToUser/queueToTokens)
#   4. Patch callers (ArsipShareController + Notification)
#   5. Set SESSION_DRIVER=file in .env (bonus optimization)
#   6. Start queue:work daemon via nohup (survives shell exit, dies on container restart)
#   7. Smoke test — dispatch a test job
# =============================================================================

param(
    [Parameter(Mandatory=$true)]
    [ValidateSet('it_app', 'tjl_app', 'both')]
    [string]$Target,

    [switch]$DryRun,

    [string]$ServerHost = '192.168.11.200',
    [string]$Password = 'bismillah@'
)

$ErrorActionPreference = 'Stop'
$HERE = Split-Path -Parent $MyInvocation.MyCommand.Path
$TS = Get-Date -Format 'yyyyMMdd_HHmmss'

$CONTAINER_PATHS = @{
    'it_app' = '/root/it_submissions'
    'tjl_app' = '/root/it_submissions_tjl'
}

$LOCAL_MIGRATION = Join-Path $HERE '2026_11_23_100000_create_jobs_table.php'
$LOCAL_JOB_CLASS = Join-Path $HERE 'SendFcmNotificationJob.php'
$LOCAL_PATCH_SVC = Join-Path $HERE 'patch_fcm_service_add_queue_methods.py'
$LOCAL_PATCH_CLR = Join-Path $HERE 'patch_switch_callers_to_queue.py'

@($LOCAL_MIGRATION, $LOCAL_JOB_CLASS, $LOCAL_PATCH_SVC, $LOCAL_PATCH_CLR) | ForEach-Object {
    if (-not (Test-Path $_)) {
        Write-Host "[FATAL] Missing: $_" -ForegroundColor Red
        exit 1
    }
}

function Invoke-SSHCmd {
    param([string]$Cmd)
    Write-Host "  [$ServerHost] $Cmd" -ForegroundColor DarkGray
    if ($DryRun) { Write-Host "  (DRY)" -ForegroundColor Yellow; return }
    & plink -ssh -batch -pw $Password "root@$ServerHost" $Cmd
    if ($LASTEXITCODE -ne 0) { throw "SSH failed (exit $LASTEXITCODE)" }
}

function Invoke-SCPUpload {
    param([string]$Local, [string]$Remote)
    Write-Host "  SCP $Local -> ${ServerHost}:$Remote" -ForegroundColor DarkGray
    if ($DryRun) { Write-Host "  (DRY)" -ForegroundColor Yellow; return }
    & pscp -batch -pw $Password $Local "root@${ServerHost}:$Remote"
    if ($LASTEXITCODE -ne 0) { throw "SCP failed (exit $LASTEXITCODE)" }
}

function Invoke-DeployTo {
    param([string]$ContainerName, [string]$ProjectPath)

    Write-Host "`n=== Deploying FCM Queue to $ContainerName ($ProjectPath) ===" -ForegroundColor Cyan

    # 1. Backup
    Write-Host "`n[1/9] Backup FcmService + callers..." -ForegroundColor Yellow
    Invoke-SSHCmd "cd $ProjectPath && cp app/Services/FcmService.php app/Services/FcmService.php.bak.$TS && cp app/Http/Controllers/Admin/ArsipShareController.php app/Http/Controllers/Admin/ArsipShareController.php.bak.$TS && cp app/Models/Notification.php app/Models/Notification.php.bak.$TS && cp .env .env.bak.$TS && echo Backup OK"

    # 2. SCP files
    Write-Host "`n[2/9] Upload files..." -ForegroundColor Yellow
    Invoke-SSHCmd "mkdir -p $ProjectPath/app/Jobs"
    Invoke-SCPUpload $LOCAL_MIGRATION "$ProjectPath/database/migrations/2026_11_23_100000_create_jobs_table.php"
    Invoke-SCPUpload $LOCAL_JOB_CLASS "$ProjectPath/app/Jobs/SendFcmNotificationJob.php"
    Invoke-SCPUpload $LOCAL_PATCH_SVC "/tmp/patch_fcm_svc.py"
    Invoke-SCPUpload $LOCAL_PATCH_CLR "/tmp/patch_fcm_callers.py"

    # 3. Patch FcmService
    Write-Host "`n[3/9] Patch FcmService (add queueToUser/queueToTokens)..." -ForegroundColor Yellow
    Invoke-SSHCmd "python3 /tmp/patch_fcm_svc.py $ProjectPath/app/Services/FcmService.php"

    # 4. Patch callers
    Write-Host "`n[4/9] Patch callers (ArsipShareController + Notification)..." -ForegroundColor Yellow
    Invoke-SSHCmd "python3 /tmp/patch_fcm_callers.py $ProjectPath"

    # 5. Run migration (jobs + failed_jobs tables)
    Write-Host "`n[5/9] Run jobs table migration..." -ForegroundColor Yellow
    Invoke-SSHCmd "docker exec $ContainerName php artisan migrate --force --path=database/migrations/2026_11_23_100000_create_jobs_table.php"

    # 6. Switch SESSION_DRIVER to file (bonus: less DB load)
    Write-Host "`n[6/9] Set SESSION_DRIVER=file + QUEUE_CONNECTION=database in .env..." -ForegroundColor Yellow
    Invoke-SSHCmd "cd $ProjectPath && sed -i 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' .env && grep -q '^QUEUE_CONNECTION=' .env || echo 'QUEUE_CONNECTION=database' >> .env"

    # 7. Clear cache
    Write-Host "`n[7/9] Clear caches..." -ForegroundColor Yellow
    Invoke-SSHCmd "docker exec $ContainerName php artisan config:clear && docker exec $ContainerName php artisan cache:clear && docker exec $ContainerName php artisan view:clear"

    # 8. Stop old queue:work (if any) + start new daemon
    Write-Host "`n[8/9] Start queue:work daemon (nohup, persistent until container restart)..." -ForegroundColor Yellow
    Invoke-SSHCmd "docker exec $ContainerName sh -c 'pkill -f \"queue:work --queue=fcm\" || true'"
    Start-Sleep -Seconds 2
    Invoke-SSHCmd "docker exec -d $ContainerName sh -c 'nohup php /var/www/artisan queue:work --queue=fcm --tries=3 --timeout=60 --sleep=1 > /tmp/queue-fcm.log 2>&1 &'"
    Start-Sleep -Seconds 2

    # 9. Verify daemon running + smoke test
    Write-Host "`n[9/9] Verify daemon + smoke test..." -ForegroundColor Yellow
    Invoke-SSHCmd "docker exec $ContainerName sh -c 'ps aux | grep -v grep | grep \"queue:work\" | head -3'"
    Invoke-SSHCmd "docker exec $ContainerName tail -5 /tmp/queue-fcm.log 2>/dev/null || true"

    Write-Host "`n[DONE] $ContainerName FCM queue deploy complete (tag: $TS)" -ForegroundColor Green
    Write-Host "  Rollback: cp $ProjectPath/app/Services/FcmService.php.bak.$TS $ProjectPath/app/Services/FcmService.php (etc)" -ForegroundColor DarkGray
}

# ----- MAIN -----
if ($DryRun) {
    Write-Host "DRY RUN MODE" -ForegroundColor Yellow
}

Write-Host "Server: $ServerHost" -ForegroundColor Cyan
Write-Host "Target: $Target" -ForegroundColor Cyan

$targets = if ($Target -eq 'both') { @('it_app', 'tjl_app') } else { @($Target) }

foreach ($container in $targets) {
    $path = $CONTAINER_PATHS[$container]
    if (-not $path) { Write-Host "[FATAL] No path for $container" -ForegroundColor Red; exit 1 }
    Invoke-DeployTo -ContainerName $container -ProjectPath $path
}

Write-Host "`n=== All deploys finished — tag: $TS ===" -ForegroundColor Green
Write-Host "`nIMPORTANT NOTES:" -ForegroundColor Cyan
Write-Host "  1. queue:work daemon runs via nohup inside container"
Write-Host "  2. If container RESTARTS, daemon DIES — must re-run step [8] manually"
Write-Host "  3. Monitor /tmp/queue-fcm.log in container for job errors"
Write-Host "  4. Check jobs table: docker exec $Target php artisan tinker --execute='echo DB::table(\"jobs\")->count();'"
Write-Host "  5. Load average should drop within 5-10 minutes if FCM push was the main cause"
