<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('paket_id')->nullable()->after('game_id');

            // Jika ingin relasi ke paket_jokis
            // $table->foreign('paket_id')->references('id')->on('paket_jokis')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('paket_id');
        });
    }
};
