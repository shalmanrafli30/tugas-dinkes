<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id('id_pasien'); // PRIMARY KEY
            $table->string('NIK');   // FOREIGN KEY logis (misalnya ke tabel 'penduduk')
            $table->string('nama');
            $table->string('golongan_darah', 3);
            $table->string('no_telp', 20);
            $table->text('alamat');
            $table->text('diagnosa');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
