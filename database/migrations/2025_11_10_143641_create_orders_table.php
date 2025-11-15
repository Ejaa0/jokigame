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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('game_id')->constrained('games')->onDelete('cascade');
        $table->foreignId('joki_id')->nullable()->constrained('users')->onDelete('set null');
        $table->string('username_game');
        $table->string('password_game');
        $table->string('rank_awal');
        $table->string('rank_tujuan');
        $table->decimal('harga_total', 12, 2);
        $table->enum('status', ['pending', 'in_progress', 'done', 'canceled'])->default('pending');
        $table->string('bukti_pembayaran')->nullable();
        $table->timestamp('tanggal_order')->useCurrent();
        $table->timestamp('selesai_pada')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
