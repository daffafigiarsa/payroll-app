<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    // Tambahkan daftar kolom ini agar bisa disimpan
    protected $fillable = [
        'nip',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'jabatan',
        'status',
        'tanggal_bergabung',
        'gaji_pokok',
        'tunjangan_tetap',
        'potong_bpjs' // Pastikan nama kolom sesuai dengan database/migration Anda
    ];
}