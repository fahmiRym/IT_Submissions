#!/bin/bash
# Investigate current FCM push + queue state on prod

for c in it_app tjl_app; do
    echo "============ $c ============"
    PROJECT=$(if [ "$c" = "it_app" ]; then echo "/root/it_submissions"; else echo "/root/it_submissions_tjl"; fi)

    echo "-- QUEUE_CONNECTION + SESSION_DRIVER in .env --"
    grep -E "^(QUEUE_CONNECTION|SESSION_DRIVER|BROADCAST_DRIVER|CACHE_DRIVER)=" "$PROJECT/.env" 2>/dev/null

    echo
    echo "-- jobs table exists? --"
    docker exec "$c" php artisan tinker --execute="try { echo 'jobs count: ' . DB::table('jobs')->count() . PHP_EOL; echo 'failed_jobs count: ' . DB::table('failed_jobs')->count() . PHP_EOL; } catch(\Exception \$e) { echo 'ERR: ' . \$e->getMessage() . PHP_EOL; }" 2>&1 | tail -5

    echo
    echo "-- FcmService path --"
    find "$PROJECT/app" -name "FcmService.php" 2>/dev/null

    echo
    echo "-- Any existing queue:work daemon? --"
    ps aux | grep -v grep | grep "queue:work" | head -5

    echo
    echo "-- Jobs classes already in app/Jobs/ --"
    ls -la "$PROJECT/app/Jobs/" 2>/dev/null || echo "  (no Jobs folder)"

    echo
    echo "-- FcmService push method signature (first 40 lines) --"
    head -40 "$PROJECT/app/Services/FcmService.php" 2>/dev/null

    echo
done
