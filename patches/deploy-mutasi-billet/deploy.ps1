# =============================================================================
# DEPLOY: Mutasi Billet - Kolom Tonase + BTG + Print Draft Pemohon QR
# Pattern: 1 server, multi container (it_app, tjl_app, dev_app)
# Created 2026-11-18
# =============================================================================
#
# Scope (minimal - Tonase + BTG only):
#   - Migration: add btg column to arsip_mutasi_items (idempotent, default 1)
#   - Model: inject 'btg' to fillable ArsipMutasiItem
#   - Controllers: inject 'btg' save to saveMutasi() Superadmin + Admin
#   - View print: arsip_draft.blade.php - kolom TONASE (kg) + BTG + QR Pemohon
#
# Usage:
#   .\deploy.ps1 -Target tjl_app                  # Trikasa prod container only
#   .\deploy.ps1 -Target it_app                   # Inkasa prod container only
#   .\deploy.ps1 -Target dev_app                  # Dev container only
#   .\deploy.ps1 -Target all                      # all 3 containers
#   .\deploy.ps1 -Target tjl_app -DryRun          # preview without execution

param(
    [Parameter(Mandatory=$true)]
    [ValidateSet('it_app', 'tjl_app', 'dev_app', 'all')]
    [string]$Target,

    [switch]$DryRun,

    [string]$ServerHost = '192.168.11.200',
    [string]$Password   = 'bismillah@'
)

$ErrorActionPreference = 'Stop'
$HERE = Split-Path -Parent $MyInvocation.MyCommand.Path
$TS = Get-Date -Format 'yyyyMMdd_HHmmss'

# Container -> project path mapping. VERIFY via docker inspect sebelum deploy.
# Adjust kalau bind mount path berbeda dari asumsi default.
$CONTAINER_PATHS = @{
    'it_app'  = '/root/it_submissions'
    'tjl_app' = '/root/it_submissions_tjl'
    'dev_app' = '/root/it_submissions_dev'
}

# Local files to transfer
$LOCAL_MIGRATION  = Join-Path $HERE '2026_11_13_091038_add_btg_to_arsip_mutasi_items_table.php'
$LOCAL_VIEW       = Join-Path $HERE 'arsip_draft.blade.php'
$LOCAL_SCRIPT_MOD = Join-Path $HERE 'scripts\patch_arsip_mutasi_item_fillable.py'
$LOCAL_SCRIPT_CTL = Join-Path $HERE 'scripts\patch_controller_save_btg.py'

# Preflight: verify local files exist
@($LOCAL_MIGRATION, $LOCAL_VIEW, $LOCAL_SCRIPT_MOD, $LOCAL_SCRIPT_CTL) | ForEach-Object {
    if (-not (Test-Path $_)) {
        Write-Host "[FATAL] Missing local file: $_" -ForegroundColor Red
        exit 1
    }
}

function Invoke-SSHCmd {
    param([string]$Cmd)
    Write-Host "  [$ServerHost] $Cmd" -ForegroundColor DarkGray
    if ($DryRun) { Write-Host "  (DRY RUN - skipped)" -ForegroundColor Yellow; return }
    & plink -ssh -batch -pw $Password "root@$ServerHost" $Cmd
    if ($LASTEXITCODE -ne 0) { throw "SSH failed on $ServerHost (exit $LASTEXITCODE)" }
}

function Invoke-SCPUpload {
    param([string]$Local, [string]$Remote)
    Write-Host "  SCP $Local -> ${ServerHost}:$Remote" -ForegroundColor DarkGray
    if ($DryRun) { Write-Host "  (DRY RUN - skipped)" -ForegroundColor Yellow; return }
    & pscp -batch -pw $Password $Local "root@${ServerHost}:$Remote"
    if ($LASTEXITCODE -ne 0) { throw "SCP failed to $ServerHost (exit $LASTEXITCODE)" }
}

