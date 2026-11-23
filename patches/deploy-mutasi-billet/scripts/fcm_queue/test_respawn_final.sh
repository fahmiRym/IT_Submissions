#!/bin/bash
# Final respawn test with fixed watchdog

echo "=== 1. Current PHP worker in it_app ==="
PID=$(docker exec it_app sh -c '
for f in /proc/*/cmdline; do
    [ -r "$f" ] || continue
    cmd=$(cat "$f" 2>/dev/null | tr "\0" " ")
    case "$cmd" in
        "php "*"queue:work"*"fcm"*)
            echo "$f" | sed "s|/proc/||; s|/cmdline||"; break
            ;;
    esac
done')
echo "PID: $PID"

[ -z "$PID" ] && { echo "No worker. Restart via watchdog..."; /root/queue_watchdog.sh; sleep 3; PID=$(docker exec it_app sh -c 'for f in /proc/*/cmdline; do [ -r "$f" ] || continue; cmd=$(cat "$f" 2>/dev/null | tr "\0" " "); case "$cmd" in "php "*"queue:work"*"fcm"*) echo "$f" | sed "s|/proc/||; s|/cmdline||"; break ;; esac; done'); echo "New PID: $PID"; }

echo
echo "=== 2. Kill PHP worker ==="
docker exec it_app sh -c "kill -9 $PID" 2>&1 | head -1
sleep 2

echo
echo "=== 3. Verify dead ==="
docker exec it_app sh -c "[ -r /proc/$PID/cmdline ] && echo ALIVE || echo DEAD"

echo
echo "=== 4. Watchdog fire ==="
/root/queue_watchdog.sh
sleep 3

echo
echo "=== 5. Verify respawn (new PID) ==="
NEW=$(docker exec it_app sh -c '
for f in /proc/*/cmdline; do
    [ -r "$f" ] || continue
    cmd=$(cat "$f" 2>/dev/null | tr "\0" " ")
    case "$cmd" in
        "php "*"queue:work"*"fcm"*)
            echo "$f" | sed "s|/proc/||; s|/cmdline||"; break
            ;;
    esac
done')
echo "New PID: $NEW"

echo
if [ -n "$NEW" ] && [ "$NEW" != "$PID" ]; then
    echo "SUCCESS: watchdog respawned (old=$PID -> new=$NEW)"
else
    echo "FAIL"
fi

echo
echo "=== Watchdog log ==="
tail -10 /var/log/queue-watchdog.log 2>/dev/null

echo
echo "=== Check same for tjl_app ==="
TPID=$(docker exec tjl_app sh -c '
for f in /proc/*/cmdline; do
    [ -r "$f" ] || continue
    cmd=$(cat "$f" 2>/dev/null | tr "\0" " ")
    case "$cmd" in
        "php "*"queue:work"*"fcm"*)
            echo "$f" | sed "s|/proc/||; s|/cmdline||"; break
            ;;
    esac
done')
echo "tjl_app PHP worker PID: $TPID"
