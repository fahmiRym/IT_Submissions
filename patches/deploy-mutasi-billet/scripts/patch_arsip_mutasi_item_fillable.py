#!/usr/bin/env python3
"""
Patch: Inject 'btg' into fillable array of ArsipMutasiItem model.

Target file: app/Models/ArsipMutasiItem.php (on prod server)
Safe: idempotent — detects existing 'btg' line & skips.

Usage: python3 patch_arsip_mutasi_item_fillable.py /root/it_submissions/app/Models/ArsipMutasiItem.php
"""

import re
import sys
from pathlib import Path


def patch(target_path: Path) -> bool:
    content = target_path.read_text(encoding='utf-8')

    # Already patched?
    if re.search(r"['\"]btg['\"]", content):
        print(f"[SKIP] 'btg' already in fillable: {target_path}")
        return False

    # Find the fillable array. Pattern: protected $fillable = [ ... 'qty', ... ];
    # We inject 'btg' right after 'qty'.
    pattern = re.compile(
        r"(protected\s+\$fillable\s*=\s*\[[^\]]*?['\"]qty['\"]\s*,)",
        re.DOTALL,
    )
    new_content, count = pattern.subn(
        r"\1\n        'btg',    // = Jumlah batang/pcs per lot (deploy-mutasi-billet)",
        content,
        count=1,
    )

    if count == 0:
        print(f"[FAIL] Couldn't find 'qty' in fillable array of {target_path}", file=sys.stderr)
        print("       Fillable array structure may differ from expected. Manual patch required.", file=sys.stderr)
        return False

    target_path.write_text(new_content, encoding='utf-8')
    print(f"[OK] Injected 'btg' into fillable: {target_path}")
    return True


if __name__ == '__main__':
    if len(sys.argv) != 2:
        print("Usage: patch_arsip_mutasi_item_fillable.py <path-to-ArsipMutasiItem.php>", file=sys.stderr)
        sys.exit(2)

    target = Path(sys.argv[1])
    if not target.is_file():
        print(f"[FAIL] Target not found: {target}", file=sys.stderr)
        sys.exit(1)

    changed = patch(target)
    sys.exit(0 if changed else 0)  # non-change is still success (idempotent)
