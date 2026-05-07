<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diseases', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama penyakit (misal: Karat Daun)
            $table->string('plant_type'); // Jenis tanaman (misal: Jagung, Padi)
            $table->text('description'); // Gejala
            $table->text('solution'); // Cara penanganan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diseases');
    }
};