<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('program_kerjas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal');
            $table->string('penanggung_jawab');
            $table->enum('status', ['Rencana', 'Berjalan', 'Selesai'])->default('Rencana');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('program_kerjas');
    }
};
