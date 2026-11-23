#!/bin/bash
# =============================================================================
# FCM Queue Worker Watchdog
# Dijalankan via cron tiap menit di HOST .200
# Cek queue:work daemon di tiap container; kalau mati → spawn ulang.
# =============================================================================
#
# Install:
#   1. Copy ke /root/queue_watchdog.sh
#   2. chmod +x /root/queue_watchdog.sh
#   3. Add ke crontab: * * * * * /root/queue_watchdog.sh >/dev/null 2>&1
# =============================================================================

LOG=/var/log/queue-watchdog.log
CONTAINERS=(it_app tjl_app)

# Rotate log kalau > 1MB (keep last 1000 lines)
if [ -f "$LOG" ] && [ "$(stat -c %s "$LOG" 2>/dev/null)" -gt 1048576 ]; then
    tail -n 1000 "$LOG" > "$LOG.tmp" && mv "$LOG.tmp" "$LOG"
fi

for c in "${CONTAINERS[@]}"; do
    # Cek container running?
    if ! docker ps --format '{{.Names}}' | grep -q "^${c}$"; then
        echo "$(date -Iseconds) WARN $c container not running" >> "$LOG"
        continue
    fi

    # Cek queue:work --queue=fcm running inside container
    # Scan /proc/*/cmdline untuk cari process yang jalanin queue:work --queue=fcm
    running=$(docker exec "$c" sh -c '
        for f in /proc/*/cmdline; do
            [ -r "$f" ] || continue
            cmd=$(cat "$f" 2>/dev/null | tr "\0" " ")
            case "$cmd" in
                "php "*"queue:work"*"--queue=fcm"*) echo yes; break ;;
            esac
        done
    ' 2>/dev/null)

    if [ "$running" = "yes" ]; then
        # OK — worker alive
        continue
    fi

    # Worker mati → spawn ulang
    echo "$(date -Iseconds) RESTART $c queue:work was dead, restarting" >> "$LOG"
    docker exec -d "$c" sh -c 'nohup php /var/www/artisan queue:work --queue=fcm --tries=3 --timeout=60 --sleep=1 >> /tmp/queue-fcm.log 2>&1' 2>>"$LOG"

    # Beri jeda sedikit biar process stabil
    sleep 2

    # Re-verify
    recheck=$(docker exec "$c" sh -c '
        for f in /proc/*/cmdline; do
            [ -r "$f" ] || continue
            cmd=$(cat "$f" 2>/dev/null | tr "\0" " ")
            case "$cmd" in
                "php "*"queue:work"*"--queue=fcm"*) echo yes; break ;;
            esac
        done
    ' 2>/dev/null)

    if [ "$recheck" = "yes" ]; then
        echo "$(date -Iseconds) OK $c queue:work respawned successfully" >> "$LOG"
    else
        echo "$(date -Iseconds) FAIL $c queue:work respawn failed!" >> "$LOG"
    fi
done
