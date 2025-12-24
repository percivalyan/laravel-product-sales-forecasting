<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->string('kategori_produk');
            $table->decimal('harga', 15, 2);
            $table->integer('stok')->default(0);
            $table->timestamps();
        });

        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('produk_id')
                ->constrained('produk')
                ->cascadeOnDelete();

            $table->string('wilayah', 100);

            $table->enum('kategori', [
                'product_result',
                'sales_result'
            ]);

            $table->date('tanggal_penjualan');
            $table->integer('jumlah_terjual');

            $table->timestamps();
        });

        Schema::create('dataset', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penjualan_id')
                ->constrained('penjualan')
                ->cascadeOnDelete();

            $table->enum('kategori', [
                'product_result',
                'sales_result'
            ]);

            $table->decimal('harga', 15, 2);
            $table->integer('jumlah_terjual');

            $table->string('wilayah', 100);
            $table->char('periode', 7);

            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->date('waktu');

            $table->timestamps();
        });

        Schema::create('prediksi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('produk_id')
                ->constrained('produk')
                ->cascadeOnDelete();

            $table->char('periode', 7);
            $table->double('hasil_prediksi');
            $table->double('akurasi_model')->nullable();
            $table->string('model')->default('RandomForest');
            $table->json('detail_tree')->nullable();
            $table->float('actual')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediksi');
        Schema::dropIfExists('dataset');
        Schema::dropIfExists('penjualan');
        Schema::dropIfExists('produk');
    }
};
