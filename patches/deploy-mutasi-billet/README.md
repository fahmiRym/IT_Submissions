# patches/deploy-mutasi-billet/ — Minimal Deploy: Tonase + BTG

Deploy minimal untuk fix tampilan Mutasi Billet di PROD `.200` (Inkasa) + DEV `.191` (Trikasa).

## Scope

Hanya **Tonase (kg) + BTG (jumlah batang/pcs)** — tidak termasuk Excel parser, Odoo export, master_price.

Fitur barcode Pemohon di draft print juga ikut (restored dari sebelumnya di-hide).

## File

| File | Kategori | Target di server |
|---|---|---|
| `2026_11_13_091038_add_btg_to_arsip_mutasi_items_table.php` | Migration (idempotent, default 1) | `database/migrations/` |
| `arsip_draft.blade.php` | View print — kolom TONASE + BTG + Pemohon QR | `resources/views/print/` |
| `scripts/patch_arsip_mutasi_item_fillable.py` | Inject `'btg'` ke fillable | runs on `app/Models/ArsipMutasiItem.php` |
| `scripts/patch_controller_save_btg.py` | Inject `'btg' => $item['btg'] ?? 1,` ke saveMutasi() | runs on both ArsipController (Superadmin + Admin) |
| `deploy.ps1` | Orchestrator — backup → SCP → patch → migrate → cache clear | local only |

## Impact

**Setelah deploy:**
- Print draft Mutasi Billet → kolom **TONASE (kg)** + **BTG** muncul (BTG default 1 untuk data lama).
- Print draft → Pemohon slot nampilkan QR barcode + nama + timestamp kalau sudah TTD.
- Role lain (SPV/Kabag/Manager/Accounting/IT) tetap block kosong → TTD manual pena.
- Form admin/superadmin TIDAK berubah (field BTG belum di-expose — rencana follow-up patch).
- `arsip_mutasi_items.btg` column exists di DB (semua row existing dapat default 1 via migration).

## Prasyarat prod

- Python 3 di container (atau host) — dicek via `python3 --version` sebelum run patch script.
- Database privilege untuk `ALTER TABLE arsip_mutasi_items ADD COLUMN btg`.
- Table `arsip_mutasi_items` sudah ada di prod (dicek: baseline commit `147ff58` sudah punya tabel ini).

## Usage

```powershell
# Dari laptop dev — cd ke repo root
cd c:\laragon\www\e_arsip

# Dry run dulu untuk preview
.\patches\deploy-mutasi-billet\deploy.ps1 -Target both -DryRun

# Deploy ke Trikasa dev dulu (test)
.\patches\deploy-mutasi-billet\deploy.ps1 -Target trikasa

# Verify di Trikasa manual, baru lanjut ke Inkasa prod
.\patches\deploy-mutasi-billet\deploy.ps1 -Target inkasa

# Atau sekaligus:
.\patches\deploy-mutasi-billet\deploy.ps1 -Target both
```

## Verify Checklist (setelah deploy)

1. **Login superadmin/admin** → buka arsip Mutasi Billet existing → tombol Print.
2. Pastikan draft nampilkan kolom header **TONASE (kg)** + **BTG** (bukan "Qty").
3. Cell BTG terisi `1` untuk semua row existing (default migration).
4. Pemohon slot nampilkan **QR barcode** + nama + jam TTD (kalau sudah TTD Pemohon).
5. SPV/Kabag/Manager/Accounting slot tetap **kosong** (blank area untuk pena manual).
6. Buat pengajuan Mutasi Billet baru → cek DB `SELECT btg FROM arsip_mutasi_items WHERE arsip_id=XXX` — nilai default 1.

## Rollback

Backup files di prod tag timestamp — contoh `ArsipMutasiItem.php.bak.YYYYMMDD_HHMMSS`.

```powershell
# Dari laptop, cari timestamp tag yang tadi dicatat deploy.ps1
# Replace YYYYMMDD_HHMMSS dengan tag sebenarnya dari output deploy
$TS = 'YYYYMMDD_HHMMSS'
$TARGET = '192.168.11.200'  # atau 192.168.11.191

& plink -ssh -batch -pw 'bismillah@' "root@$TARGET" @"
cd /root/it_submissions && \
cp app/Models/ArsipMutasiItem.php.bak.$TS app/Models/ArsipMutasiItem.php && \
cp app/Http/Controllers/Superadmin/ArsipController.php.bak.$TS app/Http/Controllers/Superadmin/ArsipController.php && \
cp app/Http/Controllers/Admin/ArsipController.php.bak.$TS app/Http/Controllers/Admin/ArsipController.php && \
cp resources/views/print/arsip_draft.blade.php.bak.$TS resources/views/print/arsip_draft.blade.php && \
docker exec it_app php artisan migrate:rollback --step=1 --force && \
docker exec it_app php artisan view:clear && \
docker kill --signal=USR2 it_app && \
echo 'Rollback OK'
"@
```

**Note:** `migrate:rollback --step=1` hanya aman kalau migration add_btg adalah yang TERAKHIR dijalankan. Kalau ada migration lain yang di-run setelah ini, pakai `migrate:rollback --path=database/migrations/2026_11_13_091038_add_btg_to_arsip_mutasi_items_table.php`.

## Troubleshooting

| Error | Penyebab | Fix |
|---|---|---|
| `[FAIL] Couldn't find 'qty' in fillable` | Prod baseline berbeda format fillable | Manual edit — tambah `'btg',` setelah `'qty',` |
| `[FAIL] Couldn't find 'qty' => $item['qty'] ?? 0,` | Prod baseline save format berbeda | Manual edit controller — tambah `'btg' => $item['btg'] ?? 1,` setelah line qty |
| `python3: command not found` | Container minimal tanpa Python | `apt-get install python3` di container, atau jalankan patch dari host |
| `Base table 'arsip_mutasi_items' not found` | Migration pre-requisite missing | Cek `php artisan migrate:status` — tabel baseline wajib ada dulu |
| Print Mutasi Billet tetap tampil "Qty" | View cache | `docker exec it_app php artisan view:clear` lalu reload |

## Follow-up (belum deploy di paket ini)

- **Excel parser Mutasi** (`MutasiExcelController` + route) — biar user bisa import dari file Excel langsung.
- **Master Price confidential** (column `master_price` + superadmin-only centralized card).
- **Odoo export** (`OdooExportService` + route + config/odoo_prices.php).
- **Form BTG field** — tambah column di `_edit.blade.php` / `_create.blade.php` biar user bisa input BTG per lot (sekarang default 1).

Batch patch berikutnya bisa pakai pattern sama: folder `patches/deploy-mutasi-billet-v2/` dengan scope yang lebih besar.
