<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desa', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique(); // A1, A2, ...
            $table->string('kecamatan', 100);
            $table->string('nama', 100);
            // Nilai indeks (%) enam dimensi Indeks Desa 2025
            $table->decimal('c1', 5, 2); // Layanan Dasar
            $table->decimal('c2', 5, 2); // Sosial
            $table->decimal('c3', 5, 2); // Ekonomi
            $table->decimal('c4', 5, 2); // Lingkungan
            $table->decimal('c5', 5, 2); // Aksesibilitas
            $table->decimal('c6', 5, 2); // Tata Kelola Pemerintahan Desa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desa');
    }
};
