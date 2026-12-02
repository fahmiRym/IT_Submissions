@extends('layouts.app')

@section('title', 'Pengajuan')
@section('page-title', '📁 Pengajuan Saya')

@push('styles')
    <style>
        /* ── NO TRANSAKSI DROPDOWN CHEVRON ─────────────── */
        [data-bs-toggle="collapse"] .nt-chevron {
            transition: transform 0.2s ease;
        }

        [data-bs-toggle="collapse"][aria-expanded="true"] .nt-chevron {
            transform: rotate(180deg);
        }

        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f4f7fa;
            color: #0f172a;
        }

        /* Global Typography & Clarity - High Contrast */
        html:not([data-theme="dark"]) .text-secondary {
            color: #334155 !important;
            font-weight: 600;
        }

        html:not([data-theme="dark"]) .text-muted {
            color: #64748b !important;
        }

        .small,
        small {
            font-size: 0.8rem;
            font-weight: 600;
        }

        .fw-extrabold {
            font-weight: 800 !important;
        }

        /* Responsive Table Utility */
        .table-responsive {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .table-responsive::-webkit-scrollbar {
            height: 6px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* ═══ MOBILE CARD LIST (<md) ══════════════════════════════════════ */
        .arsip-mobile-list {
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .arsip-mobile-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .arsip-mobile-card .amc-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 8px;
        }
        .arsip-mobile-card .amc-head-left { flex: 1; min-width: 0; }
        .arsip-mobile-card .amc-noreg {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
            font-weight: 800;
            color: #1d4ed8;
            font-size: 0.82rem;
            letter-spacing: 0.02em;
            word-break: break-all;
            line-height: 1.25;
        }
        .arsip-mobile-card .amc-tgl {
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 600;
            margin-top: 4px;
        }
        .arsip-mobile-card .amc-tgl i { margin-right: 4px; }
        .arsip-mobile-card .amc-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .arsip-mobile-card .amc-status .dot {
            width: 6px; height: 6px; border-radius: 50%;
            display: inline-block;
        }
        .arsip-mobile-card .amc-notx-wrap {
            margin: 8px 0;
            padding-top: 8px;
            border-top: 1px dashed #e2e8f0;
        }
        .arsip-mobile-card .amc-notx-toggle {
            background: transparent;
            border: none;
            padding: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .arsip-mobile-card .amc-notx-count {
            background: #e2e8f0;
            color: #475569;
            border-radius: 999px;
            padding: 1px 7px;
            font-size: 0.6rem;
        }
        .arsip-mobile-card .amc-notx-list {
            margin-top: 6px;
            padding-left: 10px;
            border-left: 2px solid #cbd5e1;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem;
            color: #475569;
            line-height: 1.6;
        }
        .arsip-mobile-card .amc-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin: 8px 0;
        }
        .arsip-mobile-card .amc-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f1f5f9;
            color: #475569;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .arsip-mobile-card .amc-chip i { font-size: 0.65rem; opacity: 0.7; }
        .arsip-mobile-card .amc-chip.amc-chip-in  { background: #dcfce7; color: #15803d; }
        .arsip-mobile-card .amc-chip.amc-chip-out { background: #fee2e2; color: #b91c1c; }
        .arsip-mobile-card .amc-chip.amc-chip-sub { background: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.65rem; }
        .arsip-mobile-card .amc-keterangan {
            margin: 8px 0;
            padding: 8px 10px;
            background: #f8fafc;
            border-left: 3px solid #cbd5e1;
            border-radius: 6px;
            color: #475569;
            font-style: italic;
            font-size: 0.72rem;
            line-height: 1.5;
        }
        .arsip-mobile-card .amc-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
        }
        .arsip-mobile-card .amc-btn {
            width: 40px; height: 40px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            position: relative;
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s;
        }
        .arsip-mobile-card .amc-btn:hover { border-color: #94a3b8; }
        .arsip-mobile-card .amc-btn-view   { color: #4338ca; }
        .arsip-mobile-card .amc-btn-view:hover   { background: #eef2ff; }
        .arsip-mobile-card .amc-btn-edit   { color: #d97706; }
        .arsip-mobile-card .amc-btn-edit:hover   { background: #fffbeb; }
        .arsip-mobile-card .amc-btn-note   { color: #a16207; }
        .arsip-mobile-card .amc-btn-note:hover   { background: #fefce8; }
        .arsip-mobile-card .amc-btn-ttd    { color: #1e40af; }
        .arsip-mobile-card .amc-btn-ttd:hover    { background: #eff6ff; }
        .arsip-mobile-card .amc-btn-signed { color: #15803d; background: #f0fdf4; border-color: #86efac; }
        .arsip-mobile-card .amc-btn-share  { color: #0891b2; }
        .arsip-mobile-card .amc-btn-share:hover  { background: #cffafe; }
        .arsip-mobile-card .amc-btn-locked { color: #94a3b8; background: #f8fafc; cursor: not-allowed; }
        .arsip-mobile-card .amc-btn-price {
            color: white;
            background: linear-gradient(135deg, #0f766e, #0d9488);
            border-color: transparent;
        }
        .arsip-mobile-card .amc-btn-price:hover { filter: brightness(1.1); }
        .arsip-mobile-card .amc-badge {
            position: absolute;
            top: -4px; right: -4px;
            background: #f59e0b;
            color: #422006;
            border-radius: 999px;
            padding: 1px 6px;
            font-size: 0.55rem;
            font-weight: 800;
            border: 2px solid white;
        }

        /* ═══ Admin action buttons — polished premium look ═══ */
        .arsip-actions {
            display: inline-flex;
            gap: 4px;
            align-items: center;
            padding: 4px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .arsip-actions .btn-arsip {
            width: 34px; height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 0.9rem;
            position: relative;
            transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            cursor: pointer;
            padding: 0;
        }
        .arsip-actions .btn-arsip:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        }
        .arsip-actions .btn-arsip:active { transform: translateY(0); }
        /* Color variants */
        .arsip-actions .btn-arsip.var-view   { color: #4338ca; border-color: #c7d2fe; }
        .arsip-actions .btn-arsip.var-view:hover   { background: linear-gradient(135deg,#eef2ff,#e0e7ff); color: #312e81; }
        .arsip-actions .btn-arsip.var-edit   { color: #d97706; border-color: #fde68a; }
        .arsip-actions .btn-arsip.var-edit:hover   { background: linear-gradient(135deg,#fffbeb,#fef3c7); }
        .arsip-actions .btn-arsip.var-note   { color: #a16207; border-color: #fde68a; }
        .arsip-actions .btn-arsip.var-note:hover   { background: linear-gradient(135deg,#fefce8,#fef3c7); }
        .arsip-actions .btn-arsip.var-ttd    { color: #1e40af; border-color: #bfdbfe; }
        .arsip-actions .btn-arsip.var-ttd:hover    { background: linear-gradient(135deg,#eff6ff,#dbeafe); }
        .arsip-actions .btn-arsip.var-ttd-done {
            color: #fff;
            background: linear-gradient(135deg, #16a34a, #15803d) !important;
            border-color: #15803d;
            box-shadow: 0 2px 8px rgba(21, 128, 61, 0.3);
        }
        .arsip-actions .btn-arsip.var-ttd-done:hover { filter: brightness(1.08); color: #fff; }
        .arsip-actions .btn-arsip.var-share  { color: #0891b2; border-color: #a5f3fc; }
        .arsip-actions .btn-arsip.var-share:hover  { background: linear-gradient(135deg,#cffafe,#a5f3fc); }
        .arsip-actions .btn-arsip.var-locked { color: #94a3b8; background: #f1f5f9; cursor: not-allowed; border-style: dashed; }
        .arsip-actions .btn-arsip.var-locked:hover { transform: none; box-shadow: none; }
        .arsip-actions .btn-arsip.var-price  {
            color: #fff;
            background: linear-gradient(135deg, #0f766e, #0d9488);
            border-color: #0d9488;
            box-shadow: 0 2px 8px rgba(13, 148, 136, 0.3);
        }
        .arsip-actions .btn-arsip.var-price:hover { filter: brightness(1.08); color: #fff; }
        /* Floating badge counter */
        .arsip-actions .btn-arsip .act-badge {
            position: absolute;
            top: -4px; right: -4px;
            min-width: 16px; height: 16px;
            background: #ef4444;
            color: #fff;
            font-size: 0.55rem;
            font-weight: 800;
            border-radius: 99px;
            padding: 0 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            box-shadow: 0 1px 3px rgba(239, 68, 68, 0.4);
        }
        .arsip-actions .btn-arsip.var-ttd-done .act-badge { background: #22c55e; }

        /* Table internal styling — compact */
        .table thead th {
            font-size: 0.68rem;
            letter-spacing: 0.08em;
            padding-top: 0.55rem;
            padding-bottom: 0.55rem;
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            text-transform: uppercase;
            color: #475569;
            font-weight: 800;
        }
        .table tbody td {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            vertical-align: middle;
            font-size: 0.78rem;
        }
        .table tbody td small { font-size: 0.65rem !important; }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
            box-shadow: inset 0 0 12px rgba(0,0,0,0.02);
            transition: all 0.2s ease;
        }

        .hover-warning:hover {
            background: #fffbeb !important;
            border-color: #f59e0b !important;
        }

        .btn-upload-ba:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.4) !important;
        }

        /* Status Badge Enhancements */
        .status-badge {
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            padding: 6px 12px;
            border-radius: 99px;
            text-transform: uppercase;
        }

        /* Premium Stats Cards Refinements */
        .stat-card-main {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .mesh-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(at 0% 0%, rgba(255, 255, 255, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(255, 255, 255, 0.1) 0px, transparent 50%);
            z-index: 1;
        }

        .pattern-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            z-index: 1;
            opacity: 0.2;
        }

        .glass-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 4px 12px;
            border-radius: 99px;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .mini-stat-card {
            background: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mini-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            border-color: #e2e8f0;
        }

        /* Table Item Cards Premium Styling */
        .item-detail-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 6px;
            transition: border-color 0.2s;
        }

        .item-detail-card:hover {
            border-color: #cbd5e1;
        }

        .note-detail-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 5px solid #0ea5e9 !important;
            border-radius: 14px;
            padding: 16px 20px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .text-primary-dark {
            color: #0f172a !important;
        }
    </style>
@endpush

@section('content')

    {{-- ================= ENTERPRISE HERO ================= --}}
    @php
        $fJenisHero = request('jenis') ?? request('jenis_pengajuan');
        $activeBranch = \App\Support\BranchContext::scopedBranch();
    @endphp
    <div class="ent-hero mb-4 animate-on-scroll">
        <div class="ent-hero__icon">
            <i class="bi bi-folder2-open"></i>
        </div>
        <div class="ent-hero__body">
            <h5>
                Pengajuan Saya{{ $fJenisHero ? ' — ' . str_replace('_', ' ', $fJenisHero) : '' }}
            </h5>
            <p>
                Kelola pengajuan dokumen, pantau progres approval &amp; arsip fisik, serta cetak Berita Acara.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap position-relative" style="z-index: 1;">
            @if($activeBranch)
                <span class="ent-hero__pill">
                    <i class="bi bi-building me-1"></i>{{ $activeBranch->code }}
                </span>
            @endif
            <span class="ent-hero__pill">
                <i class="bi bi-file-earmark-text me-1"></i>{{ number_format($stats['total'] ?? 0) }} Pengajuan
            </span>
            <button type="button" class="btn btn-light btn-sm rounded-pill fw-bold px-3 shadow-sm"
                style="color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalTambahArsip">
                <i class="bi bi-plus-circle-fill me-1"></i>Buat Pengajuan
            </button>
        </div>
    </div>

    {{-- ================= FILTER SECTION ================= --}}
    <div class="card border-0 shadow-sm mb-4 animate-on-scroll" style="border-radius: 12px;">
        <div class="card-body p-4">
            <form method="GET" class="row g-3">
                {{-- ROW 1 --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-bold text-secondary mb-1">🔍 Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control bg-light border-0 px-3"
                            placeholder="No Dok, Transaksi..." style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <label class="form-label small fw-bold text-secondary mb-1">📅 Dari</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="form-control bg-light border-0 px-3" style="border-radius: 8px;">
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label small fw-bold text-secondary mb-1">📅 Sampai</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="form-control bg-light border-0 px-3" style="border-radius: 8px;">
                </div>

                <div class="col-6 col-lg-2">
                    <label class="form-label small fw-bold text-secondary mb-1">📄 Jenis</label>
                    <select name="jenis_pengajuan" class="form-select bg-light border-0 px-3" style="border-radius: 8px;">
                        <option value="">Semua Jenis</option>
                        @php
                            $jenisList = ['Cancel', 'Adjust', 'Mutasi_Billet', 'Mutasi_Produk', 'Internal_Memo', 'Bundel'];
                            if (!empty($produkBaruEnabled)) $jenisList[] = 'Produk_Baru';
                        @endphp
                        @foreach($jenisList as $jp)
                            <option value="{{ $jp }}" {{ (request('jenis_pengajuan') == $jp || request('jenis') == $jp) ? 'selected' : '' }}>{{ str_replace('_', ' ', $jp) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-lg-3">
                    <label class="form-label small fw-bold text-secondary mb-1">⚙️ Status</label>
                    <select name="ket_process" class="form-select bg-light border-0 px-3" style="border-radius: 8px;">
                        <option value="">Semua Status</option>
                        @foreach(['Review', 'Process', 'Done', 'Partial Done', 'Pending', 'Void'] as $st)
                            <option value="{{ $st }}" {{ request('ket_process') == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- ROW 2 --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-bold text-secondary mb-1">🏢 Departemen</label>
                    <select name="department_id" class="form-select bg-light border-0 px-3" style="border-radius: 8px;">
                        <option value="">Semua</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-bold text-secondary mb-1">📦 Unit</label>
                    <select name="unit_id" class="form-select bg-light border-0 px-3" style="border-radius: 8px;">
                        <option value="">Semua</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}" {{ request('unit_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-bold text-secondary mb-1">👤 Manager</label>
                    <select name="manager_id" class="form-select bg-light border-0 px-3" style="border-radius: 8px;">
                        <option value="">Semua</option>
                        @foreach($managers as $m)
                            <option value="{{ $m->id }}" {{ request('manager_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-lg-1">
                    <label class="form-label small fw-bold text-secondary mb-1">🏷️ Kat</label>
                    <select name="kategori" class="form-select bg-light border-0 px-3" style="border-radius: 8px;">
                        <option value="">Semua</option>
                        <option value="Human" {{ request('kategori') == 'Human' ? 'selected' : '' }}>Human</option>
                        <option value="System" {{ request('kategori') == 'System' ? 'selected' : '' }}>System</option>
                    </select>
                </div>

                <div class="col-6 col-lg-2 d-flex gap-2 align-items-end">
                    <button type="submit"
                        class="btn btn-primary fw-bold shadow-sm flex-fill d-flex align-items-center justify-content-center"
                        style="background: #4f46e5; border-color: #4f46e5; border-radius: 10px; height: 38px;">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.arsip.index') }}"
                        class="btn btn-white border bg-white shadow-sm d-flex align-items-center justify-content-center"
                        style="border-radius: 10px; width: 42px; height: 38px;" title="Reset">
                        <i class="bi bi-arrow-counterclockwise text-secondary fw-bold"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= STATS OVERVIEW ================= --}}
    @php
        $fJenis = request('jenis') ?? request('jenis_pengajuan');
        $sConfig = [
            'title' => 'SUBMISI SAYA',
            'icon' => 'bi-grid-fill',
            'color' => '#21d1a5ff',
            'bg' => 'linear-gradient(135deg, #16dac9ff 0%, #13cde6ff 100%)',
        ];
        if ($fJenis == 'Cancel') {
            $sConfig = ['title' => 'TOTAL CANCEL', 'icon' => 'bi-x-octagon-fill', 'color' => '#ef4444', 'bg' => 'linear-gradient(135deg, #ef4444 0%, #f87171 100%)'];
        } elseif ($fJenis == 'Adjust') {
            $sConfig = ['title' => 'TOTAL ADJUST', 'icon' => 'bi-sliders', 'color' => '#0ea5e9', 'bg' => 'linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%)'];
        }
    @endphp

    @php
        $tinyStats = [
            ['label' => 'REVIEW / CHECK', 'key' => 'Review', 'icon' => 'bi-clock-history', 'color' => '#3b82f6'],
            ['label' => 'ON PROCESS', 'key' => 'Process', 'icon' => 'bi-hourglass-split', 'color' => '#f59e0b'],
            ['label' => 'PENDING / REVISI', 'key' => 'Pending', 'icon' => 'bi-pause-circle-fill', 'color' => '#64748b'],
            ['label' => 'DONE', 'key' => 'Done', 'icon' => 'bi-check-circle-fill', 'color' => '#10b981'],
            ['label' => 'VOID / REJECT', 'key' => 'Void', 'icon' => 'bi-slash-circle-fill', 'color' => '#ef4444'],
        ];
    @endphp

    <div class="row g-3 mb-4 animate-on-scroll">
        {{-- Main Stat Card - Premium Refined --}}
        <div class="col-12 col-xl-3 col-lg-4">
            <a href="{{ request()->fullUrlWithQuery(['ket_process' => null]) }}" class="text-decoration-none">
                <div class="card border-0 stat-card-main text-white h-100 p-1"
                    style="background: {{ $sConfig['bg'] }}; min-height: 140px;">
                    <div class="mesh-gradient"></div>
                    <div class="pattern-overlay"></div>

                    <div class="card-body p-4 d-flex align-items-center gap-4 position-relative" style="z-index: 2;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center shadow-lg flex-shrink-0"
                            style="width: 64px; height: 64px; background: rgba(255, 255, 255, 0.22); backdrop-filter: blur(4px);">
                            <i class="bi {{ $sConfig['icon'] }} fs-1 text-white"></i>
                        </div>
                        <div>
                            <h1 class="fw-extrabold mb-0 lh-1" style="font-size: 2.5rem; letter-spacing: -2px;">
                                {{ number_format($stats['total'] ?? 0) }}</h1>
                            <p class="mb-0 small fw-extrabold opacity-75 mt-2 letter-spacing-1 text-uppercase text-white"
                                style="font-size: 0.72rem;">{{ $sConfig['title'] }}</p>
                        </div>
                        <div class="position-absolute top-0 end-0 p-3">
                            <div class="glass-badge">ACTIVE</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-xl-9 col-lg-8">
            <div class="row g-2 g-md-3 h-100">
                @foreach($tinyStats as $ts)
                    <div class="col-6 col-sm-4 col-md">
                        <a href="{{ request()->fullUrlWithQuery(['ket_process' => $ts['key']]) }}"
                            class="text-decoration-none h-100">
                            <div class="card mini-stat-card border-0 shadow-sm h-100" style="background: {{ $ts['color'] }}08;">
                                <div
                                    class="card-body p-2 p-md-3 text-center d-flex flex-column align-items-center justify-content-center">
                                    <div class="bg-white shadow-xs rounded-circle d-flex align-items-center justify-content-center mb-2"
                                        style="width: 36px; height: 36px; @media(min-width: 768px){ width: 44px; height: 44px; }">
                                        <i class="bi {{ $ts['icon'] }}" style="font-size: 1rem; color: {{ $ts['color'] }};"></i>
                                    </div>
                                    <h5 class="fw-extrabold text-primary-dark mb-0 lh-1">
                                        {{ number_format($stats[$ts['key']] ?? 0) }}</h5>
                                    <div class="text-secondary fw-extrabold text-uppercase mt-2"
                                        style="font-size: 0.5rem; letter-spacing: 1px; opacity: 0.8;">{{ $ts['label'] }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ================= HEADER & ACTIONS ================= --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-3">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-table me-2 text-primary"></i>Daftar Pengajuan</h5>
            <div class="text-muted small">
                Showing <span class="fw-bold">{{ $arsips->firstItem() ?? 0 }}</span> - <span
                    class="fw-bold">{{ $arsips->lastItem() ?? 0 }}</span> of <span
                    class="fw-bold">{{ $arsips->total() }}</span> data
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3 w-100 w-md-auto">
            <div
                class="d-flex align-items-center bg-white rounded-pill px-3 py-1 shadow-sm border flex-grow-1 flex-md-grow-0">
                <small class="text-secondary fw-bold me-2" style="font-size: 0.75rem;">SHOW:</small>
                <select id="perPageSelect"
                    class="form-select form-select-sm border-0 bg-transparent fw-bold text-primary py-0 ps-0 pe-4"
                    style="width: auto; cursor: pointer; box-shadow: none;">
                    @foreach([10, 25, 50, 100, 250, 500, 1000] as $size)
                        <option value="{{ $size }}" {{ request('per_page') == $size ? 'selected' : '' }}>{{ $size }} Rows</option>
                    @endforeach
                    <option value="all" {{ request('per_page') === 'all' ? 'selected' : '' }}>Unlimited</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ================= DATA TABLE ================= --}}
    <div class="card border-0 shadow-sm animate-on-scroll" style="border-radius: 12px; overflow: hidden;">
        <div class="card-body p-0">
            {{-- MOBILE CARD LIST (<md) — table stacked jadi kartu supaya no. reg/status/aksi tidak amburadul --}}
            <div class="d-md-none arsip-mobile-list">
                @forelse($arsips as $a)
                    @php
                        $kpMobile = match ($a->ket_process) {
                            'Review'  => ['bg' => '#fefce8', 'text' => '#854d0e', 'border' => '#fde047', 'dot' => '#facc15'],
                            'Process' => ['bg' => '#f0f9ff', 'text' => '#075985', 'border' => '#7dd3fc', 'dot' => '#38bdf8'],
                            'Done'    => ['bg' => '#f0fdf4', 'text' => '#166534', 'border' => '#86efac', 'dot' => '#22c55e'],
                            'Pending' => ['bg' => '#f8fafc', 'text' => '#334155', 'border' => '#cbd5e1', 'dot' => '#64748b'],
                            'Void'    => ['bg' => '#fef2f2', 'text' => '#991b1b', 'border' => '#fca5a5', 'dot' => '#ef4444'],
                            default   => ['bg' => '#f8fafc', 'text' => '#475569', 'border' => '#e2e8f0', 'dot' => '#94a3b8'],
                        };
                        $isFinalMobile = in_array($a->status, ['Done', 'Reject', 'Void'])
                            || in_array($a->ket_process, ['Done', 'Void'])
                            || $a->approvalStarted();
                        $canEditMobile = $a->canBeEditedBy(auth()->user());
                    @endphp
                    <div class="arsip-mobile-card">
                        <div class="amc-head">
                            <div class="amc-head-left">
                                @if($a->no_registrasi)
                                    <div class="amc-noreg">{{ $a->no_registrasi }}</div>
                                @endif
                                <div class="amc-tgl">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ optional($a->tgl_pengajuan)->format('d M Y · H:i') }}
                                </div>
                            </div>
                            <div class="amc-status" style="background: {{ $kpMobile['bg'] }}; color: {{ $kpMobile['text'] }}; border: 1px solid {{ $kpMobile['border'] }};">
                                <span class="dot" style="background: {{ $kpMobile['dot'] }};"></span>
                                {{ strtoupper($a->ket_process ?? '-') }}
                            </div>
                        </div>

                        @if($a->no_transaksi)
                            @php
                                $ntLinesM = preg_split('/\r\n|\r|\n/', trim($a->no_transaksi), -1, PREG_SPLIT_NO_EMPTY);
                                $ntIdM = 'notx-arsip-m-' . $a->id;
                            @endphp
                            <div class="amc-notx-wrap">
                                <button type="button" class="amc-notx-toggle"
                                        data-bs-toggle="collapse" data-bs-target="#{{ $ntIdM }}">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <span>No Transaksi</span>
                                    <span class="amc-notx-count">{{ count($ntLinesM) }}</span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>
                                <div class="collapse" id="{{ $ntIdM }}">
                                    <div class="amc-notx-list">
                                        @foreach($ntLinesM as $ntLineM)
                                            <div>{{ $ntLineM }}</div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Meta: dept, unit, qty --}}
                        <div class="amc-meta">
                            @if($a->department)
                                <span class="amc-chip"><i class="bi bi-building"></i>{{ $a->department->name }}</span>
                            @endif
                            @if($a->unit)
                                <span class="amc-chip"><i class="bi bi-diagram-3"></i>{{ $a->unit->name }}</span>
                            @endif
                            @if($a->total_qty_in > 0)
                                <span class="amc-chip amc-chip-in">+{{ fmtOdoo($a->total_qty_in) }}</span>
                            @endif
                            @if($a->total_qty_out > 0)
                                <span class="amc-chip amc-chip-out">-{{ fmtOdoo($a->total_qty_out) }}</span>
                            @endif
                            @if($a->ba || $a->arsip)
                                <span class="amc-chip amc-chip-sub">BA: {{ $a->ba }}</span>
                                <span class="amc-chip amc-chip-sub">Arsip: {{ $a->arsip }}</span>
                            @endif
                        </div>

                        {{-- Keterangan / preview item pertama --}}
                        @if($a->keterangan)
                            <div class="amc-keterangan">
                                @include('partials._keterangan_collapsible', [
                                    'text'   => $a->keterangan,
                                    'lines'  => 3,
                                    'quote'  => true,
                                    'italic' => false,
                                    'size'   => 'sm',
                                ])
                            </div>
                        @endif

                        {{-- Actions row --}}
                        <div class="amc-actions">
                            {{-- View / dropdown --}}
                            @if($a->jenis_pengajuan === 'Produk_Baru')
                                <button type="button" class="amc-btn amc-btn-view btn-detail-produk"
                                        data-id="{{ $a->id }}" title="Detail Produk Baru">
                                    <i class="bi bi-upc-scan"></i>
                                </button>
                            @else
                                <div class="dropdown">
                                    <button type="button" class="amc-btn amc-btn-view dropdown-toggle-no-caret"
                                            data-bs-toggle="dropdown" aria-expanded="false" title="Aksi Dokumen">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-2" style="border-radius: 12px; min-width: 240px;">
                                        <li>
                                            @if($a->bukti_scan)
                                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                                   href="{{ url('/preview-file/' . $a->bukti_scan) }}" target="_blank">
                                                    <i class="bi bi-file-earmark-pdf-fill text-success"></i>
                                                    Lihat File Berkas
                                                </a>
                                            @else
                                                <span class="dropdown-item text-muted" style="opacity:.5; pointer-events:none;">
                                                    <i class="bi bi-file-earmark-pdf-fill"></i> Belum ada file
                                                </span>
                                            @endif
                                        </li>
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                               href="{{ route('admin.arsip.print-draft', $a->id) }}" target="_blank">
                                                <i class="bi bi-printer-fill text-warning"></i> Print Draft
                                            </a>
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                                    data-bs-toggle="modal" data-bs-target="#modalLampiran"
                                                    data-arsip-id="{{ $a->id }}"
                                                    data-arsip-noreg="{{ $a->no_registrasi }}">
                                                <i class="bi bi-paperclip text-info"></i> Kelola Lampiran
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            @endif

                            {{-- Edit --}}
                            @if(!$isFinalMobile && $canEditMobile)
                                <button class="amc-btn amc-btn-edit" onclick="editArsip({{ $a->id }})" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            @else
                                <span class="amc-btn amc-btn-locked" title="Terkunci">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                            @endif

                            {{-- Catatan --}}
                            @if($a->canBeEditedBy(auth()->user()))
                                @php $noteCountM = $a->personalNotes()->count(); @endphp
                                <button type="button" class="amc-btn amc-btn-note btn-notes"
                                        data-arsip-id="{{ $a->id }}"
                                        data-no-reg="{{ $a->no_registrasi }}"
                                        title="Catatan{{ $noteCountM > 0 ? ' ('.$noteCountM.')' : '' }}">
                                    <i class="bi bi-journal-text"></i>
                                    @if($noteCountM > 0)
                                        <span class="amc-badge">{{ $noteCountM }}</span>
                                    @endif
                                </button>
                            @endif

                            {{-- STATUS TTD DIGITAL — info popover --}}
                            @php
                                $sigsM      = $a->signatures->sortBy('signed_at');
                                $sigCountM  = $sigsM->count();
                                $signedListM = $sigsM->map(fn($s) =>
                                    strip_tags($s->role_label) . ' — ' . e($s->signer_name)
                                )->implode(', ');
                                $totalStepM = max(1, ($a->approvals?->count() ?? 1));
                                $doneStepM  = ($a->approvals?->where('status','approved')->count() ?? 0);
                            @endphp
                            <button type="button"
                                    class="amc-btn {{ $sigCountM > 0 ? 'amc-btn-signed' : 'amc-btn-ttd' }} position-relative"
                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                    title="TTD ({{ $sigCountM }}): {{ $signedListM ?: '— belum ada TTD —' }} · Progress {{ $doneStepM }}/{{ $totalStepM }}">
                                <i class="bi {{ $sigCountM > 0 ? 'bi-shield-check' : 'bi-shield' }}"></i>
                                @if($sigCountM > 0)
                                    <span class="amc-badge" style="background:#22c55e; color:white;">{{ $sigCountM }}</span>
                                @endif
                            </button>

                            {{-- Share (superadmin) --}}
                            @if(auth()->user()->role === 'superadmin')
                                <button type="button" class="amc-btn amc-btn-share btn-share"
                                        data-arsip-id="{{ $a->id }}"
                                        data-no-reg="{{ $a->no_registrasi }}"
                                        title="Bagikan">
                                    <i class="bi bi-share-fill"></i>
                                </button>
                            @endif

                            {{-- Lampiran Master Price (Adjust, IT/Accounting only) --}}
                            @if($a->jenis_pengajuan === 'Adjust' && \Illuminate\Support\Facades\Route::has('admin.arsip.prices.lampiran'))
                                @can('view-price')
                                    <a href="{{ route('admin.arsip.prices.lampiran', $a->id) }}"
                                       target="_blank"
                                       class="amc-btn amc-btn-price"
                                       title="Lampiran Master Price">
                                        <i class="bi bi-file-earmark-lock-fill"></i>
                                    </a>
                                @endcan
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <div class="bg-light rounded-circle p-4 mb-3 mx-auto" style="width:80px; height:80px; display:flex; align-items:center; justify-content:center;">
                            <i class="bi bi-inbox fs-1 text-secondary opacity-50"></i>
                        </div>
                        <h6 class="text-secondary fw-bold">Belum Ada Data Pengajuan</h6>
                        <p class="text-muted small mb-0">Klik "Buat Baru" untuk memulai.</p>
                    </div>
                @endforelse
            </div>

            {{-- DESKTOP TABLE (≥md) --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4 d-none d-sm-table-cell" style="width: 50px;">#</th>
                            <th style="min-width: 180px;">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'no_registrasi', 'dir' => (request('sort') == 'no_registrasi' && request('dir') == 'asc') ? 'desc' : 'asc']) }}"
                                    class="text-secondary text-decoration-none d-flex align-items-center gap-2">
                                    <span class="text-uppercase fw-bold">No. Reg / Transaksi</span>
                                </a>
                            </th>
                            <th class="d-none d-md-table-cell" style="width: 150px;">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'tgl_pengajuan', 'dir' => (request('sort') == 'tgl_pengajuan' && request('dir') == 'asc') ? 'desc' : 'asc']) }}"
                                    class="text-secondary text-decoration-none d-flex align-items-center gap-2">
                                    <span class="text-uppercase fw-bold">Tgl</span>
                                </a>
                            </th>
                            <th class="d-none d-md-table-cell" style="min-width: 170px;"><span
                                    class="text-uppercase fw-bold">Pemohon</span></th>
                            <th class="d-none d-lg-table-cell" style="width: 200px;"><span
                                    class="text-uppercase fw-bold">Unit</span></th>
                            <th class="text-center d-none d-sm-table-cell" style="width: 80px;"><span
                                    class="text-uppercase fw-bold">QTY</span></th>
                            <th class="d-none d-sm-table-cell" style="min-width: 250px;"><span
                                    class="text-uppercase fw-bold">Detail Dokumen</span></th>
                            <th class="text-center" style="width: 120px;"><span class="text-uppercase fw-bold">Status</span>
                            </th>
                            <th class="text-end pe-4" style="width: 100px;"><span class="text-uppercase fw-bold">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($arsips as $a)
                            <tr class="transition-hover" style="font-size: 0.85rem; border-bottom: 1px solid #f1f5f9;">
                                <td class="ps-4 text-center fw-bold text-muted d-none d-sm-table-cell">
                                    {{ ($arsips->currentPage() - 1) * $arsips->perPage() + $loop->iteration }}
                                </td>

                                <td class="ps-3 py-3">
                                    <div class="d-flex flex-column gap-1">
                                        {{-- No Registrasi styling matching Superadmin --}}
                                        @if($a->no_registrasi)
                                            <div class="fw-bold font-monospace text-primary mb-0"
                                                style="font-size: 0.72rem; letter-spacing: 0.5px;">
                                                {{ $a->no_registrasi }}
                                            </div>
                                        @endif
                                        
                                        @if($a->no_transaksi)
                                            @php
                                                $ntLines = preg_split('/\r\n|\r|\n/', trim($a->no_transaksi), -1, PREG_SPLIT_NO_EMPTY);
                                                $ntCount = count($ntLines);
                                                $ntId    = 'notx-arsip-' . $a->id;
                                            @endphp
                                            <div class="mt-1">
                                                <button type="button"
                                                    class="btn btn-sm p-0 border-0 bg-transparent d-inline-flex align-items-center gap-1"
                                                    data-bs-toggle="collapse" data-bs-target="#{{ $ntId }}"
                                                    aria-expanded="false" aria-controls="{{ $ntId }}"
                                                    style="font-size:0.68rem;">
                                                    <i class="bi bi-file-earmark-text text-secondary"></i>
                                                    <span class="text-secondary fw-semibold">No Transaksi</span>
                                                    @if($ntCount > 1)
                                                        <span class="badge rounded-pill bg-secondary"
                                                            style="font-size:0.55rem;">{{ $ntCount }}</span>
                                                    @endif
                                                    <i class="bi bi-chevron-down text-secondary small nt-chevron"></i>
                                                </button>
                                                <div class="collapse" id="{{ $ntId }}">
                                                    <div class="mt-1 ps-2 border-start border-2 border-secondary border-opacity-25">
                                                        @foreach($ntLines as $ntLine)
                                                            <div class="text-secondary fw-semibold font-monospace"
                                                                style="font-size:0.68rem; line-height:1.4; opacity:0.85;">
                                                                {{ $ntLine }}</div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="d-md-none mt-1 small text-muted">
                                            <i class="bi bi-calendar-event me-1"></i>{{ optional($a->tgl_pengajuan)->format('d/m/y') }}
                                        </div>
                                    </div>
                                </td>

                                <td class="d-none d-md-table-cell py-3">
                                    <div class="text-dark fw-bold" style="font-size: 0.85rem;">
                                        {{ optional($a->tgl_pengajuan)->format('d M Y') }}
                                    </div>
                                    <div class="text-muted fw-bold mt-1" style="font-size: 0.7rem;">
                                        {{ optional($a->tgl_pengajuan)->format('H:i') }} WIB
                                    </div>
                                </td>

                                {{-- PEMOHON (NIK + name, support multi via requesters relation) --}}
                                <td class="d-none d-md-table-cell py-3">
                                    @php
                                        $pemohonList = collect();
                                        if ($a->relationLoaded('requesters') && $a->requesters->isNotEmpty()) {
                                            $pemohonList = $a->requesters->map(fn($r) => (object)[
                                                'name' => optional($r->user)->name ?? '-',
                                                'nik'  => optional($r->user)->employee_id,
                                            ]);
                                        }
                                        // Fallback: parse teks pemohon kalau tidak ada relasi
                                        if ($pemohonList->isEmpty() && !empty(trim($a->pemohon ?? ''))) {
                                            $names = preg_split('/[,;]+/', $a->pemohon);
                                            $pemohonList = collect($names)->filter()->map(fn($n) => (object)['name' => trim($n), 'nik' => null]);
                                        }
                                    @endphp
                                    @if($pemohonList->isEmpty())
                                        <span class="text-muted fst-italic small">—</span>
                                    @else
                                        <div class="d-flex flex-column gap-1" style="max-width:200px;">
                                            @foreach($pemohonList->take(2) as $p)
                                                <div class="d-inline-flex align-items-center gap-2" style="font-size:0.75rem;">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                                         style="width:24px; height:24px; background:linear-gradient(135deg,#6366f1,#4338ca); color:white; font-weight:800; font-size:0.65rem;">
                                                        {{ strtoupper(substr($p->name, 0, 1)) }}
                                                    </div>
                                                    <div class="lh-sm">
                                                        <div class="fw-bold text-dark text-truncate" style="max-width:150px;">{{ $p->name }}</div>
                                                        @if($p->nik)
                                                            <small class="text-primary font-monospace" style="font-size:0.6rem;">NIK: {{ $p->nik }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                            @if($pemohonList->count() > 2)
                                                <span class="badge bg-light text-secondary border small" style="font-size:0.6rem;">
                                                    +{{ $pemohonList->count() - 2 }} pemohon lain
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </td>

                                <td class="d-none d-lg-table-cell">
                                    <div class="fw-bold text-dark lh-sm mb-1 text-truncate"
                                        style="max-width: 140px; font-size: 0.82rem;">{{ $a->department->name ?? '-' }}</div>
                                    <span class="text-secondary px-1 rounded small"
                                        style="font-size: 0.65rem; border: 1px solid #cbd5e1;">{{ $a->unit->name ?? '-' }}</span>
                                </td>

                                <td class="text-center d-none d-sm-table-cell py-3">
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        @if($a->total_qty_in > 0)
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 w-100"
                                                style="font-size: 0.68rem; min-width: 65px;">+{{ fmtOdoo($a->total_qty_in) }}</span>
                                        @endif
                                        @if($a->total_qty_out > 0)
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 w-100"
                                                style="font-size: 0.68rem; min-width: 65px;">-{{ fmtOdoo($a->total_qty_out) }}</span>
                                        @endif
                                        @if($a->total_qty_in == 0 && $a->total_qty_out == 0)
                                            <span class="text-muted small">0</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="ps-2 d-none d-sm-table-cell">
                                    @php
                                        $totalItemCountA = ($a->adjustItems?->count() ?? 0)
                                                        + ($a->mutasiItems?->count() ?? 0)
                                                        + ($a->produkBaruItems?->count() ?? 0)
                                                        + ($a->bundelItems?->count() ?? 0);
                                        $showLimit = 3; // tampil 3 item inline, sisanya counter
                                        $shown = 0;
                                    @endphp
                                    <div class="d-flex flex-column gap-1" style="max-width: 250px; {{ $totalItemCountA > 8 ? 'max-height: 180px; overflow-y: auto; padding-right: 4px;' : '' }}">
                                        @php $itemsFound = false; @endphp
                                        @if($a->produkBaruItems && $a->produkBaruItems->count() > 0)
                                            @php $itemsFound = true; @endphp
                                            @foreach($a->produkBaruItems->take($showLimit) as $item)
                                                <div class="text-truncate fw-bold text-primary" style="font-size: 0.7rem;" title="{{ $item->product_name }}">
                                                    <i class="bi bi-box-seam"></i> {{ $item->product_name }}
                                                    <span class="text-muted">({{ $item->status_approval }})</span>
                                                </div>
                                                @php $shown++; @endphp
                                            @endforeach
                                        @endif
                                        @if($a->adjustItems && $a->adjustItems->count() > 0 && $shown < $showLimit)
                                            @php $itemsFound = true; @endphp
                                            @foreach($a->adjustItems->take($showLimit - $shown) as $item)
                                                <div class="text-truncate fw-bold text-dark" style="font-size: 0.7rem;" title="{{ $item->product_code }} · {{ $item->product_name }}">
                                                    <i class="bi bi-dot"></i>
                                                    <span class="font-monospace">{{ $item->product_code }}</span>
                                                    <span class="text-muted">({{ (int) (($item->qty_in ?? 0) + ($item->qty_out ?? 0)) }})</span>
                                                </div>
                                                @php $shown++; @endphp
                                            @endforeach
                                        @endif
                                        @if($a->mutasiItems && $a->mutasiItems->count() > 0 && $shown < $showLimit)
                                            @php $itemsFound = true; @endphp
                                            @foreach($a->mutasiItems->take($showLimit - $shown) as $item)
                                                <div class="text-truncate fw-bold text-dark" style="font-size: 0.7rem;" title="{{ $item->product_code }}">
                                                    <i class="bi bi-dot"></i>
                                                    <span class="font-monospace">{{ $item->product_code }}</span>
                                                    <span class="text-muted">({{ (int) $item->qty }})</span>
                                                </div>
                                                @php $shown++; @endphp
                                            @endforeach
                                        @endif
                                        @if($a->bundelItems && $a->bundelItems->count() > 0 && $shown < $showLimit)
                                            @php $itemsFound = true; @endphp
                                            @foreach($a->bundelItems->take($showLimit - $shown) as $item)
                                                <div class="text-truncate fw-bold text-dark" style="font-size: 0.7rem;" title="Bundel · {{ $item->no_doc }}">
                                                    <i class="bi bi-collection"></i>
                                                    <span class="font-monospace">{{ $item->no_doc }}</span>
                                                </div>
                                                @php $shown++; @endphp
                                            @endforeach
                                        @endif
                                        @if($a->keterangan && !$itemsFound)
                                            @include('partials._keterangan_collapsible', [
                                                'text'   => $a->keterangan,
                                                'lines'  => 2,
                                                'quote'  => true,
                                                'italic' => true,
                                                'size'   => 'sm',
                                                'maxw'   => 220,
                                            ])
                                        @endif
                                        @if($totalItemCountA > $showLimit)
                                            @php $remaining = $totalItemCountA - $showLimit; @endphp
                                            <div class="d-inline-flex align-items-center gap-1 mt-1" style="font-size: 0.6rem;">
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 fw-bold"
                                                      title="Total {{ $totalItemCountA }} item · {{ $remaining }} tidak ditampilkan">
                                                    <i class="bi bi-plus-lg"></i>{{ $remaining }} item lagi
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex flex-column gap-2 align-items-center">
                                        {{-- Optimized Status Pills for Clarity --}}
                                        @php
                                            $kpC = match ($a->ket_process) {
                                                'Review' => ['bg' => '#fefce8', 'text' => '#854d0e', 'border' => '#fde047', 'dot' => '#facc15'],
                                                'Process' => ['bg' => '#f0f9ff', 'text' => '#075985', 'border' => '#7dd3fc', 'dot' => '#38bdf8'],
                                                'Done' => ['bg' => '#f0fdf4', 'text' => '#166534', 'border' => '#86efac', 'dot' => '#22c55e'],
                                                'Pending' => ['bg' => '#f8fafc', 'text' => '#334155', 'border' => '#cbd5e1', 'dot' => '#64748b'],
                                                'Void' => ['bg' => '#fef2f2', 'text' => '#991b1b', 'border' => '#fca5a5', 'dot' => '#ef4444'],
                                                default => ['bg' => '#f8fafc', 'text' => '#475569', 'border' => '#e2e8f0', 'dot' => '#94a3b8'],
                                            };
                                        @endphp
                                        <div class="status-badge d-flex align-items-center gap-2"
                                            style="background: {{ $kpC['bg'] }}; color: {{ $kpC['text'] }}; border: 1px solid {{ $kpC['border'] }};">
                                            <div class="rounded-circle"
                                                style="width: 6px; height: 6px; background-color: {{ $kpC['dot'] }};"></div>
                                            {{ strtoupper($a->ket_process ?? '-') }}
                                        </div>

                                        {{-- DETAIL CHIPS: lampiran, TTD, share counts --}}
                                        @php
                                            $_lampCount = (int) ($a->lampirans_count ?? 0);
                                            $_sigCountChip  = $a->signatures ? $a->signatures->count() : 0;
                                            $_shareCountChip = (int) ($a->shares_count ?? 0);
                                        @endphp
                                        @if($_lampCount > 0 || $_sigCountChip > 0 || $_shareCountChip > 0)
                                            <div class="d-flex gap-1 mt-1 flex-wrap">
                                                @if($_lampCount > 0)
                                                    <span class="badge d-inline-flex align-items-center gap-1 border"
                                                          style="background:#ede9fe; color:#5b21b6; border-color:#c4b5fd; font-size:0.6rem; font-weight:700; padding:2px 7px;"
                                                          title="{{ $_lampCount }} file lampiran">
                                                        <i class="bi bi-paperclip"></i>{{ $_lampCount }}
                                                    </span>
                                                @endif
                                                @if($_sigCountChip > 0)
                                                    <span class="badge d-inline-flex align-items-center gap-1 border"
                                                          style="background:#dcfce7; color:#166534; border-color:#86efac; font-size:0.6rem; font-weight:700; padding:2px 7px;"
                                                          title="{{ $_sigCountChip }} TTD digital">
                                                        <i class="bi bi-shield-check"></i>{{ $_sigCountChip }}
                                                    </span>
                                                @endif
                                                @if($_shareCountChip > 0)
                                                    <span class="badge d-inline-flex align-items-center gap-1 border"
                                                          style="background:#cffafe; color:#0e7490; border-color:#67e8f9; font-size:0.6rem; font-weight:700; padding:2px 7px;"
                                                          title="Dibagikan ke {{ $_shareCountChip }} user/role">
                                                        <i class="bi bi-share-fill"></i>{{ $_shareCountChip }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        {{-- MINI APPROVAL PROGRESS — dot-per-step dgn status + actor + waktu --}}
                                        @if($a->approvals && $a->approvals->count() > 0)
                                            <div class="d-flex align-items-center gap-1 mt-1">
                                                @foreach($a->approvals->sortBy('step_order') as $stepDot)
                                                    @php
                                                        $dotMeta = match ($stepDot->status) {
                                                            'approved' => ['color' => '#22c55e', 'icon' => 'bi-check-circle-fill', 'label' => 'DISETUJUI'],
                                                            'rejected' => ['color' => '#ef4444', 'icon' => 'bi-x-circle-fill', 'label' => 'DITOLAK'],
                                                            'skipped'  => ['color' => '#94a3b8', 'icon' => 'bi-skip-forward-fill', 'label' => 'DI-SKIP'],
                                                            default    => ['color' => '#f59e0b', 'icon' => 'bi-hourglass-split', 'label' => 'MENUNGGU'],
                                                        };
                                                        $actorName = optional($stepDot->approver)->name ?? '—';
                                                        $actedTime = optional($stepDot->acted_at)->format('d M · H:i');
                                                        $tooltipHtml = '<div style=\'text-align:left; font-size:0.72rem; line-height:1.35;\'>'
                                                            . '<div style=\'font-weight:800; color:'.$dotMeta['color'].'; letter-spacing:0.5px;\'><i class=\'bi '.$dotMeta['icon'].' me-1\'></i>'.$dotMeta['label'].'</div>'
                                                            . '<div style=\'margin-top:3px;\'><span style=\'color:#cbd5e1;\'>Role:</span> <b>'.e($stepDot->role_label).'</b></div>'
                                                            . '<div><span style=\'color:#cbd5e1;\'>PIC:</span> '.e($actorName).'</div>'
                                                            . ($actedTime ? '<div><span style=\'color:#cbd5e1;\'>Waktu:</span> '.$actedTime.'</div>' : '')
                                                            . '</div>';
                                                    @endphp
                                                    <span class="approval-mini-dot"
                                                          data-bs-toggle="tooltip" data-bs-html="true" data-bs-placement="top"
                                                          title="{{ $tooltipHtml }}"
                                                          style="width:8px; height:8px; background:{{ $dotMeta['color'] }}; display:inline-block; border-radius:50%; cursor:help;{{ $stepDot->status === 'pending' ? ' box-shadow:0 0 0 2px '.$dotMeta['color'].'33;' : '' }}"></span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td class="text-end pe-4">
                                    <div class="arsip-actions">
                                        {{-- GROUP UTAMA (View Menu / Detail Produk Baru)
                                             NB: TIDAK pakai .btn-group + overflow-hidden agar dropdown menu bisa pop out --}}
                                        <div class="d-inline-block">
                                            @if($a->jenis_pengajuan === 'Produk_Baru')
                                                <button type="button" class="btn-arsip var-view btn-detail-produk"
                                                    data-id="{{ $a->id }}" title="Detail Produk Baru">
                                                    <i class="bi bi-upc-scan"></i>
                                                </button>
                                            @else
                                                <div class="dropdown">
                                                    <button type="button" class="btn-arsip var-view dropdown-toggle-no-caret"
                                                        data-bs-toggle="dropdown" aria-expanded="false" title="Aksi Dokumen">
                                                        <i class="bi bi-eye-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-2"
                                                        style="border-radius: 12px; min-width: 240px;">
                                                        {{-- LIHAT FILE BERKAS (bukti_scan raw PDF via /preview-file) --}}
                                                        <li>
                                                            @if($a->bukti_scan)
                                                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                                                   href="{{ url('/preview-file/' . $a->bukti_scan) }}" target="_blank">
                                                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                                                         style="width:32px;height:32px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);color:#15803d;">
                                                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                                                    </div>
                                                                    <div>
                                                                        <div class="fw-bold small text-dark">Lihat File Berkas</div>
                                                                        <div class="text-muted" style="font-size:0.65rem;">Buka PDF yg di-upload di tab baru</div>
                                                                    </div>
                                                                </a>
                                                            @else
                                                                <span class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                                                      style="opacity:.5; cursor:not-allowed; pointer-events:none;"
                                                                      title="Belum ada file ter-upload">
                                                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                                                         style="width:32px;height:32px;background:#f1f5f9;color:#94a3b8;">
                                                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                                                    </div>
                                                                    <div>
                                                                        <div class="fw-bold small text-muted">Lihat File Berkas</div>
                                                                        <div class="text-muted" style="font-size:0.65rem;">Belum ada file ter-upload</div>
                                                                    </div>
                                                                </span>
                                                            @endif
                                                        </li>
                                                        {{-- SHOW DOCUMENT dihide sementara utk admin (layout PDF masih di-tune).
                                                             Superadmin masih bisa akses via /superadmin/arsip. --}}
                                                        @if(false)
                                                        <li><hr class="dropdown-divider my-1"></li>
                                                        <li>
                                                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                                               href="{{ route('admin.arsip.show-document', $a->id) }}" target="_blank">
                                                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                                                     style="width:32px;height:32px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#1d4ed8;">
                                                                    <i class="bi bi-file-earmark-text-fill"></i>
                                                                </div>
                                                                <div>
                                                                    <div class="fw-bold small text-dark">Show Document</div>
                                                                    <div class="text-muted" style="font-size:0.65rem;">Draft + Lampiran (gabung jadi 1 PDF)</div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        @endif
                                                        <li><hr class="dropdown-divider my-1"></li>
                                                        {{-- PRINT DRAFT — draft saja tanpa lampiran --}}
                                                        <li>
                                                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                                               href="{{ route('admin.arsip.print-draft', $a->id) }}" target="_blank">
                                                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                                                     style="width:32px;height:32px;background:linear-gradient(135deg,#fef3c7,#fde68a);color:#d97706;">
                                                                    <i class="bi bi-eye-fill"></i>
                                                                </div>
                                                                <div>
                                                                    <div class="fw-bold small text-dark">Preview Dokumen</div>
                                                                    <div class="text-muted" style="font-size:0.65rem;">Pratinjau draft digital (tanpa lampiran)</div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider my-1"></li>
                                                        <li>
                                                            <button type="button"
                                                                class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                                                data-bs-toggle="modal" data-bs-target="#modalLampiran"
                                                                data-arsip-id="{{ $a->id }}"
                                                                data-arsip-noreg="{{ $a->no_registrasi }}">
                                                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                                                     style="width:32px;height:32px;background:linear-gradient(135deg,#ede9fe,#ddd6fe);color:#6d28d9;">
                                                                    <i class="bi bi-paperclip"></i>
                                                                </div>
                                                                <div>
                                                                    <div class="fw-bold small text-dark">Kelola Lampiran</div>
                                                                    <div class="text-muted" style="font-size:0.65rem;">Upload / hapus PDF (max 2MB / file)</div>
                                                                </div>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- TOMBOL EDIT — disembunyikan utk non-superadmin saat sudah final (Done/Reject/Void) --}}
                                        @php
                                            $isFinal = in_array($a->status, ['Done', 'Reject', 'Void'])
                                                || in_array($a->ket_process, ['Done', 'Void'])
                                                || $a->approvalStarted();
                                            $canEdit = $a->canBeEditedBy(auth()->user());
                                        @endphp
                                        @if(!$isFinal && $canEdit)
                                            <button class="btn-arsip var-edit"
                                                onclick="editArsip({{ $a->id }})" title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        @else
                                            <span class="btn-arsip var-locked"
                                                title="Sudah final oleh Superadmin — tidak dapat diubah">
                                                <i class="bi bi-lock-fill"></i>
                                            </span>
                                        @endif

                                        {{-- CATATAN PERSONAL — siapa saja yang canBeEditedBy --}}
                                        @if($a->canBeEditedBy(auth()->user()))
                                            @php $noteCount = $a->personalNotes()->count(); @endphp
                                            <button type="button" class="btn-arsip var-note btn-notes"
                                                data-arsip-id="{{ $a->id }}"
                                                data-no-reg="{{ $a->no_registrasi }}"
                                                title="Catatan Personal{{ $noteCount > 0 ? ' ('.$noteCount.')' : '' }}">
                                                <i class="bi bi-journal-text"></i>
                                                @if($noteCount > 0)
                                                    <span class="act-badge">{{ $noteCount }}</span>
                                                @endif
                                            </button>
                                        @endif

                                        {{-- STATUS TTD DIGITAL — info popover, TTD sekarang otomatis by chain approval + Lampiran --}}
                                        @php
                                            // Semua signature yg sudah masuk untuk arsip ini
                                            $sigs      = $a->signatures->sortBy('signed_at');
                                            $sigCount  = $sigs->count();
                                            $totalStep = max(1, ($a->approvals?->count() ?? 1));
                                            $doneStep  = ($a->approvals?->where('status','approved')->count() ?? 0);
                                            $progressPct = min(100, intval($doneStep * 100 / $totalStep));
                                            // Structured HTML tooltip
                                            $ttdHtml  = '<div style="text-align:left; font-size:0.72rem; line-height:1.4; min-width:200px;">';
                                            $ttdHtml .= '<div style="font-weight:800; letter-spacing:0.5px; margin-bottom:5px; color:#86efac; border-bottom:1px solid rgba(255,255,255,0.15); padding-bottom:4px;">'
                                                . '<i class="bi bi-shield-shaded me-1"></i>TTD DIGITAL · '.$sigCount.' tanda tangan</div>';
                                            if ($sigCount > 0) {
                                                foreach ($sigs as $s) {
                                                    $when = optional($s->signed_at)->format('d M · H:i') ?? '-';
                                                    $ttdHtml .= '<div style="margin-bottom:3px;">'
                                                        . '<i class="bi bi-check2-circle" style="color:#4ade80; margin-right:4px;"></i>'
                                                        . '<b>'.e(strip_tags($s->role_label)).'</b> — '.e($s->signer_name)
                                                        . ' <span style="color:#94a3b8; font-size:0.65rem;">('.e($when).')</span>'
                                                        . '</div>';
                                                }
                                            } else {
                                                $ttdHtml .= '<div style="color:#cbd5e1; font-style:italic; padding:2px 0;"><i class="bi bi-dash-circle me-1"></i>Belum ada TTD</div>';
                                            }
                                            $barBg = $progressPct >= 100 ? '#22c55e' : ($progressPct >= 50 ? '#3b82f6' : '#f59e0b');
                                            $ttdHtml .= '<div style="margin-top:6px; padding-top:5px; border-top:1px solid rgba(255,255,255,0.15);">'
                                                . '<div style="display:flex; justify-content:space-between; margin-bottom:3px;">'
                                                . '<span style="color:#cbd5e1;"><i class="bi bi-bar-chart-fill me-1"></i>Progress</span>'
                                                . '<b style="color:'.$barBg.';">'.$doneStep.' / '.$totalStep.' tahap ('.$progressPct.'%)</b></div>'
                                                . '<div style="background:rgba(255,255,255,0.15); border-radius:99px; height:5px; overflow:hidden;">'
                                                . '<div style="height:100%; width:'.$progressPct.'%; background:'.$barBg.'; border-radius:99px;"></div></div>';
                                            $ttdHtml .= '</div></div>';
                                        @endphp
                                        <button type="button"
                                                class="btn-arsip {{ $sigCount > 0 ? 'var-ttd-done' : 'var-ttd' }}"
                                                data-bs-toggle="tooltip"
                                                data-bs-html="true"
                                                data-bs-placement="top"
                                                title="{{ $ttdHtml }}">
                                            <i class="bi {{ $sigCount > 0 ? 'bi-shield-check' : 'bi-shield' }}"></i>
                                            @if($sigCount > 0)
                                                <span class="act-badge">{{ $sigCount }}</span>
                                            @endif
                                        </button>

                                        {{-- BAGIKAN — hanya Superadmin yang boleh membuka/atur share --}}
                                        @if(auth()->user()->role === 'superadmin')
                                            <button type="button" class="btn-arsip var-share btn-share"
                                                data-arsip-id="{{ $a->id }}"
                                                data-no-reg="{{ $a->no_registrasi }}"
                                                title="Bagikan ke user / role">
                                                <i class="bi bi-share-fill"></i>
                                            </button>
                                        @endif

                                        {{-- LAMPIRAN MASTER PRICE — khusus Adjust, IT superadmin & Accounting --}}
                                        @if($a->jenis_pengajuan === 'Adjust' && \Illuminate\Support\Facades\Route::has('admin.arsip.prices.lampiran'))
                                            @can('view-price')
                                                <a href="{{ route('admin.arsip.prices.lampiran', $a->id) }}"
                                                   target="_blank"
                                                   class="btn-arsip var-price"
                                                   title="Lampiran Master Price (Isi Harga + TTD)">
                                                    <i class="bi bi-file-earmark-lock-fill"></i>
                                                </a>
                                            @endcan
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="bi bi-inbox fs-1 text-secondary opacity-50"></i>
                                        </div>
                                        <h6 class="text-secondary fw-bold">Belum Ada Data Pengajuan</h6>
                                        <p class="text-muted small mb-0">Klik tombol "Buat Baru" untuk memulai.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($arsips->hasPages())
                <div class="card-footer bg-white border-top border-light p-3">
                    {{ $arsips->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    {{-- Include Modal Partial --}}
    @include('partials._adjust_row_template')
    @include('partials._lampiran_modal', [
        'uploadRouteName' => 'admin.arsip.upload-lampiran',
        'listRouteName' => 'admin.arsip.list-lampiran',
        'deleteRouteName' => 'admin.arsip.delete-lampiran',
    ])
    @include('admin.arsip._create')
    @include('admin.arsip._edit')
    @include('superadmin.arsip._view')
    @include('partials._produk_detail_modal', ['detailBase' => url('admin/arsip')])

    @include('superadmin.arsip._view')
    @include('admin.arsip._share_modal')
    @include('admin.arsip._note_modal')
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // window.showBukti sudah didefinisikan di superadmin.arsip._view
            if (typeof window.showBukti !== 'function') {
                window.showBukti = function (url) {
                    if (url && url !== '#') {
                        window.open(url, '_blank');
                    }
                };
            }

            // Aktifkan Bootstrap tooltips di tombol aksi (TTD status, approval progress dots, dll).
            const initTooltips = () => {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                    if (!bootstrap.Tooltip.getInstance(el)) new bootstrap.Tooltip(el);
                });
            };
            initTooltips();
            // Re-init setelah AJAX populate (edit modal misalnya)
            document.addEventListener('shown.bs.modal', initTooltips);

            // =========================================================================
            // 0. PAGINATION SIZE
            // =========================================================================
            $('#perPageSelect').on('change', function () {
                let perPage = $(this).val();
                let url = new URL(window.location.href);
                url.searchParams.set('per_page', perPage);
                window.location.href = url.toString();
            });

            // =========================================================================
            // A. LOGIKA TAMPILAN & TAMBAH DATA BARU (CREATE)
            // =========================================================================

            // Check if element exists to avoid errors on other pages
            const $jenisSelect = $('#jenisPengajuanTambahAdmin');
            if (!$jenisSelect.length) return;

            const $wrapKategori = $('#wrapperKategori');

            // 1. SHOW/HIDE SECTION — delegated binding ke document supaya tetap
            //    aktif walau modal di-re-render atau $jenisSelect sempat
            //    dilepas DOM (survive bootstrap modal lifecycle).
            $(document).off('change.mutasiToggle', '#jenisPengajuanTambahAdmin');
            $(document).on('change.mutasiToggle', '#jenisPengajuanTambahAdmin', function () {
                const val = $(this).val();
                console.log('[Mutasi Toggle] jenis=', val);

                // Reset tampilan
                $('.dynamic-section').addClass('d-none');
                // Reset Inputs inside dynamic sections
                $('.dynamic-section input').prop('required', false).val('');
                $('.dynamic-section textarea').prop('required', false).val('');

                // Clear dynamic rows
                $('tbody.dynamic-row-container').empty();

                // Produk_Baru: skip upload bukti_scan (tracking via audit log)
                const isProdukBaru = (val === 'Produk_Baru');
                $('#wrapBuktiScan').toggleClass('d-none', isProdukBaru);
                $('#infoProdukBaruNoScan').toggleClass('d-none', !isProdukBaru);
                // Clear file input kalau Produk_Baru supaya tidak accidentally submitted
                if (isProdukBaru) $('#wrapBuktiScan input[type="file"]').val('');

                if (val === 'Cancel') {
                    $wrapKategori.removeClass('d-none');
                    $('#sectionNoTrans').removeClass('d-none');
                    $('#sectionNoTrans textarea').prop('required', true);
                }
                else if (val === 'Adjust') {
                    $wrapKategori.addClass('d-none');
                    $('#sectionAdjust').removeClass('d-none');
                }
                else if (val && val.includes('Mutasi')) {
                    $wrapKategori.addClass('d-none');
                    $('#sectionMutasi').removeClass('d-none');
                    const isMutasiProduk = (val === 'Mutasi_Produk');
                    $('#mutasiProdukModeBannerCreateAdmin').toggleClass('d-none', !isMutasiProduk);
                    $('#mutasiTujuanWrapCreateAdmin').toggleClass('d-none', !isMutasiProduk);
                }
                else if (val === 'Bundel') {
                    $wrapKategori.addClass('d-none');
                    $('#sectionBundel').removeClass('d-none');
                }
                else if (val === 'Produk_Baru') {
                    $wrapKategori.addClass('d-none');
                    $('#sectionProdukBaru').removeClass('d-none');
                }
                else {
                    $wrapKategori.addClass('d-none');
                }
            });

            // Helper Random Index
            function getIndex() { return (window._rowUidSeq = (window._rowUidSeq || 0) + 1); }

            window._escAdmin = window._escAdmin || function (s) {
                return String(s ?? '')
                    .replace(/&/g, '&amp;').replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            };

            // Helper Add Row
            function refreshAllItemCounts() {
                ['wrapperAdjust', 'wrapperAsal', 'wrapperTujuan', 'wrapperBundel', 'wrapperProdukBaru'].forEach(id => {
                    let count = $(`#${id} tr`).length;
                    let badgeId = id.replace('wrapper', 'badgeCount');
                    if (count > 0) {
                        $(`#${badgeId}`).text(`${count} items`).removeClass('d-none');
                    } else {
                        $(`#${badgeId}`).addClass('d-none');
                    }
                });
                const asalRows = $('#wrapperAsal tr').length;
                let tonase = 0;
                $('#wrapperAsal tr input[name*="[qty]"]').each(function () {
                    tonase += parseFloat($(this).val()) || 0;
                });
                $('#createAdminAsalTotalLot').text(asalRows + ' lot');
                $('#createAdminAsalTotalTonase').text(tonase.toLocaleString('id-ID', { maximumFractionDigits: 3 }));
            }

            $(document).on('input', '#wrapperAsal input[name*="[qty]"]', refreshAllItemCounts);

            window.clearAllMutasiCreateAdmin = function (type) {
                const wrapper = (type === 'asal') ? '#wrapperAsal' : '#wrapperTujuan';
                const count = $(wrapper + ' tr').length;
                if (count === 0) return;
                if (!confirm('Hapus semua ' + count + ' baris dari ' + (type === 'asal' ? 'DARI' : 'KE') + '?')) return;
                $(wrapper).empty();
                if (type === 'asal' && $('#jenisPengajuanTambahAdmin').val() === 'Mutasi_Billet') {
                    $('#wrapperTujuan').empty();
                }
                refreshAllItemCounts();
            };

            // 2. TAMBAH BARIS ITEM (CREATE)
            // -- ADJUST --
            $('#btnAddAdjust').on('click', function () {
                let idx = getIndex();
                $('#wrapperAdjust').append(window.buildAdjustRow('adjust', idx));
                refreshAllItemCounts();
            });

            // -- MUTASI (compact, match Superadmin) --
            window.addMutasiRow = function (targetId, prefixName, code = '', name = '', qty = 0, lot = '', panjang = '', location = '', btg = 1) {
                let idx = getIndex();
                const type = prefixName === 'mutasi_asal' ? 'asal' : 'tujuan';
                const locVal = location || (type === 'asal' ? ($('#createMutasiSrcLocationAdmin').val() || '') : ($('#createMutasiDestLocationAdmin').val() || ''));
                const compactInput = 'form-control form-control-sm border-0 bg-light';
                const compactStyle = 'font-size: 0.72rem; padding: 2px 4px; width: 100%;';

                $(`#${targetId}`).append(`
                <tr>
                    <td><input type="text" name="${prefixName}[${idx}][product_code]" class="${compactInput}" style="${compactStyle}" placeholder="Kode" value="${window._escAdmin(code)}" title="${window._escAdmin(code)}"></td>
                    <td><input type="text" name="${prefixName}[${idx}][nama_produk]" class="${compactInput}" style="${compactStyle}" placeholder="Nama Produk" value="${window._escAdmin(name)}" required title="${window._escAdmin(name)}"></td>
                    <td><input type="number" step="any" name="${prefixName}[${idx}][qty]" class="${compactInput} fw-semibold text-center" style="${compactStyle}" value="${qty}" placeholder="kg" required></td>
                    <td><input type="number" step="1" min="1" name="${prefixName}[${idx}][btg]" class="${compactInput} text-center" style="${compactStyle}" value="${btg || 1}" placeholder="pcs"></td>
                    <td><input type="text" name="${prefixName}[${idx}][lot]" class="${compactInput}" style="${compactStyle} font-family: monospace;" placeholder="Lot" value="${window._escAdmin(lot)}" title="${window._escAdmin(lot)}"></td>
                    <td><input type="text" name="${prefixName}[${idx}][panjang]" class="${compactInput} text-center" style="${compactStyle}" placeholder="Pjg" value="${window._escAdmin(panjang)}"></td>
                    <td class="text-center">
                        <input type="hidden" name="${prefixName}[${idx}][location]" class="mutasi-loc-create-admin" data-type="${type}" value="${window._escAdmin(locVal)}">
                        <button type="button" class="btn btn-link text-danger p-0 btnRemove" title="Hapus baris"><i class="bi bi-x-circle-fill fs-6"></i></button>
                    </td>
                </tr>
            `);
            };

            $('#createMutasiSrcLocationAdmin').on('change', function () {
                $('#wrapperAsal .mutasi-loc-create-admin[data-type="asal"]').val($(this).val());
            });
            $('#createMutasiDestLocationAdmin').on('change', function () {
                $('#wrapperTujuan .mutasi-loc-create-admin[data-type="tujuan"]').val($(this).val());
            });

            // Helper shared Excel parse untuk Admin Create & Edit
            async function handleAdminMutasiExcelParse(fileInputId, resultDivId, btn, mode) {
                const fileInput = document.getElementById(fileInputId);
                const resultDiv = document.getElementById(resultDivId);
                if (!fileInput || !fileInput.files.length) { alert('Pilih file Excel dulu.'); return; }

                const fd = new FormData();
                fd.append('file', fileInput.files[0]);
                btn.disabled = true;
                const origHtml = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Parsing...';

                try {
                    const resp = await fetch("{{ route('admin.arsip.mutasi-excel.parse') }}", {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: fd,
                    });
                    const data = await resp.json();
                    if (!resp.ok || data.error) {
                        resultDiv.classList.remove('d-none', 'alert-success');
                        resultDiv.classList.add('alert', 'alert-danger', 'small', 'py-1', 'px-2', 'mb-0');
                        resultDiv.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>' + (data.error || 'Parse gagal.');
                        return;
                    }
                    if (mode === 'create') {
                        data.items.forEach(item => {
                            window.addMutasiRow('wrapperAsal', 'mutasi_asal', item.product_code, item.nama_produk, item.qty, item.lot, item.panjang, '', item.btg);
                        });
                        refreshAllItemCounts();
                    } else {
                        data.items.forEach(item => {
                            window.addMutasiRowEdit('asal', item.product_code, item.nama_produk, item.qty, item.lot, item.panjang, '', item.btg);
                        });
                        window.refreshMutasiEditAdminCount && window.refreshMutasiEditAdminCount();
                    }
                    if (data.meta) {
                        const srcSel = mode === 'create' ? '#createMutasiSrcLocationAdmin' : '#editMutasiSrcLocationAdmin';
                        const dstSel = mode === 'create' ? '#createMutasiDestLocationAdmin' : '#editMutasiDestLocationAdmin';
                        const matchLoc = (selId, code) => {
                            if (!code) return;
                            const re = new RegExp('(\\b' + code.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '\\b|Oven\\s*' + code.replace(/^M/i, '') + '\\b)', 'i');
                            $(selId + ' option').each(function () {
                                if (re.test($(this).val())) { $(selId).val($(this).val()).trigger('change'); return false; }
                            });
                        };
                        matchLoc(srcSel, data.meta.from);
                        matchLoc(dstSel, data.meta.to);
                    }
                    let extraHtml = (data.hidden_rows_count > 0) ? ' · <span class="text-warning fw-semibold">' + data.hidden_rows_count + ' baris hidden di-skip</span>' : '';
                    resultDiv.classList.remove('d-none', 'alert-danger');
                    resultDiv.classList.add('alert', 'alert-success', 'small', 'py-1', 'px-2', 'mb-0');
                    resultDiv.innerHTML = '<i class="bi bi-check-circle me-1"></i><b>' + data.count + ' baris</b> di-import ke DARI' + extraHtml + ' (<code>' + data.filename + '</code>)';
                    fileInput.value = '';
                } catch (err) {
                    resultDiv.classList.remove('d-none', 'alert-success');
                    resultDiv.classList.add('alert', 'alert-danger', 'small', 'py-1', 'px-2', 'mb-0');
                    resultDiv.innerHTML = '<i class="bi bi-x-circle me-1"></i>Error: ' + err.message;
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                }
            }

            document.getElementById('btnParseMutasiExcelCreateAdmin')?.addEventListener('click', function () {
                handleAdminMutasiExcelParse('mutasiExcelFileCreateAdmin', 'mutasiExcelResultCreateAdmin', this, 'create');
            });
            document.getElementById('btnParseMutasiExcelEditAdmin')?.addEventListener('click', function () {
                handleAdminMutasiExcelParse('mutasiExcelFileEditAdmin', 'mutasiExcelResultEditAdmin', this, 'edit');
            });

            // Pre-submit hook CREATE Admin: pack items ke detail_barang_json (bypass max_input_vars)
            document.getElementById('formTambahArsip')?.addEventListener('submit', function () {
                const srcLoc = $('#createMutasiSrcLocationAdmin').val() || '';
                const dstLoc = $('#createMutasiDestLocationAdmin').val() || '';
                if (srcLoc) $('#wrapperAsal .mutasi-loc-create-admin[data-type="asal"]').val(srcLoc);
                if (dstLoc) $('#wrapperTujuan .mutasi-loc-create-admin[data-type="tujuan"]').val(dstLoc);

                const items = {};
                const groups = ['mutasi_asal', 'mutasi_tujuan', 'adjust', 'bundel', 'produk_baru'];
                const selector = groups.map(g => `#modalTambahArsip [name^="${g}["]`).join(', ');
                $(selector).each(function () {
                    const name = $(this).attr('name');
                    const m = name.match(/^([^\[]+)\[([^\]]+)\]\[([^\]]+)\]$/);
                    if (!m) return;
                    const [_, group, idx, field] = m;
                    items[group] = items[group] || {};
                    items[group][idx] = items[group][idx] || {};
                    items[group][idx][field] = $(this).val();
                });
                const jsonEl = document.getElementById('createDetailBarangJsonAdmin');
                if (jsonEl) {
                    jsonEl.value = JSON.stringify(items);
                    $(selector).prop('disabled', true);
                }
            });
            // Bind click events
            $('#btnAddAsal').on('click', () => { window.addMutasiRow('wrapperAsal', 'mutasi_asal'); refreshAllItemCounts(); });
            $('#btnAddTujuan').on('click', () => { window.addMutasiRow('wrapperTujuan', 'mutasi_tujuan'); refreshAllItemCounts(); });

            // -- BUNDEL --
            $('#btnAddBundel').on('click', function () {
                let idx = getIndex();
                $('#wrapperBundel').append(`
                <tr>
                    <td><input type="text" name="bundel[${idx}][no_doc]" class="form-control form-control-sm border-0 bg-light" placeholder="No Dokumen" required></td>
                    <td><input type="number" step="any" name="bundel[${idx}][qty]" class="form-control form-control-sm border-0 bg-light fw-bold text-center" value="1" required></td>
                    <td><input type="text" name="bundel[${idx}][keterangan]" class="form-control form-control-sm border-0 bg-light" placeholder="Keterangan"></td>
                    <td><button type="button" class="btn btn-sm text-secondary btnRemove"><i class="bi bi-x-circle-fill fs-6 text-danger"></i></button></td>
                </tr>
            `);
                refreshAllItemCounts();
            });

            // -- PRODUK BARU --
            // Kategori → tipe map utk filter dropdown sesuai Tipe Produk yg dipilih
            window.pbKatTypeMap = @json(\App\Models\ProductCategory::nameTypeMap());
            // Superadmin only bisa edit kode_odoo + status_produk (default: readonly untuk admin)
            const IS_SUPERADMIN_UI = @json(auth()->user()->role === 'superadmin');
            window.buildProdukBaruRow = function (namePrefix, idx, data = {}) {
                const tipeOpts       = @json(\App\Models\ArsipProdukBaruItem::getTipeOptions());
                const katOpts        = @json(\App\Models\ArsipProdukBaruItem::getKategoriOptions());
                const satOpts        = @json(\App\Models\ArsipProdukBaruItem::getSatuanOptions());
                const statusProdukOpts = @json(\App\Models\ArsipProdukBaruItem::getStatusProdukOptions());

                const buildOpt = (arr, val) => arr.map(o => `<option value="${o}" ${o===val?'selected':''}>${o}</option>`).join('');

                return `
                <tr>
                    <td class="ps-3">
                        <input type="hidden" name="${namePrefix}[${idx}][id]" value="${data.id || ''}">
                        <input type="hidden" name="${namePrefix}[${idx}][barcode]" value="${data.barcode || ''}">
                        <input type="text" name="${namePrefix}[${idx}][product_code]" class="form-control form-control-sm border-0 bg-light" placeholder="Kode" value="${data.product_code || ''}" style="min-width: 80px;">
                    </td>
                    <td><input type="text" name="${namePrefix}[${idx}][nama_produk]" class="form-control form-control-sm border-0 bg-light" placeholder="Nama Produk" value="${data.product_name || ''}" required style="min-width: 160px;"></td>
                    <td>
                        <select name="${namePrefix}[${idx}][tipe_produk]" class="form-select form-select-sm border-0 bg-light" style="min-width: 100px;">
                            <option value="">-- Tipe --</option>
                            ${buildOpt(tipeOpts, data.tipe_produk)}
                        </select>
                    </td>
                    <td>
                        <select name="${namePrefix}[${idx}][kategori]" class="form-select form-select-sm border-0 bg-light" style="min-width: 180px;">
                            <option value="">-- Kategori --</option>
                            ${buildOpt(katOpts, data.kategori)}
                        </select>
                    </td>
                    <td>
                        <select name="${namePrefix}[${idx}][satuan]" class="form-select form-select-sm border-0 bg-light" style="min-width: 90px;">
                            <option value="">-- Satuan --</option>
                            ${buildOpt(satOpts, data.satuan)}
                        </select>
                    </td>
                    ${IS_SUPERADMIN_UI ? `
                    <td>
                        {{-- Kode Odoo — superadmin only (diisi setelah barang di-create di Odoo) --}}
                        <input type="text" name="${namePrefix}[${idx}][kode_odoo]" value="${data.kode_odoo || ''}"
                            class="form-control form-control-sm border-0 bg-light" placeholder="—" style="min-width: 100px;">
                    </td>
                    <td>
                        {{-- Status produk: active/inactive — superadmin toggle setelah approve --}}
                        <select name="${namePrefix}[${idx}][status_produk]" class="form-select form-select-sm border-0 bg-light" style="min-width: 100px;">
                            ${buildOpt(statusProdukOpts, data.status_produk || 'inactive')}
                        </select>
                    </td>
                    ` : `
                    {{-- Admin: hidden inputs supaya form tetap kirim default (backward-compat) --}}
                    <input type="hidden" name="${namePrefix}[${idx}][status_produk]" value="inactive">
                    `}
                    <td class="text-end pe-2"><button type="button" class="btn btn-link text-danger p-0 btnRemove"><i class="bi bi-x-circle-fill"></i></button></td>
                </tr>`;
            };

            $('#btnAddProdukBaru').on('click', function () {
                let idx = getIndex();
                $('#wrapperProdukBaru').append(window.buildProdukBaruRow('produk_baru', idx));
                refreshAllItemCounts();
            });

            // === Filter Kategori sesuai Tipe Produk (validasi ala Excel INKALUM) ===
            window.pbFilterKategoriByTipe = function ($katSel, tipe) {
                const t = (tipe || '').toLowerCase();
                const curVal = $katSel.val();
                let html = '<option value="">-- Kategori --</option>';
                Object.entries(window.pbKatTypeMap || {}).forEach(([name, type]) => {
                    if (!t) { html += `<option value="${name}">${name}</option>`; }
                    else if (type === 'all' || type === t) { html += `<option value="${name}">${name}</option>`; }
                });
                $katSel.html(html);
                if (curVal && $katSel.find(`option[value="${$.escapeSelector(curVal)}"]`).length) {
                    $katSel.val(curVal);
                }
            };

            // Trigger filter saat user ubah Tipe
            $(document).on('change', 'select[name*="[tipe_produk]"]', function () {
                const $row = $(this).closest('tr');
                const $kat = $row.find('select[name*="[kategori]"]');
                const tipe = ($(this).val() || '').toLowerCase();
                const curKat = $kat.val();
                if (curKat && tipe) {
                    const expected = (window.pbKatTypeMap || {})[curKat];
                    if (expected && expected !== 'all' && expected !== tipe) {
                        alert(`Kategori "${curKat}" tidak sesuai untuk tipe ${tipe.toUpperCase()}.\nKategori otomatis dikosongkan.`);
                        $kat.val('');
                    }
                }
                window.pbFilterKategoriByTipe($kat, tipe);
            });

            // Guard kategori dipilih tanpa tipe / mismatch
            $(document).on('change', 'select[name*="[kategori]"]', function () {
                const $row = $(this).closest('tr');
                const $tipeSel = $row.find('select[name*="[tipe_produk]"]');
                const tipe = ($tipeSel.val() || '').toLowerCase();
                const kat = $(this).val();
                if (!kat) return;
                if (!tipe) {
                    alert('Silakan pilih Tipe Produk dulu sebelum memilih Kategori.');
                    $(this).val('');
                    return;
                }
                const expected = (window.pbKatTypeMap || {})[kat];
                if (expected && expected !== 'all' && expected !== tipe) {
                    alert(`Kategori "${kat}" hanya boleh untuk tipe ${expected.toUpperCase()}, bukan ${tipe.toUpperCase()}.`);
                    $(this).val('');
                }
            });

            // -- HAPUS BARIS --
            $(document).on('click', '.btnRemove', function () { $(this).closest('tr').remove(); refreshAllItemCounts(); });

            // Trigger change saat load agar form create bersih
            if ($jenisSelect.length) $jenisSelect.trigger('change');


            // =========================================================================
            // B. LOGIKA SIMPAN PERUBAHAN (EDIT / UPDATE)
            // =========================================================================

            $('#formEditArsip').on('submit', function (e) {
                e.preventDefault(); // STOP submit bawaan browser

                let id = $('#editArsipId').val(); // Ambil ID

                if (!id) {
                    alert("Error: ID Arsip tidak ditemukan! Silakan refresh halaman.");
                    return;
                }

                // Susun URL Update
                let baseUrl = window.location.origin;
                let urlUpdate = baseUrl + '/admin/arsip/' + id;

                // Sync centralized locations + pack detail_barang[*] ke detail_barang_json (bypass max_input_vars)
                const srcLocE = $('#editMutasiSrcLocationAdmin').val() || '';
                const dstLocE = $('#editMutasiDestLocationAdmin').val() || '';
                if (srcLocE) $('#wrapperAsalEdit .mutasi-loc-edit-admin[data-type="asal"]').val(srcLocE);
                if (dstLocE) $('#wrapperTujuanEdit .mutasi-loc-edit-admin[data-type="tujuan"]').val(dstLocE);

                const packedItems = {};
                $('#modalEditArsip [name^="detail_barang["]').each(function () {
                    const name = $(this).attr('name');
                    const m = name.match(/^detail_barang\[([^\]]+)\]\[([^\]]+)\]\[([^\]]+)\]$/);
                    if (!m) return;
                    const [_, group, idx, field] = m;
                    packedItems[group] = packedItems[group] || {};
                    packedItems[group][idx] = packedItems[group][idx] || {};
                    packedItems[group][idx][field] = $(this).val();
                });
                const jsonEditEl = document.getElementById('editDetailBarangJsonAdmin');
                if (jsonEditEl) {
                    jsonEditEl.value = JSON.stringify(packedItems);
                    $('#modalEditArsip [name^="detail_barang["]').prop('disabled', true);
                }

                // Siapkan Data (FormData menangani file upload)
                let formData = new FormData(this);
                formData.append('_method', 'PUT'); // Method Spoofing untuk Laravel

                $.ajax({
                    url: urlUpdate,
                    type: 'POST', // POST with _method=PUT
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        $('button[type="submit"]', '#formEditArsip').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');
                    },
                    success: function (response) {
                        $('#modalEditArsip').modal('hide');
                        alert('Data Berhasil Diupdate!');
                        location.reload();
                    },
                    error: function (xhr) {
                        $('#modalEditArsip [name^="detail_barang["]').prop('disabled', false);
                        console.log(xhr.responseText);
                        let pesan = xhr.responseJSON ? xhr.responseJSON.message : xhr.statusText;
                        alert('Gagal Update: ' + pesan);
                        $('button[type="submit"]', '#formEditArsip').prop('disabled', false).text('Simpan Perubahan');
                    }
                });
            });

        }); // End Document Ready


        // =========================================================================
        // C. FUNGSI GLOBAL UNTUK EDIT MODAL (Diakses dari tombol tabel)
        // =========================================================================

        // Helper Add Row Edit (kolom: Kode|Nama|Lot|Lokasi|Odoo|Fisik|Selisih|Adjus)
        window.addAdjustRowEdit = function (code = '', name = '', qty_in = 0, qty_out = 0, lot = '', odoo = '', fisik = '', keterangan_in = '', keterangan_out = '', location = '') {
            let idx = (window._rowUidSeq = (window._rowUidSeq || 0) + 1);
            $('#wrapperAdjustEdit').append(window.buildAdjustRow('detail_barang[adjust]', idx, {
                product_code: code, nama_produk: name, lot, location,
                odoo, fisik, qty_in, qty_out
            }));
        };

        window.addMutasiRowEdit = function (type, code = '', name = '', qty = 0, lot = '', panjang = '', location = '', btg = 1) {
            let idx = (window._rowUidSeq = (window._rowUidSeq || 0) + 1);
            let key = type === 'asal' ? 'mutasi_asal' : 'mutasi_tujuan';
            const locVal = location || (type === 'asal' ? ($('#editMutasiSrcLocationAdmin').val() || '') : ($('#editMutasiDestLocationAdmin').val() || ''));
            const esc = window._escAdmin || (s => String(s ?? '').replace(/&/g, '&amp;').replace(/"/g, '&quot;'));
            const compactInput = 'form-control form-control-sm border-0 bg-light';
            const compactStyle = 'font-size: 0.72rem; padding: 2px 4px; width: 100%;';

            let html = `
            <tr>
                <td><input type="text" name="detail_barang[${key}][${idx}][product_code]" class="${compactInput}" style="${compactStyle}" placeholder="Kode" value="${esc(code)}" title="${esc(code)}"></td>
                <td><input type="text" name="detail_barang[${key}][${idx}][nama_produk]" class="${compactInput}" style="${compactStyle}" placeholder="Nama Produk" value="${esc(name)}" required title="${esc(name)}"></td>
                <td><input type="number" step="any" name="detail_barang[${key}][${idx}][qty]" class="${compactInput} text-center fw-semibold" style="${compactStyle}" value="${qty}" placeholder="kg"></td>
                <td><input type="number" step="1" min="1" name="detail_barang[${key}][${idx}][btg]" class="${compactInput} text-center" style="${compactStyle}" value="${btg || 1}" placeholder="pcs"></td>
                <td><input type="text" name="detail_barang[${key}][${idx}][lot]" class="${compactInput}" style="${compactStyle} font-family: monospace;" placeholder="Lot" value="${esc(lot)}" title="${esc(lot)}"></td>
                <td><input type="text" name="detail_barang[${key}][${idx}][panjang]" class="${compactInput} text-center" style="${compactStyle}" placeholder="Pjg" value="${esc(panjang)}"></td>
                <td class="text-center">
                    <input type="hidden" name="detail_barang[${key}][${idx}][location]" class="mutasi-loc-edit-admin" data-type="${type}" value="${esc(locVal)}">
                    <button type="button" class="btn btn-link text-danger p-0 btnMutasiDeleteAdmin" title="Hapus baris"><i class="bi bi-x-circle-fill fs-6"></i></button>
                </td>
            </tr>`;
            if (type === 'asal') $('#wrapperAsalEdit').append(html);
            else $('#wrapperTujuanEdit').append(html);
            window.refreshMutasiEditAdminCount && window.refreshMutasiEditAdminCount();
        };

        window.refreshMutasiEditAdminCount = function () {
            const asalRows = $('#wrapperAsalEdit tr').length;
            const tujRows = $('#wrapperTujuanEdit tr').length;
            $('#countAsalEditAdminBadge').text(asalRows + ' items');
            $('#countTujuanEditAdminBadge').text(tujRows + ' items');
            let tonase = 0;
            $('#wrapperAsalEdit tr input[name*="[qty]"]').each(function () {
                tonase += parseFloat($(this).val()) || 0;
            });
            $('#editAdminAsalTotalLot').text(asalRows + ' lot');
            $('#editAdminAsalTotalTonase').text(tonase.toLocaleString('id-ID', { maximumFractionDigits: 3 }));
        };

        $(document).on('input', '#wrapperAsalEdit input[name*="[qty]"]', function () {
            window.refreshMutasiEditAdminCount && window.refreshMutasiEditAdminCount();
        });

        $(document).on('click', '.btnMutasiDeleteAdmin', function () {
            $(this).closest('tr').remove();
            $('#editConfirmItemsReducedAdmin').val('1');
            window.refreshMutasiEditAdminCount && window.refreshMutasiEditAdminCount();
        });

        window.clearAllMutasiEditAdmin = function (type) {
            const wrapper = (type === 'asal') ? '#wrapperAsalEdit' : '#wrapperTujuanEdit';
            const isBillet = $('#editJenisPengajuan').val() === 'Mutasi_Billet';
            const count = $(wrapper + ' tr').length;
            if (count === 0 && !(type === 'asal' && isBillet && $('#wrapperTujuanEdit tr').length > 0)) return;
            if (!confirm('Hapus semua ' + count + ' baris dari ' + (type === 'asal' ? 'DARI' : 'KE') + '?')) return;
            $(wrapper).empty();
            if (type === 'asal' && isBillet) $('#wrapperTujuanEdit').empty();
            $('#editConfirmItemsReducedAdmin').val('1');
            window.refreshMutasiEditAdminCount && window.refreshMutasiEditAdminCount();
        };

        $('#editMutasiSrcLocationAdmin').on('change', function () {
            $('#wrapperAsalEdit .mutasi-loc-edit-admin[data-type="asal"]').val($(this).val());
        });
        $('#editMutasiDestLocationAdmin').on('change', function () {
            $('#wrapperTujuanEdit .mutasi-loc-edit-admin[data-type="tujuan"]').val($(this).val());
        });

        window.addProdukBaruRowEdit = function (item = {}) {
            let idx = (window._rowUidSeq = (window._rowUidSeq || 0) + 1);
            let html = window.buildProdukBaruRow('detail_barang[produk_baru]', idx, {
                product_code: item.product_code || '',
                product_name: item.product_name || '',
                tipe_produk: item.tipe_produk || '',
                kategori: item.kategori || '',
                satuan: item.satuan || '',
                status_approval: item.status_approval || 'Waiting List',
            });
            $('#wrapperProdukBaruEdit').append(html);
        };

        window.addBundelRowEdit = function (no_doc = '', qty = 1, ket = '') {
            let idx = (window._rowUidSeq = (window._rowUidSeq || 0) + 1);
            let html = `
            <tr>
                <td class="ps-3"><input type="text" name="detail_barang[bundel][${idx}][no_doc]" class="form-control form-control-sm border-0 bg-light" placeholder="No Dokumen" value="${no_doc}" required></td>
                <td><input type="number" step="any" name="detail_barang[bundel][${idx}][qty]" class="form-control form-control-sm text-center border-0 bg-light" value="${qty}" style="min-width: 80px;"></td>
                <td><input type="text" name="detail_barang[bundel][${idx}][keterangan]" class="form-control form-control-sm border-0 bg-light" placeholder="Ket..." value="${ket}"></td>
                <td class="text-end pe-2"><button type="button" class="btn btn-link text-info p-0" onclick="this.closest('tr').remove()"><i class="bi bi-x-circle-fill"></i></button></td>
            </tr>`;
            $('#wrapperBundelEdit').append(html);
        };

        // FUNGSI UTAMA EDIT (AJAX CALL)
        window.editArsip = function (id) {
            // 1. Reset Form Edit
            $('#formEditArsip')[0].reset();
            $('.dynamic-section-edit').addClass('d-none');
            $('#wrapperAdjustEdit, #wrapperAsalEdit, #wrapperTujuanEdit, #wrapperBundelEdit, #wrapperProdukBaruEdit').empty();

            // 2. Set ID ke Hidden Input
            $('#editArsipId').val(id);

            // 3. Ambil Data dari Server
            let urlShow = "{{ route('admin.arsip.edit', ':id') }}";
            urlShow = urlShow.replace(':id', id);

            $.ajax({
                url: urlShow,
                type: "GET",
                success: function (response) {
                    let data = response.data;

                    // Reset Tampilan
                    $('#sectionNoTransEdit').addClass('d-none');
                    $('#editWrapperKategori').addClass('d-none');
                    $('#sectionBundelEdit').addClass('d-none');
                    $('#sectionAdjustEdit').addClass('d-none');
                    $('#sectionMutasiEdit').addClass('d-none');
                    $('#sectionProdukBaruEdit').addClass('d-none');

                    $('#editNoTransaksi').prop('required', false);

                    // Update Action URL
                    let urlUpdate = "{{ route('admin.arsip.update', ':id') }}";
                    urlUpdate = urlUpdate.replace(':id', data.id);
                    $('#formEditArsip').attr('action', urlUpdate);

                    // Fill Inputs
                    $('#editNoRegistrasi').val(data.no_registrasi);
                    $('#editJenisPengajuan').val(data.jenis_pengajuan);
                    $('#editDepartment').val(data.department_id);
                    $('#editUnit').val(data.unit_id);
                    $('#editManager').val(data.manager_id);
                    // Nama Pemohon HYBRID:
                    //   - Picker (multi-select NIK) di-load dari data.requesters (arsip_requesters pivot)
                    //   - Textarea `editPemohon` di-load dari data.pemohon (freeform text utk eksternal)
                    // Kalau arsip lama tidak punya requesters pivot, textarea fallback ke join names.
                    $('#editPemohon').val((data.pemohon || '').trim());
                    if (typeof window.refreshPemohonPicker === 'function') {
                        const presets = Array.isArray(data.requesters)
                            ? data.requesters.map(r => ({
                                id: r.user_id || (r.user ? r.user.id : null),
                                employee_id: r.employee_id || (r.user ? r.user.employee_id : ''),
                                name: r.name_snapshot || (r.user ? r.user.name : ''),
                            })).filter(x => x.id)
                            : [];
                        window.refreshPemohonPicker('pemohonPickerEdit', presets);
                    }
                    $('#editKeterangan').val(data.keterangan);

                    // Reset file input + tampilkan status file saat ini
                    $('#editBuktiScan').val('');
                    if (data.bukti_scan) {
                        $('#editBuktiScanCurrent').html(
                            `<i class="bi bi-check-circle-fill text-success me-1"></i>File saat ini: ` +
                            `<a href="/preview-file/${data.bukti_scan}" target="_blank" class="fw-bold text-primary">` +
                            `<i class="bi bi-file-earmark-pdf text-danger"></i> Lihat</a> · ` +
                            `Pilih file baru untuk ganti (PDF, max 2 MB) atau kosongkan untuk tetap pakai file ini.`
                        );
                    } else {
                        $('#editBuktiScanCurrent').html(
                            `<i class="bi bi-info-circle me-1"></i>Belum ada file · Format PDF · Maksimum <strong>2 MB</strong> · Kosongkan kalau tidak diganti`
                        );
                    }

                    // Logic display based on Jenis
                    let jenis = data.jenis_pengajuan;

                    if (jenis === 'Cancel') {
                        $('#sectionNoTransEdit').removeClass('d-none');
                        $('#editWrapperKategori').removeClass('d-none');
                        $('#editNoTransaksi').val(data.no_transaksi).prop('required', true);
                        $('#editKategori').val(data.kategori);
                    }
                    else if (jenis === 'Bundel') {
                        $('#sectionBundelEdit').removeClass('d-none');
                        if (data.bundel_items) {
                            data.bundel_items.forEach(item => {
                                addBundelRowEdit(item.no_doc, item.qty, item.keterangan);
                            });
                        }
                    }
                    else if (jenis === 'Adjust') {
                        $('#sectionAdjustEdit').removeClass('d-none');
                        if (data.adjust_items) {
                            data.adjust_items.forEach(item => {
                                let code = item.product_code || '';
                                let nama = item.product_name || item.no_doc || '';
                                let qty_in = parseFloat(item.qty_in) || 0;
                                let qty_out = parseFloat(item.qty_out) || 0;
                                let lot = item.lot || item.keterangan || '';
                                let odoo = item.odoo;
                                let fisik = item.fisik;
                                // Backfill kalau data lama: odoo/fisik NULL tapi qty_in/qty_out ada.
                                // Rumus asal: selisih = fisik - odoo. Kalau IN → asumsi odoo=0.
                                if ((odoo === null || odoo === '' || odoo === undefined) &&
                                    (fisik === null || fisik === '' || fisik === undefined)) {
                                    if (qty_in > 0) { odoo = 0; fisik = qty_in; }
                                    else if (qty_out > 0) { odoo = qty_out; fisik = 0; }
                                }
                                addAdjustRowEdit(code, nama, qty_in, qty_out, lot, odoo, fisik, item.keterangan_in || '', item.keterangan_out || '', item.location || '');
                            });
                        }
                    }
                    else if (jenis === 'Produk_Baru') {
                        $('#sectionProdukBaruEdit').removeClass('d-none');
                        if (data.produk_baru_items) {
                            data.produk_baru_items.forEach(item => addProdukBaruRowEdit(item));
                        }
                    }
                    else if (jenis && jenis.includes('Mutasi')) {
                        $('#sectionMutasiEdit').removeClass('d-none');
                        $('#editConfirmItemsReducedAdmin').val('0');
                        const isMutasiProduk = (jenis === 'Mutasi_Produk');
                        $('#mutasiProdukModeBannerEditAdmin').toggleClass('d-none', !isMutasiProduk);
                        $('#mutasiTujuanWrapEditAdmin').toggleClass('d-none', !isMutasiProduk);
                        let srcLoc = '';
                        let dstLoc = '';
                        if (data.mutasi_items) {
                            data.mutasi_items.forEach(item => {
                                let type = (item.type === 'asal') ? 'asal' : 'tujuan';
                                let code = item.product_code || '';
                                let nama = item.product_name || item.no_doc || '';
                                let qty = item.qty || 0;
                                let btg = item.btg || 1;
                                let lot = item.lot || item.keterangan || '';
                                let panjang = item.panjang || '';
                                let location = item.location || '';
                                if (type === 'asal' && !srcLoc && location) srcLoc = location;
                                if (type === 'tujuan' && !dstLoc && location) dstLoc = location;
                                addMutasiRowEdit(type, code, nama, qty, lot, panjang, location, btg);
                            });
                        }
                        $('#editMutasiSrcLocationAdmin').val(srcLoc);
                        $('#editMutasiDestLocationAdmin').val(dstLoc);
                        window.refreshMutasiEditAdminCount && window.refreshMutasiEditAdminCount();
                    }

                    // ALUR PERSETUJUAN: timeline + preselect approver + lock bila sudah berjalan
                    window.renderApprovalEdit(data);

                    $('#modalEditArsip').modal('show');
                },
                error: function (xhr) {
                    console.error("Error:", xhr);
                    alert('Gagal mengambil data. Silakan coba lagi.');
                }
            });
        }

        // Render timeline approval + isi approver terpilih di modal edit
        window.renderApprovalEdit = function (data) {
            const tl = $('#editApprovalTimeline');
            const steps = data.approvals || [];
            if (steps.length) {
                let html = '';
                steps.forEach(s => {
                    const map = { approved: ['#dcfce7', '#166534', 'Disetujui'], rejected: ['#fee2e2', '#991b1b', 'Ditolak'] };
                    const c = map[s.status] || ['#f1f5f9', '#475569', 'Menunggu'];
                    const who = (s.approver && s.approver.name) ? s.approver.name : (s.role_label === 'Departemen IT' ? 'Tim IT' : 'belum ditentukan');
                    const at = s.acted_at ? new Date(s.acted_at).toLocaleString('id-ID', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' }) : '';
                    html += `<div class="d-flex align-items-center gap-2 px-2 py-1 rounded-2 mb-1" style="background:${c[0]};">
                        <span class="fw-bold" style="font-size:0.72rem; color:${c[1]};">${s.step_order}. ${s.role_label}</span>
                        <span class="text-muted" style="font-size:0.66rem;">— ${who} ${at ? '· ' + at : ''}</span>
                        <span class="badge ms-auto" style="background:${c[1]}; font-size:0.55rem;">${c[2].toUpperCase()}</span>
                    </div>`;
                });
                tl.html(html);
            } else {
                tl.html('<span class="text-muted small fst-italic">Belum ada alur persetujuan.</span>');
            }

            // Preselect approver — Tom Select multi per role (chip-style).
            //   approval_map = { "SPV": [12, 45], "Kabag": [7], ... }
            //   approver_details = { "12": {id,name,employee_id,jabatan,role}, ... }
            const m = data.approval_map || {};
            const details = data.approver_details || {};
            const lockedRoles = data.locked_roles || {};
            ['SPV', 'Kabag', 'Manager', 'Accounting'].forEach(role => {
                const field = $('#formEditArsip .approver-field[data-role="' + role + '"]');
                if (!field.length) return;
                const selEl = field.find('.approver-tom-select').first().get(0);
                if (!selEl) return;
                const uids = Array.isArray(m[role]) ? m[role].map(String) : (m[role] ? [String(m[role])] : []);

                if (selEl.tomselect) {
                    selEl.tomselect.clear(true);
                    if (uids.length) {
                        // Preload option kalau belum ada di TomSelect.
                        // Source priority: (1) native <option> (dari $approverUsers),
                        //                  (2) approver_details (fallback untuk approver di luar scope).
                        uids.forEach(uid => {
                            if (!selEl.tomselect.options[uid]) {
                                const nativeOpt = selEl.querySelector('option[value="' + uid + '"]');
                                if (nativeOpt) {
                                    selEl.tomselect.addOption({
                                        value: uid,
                                        text: nativeOpt.textContent.trim(),
                                    });
                                } else if (details[uid]) {
                                    const d = details[uid];
                                    const txt = (d.employee_id || '-') + ' — ' + d.name
                                              + (d.jabatan ? ' (' + d.jabatan + ')' : '')
                                              + ' · luar scope';
                                    selEl.tomselect.addOption({
                                        value: uid,
                                        text: txt,
                                    });
                                }
                            }
                        });
                        selEl.tomselect.setValue(uids, true);
                    }
                } else {
                    $(selEl).val(uids);
                }

                // Update counter badge
                field.find('.approver-count').text((uids.length || 1) + ' PIC');

                // Lock role kalau ada TTD → disable Tom Select + tambah badge
                if (lockedRoles[role]) {
                    field.attr('data-locked', '1');
                    if (selEl.tomselect) selEl.tomselect.disable();
                    else selEl.disabled = true;
                    if (!field.find('.badge:contains("Locked")').length) {
                        const info = lockedRoles[role];
                        field.find('label').first().append(
                            ' <span class="badge bg-success ms-1" style="font-size:0.55rem;" title="' +
                            info.signer_name + ' · ' + info.signed_at +
                            '"><i class="bi bi-lock-fill"></i> TTD · Locked</span>'
                        );
                    }
                } else {
                    field.removeAttr('data-locked');
                    if (selEl.tomselect) selEl.tomselect.enable();
                    else selEl.disabled = false;
                }
            });

            // Trigger toggle field sesuai jenis (partial mengatur tampil/sembunyi)
            $('#editJenisPengajuan').trigger('change');

            // Info note kalau approval sudah berjalan (informational, per-role lock sudah ditangani di atas)
            const started = !!data.approval_started;
            const note = $('#editApprovalNote');
            if (started) {
                note.removeClass('d-none').html('<i class="bi bi-info-circle-fill me-1"></i>Persetujuan sudah berjalan. Role yang <b>sudah TTD</b> otomatis dikunci; role lain masih bisa diubah.');
            } else {
                note.addClass('d-none');
            }
        };

        // =========================================================================
        // AUTO REFRESH (AJAX POLLING)
        // =========================================================================
        let currentLastUpdate = null;
        let currentCount = null;

        function checkArsipUpdates() {
            // JANGAN auto-refresh jika user sedang membuka modal (form tambah/edit)
            if ($('.modal.show').length > 0) return;

            $.ajax({
                url: "{{ route('arsip.check-updates') }}",
                type: "GET",
                cache: false,
                success: function (res) {
                    if (currentLastUpdate === null) {
                        currentLastUpdate = res.last_update;
                        currentCount = res.count;
                        return;
                    }

                    // Memuat ulang langsung jika data berubah
                    if (res.last_update !== currentLastUpdate || res.count !== currentCount) {
                        console.log("Perubahan terdeteksi! Refresh...");
                        window.location.reload();
                    }
                },
                error: function (err) { console.log("Gagal mengecek update_api: ", err); }
            });
        }

        // Pasang interval polling: panggil checkArsipUpdates() tiap 15 detik (15000ms)
        setInterval(checkArsipUpdates, 2000);
        checkArsipUpdates(); // Cek langsung saat load
    </script>
@endpush