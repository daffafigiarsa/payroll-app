@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Data Karyawan Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>NIP</label>
                            <input type="text" name="nip" class="form-control" placeholder="Contoh: 12345" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Jabatan</label>
                            <input type="text" name="jabatan" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Status Karyawan</label>
                            <select name="status" class="form-select" required>
                                <option value="Tetap">Tetap</option>
                                <option value="Kontrak">Kontrak</option>
                                <option value="HL">Harian Lepas (HL)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Gaji Pokok</label>
                            <input type="number" name="gaji_pokok" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tunjangan Tetap</label>
                            <input type="number" name="tunjangan_tetap" class="form-control" value="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal Bergabung</label>
                            <input type="date" name="tanggal_bergabung" class="form-control" required>
                            <small class="text-muted">Penting untuk hitung insentif masa kerja.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Data Lainnya</label>
                            <input type="text" name="tempat_lahir" class="form-control mb-2" placeholder="Tempat Lahir" required>
                            <input type="date" name="tanggal_lahir" class="form-control mb-2" required>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Simpan Data Karyawan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection