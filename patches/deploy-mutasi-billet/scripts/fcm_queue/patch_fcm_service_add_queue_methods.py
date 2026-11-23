#!/usr/bin/env python3
"""
Patch FcmService: inject queueToUser() + queueToTokens() methods that dispatch
SendFcmNotificationJob instead of sync HTTP call. Original sendTo*() methods
preserved for use by the job's handle() method (sync internal call).

Idempotent — skip if 'queueToUser' already present.

Usage: python3 patch_fcm_service_add_queue_methods.py /path/to/FcmService.php
"""

import re
import sys
from pathlib import Path

INJECTION = r'''
    /**
     * Queue mode: dispatch SendFcmNotificationJob ke worker async.
     * Dipakai di callers (controllers/models) biar HTTP request tidak blocking
     * nunggu FCM HTTP call. Worker queue:work akan panggil sendToUser() sync.
     */
    public function queueToUser(int $userId, string $title, string $body, array $data = []): void
    {
        \App\Jobs\SendFcmNotificationJob::dispatch(
            'user',
            ['user_id' => $userId],
            $title,
            $body,
            $data
        );
    }

    public function queueToTokens(array $tokens, string $title, string $body, array $data = []): void
    {
        \App\Jobs\SendFcmNotificationJob::dispatch(
            'tokens',
            ['tokens' => $tokens],
            $title,
            $body,
            $data
        );
    }
'''


def patch(target: Path) -> bool:
    content = target.read_text(encoding='utf-8')

    if 'queueToUser' in content:
        print(f"[SKIP] queueToUser already present: {target}")
        return False

    # Inject before the closing brace of the class.
    # Use str manipulation (not regex) — INJECTION contains '\A' which regex
    # replacement interprets as escape sequence.
    idx = content.rfind('\n}')
    if idx == -1:
        print(f"[FAIL] Couldn't locate class closing brace in {target}", file=sys.stderr)
        return False
    new_content = content[:idx] + INJECTION.rstrip() + '\n}\n'

    target.write_text(new_content, encoding='utf-8')
    print(f"[OK] Injected queueToUser + queueToTokens into {target}")
    return True


if __name__ == '__main__':
    if len(sys.argv) != 2:
        print("Usage: patch_fcm_service_add_queue_methods.py <path>", file=sys.stderr)
        sys.exit(2)
    target = Path(sys.argv[1])
    if not target.is_file():
        print(f"[FAIL] Not found: {target}", file=sys.stderr)
        sys.exit(1)
    patch(target)
