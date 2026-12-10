<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parameter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id')->constrained('kriteria')->cascadeOnDelete();
            $table->unsignedTinyInteger('skor'); // 1 sampai 5
            $table->decimal('batas_min', 5, 2)->nullable();
            $table->decimal('batas_maks', 5, 2)->nullable();
            $table->string('keterangan', 100); // mis. "> 20,9" atau "19,7 – 20,9"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parameter');
    }
};
