#!/bin/bash
# Diagnostic: identify load average source on server .200

echo "=== IOTOP (top IO) ==="
if command -v iotop >/dev/null 2>&1; then
    iotop -b -n 1 -o 2>/dev/null | head -15
else
    echo "(iotop not installed)"
fi
echo

echo "=== Processes in D state (uninterruptible sleep = disk wait) ==="
ps -eo stat,pid,pcpu,comm,args | awk 'NR==1 || $1 ~ /^D/' | head -15
echo

echo "=== PHP-FPM workers per container ==="
for c in it_app tjl_app dev_app; do
    count=$(docker exec "$c" sh -c 'ps -ef 2>/dev/null | grep -c "php-fpm: pool"' 2>/dev/null)
    echo "  $c: $count workers"
done
echo

echo "=== TOP 10 processes in RUN queue (R + D states) ==="
ps -eo stat,pid,pcpu,pmem,comm,args --sort=-pcpu | awk 'NR==1 || $1 ~ /^(R|D)/' | head -11
echo

echo "=== Scheduler statistics (runnable procs) ==="
for i in 1 2 3; do
    awk '/procs_running/ {print "procs_running:", $2}
         /procs_blocked/ {print "procs_blocked:", $2}' /proc/stat
    sleep 1
done
echo

echo "=== Cron jobs that might be heavy ==="
crontab -l 2>/dev/null | grep -v "^#" | head -10
echo

echo "=== Last 20 lines of Laravel it_app log (check for errors/queries) ==="
tail -20 /root/it_submissions/storage/logs/laravel.log 2>/dev/null
echo

echo "=== MySQL process lists (long queries) ==="
for db in it_db tjl_db; do
    echo "--- $db ---"
    docker exec "$db" mysql -uroot -pbismillah -e 'SHOW PROCESSLIST;' 2>/dev/null | awk 'NR==1 || ($6+0) > 2'
done
