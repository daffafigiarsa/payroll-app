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
    Schema::create('employees', function (Blueprint $table) {
        $table->id();
        $table->string('nip')->unique();
        $table->string('nama');
        $table->string('tempat_lahir');
        $table->date('tanggal_lahir');
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->string('jabatan');
        $table->enum('status', ['Tetap', 'Kontrak', 'HL']); // Status Karyawan
        $table->date('tanggal_bergabung'); // Penting untuk masa kerja (Insentif)
        $table->decimal('gaji_pokok', 15, 2);
        $table->decimal('tunjangan_tetap', 15, 2)->default(0);
        $table->boolean('potong_bpjs')->default(true); // Flag kena BPJS atau tidak
        $table->timestamps();
    });
}
};
