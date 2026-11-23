<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('arsip_mutasi_items', function (Blueprint $table) {
            if (!Schema::hasColumn('arsip_mutasi_items', 'btg')) {
                $table->integer('btg')->default(1)->after('qty')
                    ->comment('Jumlah batang/pcs per lot (default 1). Qty = tonase kg.');
            }
        });
    }

    public function down(): void
    {
        Schema::table('arsip_mutasi_items', function (Blueprint $table) {
            if (Schema::hasColumn('arsip_mutasi_items', 'btg')) {
                $table->dropColumn('btg');
            }
        });
    }
};
