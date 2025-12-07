<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Menampilkan Form Tambah Karyawan
    public function create()
    {
        return view('employees.create');
    }

    // Menyimpan Data ke Database
   public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nip' => 'required|unique:employees,nip',
            'nama' => 'required',
            'tempat_lahir' => 'required', // Tambahkan validasi field lain agar masuk ke $validatedData
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'jabatan' => 'required',
            'status' => 'required',
            'tanggal_bergabung' => 'required|date',
            'gaji_pokok' => 'required|numeric',
            'tunjangan_tetap' => 'nullable|numeric',
        ]);

        $validatedData['potong_bpjs'] = true; 

        Employee::create($validatedData);

        return redirect()->route('employees.create')
                         ->with('success', 'Berhasil menambah karyawan baru!');
    }
}