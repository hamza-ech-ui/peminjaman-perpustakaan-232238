<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('buku', function (Blueprint $table) {
        $table->id();
        $table->string('judul_buku'); // Tambahkan ini
        $table->string('penerbit');   // Tambahkan ini
        $table->string('jenis_buku'); // Tambahkan ini
        $table->timestamps();
    });
}
};
