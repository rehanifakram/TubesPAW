<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('motor_id')->constrained('motors')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('tanggal_booking')->nullable();
            $table->dateTime('tanggal_masuk')->nullable();
            $table->text('keluhan');
            $table->unsignedInteger('biaya_bubutan')->default(0);
            $table->unsignedBigInteger('total_biaya')->default(0);
            $table->enum('status', ['booking', 'dibongkar', 'pengerjaan', 'selesai', 'test_ride', 'dibayar'])->default('booking');
            $table->text('catatan_progres')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
