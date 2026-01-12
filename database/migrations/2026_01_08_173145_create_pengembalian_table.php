<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('pengembalian', function (Blueprint $table) {
        $table->id();
        $table->string('nis');
        $table->string('nama');
        $table->string('nama_buku');
        $table->date('tanggal_peminjaman');
        $table->date('tanggal_pengembalian'); // Tanggal asli buku dikembalikan
        $table->integer('denda')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