function Invoke-DeployTo {
    param([string]$ContainerName, [string]$ProjectPath)

    Write-Host "`n=== Deploying Mutasi Billet to $ContainerName ($ProjectPath) ===" -ForegroundColor Cyan

    # 1. Backup target files di project path container ini
    Write-Host "`n[1/6] Backup existing files (tag: $TS)..." -ForegroundColor Yellow
    $backupCmd = "cd $ProjectPath && " +
                 "cp app/Models/ArsipMutasiItem.php app/Models/ArsipMutasiItem.php.bak.$TS && " +
                 "cp app/Http/Controllers/Superadmin/ArsipController.php app/Http/Controllers/Superadmin/ArsipController.php.bak.$TS && " +
                 "cp app/Http/Controllers/Admin/ArsipController.php app/Http/Controllers/Admin/ArsipController.php.bak.$TS && " +
                 "cp resources/views/print/arsip_draft.blade.php resources/views/print/arsip_draft.blade.php.bak.$TS && " +
                 "echo 'Backup OK'"
    Invoke-SSHCmd $backupCmd

    # 2. SCP migration + view + patch scripts
    Write-Host "`n[2/6] Upload migration + view + scripts..." -ForegroundColor Yellow
    Invoke-SCPUpload $LOCAL_MIGRATION  "$ProjectPath/database/migrations/2026_11_13_091038_add_btg_to_arsip_mutasi_items_table.php"
    Invoke-SCPUpload $LOCAL_VIEW       "$ProjectPath/resources/views/print/arsip_draft.blade.php"
    Invoke-SCPUpload $LOCAL_SCRIPT_MOD "/tmp/patch_arsip_mutasi_item_fillable.py"
    Invoke-SCPUpload $LOCAL_SCRIPT_CTL "/tmp/patch_controller_save_btg.py"

    # 3. Patch fillable in Model
    Write-Host "`n[3/6] Patch ArsipMutasiItem fillable..." -ForegroundColor Yellow
    Invoke-SSHCmd "python3 /tmp/patch_arsip_mutasi_item_fillable.py $ProjectPath/app/Models/ArsipMutasiItem.php"

    # 4. Patch save btg in both controllers
    Write-Host "`n[4/6] Patch controllers saveMutasi..." -ForegroundColor Yellow
    Invoke-SSHCmd "python3 /tmp/patch_controller_save_btg.py $ProjectPath/app/Http/Controllers/Superadmin/ArsipController.php"
    Invoke-SSHCmd "python3 /tmp/patch_controller_save_btg.py $ProjectPath/app/Http/Controllers/Admin/ArsipController.php"

    # 5. Run migration + clear cache in container
    Write-Host "`n[5/6] Run migration + clear cache..." -ForegroundColor Yellow
    Invoke-SSHCmd "docker exec $ContainerName php artisan migrate --force"
    Invoke-SSHCmd "docker exec $ContainerName php artisan view:clear"
    Invoke-SSHCmd "docker exec $ContainerName php artisan config:clear"
    Invoke-SSHCmd "docker exec $ContainerName php artisan cache:clear"

    # 6. Graceful reload php-fpm
    Write-Host "`n[6/6] Graceful reload php-fpm..." -ForegroundColor Yellow
    Invoke-SSHCmd "docker kill --signal=USR2 $ContainerName"

    Write-Host "`n[DONE] $ContainerName deploy complete (tag: $TS)" -ForegroundColor Green
    Write-Host "       Rollback: cp $ProjectPath/app/Models/ArsipMutasiItem.php.bak.$TS $ProjectPath/app/Models/ArsipMutasiItem.php" -ForegroundColor DarkGray
}

# ----- Main -----
if ($DryRun) {
    Write-Host "DRY RUN MODE - no changes will be made" -ForegroundColor Yellow
}

Write-Host "Target server: $ServerHost" -ForegroundColor Cyan
Write-Host "Target container(s): $Target" -ForegroundColor Cyan

$targets = if ($Target -eq 'all') { @('it_app', 'tjl_app', 'dev_app') } else { @($Target) }

foreach ($container in $targets) {
    $projectPath = $CONTAINER_PATHS[$container]
    if (-not $projectPath) {
        Write-Host "[FATAL] No project path mapping for container: $container" -ForegroundColor Red
        exit 1
    }
    Invoke-DeployTo -ContainerName $container -ProjectPath $projectPath
}

Write-Host "`n=== All deploys finished - timestamp tag: $TS ===" -ForegroundColor Green
Write-Host "`nVerify checklist:" -ForegroundColor Cyan
Write-Host "  1. Login superadmin/admin -> buka arsip Mutasi Billet existing -> print"
Write-Host "  2. Draft harus nampilkan kolom TONASE (kg) + BTG (default 1 utk data lama)"
Write-Host "  3. Draft Pemohon slot nampilkan QR + nama (kalau sudah TTD Pemohon)"
Write-Host "  4. Role lain (SPV/Kabag/Manager/Accounting) tetap block kosong"
Write-Host "  5. Save pengajuan Mutasi baru -> cek DB kolom btg terisi"
