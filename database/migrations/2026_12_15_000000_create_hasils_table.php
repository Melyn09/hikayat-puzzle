<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasils', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 60);
            $t->string('kelas', 12);
            $t->string('absen', 3);
            $t->json('jawaban');
            $t->json('uraian');
            $t->unsignedTinyInteger('benar')->default(0);
            $t->json('skor_uraian')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasils');
    }
};
