<?php
// Smoke check: verify 'btg' column exists in arsip_mutasi_items + sample values.
// Run via: docker exec <container> php /var/www/smoke_check_btg.php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$cols = DB::select("SHOW COLUMNS FROM arsip_mutasi_items LIKE 'btg'");
echo "COLUMN_CHECK: " . json_encode($cols) . PHP_EOL;

$total = DB::table('arsip_mutasi_items')->count();
echo "TOTAL_ITEMS: $total" . PHP_EOL;

$sample = DB::table('arsip_mutasi_items')->orderBy('id', 'desc')->limit(3)->get(['id', 'type', 'qty', 'btg']);
echo "SAMPLE_LATEST_3: " . json_encode($sample) . PHP_EOL;

$sumBtg = DB::table('arsip_mutasi_items')->sum('btg');
echo "SUM_BTG_ALL: $sumBtg" . PHP_EOL;
