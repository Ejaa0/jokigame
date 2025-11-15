<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Update data lama supaya tidak NULL dan panjang ≤ 20
        DB::table('orders')->whereNull('no_telp')->update(['no_telp' => '-']);
        DB::table('orders')
            ->whereRaw('CHAR_LENGTH(no_telp) > 20')
            ->update(['no_telp' => DB::raw('LEFT(no_telp, 20)')]);

        // Step 2: Ubah kolom menjadi NOT NULL dengan default '-'
        Schema::table('orders', function (Blueprint $table) {
            $table->string('no_telp', 20)->default('-')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        // Kembalikan ke nullable tanpa default
        Schema::table('orders', function (Blueprint $table) {
            $table->string('no_telp', 20)->nullable()->default(null)->change();
        });
    }
};
