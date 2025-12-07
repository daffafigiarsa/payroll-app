@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Form Hitung Gaji Bulanan</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('payroll.store') }}" method="POST">
                    @csrf <div class="mb-3">
                        <label class="form-label">Periode Gaji (Bulan & Tahun)</label>
                        <input type="month" name="bulan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Karyawan</label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">-- Pilih Karyawan --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">
                                    {{ $emp->nip }} - {{ $emp->nama }} ({{ $emp->status }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam Lembur (Jam)</label>
                        <input type="number" name="jam_lembur" class="form-control" value="0" min="0">
                        <small class="text-muted">Masukkan 0 jika tidak ada lembur.</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Hitung & Simpan Gaji</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection