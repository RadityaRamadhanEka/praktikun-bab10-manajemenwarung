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
    Schema::create('menu_warungs', function (Blueprint $table) {
        $table->id(); // Primary Key (Auto Increment)
        $table->string('nama_makanan'); // Tipe VARCHAR
        $table->string('kategori'); // Tipe VARCHAR
        $table->integer('stok'); // Tipe INT
        $table->integer('harga'); // Tipe INT
        $table->timestamps(); // Otomatis membuat kolom created_at dan updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_warungs');
    }
};
