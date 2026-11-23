#!/bin/bash
# Start queue:work daemon in container + smoke test

CONTAINER=$1
if [ -z "$CONTAINER" ]; then
    echo "Usage: $0 <container_name>"
    exit 1
fi

echo "=== Start fresh queue:work daemon in $CONTAINER ==="
docker exec -d "$CONTAINER" sh -c 'nohup php /var/www/artisan queue:work --queue=fcm --tries=3 --timeout=60 --sleep=1 > /tmp/queue-fcm.log 2>&1'
sleep 3

echo
echo "=== Verify queue:work process via /proc ==="
docker exec "$CONTAINER" sh -c '
for f in /proc/*/cmdline; do
    pid=$(echo "$f" | sed "s|/proc/||; s|/cmdline||")
    [ "$pid" = "*" ] && continue
    cmdline=$(cat "$f" 2>/dev/null | tr "\0" " ")
    case "$cmdline" in
        *queue:work*) echo "PID $pid: $cmdline" ;;
    esac
done
'

echo
echo "=== queue-fcm.log ==="
docker exec "$CONTAINER" cat /tmp/queue-fcm.log 2>/dev/null | head -10

echo
echo "=== Dispatch test job ==="
docker exec "$CONTAINER" php /var/www/artisan tinker --execute='
dispatch(new \App\Jobs\SendFcmNotificationJob("user",["user_id"=>1],"Test","Smoke test queue",[]));
echo "dispatched" . PHP_EOL;
'

echo
echo "=== Check jobs table counts ==="
docker exec "$CONTAINER" php /var/www/artisan tinker --execute='
echo "jobs: " . DB::table("jobs")->count() . PHP_EOL;
echo "failed_jobs: " . DB::table("failed_jobs")->count() . PHP_EOL;
'

echo
echo "=== Wait 4s and recheck (worker should drain) ==="
sleep 4
docker exec "$CONTAINER" php /var/www/artisan tinker --execute='
echo "jobs: " . DB::table("jobs")->count() . PHP_EOL;
echo "failed_jobs: " . DB::table("failed_jobs")->count() . PHP_EOL;
'

echo
echo "=== queue-fcm.log after test ==="
docker exec "$CONTAINER" cat /tmp/queue-fcm.log 2>/dev/null | tail -15
