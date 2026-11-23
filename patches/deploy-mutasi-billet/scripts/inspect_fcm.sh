#!/bin/bash
echo "=== FcmService public methods ==="
grep -nE "public function" /root/it_submissions/app/Services/FcmService.php

echo
echo "=== Callers of FcmService methods ==="
grep -rn -E "FcmService|->(push|sendTo)" /root/it_submissions/app/Http/Controllers 2>/dev/null | head -15

echo
echo "=== Callers in Models/Traits ==="
grep -rn -E "FcmService" /root/it_submissions/app/Models /root/it_submissions/app/Traits 2>/dev/null | head -10

echo
echo "=== Line count ==="
wc -l /root/it_submissions/app/Services/FcmService.php

echo
echo "=== jobs/failed_jobs migrations available ==="
ls /root/it_submissions/database/migrations/ | grep -iE "jobs|queue|failed" | head -5
