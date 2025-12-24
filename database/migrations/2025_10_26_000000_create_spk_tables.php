<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        // --- Tabel kode_kriteria ---
        Schema::create('kode_kriteria', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kriteria');
            $table->timestamps();
        });

        // --- Tabel kriteria ---
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kode_kriteria_id')->constrained('kode_kriteria')->onDelete('cascade');
            $table->string('nama_kriteria');
            $table->enum('atribut', ['benefit', 'cost']);
            $table->float('bobot');
            $table->float('normalisasi')->nullable();
            $table->timestamps();
        });

        // --- Tabel alternatif ---
        Schema::create('alternatif', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alternatif');
            $table->timestamps();
        });

        // --- Tabel nilai_alternatif ---
        Schema::create('nilai_alternatif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained('alternatif')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriteria')->onDelete('cascade');
            $table->float('nilai')->nullable();
            $table->timestamps();
        });

        // --- Tabel perhitungan ---
        Schema::create('perhitungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained('alternatif')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriteria')->onDelete('cascade');
            $table->float('nilai_akhir')->nullable();
            $table->float('nilai_utilitas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('perhitungan');
        Schema::dropIfExists('nilai_alternatif');
        Schema::dropIfExists('alternatif');
        Schema::dropIfExists('kriteria');
        Schema::dropIfExists('kode_kriteria');
    }
};
