#!/bin/bash
# Install watchdog cron entry (idempotent)

CRON_LINE='* * * * * /root/queue_watchdog.sh >/dev/null 2>&1'

# Export current crontab (empty-safe)
EXISTING=$(crontab -l 2>/dev/null)

# Strip any existing queue_watchdog line
NEW=$(echo "$EXISTING" | grep -v 'queue_watchdog.sh' || true)

# Append new line
if [ -n "$NEW" ]; then
    NEW=$(printf '%s\n%s\n' "$NEW" "$CRON_LINE")
else
    NEW=$(printf '%s\n' "$CRON_LINE")
fi

# Install
echo "$NEW" | crontab -

echo "=== Installed crontab ==="
crontab -l
