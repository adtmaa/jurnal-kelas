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
    Schema::create('jurnal_kelas', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->string('jam_ke');
        $table->string('mata_pelajaran');
        $table->string('nama_guru');
        $table->string('kelas');
        $table->text('materi');
        $table->integer('jumlah_siswa_hadir')->nullable();
        $table->text('siswa_tidak_hadir')->nullable();
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurnal_kelas');
    }
};
