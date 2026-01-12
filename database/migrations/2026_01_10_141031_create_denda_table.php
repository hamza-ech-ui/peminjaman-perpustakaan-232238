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
    Schema::create('denda', function (Blueprint $table) {
        $table->id(); // ID Denda
        $table->integer('biaya_denda');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('denda');
}

};
