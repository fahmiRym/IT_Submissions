<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Print Draft - {{ $arsip->no_registrasi }}</title>
    @if(isset($app_logo) && $app_logo)
        <link rel="icon" type="image/png" href="{{ asset('storage/settings/' . $app_logo) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    @endif
    <style>
        @php
            $__paperRaw = \App\Models\Setting::get('doc_print_paper_size', 'A4');
            $__paperCss = $__paperRaw === 'F4' ? '215mm 330mm' : ($__paperRaw === 'Letter' ? 'letter portrait' : 'A4 portrait');
        @endphp
        @page { size: {{ $__paperCss }}; margin: 0; }

        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            @if(empty($forPdf))
            height: 297mm;
            max-height: 297mm;
            overflow: hidden;
            @endif
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #000;
            line-height: 1.35;
        }

        /* ─── PAGE CONTAINER ──────────────────────────────────────────── */
        .print-container {
            position: relative;
            padding: 13mm 12mm 5mm 12mm;
            @if(empty($forPdf))
            /* Chrome print: fixed height + absolute sig-block */
            height: 285mm;
            max-height: 285mm;
            overflow: hidden;
            page-break-after: avoid;
            page-break-inside: avoid;
            @endif
        }
        .print-content {
            @if(empty($forPdf))
            height: 221mm;
            max-height: 221mm;
            overflow: hidden;
            @endif
        }

        /* ─── DOCUMENT HEADER ─────────────────────────────────────────── */
        .doc-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .doc-header td {
            vertical-align: middle;
            padding: 0;
        }
        .doc-header-center {
            text-align: center;
            padding: 0 4mm;
        }
        .header-title {
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 4px;
            letter-spacing: 0.4px;
        }
        .header-doc {
            font-weight: 700;
            font-size: 11px;
            margin-bottom: 2px;
        }
        .header-doc .no-doc-line {
            display: inline-block;
            border-bottom: 1.5px solid #000;
            min-width: 220px;
            padding-bottom: 1px;
        }
        .header-doc-note {
            font-size: 9px;
            font-style: italic;
            font-weight: 700;
            color: #555;
        }

        .qr-wrapper {
            width: 80px;
            text-align: center;
        }
        .qr-wrapper img {
            width: 58px;
            height: 58px;
            display: inline-block;
            object-fit: contain;
        }
        .qr-label {
            font-size: 7px;
            font-weight: 700;
            color: #555;
            margin-top: 2px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .qr-label.verify { color: #1d4ed8; }
        .qr-label.reg    { font-family: monospace; color: #111; letter-spacing: 0; text-transform: none; }

        /* ─── INFO TABLE ──────────────────────────────────────────────── */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .info-table td {
            padding: 3px 2px;
            vertical-align: top;
            font-weight: 700;
            text-align: left;
        }
        .info-table td.label { width: 200px; }
        .info-table td.colon { width: 10px; }
        .info-table td.value { border-bottom: 1.5px solid #000; }
        .info-table tr.desc-row td { padding-top: 10px; }

        /* ─── RULED LINES ─────────────────────────────────────────────── */
        .ruled-line {
            border-bottom: 1px solid #000;
            height: 22px;
            line-height: 22px;
            font-size: 11px;
            padding: 0 2px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: clip;
        }
        .ruled-content {
            border-bottom: 1px solid #000;
            min-height: 22px;
            line-height: 22px;
            padding: 0 2px;
            font-weight: 700;
            white-space: pre-wrap;
        }
        .ruled-content .trx-label { font-weight: 800; }
        .ruled-content .trx-line {
            border-bottom: 1px solid #000;
            line-height: 22px;
            padding: 0 2px;
        }

        /* ─── MAIN ITEM TABLE ─────────────────────────────────────────── */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #000;
            margin-bottom: 5px;
            table-layout: fixed;
        }
        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            font-size: 10px;
            word-break: break-word;
            overflow-wrap: break-word;
            white-space: normal;
        }
        .main-table th {
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1.2;
            background: #f7f7f7;
        }
        .main-table td.cell-left { text-align: left; }

        /* ─── SECTION HEADINGS ────────────────────────────────────────── */
        .section-title {
            font-weight: 800;
            margin: 5px 0 2px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .section-note {
            font-size: 9px;
            font-style: italic;
            font-weight: 700;
            color: #555;
            margin-bottom: 2px;
        }
        .section-catatan {
            font-weight: 800;
            margin-top: 5px;
            height: 18.5px;
        }

        /* ─── SIGNATURE BLOCK ─ */
        .footer-section-wrap {
            background: #fff;
            padding-top: 2mm;
            page-break-inside: avoid;
            @if(empty($forPdf))
            /* Chrome: absolute anchored bottom */
            position: absolute;
            left: 12mm;
            right: 12mm;
            bottom: 8mm;
            z-index: 100;
            @else
            /* Dompdf: static flow at end of content */
            margin-top: 6mm;
            @endif
        }
        @if(empty($forPdf))
        /* Override _print_footer khusus browser print */
        .itsub-print-footer { bottom: 13mm !important; }
        @endif
        .footer-place-date {
            margin: 0 0 5px;
            font-weight: 800;
            text-transform: uppercase;
            background: #fff;
            padding-top: 1mm;
        }

        .signature-table {
            width: 100%;
            border: 1.5px solid #000;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .signature-table th,
        .signature-table td {
            border: 1px solid #000;
            text-align: center;
        }
        .signature-table th {
            font-size: 10px;
            font-weight: 800;
            padding: 5px 3px;
            background: #f7f7f7;
        }
        .signature-table td {
            height: 90px;
            vertical-align: bottom;
            padding: 3px;
        }

        .sig-stamp { min-height: 52px; line-height: 1; text-align: center; }
        .sig-stamp img {
            width: 48px;
            height: 48px;
            display: inline-block;
            object-fit: contain;
        }
        .sig-stamp .sig-name {
            font-size: 7.5px;
            font-weight: 800;
            margin-top: 1px;
            color: #0f172a;
        }
        .sig-stamp .sig-ts {
            font-size: 6.5px;
            color: #475569;
            font-style: italic;
        }
        .sig-stamp .sig-pending {
            color: #cbd5e1;
            font-size: 7px;
            font-style: italic;
            padding-top: 18px;
        }
        .sig-stamp .sig-delegate {
            font-size: 6.5px;
            color: #92400e;
            font-weight: 700;
            font-style: italic;
            background: #fef3c7;
            border-radius: 2px;
            padding: 1px 3px;
            margin-top: 1px;
            display: inline-block;
        }
        .sig-role {
            font-weight: 800;
            font-size: 10px;
            margin-top: 1px;
        }
        .sig-hint {
            font-size: 8px;
            font-style: italic;
            color: #444;
        }

        /* ─── DOC FOOTER NOTES ────────────────────────────────────────── */
        .doc-footer-note {
            text-align: right;
            font-size: 7.5px;
            font-weight: 700;
            color: #444;
            margin-top: 4px;
        }
        .ttd-validation {
            margin-top: 3px;
            padding: 4px 8px;
            border: 1px dashed #1d4ed8;
            border-radius: 4px;
            font-size: 7.5px;
            font-weight: 700;
            color: #1e293b;
            display: table;
            width: 100%;
        }
        .ttd-validation .ttd-text { display: table-cell; vertical-align: middle; }
        .ttd-validation .ttd-token {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            font-family: monospace;
            color: #1d4ed8;
            white-space: nowrap;
            width: 110px;
        }
        .ttd-validation .ttd-check { color: #1d4ed8; font-style: normal; margin-right: 3px; }

        /* ─── WATERMARK (VOID/REJECT/DRAFT/FINAL) ─────────────────── */
        @php
            $__wmOpacity = (float) \App\Models\Setting::get('wm_opacity', '0.16');
            $__wmAngle   = (int) \App\Models\Setting::get('wm_angle', '-24');
            $__wmSize    = \App\Models\Setting::get('wm_size', 'md');
            $__wmStyle   = \App\Models\Setting::get('wm_style', 'stamp');
            $__wmFontPx  = $__wmSize === 'sm' ? '56px' : ($__wmSize === 'lg' ? '96px' : '74px');
        @endphp
        .watermark {
            position: fixed;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate({{ $__wmAngle }}deg);
            font-size: {{ $__wmFontPx }};
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: 8px;
            opacity: {{ $__wmOpacity }};
            pointer-events: none;
            z-index: 0;
            white-space: nowrap;
            user-select: none;
            font-family: 'DejaVu Sans', sans-serif;
            text-transform: uppercase;
            @if($__wmStyle === 'stamp')
            border: 4px solid currentColor;
            padding: 10px 30px;
            border-radius: 10px;
            @endif
        }
        .watermark-void   { color: #dc2626; }
        .watermark-reject { color: #7c3aed; }
        .watermark-draft  { color: #d97706; }
        .watermark-final  { color: #15803d; }

        /* ─── PRINT MEDIA ─────────────────────────────────────────── */
        @media print {
            body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print { display: none !important; }
        }
    </style>
</head>

@php
    $__autoPrint = (string) \App\Models\Setting::get('doc_print_auto_dialog', '1') === '1';
    $__jenisCfgAll = json_decode((string) \App\Models\Setting::get('doc_config_per_jenis', '{}'), true) ?: [];
    $__jenisCfg = $__jenisCfgAll[$arsip->jenis_pengajuan ?? ''] ?? [];
@endphp
<body {!! $__autoPrint ? 'onload="window.print()"' : '' !!}>
    {{-- ─── WATERMARK (VOID / REJECT / DRAFT / FINAL) ───────────────── --}}
    @php
        $status = strtolower($arsip->status ?? 'pending');
        $wmForceNeg = (string) \App\Models\Setting::get('wm_force_negative', '1') === '1';
        $wmJenisOn  = array_key_exists('watermark', $__jenisCfg) ? (bool) $__jenisCfg['watermark'] : true;
        $wmClass = '';
        $wmText  = '';
        if ($status === 'void' && ($wmForceNeg || $wmJenisOn)) {
            $wmClass = 'watermark-void';
            $wmText  = \App\Models\Setting::get('wm_void', 'VOID');
        } elseif ($status === 'reject' && ($wmForceNeg || $wmJenisOn)) {
            $wmClass = 'watermark-reject';
            $wmText  = \App\Models\Setting::get('wm_reject', 'REJECT');
        } elseif ($wmJenisOn && (string) \App\Models\Setting::get('wm_enabled', '1') === '1') {
            if ($status === 'done' && (string) \App\Models\Setting::get('wm_final_enabled', '0') === '1') {
                $wmClass = 'watermark-final';
                $wmText  = \App\Models\Setting::get('wm_final', 'FINAL');
            }
            // DRAFT watermark di-disable per permintaan user (draft & show-document tanpa watermark).
            // VOID/REJECT tetap aktif untuk tanda status negatif.
        }
    @endphp
    @if(!empty($wmText))
        <div class="watermark {{ $wmClass }}">{{ $wmText }}</div>
    @endif

    <div class="print-container">

        {{-- ─── PRINT BUTTON (screen only) ──────────────────────────── --}}
        @if(empty($forPdf))
            <div class="no-print" style="text-align: right; margin-bottom: 8px;">
                <button onclick="window.print()"
                    style="padding: 7px 18px; background: #1a1a1a; color: #fff; border: none; cursor: pointer; border-radius: 5px; font-weight: 700; font-size: 12px;">
                    Cetak
                </button>
            </div>
        @endif

        @php
            $isAdjust = $arsip->jenis_pengajuan === 'Adjust';
            $isProdukBaru = $arsip->jenis_pengajuan === 'Produk_Baru';
            $defaultTitle = $isAdjust
                ? 'BERITA ACARA PENGAJUAN ADJUSTMENT'
                : ($isProdukBaru ? 'BERITA ACARA PENGAJUAN PRODUK BARU' : 'BERITA ACARA PENGAJUAN SYSTEM');
            $title = !empty($__jenisCfg['custom_title']) ? strtoupper($__jenisCfg['custom_title']) : $defaultTitle;

            $adjustItemsCount     = isset($arsip->adjustItems)     ? count($arsip->adjustItems)     : 0;
            $produkBaruItemsCount = isset($arsip->produkBaruItems) ? count($arsip->produkBaruItems) : 0;
            $totalItems = max(
                $adjustItemsCount, $produkBaruItemsCount,
                isset($arsip->mutasiItems) ? count($arsip->mutasiItems) : 0,
                isset($arsip->bundelItems) ? count($arsip->bundelItems) : 0
            );
            $compactLevel = 0;
            if ($totalItems > 6 && $totalItems <= 10)       $compactLevel = 1;
            elseif ($totalItems > 10 && $totalItems <= 16)  $compactLevel = 2;
            elseif ($totalItems > 16)                       $compactLevel = 3;

            // Mega-list mode: item > 20 → disable fixed height & allow natural page-break.
            // TTD block stays together on last page via page-break-inside: avoid.
            $isMegaList = $totalItems > 20;

            // Natural flow (no flex/min-height) untuk hindari Chrome multi-page quirk.
            // Hitung ruled lines berdasarkan space tersisa di LAST page setelah items + head-group + signature.
            // Mutasi row ~8mm (lebih tinggi dari adjust 4.5mm) karena colspan lot/location info.
            $megaMinHeightMm = 0;
            $megaTindakanLines = 0;
            if ($isMegaList) {
                $isMutasi = str_contains($arsip->jenis_pengajuan ?? '', 'Mutasi');
                $rowHeightMm = $isMutasi ? 8 : 4.5;
                $usablePageMm    = 284;
                $estContentMm    = 240 + ($totalItems * ($rowHeightMm + 1));
                $estPages        = max(1, (int) ceil($estContentMm / $usablePageMm));
                $megaMinHeightMm = $estPages * $usablePageMm;

                // Items yang fit di p1 (p1 usable - header - info - catatan)
                $pageContentMm   = 289;
                $itemsFitP1      = (int) floor(($pageContentMm - 50 - 30 - 50) / $rowHeightMm);
                $itemsRemaining  = max(0, $totalItems - $itemsFitP1);
                // Space tersisa di last page = usable - items_remaining - head-group - signature - fixed_footer_buffer - aesthetic_gap
                $spaceLastPage   = $pageContentMm - ($itemsRemaining * $rowHeightMm) - 25 - 85 - 20 - 5;
                $megaTindakanLines = max(10, (int) floor($spaceLastPage / 4.23));
            }
        @endphp

        @if($isMegaList)
            @php
                \Carbon\Carbon::setLocale('id');
                $megaFooterLeft = 'Dicetak pada ' . \Carbon\Carbon::now()->translatedFormat('j F Y, H:i')
                    . ' oleh ' . (auth()->user()->name ?? 'System');
            @endphp
            <style>
                /* ─── MEGA-LIST MODE: @page margin boxes split ke 3 segments dengan warna beda:
                   left = "Dicetak pada..." (dark), center = "~ IT Submissions ~" (RED brand color),
                   right = "Page N - M" (dark bold). */
                @page {
                    size: A4 portrait;
                    margin: 8mm 12mm 18mm 12mm;
                    @bottom-left {
                        content: "{{ $megaFooterLeft }}";
                        font-size: 9px;
                        color: #1e293b;
                        font-weight: 700;
                        font-style: italic;
                        font-family: 'DejaVu Sans', sans-serif;
                        padding: 0 4mm;
                    }
                    @bottom-center {
                        content: "~ IT Submissions ~";
                        font-size: 9.5px;
                        color: #f80000;
                        font-weight: 800;
                        font-style: italic;
                        font-family: 'DejaVu Sans', sans-serif;
                        letter-spacing: 0.3px;
                    }
                    @bottom-right {
                        content: "Page " counter(page) " - " counter(pages);
                        font-size: 9px;
                        color: #1e293b;
                        font-weight: 700;
                        font-style: italic;
                        font-family: 'DejaVu Sans', sans-serif;
                        padding: 0 4mm;
                    }
                }
                html, body { height: auto !important; max-height: none !important; overflow: visible !important; }
                .print-container {
                    padding: 0 12mm 0 12mm !important;
                    height: auto !important;
                    max-height: none !important;
                    overflow: visible !important;
                    page-break-after: auto !important;
                    page-break-inside: auto !important;
                }
                .print-content {
                    height: auto !important;
                    max-height: none !important;
                    overflow: visible !important;
                }
                /* Allow main item table to break between rows */
                .main-table { page-break-inside: auto !important; }
                .main-table thead { display: table-header-group; }
                .main-table tr    { page-break-inside: avoid; page-break-after: auto; }
                /* Footer section: natural flow setelah ruled lines, tetap di satu halaman */
                .footer-section-wrap {
                    position: static !important;
                    left: auto !important;
                    right: auto !important;
                    bottom: auto !important;
                    margin-top: 4mm !important;
                    page-break-inside: avoid !important;
                    page-break-before: auto !important;
                }
                .footer-place-date { page-break-after: avoid; }
                .signature-table  { page-break-inside: avoid; }
                /* Hanya TINDAKAN heading + table yang jangan split (bukan seluruh section) */
                .tindakan-head-group { page-break-inside: avoid !important; }
                .section-catatan     { page-break-after: avoid; }
                /* _print_footer partial di-hide di mega-list saat browser print; digantikan @page @bottom-center/@bottom-right.
                   Di DomPDF ($forPdf = true), CSS @bottom-* tidak disupport sehingga footer tetap dirender di margin bawah. */
                @if(empty($forPdf))
                    .itsub-print-footer { display: none !important; }
                @else
                    .itsub-print-footer { display: block !important; position: fixed; left: 12mm; right: 12mm; bottom: -11mm; }
                @endif
            </style>
        @endif

        {{-- ─── AUTO-COMPACT STYLES (kicks in only when items are many) ── --}}
        @if($compactLevel === 1)
            <style>
                body { font-size: 10.5px; }
                .main-table th, .main-table td { padding: 3px; font-size: 9.5px; }
                .info-table { margin-bottom: 3px; }
                .signature-table td { height: 85px; padding: 3px; }
                .header-title { font-size: 14px; }
            </style>
        @elseif($compactLevel === 2)
            <style>
                body { font-size: 9.5px; }
                .main-table th, .main-table td { padding: 2.5px; font-size: 8.5px; }
                .main-table td { height: 14px; }
                .info-table { margin-bottom: 2px; }
                .info-table td { padding: 2px; font-size: 10px; }
                .signature-table td { height: 78px; padding: 2px; }
                .header-title { font-size: 13px; }
                .ruled-line, .ruled-content { line-height: 18px; height: 18px; font-size: 9.5px; }
                .ruled-content { min-height: 18px; }
            </style>
        @elseif($compactLevel === 3)
            <style>
                body { font-size: 8.5px; }
                .main-table th, .main-table td { padding: 1.5px; font-size: 7.5px; }
                .main-table td { height: 12px; }
                .signature-table td { height: 88px !important; padding: 3px !important; }
                .info-table { margin-bottom: 2px; }
                .info-table td { padding: 1.5px; font-size: 9px; }
                .signature-table td { height: 72px; padding: 2px; }
                .header-title { font-size: 12px; }
                .ruled-line, .ruled-content { line-height: 16px; height: 16px; font-size: 8.5px; }
                .ruled-content { min-height: 16px; }
            </style>
        @endif

        {{-- ─── CONTENT WRAPPER (fixed height + overflow hidden = ruled-line excess clip clean) ── --}}
        <div class="print-content">

        {{-- ─── DOCUMENT HEADER (QR | Title | QR) ─────────────────── --}}
        @php
            $qrDocVerify = \App\Services\QrSignatureService::renderDocumentQrDataUri($arsip, 160);
            $qrDocReg    = \App\Services\QrSignatureService::renderTextQrDataUri($arsip->no_registrasi ?: 'NO-REG', 120);
        @endphp
        <table class="doc-header">
            <tr>
                {{-- QR VERIFIKASI — dikontrol via Setting doc_show_qr_verify / per-jenis --}}
                @php
                    $__showQrVerify = !empty($__jenisCfg['show_qr_verify'])
                        || (string) \App\Models\Setting::get('doc_show_qr_verify', '0') === '1';
                @endphp
                <td class="qr-wrapper">
                    @if($__showQrVerify && $qrDocVerify)
                        <img src="{{ $qrDocVerify }}" alt="QR Verify">
                        @if($arsip->verify_token)<div class="qr-label verify">SCAN VERIFIKASI</div>@endif
                    @endif
                </td>

                <td class="doc-header-center">
                    <div class="header-title">{{ $title }}</div>
                    <div class="header-doc">
                        No. Dokumen :
                        <span class="no-doc-line">{{ $arsip->no_doc ?? '' }}</span>
                    </div>
                    <div class="header-doc-note">(DIISI OLEH DEPARTEMEN IT)*</div>
                </td>

                <td class="qr-wrapper">
                    @if($qrDocReg)
                        <img src="{{ $qrDocReg }}" alt="QR No Registrasi">
                    @endif
                    <div class="qr-label reg">{{ $arsip->no_registrasi }}</div>
                </td>
            </tr>
        </table>

        {{-- ─── INFO TABLE ──────────────────────────────────────────── --}}
        <table class="info-table">
            <tr>
                <td class="label">PERIHAL</td>
                <td class="colon">:</td>
                <td class="value">{{ strtoupper(str_replace('_', ' ', $arsip->jenis_pengajuan)) }}</td>
            </tr>
            <tr>
                <td class="label">PEMOHON</td>
                <td class="colon">:</td>
                <td class="value">{{ strtoupper($arsip->pemohon ?? $arsip->admin->name ?? '') }}</td>
            </tr>
            <tr>
                <td class="label">DEPARTEMEN / UNIT KERJA</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ strtoupper($arsip->department->name ?? '') }} / {{ strtoupper($arsip->unit->name ?? '') }}
                </td>
            </tr>
            <tr class="desc-row">
                <td class="label">DESKRIPSI PERMASALAHAN</td>
                <td class="colon">:</td>
                <td></td>
            </tr>
        </table>

        {{-- ─── CONTENT AREA ────────────────────────────────────────── --}}
        <div style="position: relative;">
            @if($isAdjust)
                @php
                    // Sort IN first (qty_in > 0), lalu OUT. Simpan di collection supaya tetap objek.
                    $adjustItemsRaw = $arsip->adjustItems ?? collect();
                    $adjustItems = $adjustItemsRaw instanceof \Illuminate\Support\Collection
                        ? $adjustItemsRaw->sortBy(fn($r) => ($r->qty_in ?? 0) > 0 ? 0 : 1)->values()->all()
                        : collect($adjustItemsRaw)->sortBy(fn($r) => ($r->qty_in ?? 0) > 0 ? 0 : 1)->values()->all();
                    $adjustItemsCount = count($adjustItems);
                @endphp
                @if($adjustItemsCount > 0)
                    @php
                        $inCount  = collect($adjustItems)->filter(fn($r) => ($r->qty_in ?? 0) > 0)->count();
                        $outCount = $adjustItemsCount - $inCount;
                    @endphp
                    <div style="font-weight: 700; font-size: 10px; margin: 2px 0 4px; text-align: right;">
                        Total Item <span style="color: #15803d;">In: {{ $inCount }}</span>
                        · <span style="color: #b91c1c;">Out: {{ $outCount }}</span>
                    </div>
                @endif
                <table class="main-table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">NO</th>
                            <th style="width: 11%;">KODE<br>BARANG</th>
                            <th style="width: 20%;">NAMA BARANG</th>
                            <th style="width: 11%;">LOT</th>
                            <th style="width: 15%;">LOKASI</th>
                            <th style="width: 9%; white-space: nowrap;">ODOO</th>
                            <th style="width: 9%; white-space: nowrap;">FISIK</th>
                            <th style="width: 11%; white-space: nowrap;">SELISIH</th>
                            <th style="width: 9%; white-space: nowrap;">ADJ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < max(4, $adjustItemsCount); $i++)
                            @php $row = $adjustItems[$i] ?? null; @endphp
                            <tr>
                                <td style="height: 18px;">{{ $row ? ($i + 1) : '' }}</td>
                                <td>{{ $row->product_code ?? '' }}</td>
                                <td class="cell-left">{{ $row->product_name ?? '' }}</td>
                                <td>{{ $row->lot ?? '' }}</td>
                                <td>{{ $row->location ?? '' }}</td>
                                <td>{{ $row ? fmtOdoo($row->odoo) : '' }}</td>
                                <td>{{ $row ? fmtOdoo($row->fisik) : '' }}</td>
                                <td>{{ $row ? fmtOdoo(($row->qty_in ?? 0) - ($row->qty_out ?? 0)) : '' }}</td>
                                <td style="font-weight: 700; color: {{ $row ? ((($row->qty_in ?? 0) > 0) ? '#15803d' : '#b91c1c') : '#000' }};">{{ $row ? ((($row->qty_in ?? 0) > 0) ? 'IN' : 'OUT') : '' }}</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
                <div class="section-catatan">CATATAN:</div>
            @endif

            @if($isProdukBaru)
                <table class="main-table">
                    <thead>
                        <tr>
                            <th style="width: 14%;">KODE</th>
                            <th style="width: 30%;">NAMA PRODUK</th>
                            <th style="width: 12%;">TIPE</th>
                            <th style="width: 22%;">KATEGORI</th>
                            <th style="width: 10%;">SATUAN</th>
                            <th style="width: 12%;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $produkBaruItems = $arsip->produkBaruItems ?? []; @endphp
                        @for($i = 0; $i < max(4, count($produkBaruItems)); $i++)
                            @php $row = $produkBaruItems[$i] ?? null; @endphp
                            <tr>
                                <td style="height: 18px;">{{ $row->product_code ?? '' }}</td>
                                <td class="cell-left">{{ $row->product_name ?? '' }}</td>
                                <td>{{ $row->tipe_produk ?? '' }}</td>
                                <td class="cell-left">{{ $row->kategori ?? '' }}</td>
                                <td>{{ $row->satuan ?? '' }}</td>
                                <td>{{ $row->status_approval ?? '' }}</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
                <div class="section-catatan">CATATAN:</div>
            @endif

            @php
                // Filler split:
                // - keteranganLines = gap kecil (2-3 baris) antara content dan TINDAKAN.
                // - tindakanLines = agresif (fill sisa area), otomatis terpotong .print-content.
                //
                // Dompdf (show-document) render lebih tall dari Chrome print → gunakan filler
                // lebih sedikit supaya tidak overflow ke page 2. Chrome print bisa lebih longgar.
                $isPdf = !empty($forPdf ?? false);
                if ($isAdjust) {
                    $keteranganLines = 2;
                    if ($isMegaList) {
                        // Mega-list: 38 ruled lines → isi gap p2 sampai mentok signature (no empty space)
                        $tindakanLines = $megaTindakanLines;
                    } elseif ($isPdf) {
                        // Dompdf VERY conservative supaya pasti 1 halaman
                        $tindakanLines = 6;
                        if ($adjustItemsCount >= 5)  { $tindakanLines = 4; }
                        if ($adjustItemsCount >= 10) { $tindakanLines = 2; }
                        if ($adjustItemsCount >= 15) { $tindakanLines = 1; }
                    } else {
                        // Browser print — longgar
                        $tindakanLines = 20;
                        if ($adjustItemsCount >= 5)  { $tindakanLines = 15; }
                        if ($adjustItemsCount >= 10) { $tindakanLines = 10; }
                        if ($adjustItemsCount >= 15) { $tindakanLines = 5; }
                    }
                } else {
                    // Non-Adjust: gap 3 baris post no_transaksi, tindakan fill sisa.
                    $keteranganLines = 3;
                    $BUDGET_RULED   = $isPdf ? 22 : 45;   // dompdf: VERY tighter
                    $usedRuledLines = 0;

                    if (!empty(trim((string) $arsip->no_transaksi))) {
                        $nrm = preg_replace('/\|+/', "\n\n", trim((string) $arsip->no_transaksi));
                        $nrm = str_replace("\r\n", "\n", $nrm);
                        $grps = array_values(array_filter(array_map('trim', preg_split('/\n{2,}/', $nrm))));
                        // Label "No. Transaksi :" + tiap baris di tiap group + 1 spacer-line antar group
                        $usedRuledLines += 1; // label row
                        foreach ($grps as $i => $g) {
                            $usedRuledLines += count(array_filter(array_map('trim', explode("\n", $g))));
                            if ($i < count($grps) - 1) $usedRuledLines += 1; // separator
                        }
                    }
                    if (str_contains($arsip->jenis_pengajuan, 'Mutasi')) {
                        $usedRuledLines += $arsip->mutasiItems?->count() ?? 0;
                    } elseif ($arsip->jenis_pengajuan === 'Bundel') {
                        $usedRuledLines += $arsip->bundelItems?->count() ?? 0;
                    }
                    if (!empty(trim((string) $arsip->keterangan))) {
                        $ketLines = preg_split('/\r\n|\r|\n/', (string) $arsip->keterangan);
                        foreach ($ketLines as $kl) {
                            $usedRuledLines += max(1, (int) ceil(mb_strlen($kl) / 90));
                        }
                    }

                    // tindakanLines fill sisa budget, cap max 14 (dompdf) / 30 (browser)
                    $capMax = $isPdf ? 14 : 30;
                    $tindakanLines = min($capMax, max(4, $BUDGET_RULED - $usedRuledLines - $keteranganLines));
                    if ($isMegaList) { $tindakanLines = $megaTindakanLines; }
                }
            @endphp

            <div style="margin-top: 2px; text-align: justify;">
                @if(!empty(trim((string) $arsip->keterangan)))
                    @php
                        // Split by newline dulu, terus wordwrap tiap baris ke <=95 char
                        // supaya tidak overflow ke ruled-line di bawahnya (fixed height).
                        $ketRaw = preg_split('/\r\n|\r|\n/', trim((string) $arsip->keterangan));
                        $ketLines = [];
                        foreach ($ketRaw as $line) {
                            $wrapped = wordwrap(trim($line), 95, "\n", true);
                            foreach (explode("\n", $wrapped) as $sub) {
                                $ketLines[] = $sub;
                            }
                        }
                    @endphp
                    @foreach($ketLines as $kline)
                        @php $kt = trim($kline); @endphp
                        <div class="ruled-line" style="font-weight: 700;">{!! $kt === '' ? '&nbsp;' : e($kt) !!}</div>
                    @endforeach
                @endif

                @if(!empty(trim((string) $arsip->no_transaksi)))
                    @php
                        $normalized = preg_replace('/\|+/', "\n\n", trim((string) $arsip->no_transaksi));
                        $normalized = str_replace("\r\n", "\n", $normalized);
                        $trxGroups  = array_values(array_filter(array_map('trim', preg_split('/\n{2,}/', $normalized))));
                    @endphp
                    <div class="ruled-line" style="font-weight: 800; color: #000;">No. Transaksi :</div>
                    @foreach($trxGroups as $gIdx => $group)
                        @php
                            $rawLines = array_values(array_filter(array_map('trim', explode("\n", $group))));
                            // Wordwrap juga di no_transaksi kalau ada baris panjang
                            $lines = [];
                            foreach ($rawLines as $rl) {
                                $wrapped = wordwrap($rl, 95, "\n", true);
                                foreach (explode("\n", $wrapped) as $sub) {
                                    $lines[] = $sub;
                                }
                            }
                        @endphp
                        @foreach($lines as $line)
                            <div class="ruled-line" style="color: #000;">{{ $line }}</div>
                        @endforeach
                        @if($gIdx < count($trxGroups) - 1)
                            {{-- separator antar group (jaga baseline ruled tetap konsisten) --}}
                            <div class="ruled-line" style="color: #000;">&nbsp;</div>
                        @endif
                    @endforeach
                @endif

                @if(!$isAdjust && !$isProdukBaru)
                    @if($arsip->jenis_pengajuan === 'Mutasi_Produk')
                        @php
                            // Mutasi Produk: Produk ASAL (OUT) dan Produk TUJUAN (IN) bisa BEDA PRODUK,
                            // sehingga ditampilkan dalam 2 tabel terpisah yang jelas & lengkap per produk.
                            $mutasiFrom = $arsip->mutasiItems->filter(fn($m) => strtolower($m->type) === 'asal')->values();
                            $mutasiDest = $arsip->mutasiItems->filter(fn($m) => strtolower($m->type) === 'tujuan')->values();
                            $fromRows   = max(2, $mutasiFrom->count());
                            $destRows   = max(2, $mutasiDest->count());
                        @endphp

                        {{-- TABEL 1: DARI / PRODUK ASAL (OUT) --}}
                        <div style="font-size: 9.5px; font-weight: 800; color: #b91c1c; margin: 6px 0 3px; text-transform: uppercase; letter-spacing: 0.4px;">
                            A. DARI / PRODUK ASAL (OUT)
                        </div>
                        <table style="width: 100%; border-collapse: collapse; margin: 0 0 8px; table-layout: fixed; border: 1.5px solid #000;">
                            <thead>
                                <tr>
                                    <th style="width: 4%; background: #fee2e2; border: 1px solid #000; padding: 4px 2px; font-size: 8.5px; font-weight: 800; color: #991b1b; text-align: center;">NO</th>
                                    <th style="width: 19%; background: #fee2e2; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #991b1b; text-align: center;">KODE PRODUK</th>
                                    <th style="width: 25%; background: #fee2e2; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #991b1b; text-align: center;">NAMA PRODUK ASAL</th>
                                    <th style="width: 13%; background: #fee2e2; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #991b1b; text-align: center;">LOT</th>
                                    <th style="width: 16%; background: #fee2e2; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #991b1b; text-align: center;">LOKASI ASAL</th>
                                    <th style="width: 6%; background: #fee2e2; border: 1px solid #000; padding: 4px 2px; font-size: 8.5px; font-weight: 800; color: #991b1b; text-align: center;">PJG</th>
                                    <th style="width: 6%; background: #fee2e2; border: 1px solid #000; padding: 4px 2px; font-size: 8.5px; font-weight: 800; color: #991b1b; text-align: center;">BTG</th>
                                    <th style="width: 11%; background: #fee2e2; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #991b1b; text-align: center;">QTY / KG</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i = 0; $i < $fromRows; $i++)
                                    @php $f = $mutasiFrom[$i] ?? null; @endphp
                                    <tr style="height: 26px;">
                                        <td style="border: 1px solid #000; padding: 3px 2px; text-align: center; font-weight: 700; font-size: 8.5px;">{{ $i + 1 }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8px; font-weight: 700; word-wrap: break-word; overflow-wrap: break-word; word-break: break-all;">{{ $f?->product_code ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8.5px; word-wrap: break-word; overflow-wrap: break-word;">{{ $f?->product_name ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8px; font-family: monospace; word-wrap: break-word; overflow-wrap: break-word; word-break: break-all;">{{ $f?->lot ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8px; color: #991b1b; word-wrap: break-word; overflow-wrap: break-word;">{{ $f?->location ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 2px; text-align: center; font-size: 8.5px;">{{ $f?->panjang ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 2px; text-align: center; font-size: 8.5px; font-weight: 700;">{{ $f?->btg ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; text-align: right; font-weight: 700; font-size: 8.5px;">{{ $f ? fmtOdoo($f->qty) : '' }}</td>
                                    </tr>
                                @endfor
                                @if($mutasiFrom->count() > 0)
                                    <tr style="background: #fef2f2;">
                                        <td colspan="6" style="border: 1px solid #000; padding: 4px 6px; text-align: right; font-size: 9px; font-weight: 800;">
                                            Total Produk Asal ({{ $mutasiFrom->count() }} item) · Btg:
                                        </td>
                                        <td style="border: 1px solid #000; padding: 4px 2px; text-align: center; font-size: 9px; font-weight: 800; color: #991b1b;">
                                            {{ (int) $mutasiFrom->sum('btg') }}
                                        </td>
                                        <td style="border: 1px solid #000; padding: 4px 4px; text-align: right; font-size: 9px; font-weight: 800; color: #b91c1c;">
                                            {{ fmtOdoo($mutasiFrom->sum('qty')) }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        {{-- TABEL 2: KE / PRODUK TUJUAN (IN) --}}
                        <div style="font-size: 9.5px; font-weight: 800; color: #15803d; margin: 6px 0 3px; text-transform: uppercase; letter-spacing: 0.4px;">
                            B. KE / PRODUK TUJUAN (IN)
                        </div>
                        <table style="width: 100%; border-collapse: collapse; margin: 0 0 6px; table-layout: fixed; border: 1.5px solid #000;">
                            <thead>
                                <tr>
                                    <th style="width: 4%; background: #dcfce7; border: 1px solid #000; padding: 4px 2px; font-size: 8.5px; font-weight: 800; color: #166534; text-align: center;">NO</th>
                                    <th style="width: 19%; background: #dcfce7; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #166534; text-align: center;">KODE PRODUK</th>
                                    <th style="width: 25%; background: #dcfce7; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #166534; text-align: center;">NAMA PRODUK TUJUAN</th>
                                    <th style="width: 13%; background: #dcfce7; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #166534; text-align: center;">LOT</th>
                                    <th style="width: 16%; background: #dcfce7; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #166534; text-align: center;">LOKASI TUJUAN</th>
                                    <th style="width: 6%; background: #dcfce7; border: 1px solid #000; padding: 4px 2px; font-size: 8.5px; font-weight: 800; color: #166534; text-align: center;">PJG</th>
                                    <th style="width: 6%; background: #dcfce7; border: 1px solid #000; padding: 4px 2px; font-size: 8.5px; font-weight: 800; color: #166534; text-align: center;">BTG</th>
                                    <th style="width: 11%; background: #dcfce7; border: 1px solid #000; padding: 4px 3px; font-size: 8.5px; font-weight: 800; color: #166534; text-align: center;">QTY / KG</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i = 0; $i < $destRows; $i++)
                                    @php $d = $mutasiDest[$i] ?? null; @endphp
                                    <tr style="height: 26px;">
                                        <td style="border: 1px solid #000; padding: 3px 2px; text-align: center; font-weight: 700; font-size: 8.5px;">{{ $i + 1 }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8px; font-weight: 700; word-wrap: break-word; overflow-wrap: break-word; word-break: break-all;">{{ $d?->product_code ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8.5px; word-wrap: break-word; overflow-wrap: break-word;">{{ $d?->product_name ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8px; font-family: monospace; word-wrap: break-word; overflow-wrap: break-word; word-break: break-all;">{{ $d?->lot ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8px; color: #15803d; word-wrap: break-word; overflow-wrap: break-word;">{{ $d?->location ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 2px; text-align: center; font-size: 8.5px;">{{ $d?->panjang ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 2px; text-align: center; font-size: 8.5px; font-weight: 700;">{{ $d?->btg ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; text-align: right; font-weight: 700; font-size: 8.5px;">{{ $d ? fmtOdoo($d->qty) : '' }}</td>
                                    </tr>
                                @endfor
                                @if($mutasiDest->count() > 0)
                                    <tr style="background: #f0fdf4;">
                                        <td colspan="6" style="border: 1px solid #000; padding: 4px 6px; text-align: right; font-size: 9px; font-weight: 800;">
                                            Total Produk Tujuan ({{ $mutasiDest->count() }} item) · Btg:
                                        </td>
                                        <td style="border: 1px solid #000; padding: 4px 2px; text-align: center; font-size: 9px; font-weight: 800; color: #166534;">
                                            {{ (int) $mutasiDest->sum('btg') }}
                                        </td>
                                        <td style="border: 1px solid #000; padding: 4px 4px; text-align: right; font-size: 9px; font-weight: 800; color: #15803d;">
                                            {{ fmtOdoo($mutasiDest->sum('qty')) }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    @elseif(str_contains($arsip->jenis_pengajuan, 'Mutasi'))
                        @php
                            // Mutasi Billet: Single combined table (produk sama, pindah lokasi FROM → DESTINATION).
                            $mutasiFrom = $arsip->mutasiItems->filter(fn($m) => strtolower($m->type) === 'asal')->values();
                            $mutasiDest = $arsip->mutasiItems->filter(fn($m) => strtolower($m->type) === 'tujuan')->values();
                            $mutasiRows = max(3, $mutasiFrom->count(), $mutasiDest->count());
                            $tonaseTotal = $mutasiFrom->sum('qty') ?: $mutasiDest->sum('qty');
                        @endphp
                        <table style="width: 100%; border-collapse: collapse; margin: 6px 0; table-layout: fixed; border: 1.5px solid #000;">
                            <thead>
                                <tr>
                                    <th style="width: 3%; background: #f7f7f7; border: 1px solid #000; padding: 4px 2px; font-size: 9px; font-weight: 800; text-align: center;">NO</th>
                                    <th style="width: 16%; background: #f7f7f7; border: 1px solid #000; padding: 4px 3px; font-size: 9px; font-weight: 800; text-align: center;">KODE</th>
                                    <th style="width: 16%; background: #f7f7f7; border: 1px solid #000; padding: 4px 3px; font-size: 9px; font-weight: 800; text-align: center;">NAMA PRODUK</th>
                                    <th style="width: 12%; background: #f7f7f7; border: 1px solid #000; padding: 4px 3px; font-size: 9px; font-weight: 800; text-align: center;">LOT</th>
                                    <th style="width: 16%; background: #dcfce7; border: 1px solid #000; padding: 4px 3px; font-size: 9px; font-weight: 800; color: #15803d; text-align: center;">FROM<br>(Location)</th>
                                    <th style="width: 16%; background: #dbeafe; border: 1px solid #000; padding: 4px 3px; font-size: 9px; font-weight: 800; color: #1d4ed8; text-align: center;">DESTINATION<br>(Location)</th>
                                    <th style="width: 6%; background: #f7f7f7; border: 1px solid #000; padding: 4px 2px; font-size: 9px; font-weight: 800; text-align: center;">PJG</th>
                                    <th style="width: 6%; background: #f7f7f7; border: 1px solid #000; padding: 4px 2px; font-size: 9px; font-weight: 800; text-align: center;">BTG</th>
                                    <th style="width: 9%; background: #f7f7f7; border: 1px solid #000; padding: 4px 2px; font-size: 9px; font-weight: 800; text-align: center;">TONASE<br><small>(kg)</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i = 0; $i < $mutasiRows; $i++)
                                    @php
                                        $f = $mutasiFrom[$i] ?? null;
                                        $d = $mutasiDest[$i] ?? null;
                                        $primary = $f ?? $d;
                                    @endphp
                                    <tr style="height: 28px;">
                                        <td style="border: 1px solid #000; padding: 3px; text-align: center; font-weight: 700; font-size: 9px;">{{ $i + 1 }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 4px; font-size: 8px; font-weight: 700; word-wrap: break-word; overflow-wrap: break-word; word-break: break-all;">{{ $primary?->product_code ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 5px; font-size: 9px; word-wrap: break-word;">{{ $primary?->product_name ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 5px; font-size: 9px; font-family: monospace; word-break: break-all;">{{ $primary?->lot ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 5px; font-size: 8.5px; color: #15803d; word-wrap: break-word;">{{ $f?->location ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px 5px; font-size: 8.5px; color: #1d4ed8; word-wrap: break-word;">{{ $d?->location ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px; text-align: center; font-size: 9px;">{{ $primary?->panjang ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px; text-align: center; font-size: 9px; font-weight: 700;">{{ $primary?->btg ?? '' }}</td>
                                        <td style="border: 1px solid #000; padding: 3px; text-align: right; font-weight: 700; font-size: 9px;">{{ $primary ? fmtOdoo($primary->qty) : '' }}</td>
                                    </tr>
                                @endfor
                                @if($mutasiFrom->count() > 0 || $mutasiDest->count() > 0)
                                    <tr style="background: #f7f7f7;">
                                        <td colspan="7" style="border: 1px solid #000; padding: 4px 6px; text-align: right; font-size: 10px; font-weight: 800;">
                                            Total {{ $mutasiFrom->count() ?: $mutasiDest->count() }} Lot · <span style="color: #15803d;">Btg:</span>
                                        </td>
                                        <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 10px; font-weight: 800; color: #15803d;">
                                            {{ (int) ($mutasiFrom->sum('btg') ?: $mutasiDest->sum('btg')) }}
                                        </td>
                                        <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 10px; font-weight: 800; color: #b91c1c;">
                                            {{ fmtOdoo($tonaseTotal) }} kg
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    @elseif($arsip->jenis_pengajuan === 'Bundel')
                        @foreach($arsip->bundelItems as $b)
                            <div class="ruled-line">DOKUMEN: {{ $b->no_doc }} (Qty: {{ $b->qty }})</div>
                        @endforeach
                    @endif
                @endif

                @for($i = 0; $i < $keteranganLines; $i++)
                    <div class="ruled-line">&nbsp;</div>
                @endfor
            </div>
        </div>

        {{-- ─── TINDAKAN ────────────────────────────────────────────── --}}
        <div class="tindakan-section" style="margin-top: 6px;">
            <div class="tindakan-head-group">
                <div class="section-title">TINDAKAN</div>
                <div class="section-note">(DIISI OLEH DEPARTEMEN IT)*</div>

                @if($isAdjust)
                    @php
                        $tindakanRows = $arsip->relationLoaded('tindakanItems')
                            ? $arsip->tindakanItems
                            : $arsip->tindakanItems()->get();

                        if ($tindakanRows->isEmpty() && (
                            !empty($arsip->tindakan_in) || !empty($arsip->ket_tindakan_in) ||
                            !empty($arsip->tindakan_out) || !empty($arsip->ket_tindakan_out)
                        )) {
                            $tindakanRows = collect([(object)[
                                'tindakan_in'      => $arsip->tindakan_in,
                                'ket_tindakan_in'  => $arsip->ket_tindakan_in,
                                'tindakan_out'     => $arsip->tindakan_out,
                                'ket_tindakan_out' => $arsip->ket_tindakan_out,
                            ]]);
                        }
                        $tindakanRowCount = max(2, $tindakanRows->count());
                    @endphp
                    <table class="main-table" style="margin-top: 5px;">
                        <thead>
                            <tr>
                                <th style="width: 20%;">IN</th>
                                <th style="width: 30%;">KETERANGAN</th>
                                <th style="width: 20%;">OUT</th>
                                <th style="width: 30%;">KETERANGAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i = 0; $i < $tindakanRowCount; $i++)
                                @php $row = $tindakanRows[$i] ?? null; @endphp
                                <tr>
                                    <td style="height: 22px; font-weight: 700;">{{ $row->tindakan_in ?? '' }}</td>
                                    <td class="cell-left">{{ $row->ket_tindakan_in ?? '' }}</td>
                                    <td style="font-weight: 700;">{{ $row->tindakan_out ?? '' }}</td>
                                    <td class="cell-left">{{ $row->ket_tindakan_out ?? '' }}</td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                @endif
            </div>{{-- /.tindakan-head-group --}}

            <div style="margin-top: 4px; margin-bottom: 8px;">
                @if(!empty(trim((string) $arsip->tindakan)))
                    @php $tindLines = preg_split('/\r\n|\r|\n/', trim((string) $arsip->tindakan)); @endphp
                    @foreach($tindLines as $idx => $tl)
                        @php $t = trim($tl); @endphp
                        <div class="ruled-line" style="font-weight: 700;">{!! $idx === 0 ? 'TINDAKAN: ' : '' !!}{!! $t === '' ? '&nbsp;' : e($t) !!}</div>
                    @endforeach
                @endif
                @if(!empty(trim((string) $arsip->catatan_it)))
                    @php $catLines = preg_split('/\r\n|\r|\n/', trim((string) $arsip->catatan_it)); @endphp
                    @foreach($catLines as $idx => $cl)
                        @php $c = trim($cl); @endphp
                        <div class="ruled-line" style="font-weight: 700;">{!! $idx === 0 ? 'CATATAN IT: ' : '' !!}{!! $c === '' ? '&nbsp;' : e($c) !!}</div>
                    @endforeach
                @endif
                @for($i = 0; $i < $tindakanLines; $i++)
                    <div class="ruled-line">&nbsp;</div>
                @endfor
            </div>
        </div>

        </div>{{-- /.print-content --}}

        {{-- ─── FOOTER: Place/Date + Signature (anchored bottom via absolute) ──── --}}
        <div class="footer-section-wrap">
            @php
                // Prioritas kota: branch dept (per-cabang) > setting global > 'Pasuruan'
                $arsip->loadMissing('department.branch');
                $kotaBa = $arsip->department?->branch?->kota
                       ?? \App\Models\Setting::get('kota_ba', 'Pasuruan');
                \Carbon\Carbon::setLocale('id');
                $tglSign = \Carbon\Carbon::parse($arsip->tgl_pengajuan ?: $arsip->created_at)->translatedFormat('d F Y');
            @endphp
            <div class="footer-place-date">{{ $kotaBa }}, {{ $tglSign }}</div>

            @php
                // Role lain (SPV/Kabag/Manager/Accounting/IT) masih TTD manual pakai pena → block kosong.
                $renderSig = function ($sig) use ($arsip) {
                    return '<div class="sig-stamp">&nbsp;</div>';
                };
                // PEMOHON ONLY: TTD digital aktif — render QR barcode + nama + timestamp.
                // Role lain disetop dulu sampai digital TTD fully rolled out.
                $renderSigPemohon = function ($sig) use ($arsip) {
                    if (!$sig) {
                        return '<div class="sig-stamp"><div class="sig-pending">[ Menunggu TTD ]</div></div>';
                    }
                    $qr = \App\Services\QrSignatureService::renderSignatureQrDataUri($arsip, $sig, 150);
                    $html = '<div class="sig-stamp">';
                    if ($qr) {
                        $html .= '<img src="' . $qr . '" alt="TTD">';
                    }
                    $html .= '<div class="sig-name">' . e($sig->signer_name) . '</div>';
                    $html .= '<div class="sig-ts">' . optional($sig->signed_at)->format('d/m/Y H:i') . ' WIB</div>';
                    if ($sig->delegated_from_id) {
                        $orig = $sig->delegatedFrom;
                        $origName = $orig ? $orig->name : 'user asal';
                        $html .= '<div class="sig-delegate">↩ Mewakili: ' . e($origName) . '</div>';
                    }
                    $html .= '</div>';
                    return $html;
                };
                $arsip->loadMissing('signatures.delegatedFrom');
                $sigPemohon    = $arsip->signatureFor('Pemohon');
                $sigAccounting = $arsip->signatureFor('Accounting');
                $sigIT         = $arsip->signatureFor('Departemen IT');
                $sigSPV        = $arsip->signatureFor('SPV');
                $sigKabag      = $arsip->signatureFor('Kabag');
                $sigManager    = $arsip->signatureFor('Manager');
            @endphp

            <table class="signature-table">
                <tr>
                    <th style="width: 20%;">Diajukan Oleh,</th>
                    @if($isAdjust)
                        <th colspan="2" style="width: 40%;">Diketahui Oleh,</th>
                        <th style="width: 20%;">Disetujui Oleh,</th>
                    @else
                        <th colspan="3" style="width: 60%;">Diketahui Oleh,</th>
                    @endif
                    <th style="width: 20%;">Dikerjakan Oleh,</th>
                </tr>
                <tr>
                    <td>
                        {!! $renderSigPemohon($sigPemohon) !!}
                        <div class="sig-role">Pemohon</div>
                        <div class="sig-hint">(Tanda Tangan dan Nama Jelas)</div>
                    </td>
                    @if($isAdjust)
                        <td>
                            {!! $renderSig($sigSPV ?: $sigKabag) !!}
                            <div class="sig-role">SPV / Kabag</div>
                            <div class="sig-hint">(Tanda Tangan dan Nama Jelas)</div>
                        </td>
                        <td>
                            {!! $renderSig($sigManager) !!}
                            <div class="sig-role">Manager</div>
                            <div class="sig-hint">(Tanda Tangan dan Nama Jelas)</div>
                        </td>
                        <td>
                            {!! $renderSig($sigAccounting) !!}
                            <div class="sig-role">Accounting</div>
                            <div class="sig-hint">(Tanda Tangan dan Nama Jelas)</div>
                        </td>
                    @else
                        <td>
                            {!! $renderSig($sigSPV) !!}
                            <div class="sig-role">SPV</div>
                            <div class="sig-hint">(Tanda Tangan dan Nama Jelas)</div>
                        </td>
                        <td>
                            {!! $renderSig($sigKabag) !!}
                            <div class="sig-role">Kabag</div>
                            <div class="sig-hint">(Tanda Tangan dan Nama Jelas)</div>
                        </td>
                        <td>
                            {!! $renderSig($sigManager) !!}
                            <div class="sig-role">Manager</div>
                            <div class="sig-hint">(Tanda Tangan dan Nama Jelas)</div>
                        </td>
                    @endif
                    <td>
                        {!! $renderSig($sigIT) !!}
                        <div class="sig-role">Departemen IT</div>
                        <div class="sig-hint">(Tanda Tangan dan Nama Jelas)</div>
                    </td>
                </tr>
            </table>

            <div class="doc-footer-note">
                @php
                    $arsip->loadMissing('department.branch');
                    $branchCode = strtoupper($arsip->department?->branch?->code ?? 'INK');
                    $defaultJenisKode = $isAdjust ? 'ADJ'
                                : ($isProdukBaru ? 'PRB'
                                : (str_contains($arsip->jenis_pengajuan ?? '', 'Mutasi') ? 'MUT'
                                : ($arsip->jenis_pengajuan === 'Bundel' ? 'BDL' : 'SUB')));
                    $jenisKode = !empty($__jenisCfg['footer_code']) ? strtoupper($__jenisCfg['footer_code']) : $defaultJenisKode;
                @endphp
                {{ \Carbon\Carbon::now()->format('m') }}/{{ $branchCode }}/{{ $jenisKode }}/{{ \Carbon\Carbon::now()->format('Y') }}
            </div>

            {{-- Digital signature footer — dikontrol via Setting doc_show_ttd_footer --}}
            @php $__showTtdFooter = (string) \App\Models\Setting::get('doc_show_ttd_footer', '0') === '1'; @endphp
            @if($__showTtdFooter && $arsip->signatures->count() > 0)
                @php $signedNames = $arsip->signatures->pluck('role_label')->all(); @endphp
                <div class="ttd-validation">
                    <span class="ttd-text">
                        <span class="ttd-check">✓</span>
                        Dokumen ditandatangani secara digital ({{ implode(', ', $signedNames) }}). Scan QR di pojok kiri atas untuk verifikasi.
                    </span>
                    @if($arsip->verify_token)
                        <span class="ttd-token">#{{ \Illuminate\Support\Str::limit($arsip->verify_token, 10, '') }}</span>
                    @endif
                </div>
            @endif
        </div>{{-- /.footer-section-wrap --}}
    </div>{{-- /.print-container --}}

    @include('partials._print_footer')
</body>

</html>
