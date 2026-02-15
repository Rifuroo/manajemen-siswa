<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('siswas', function (Blueprint $table) {
        $table->id();
        $table->string('nim')->unique();           // Nomor Induk Mahasiswa
        $table->string('nama');
        $table->unsignedBigInteger('kota_id');
        $table->unsignedBigInteger('jurusan_id');
        $table->enum('jenis_kelamin', ['L', 'P']); // L = Laki-laki, P = Perempuan
        $table->date('tanggal_lahir');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
