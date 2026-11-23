#!/usr/bin/env python3
"""
Switch FCM callers from sync sendToUser() → queueToUser() (dispatch job).

Target files on prod:
  - ArsipShareController.php (admin share flow — hot path)
  - Notification.php (model)

EXCLUDED:
  - FcmController.php (test endpoint — biar tetap sync untuk debugging)

Idempotent: skip if already using queueToUser.

Usage: python3 patch_switch_callers_to_queue.py <project_root>
"""

import re
import sys
from pathlib import Path

TARGETS = [
    'app/Http/Controllers/Admin/ArsipShareController.php',
    'app/Models/Notification.php',
]


def patch_file(path: Path) -> int:
    if not path.is_file():
        print(f"[SKIP] not found: {path}", file=sys.stderr)
        return 0

    content = path.read_text(encoding='utf-8')
    # Replace $fcm->sendToUser(...) → $fcm->queueToUser(...)
    # Also $fcm->sendToTokens(...) → $fcm->queueToTokens(...)
    new_content, n1 = re.subn(r'->sendToUser\b', '->queueToUser', content)
    new_content, n2 = re.subn(r'->sendToTokens\b', '->queueToTokens', new_content)

    if n1 + n2 == 0:
        print(f"[SKIP] no sendToUser/sendToTokens call found: {path}")
        return 0

    path.write_text(new_content, encoding='utf-8')
    print(f"[OK] patched {path}: sendToUser->{n1}, sendToTokens->{n2}")
    return n1 + n2


if __name__ == '__main__':
    if len(sys.argv) != 2:
        print("Usage: patch_switch_callers_to_queue.py <project_root>", file=sys.stderr)
        sys.exit(2)
    root = Path(sys.argv[1])
    if not root.is_dir():
        print(f"[FAIL] not a directory: {root}", file=sys.stderr)
        sys.exit(1)

    total = 0
    for rel in TARGETS:
        total += patch_file(root / rel)
    print(f"[DONE] total replacements: {total}")
