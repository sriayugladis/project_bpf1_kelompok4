<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('moduls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelatihan_id')->nullable();
            $table->unsignedInteger('pertemuan');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->longText('isi')->nullable();
            $table->string('level')->default('dasar'); // dasar / menengah / lanjut
            $table->string('link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moduls');
    }
};
