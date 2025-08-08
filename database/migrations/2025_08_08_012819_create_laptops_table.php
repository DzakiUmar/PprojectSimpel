<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laptops', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('merk');
            $table->text('deskripsi');
            $table->decimal('harga', 10, 2);
            $table->string('prosesor');
            $table->integer('ram');
            $table->integer('penyimpanan');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('laptops');
    }
};
