<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spareparts', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sparepart', 20)->unique();
            $table->string('nama_sparepart');
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('harga_beli');
            $table->unsignedInteger('harga_jual');
            $table->string('satuan', 20)->default('pcs');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spareparts');
    }
};
