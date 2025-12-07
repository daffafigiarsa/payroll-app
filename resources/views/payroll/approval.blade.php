@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Daftar Gaji Menunggu Pengesahan</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Periode</th>
                    <th>Nama Karyawan</th>
                    <th>Total Pendapatan</th>
                    <th>Potongan (NWNP + BPJS)</th>
                    <th>Take Home Pay</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $p)
                <tr>
                    <td>{{ $p->bulan }}</td>
                    <td>
                        <strong>{{ $p->employee->nama }}</strong><br>
                        <small class="text-muted">{{ $p->employee->jabatan }}</small>
                    </td>
                    <td class="text-success">
                        Rp {{ number_format($p->basic_salary + $p->allowance_fixed + $p->incentive + $p->overtime_pay, 0, ',', '.') }}
                    </td>
                    <td class="text-danger">
                        Rp {{ number_format($p->nwnp_deduction + $p->bpjs_deduction, 0, ',', '.') }}
                    </td>
                    <td class="fw-bold">
                        Rp {{ number_format($p->total_salary, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="badge bg-warning text-dark">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td>
                        <form action="{{ route('supervisor.approve', $p->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Sahkan data gaji ini?')">
                                Approve
                            </button>
                        </form>
                        
                        <a href="{{ route('payroll.pdf', $p->id) }}" class="btn btn-sm btn-secondary" target="_blank">PDF</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data gaji yang perlu diapprove.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection