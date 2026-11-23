#!/usr/bin/env python3
"""
Patch: Inject 'btg' field into saveMutasi/ArsipMutasiItem::create() array
in ArsipController.php (both Superadmin & Admin variants).

Target structure expected (prod baseline):
    ArsipMutasiItem::create([
        'arsip_id' => $arsip->id,
        'type' => $type,
        ...
        'qty' => $item['qty'] ?? 0,
        'lot' => ...
    ]);

We inject 'btg' => $item['btg'] ?? 1, right after the 'qty' line.
Idempotent: skips if 'btg' already present.

Usage: python3 patch_controller_save_btg.py <path-to-ArsipController.php>
"""

import re
import sys
from pathlib import Path


def patch(target_path: Path) -> bool:
    content = target_path.read_text(encoding='utf-8')

    # Idempotent check — look for 'btg' => in an ArsipMutasiItem::create context.
    # Simplest heuristic: does the file already have "'btg' => $item" somewhere?
    if re.search(r"['\"]btg['\"]\s*=>\s*\$item", content):
        print(f"[SKIP] 'btg' already in saveMutasi: {target_path}")
        return False

    # Inject 'btg' line after 'qty' => line inside any create() call.
    # Preserve indentation of the 'qty' line.
    pattern = re.compile(
        r"^(\s*)['\"]qty['\"]\s*=>\s*(\$item\[['\"]qty['\"]\]\s*\?\?\s*\d+)\s*,",
        re.MULTILINE,
    )

    def repl(match):
        indent = match.group(1)
        return f"{match.group(0)}\n{indent}'btg' => $item['btg'] ?? 1,"

    new_content, count = pattern.subn(repl, content)

    if count == 0:
        print(f"[FAIL] Couldn't find 'qty' => $item['qty'] ?? 0, pattern in {target_path}", file=sys.stderr)
        print("       Save structure may differ from expected. Manual patch required.", file=sys.stderr)
        return False

    target_path.write_text(new_content, encoding='utf-8')
    print(f"[OK] Injected 'btg' in {count} place(s): {target_path}")
    return True


if __name__ == '__main__':
    if len(sys.argv) != 2:
        print("Usage: patch_controller_save_btg.py <path-to-ArsipController.php>", file=sys.stderr)
        sys.exit(2)

    target = Path(sys.argv[1])
    if not target.is_file():
        print(f"[FAIL] Target not found: {target}", file=sys.stderr)
        sys.exit(1)

    patch(target)
    sys.exit(0)
