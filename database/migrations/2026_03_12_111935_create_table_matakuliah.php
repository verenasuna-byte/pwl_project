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
        Schema::create('table_matakuliah', function (Blueprint $table) {
            $table->id();
            $table->string('jurusan_id');
            $table->string('Kode_MK')->unique();
            $table->string('Nama_MK');
            $table->string('SKS')->unique();
            $table->string('dosen_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_matakuliah');
    }
};
