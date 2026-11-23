<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ArsipMutasiItem;

$items = ArsipMutasiItem::where('product_code', 'like', 'J2SD%')
    ->orderBy('id', 'desc')
    ->limit(5)
    ->get(['id', 'arsip_id', 'type', 'product_code', 'qty', 'btg', 'panjang', 'lot']);

echo "Count: " . $items->count() . PHP_EOL;
foreach ($items as $i) {
    echo sprintf(
        "id=%d arsip=%d type=%s code=%s qty=%s btg=%s panjang=%s lot=%s\n",
        $i->id, $i->arsip_id, $i->type, $i->product_code,
        var_export($i->qty, true),
        var_export($i->btg, true),
        var_export($i->panjang, true),
        $i->lot
    );
}
