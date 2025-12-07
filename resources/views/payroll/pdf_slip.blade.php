<!DOCTYPE html>
<html>
<head>
    <title>Slip Gaji</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .company-name { font-size: 18pt; font-weight: bold; }
        .title { font-size: 14pt; font-weight: bold; margin-top: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px; text-align: left; }
        .border-bottom { border-bottom: 1px solid #ddd; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .text-right { text-align: right; }
        
        .section-title { font-weight: bold; margin-top: 15px; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="header">
        <div class="company-name">PT. TRISAKTI JAYA PERKASA</div>
        <div>Jl. Raya Industri No. 123, Indonesia</div>
        <div class="title">SLIP GAJI KARYAWAN</div>
    </div>

    <table>
        <tr>
            <td width="20%">Periode</td>
            <td>: {{ $payroll->bulan }}</td>
            <td width="20%">Jabatan</td>
            <td>: {{ $payroll->employee->jabatan }}</td>
        </tr>
        <tr>
            <td>NIP</td>
            <td>: {{ $payroll->employee->nip }}</td>
            <td>Status</td>
            <td>: {{ $payroll->employee->status }}</td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>: {{ $payroll->employee->nama }}</td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <hr>

    <table>
        <thead>
            <tr>
                <th>PENERIMAAN</th>
                <th class="text-right">JUMLAH (Rp)</th>
                <th>POTONGAN</th>
                <th class="text-right">JUMLAH (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td class="text-right">{{ number_format($payroll->basic_salary, 0, ',', '.') }}</td>
                <td>Potongan NWNP ({{ $payroll->absent_days }} hari)</td>
                <td class="text-right">{{ number_format($payroll->nwnp_deduction, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Tunjangan Tetap</td>
                <td class="text-right">{{ number_format($payroll->allowance_fixed, 0, ',', '.') }}</td>
                <td>BPJS (3%)</td>
                <td class="text-right">{{ number_format($payroll->bpjs_deduction, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Insentif Masa Kerja</td>
                <td class="text-right">{{ number_format($payroll->incentive, 0, ',', '.') }}</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Upah Lembur</td>
                <td class="text-right">{{ number_format($payroll->overtime_pay, 0, ',', '.') }}</td>
                <td></td>
                <td></td>
            </tr>
            <tr class="total-row">
                <td>TOTAL KOTOR</td>
                <td class="text-right">
                    {{ number_format($payroll->basic_salary + $payroll->allowance_fixed + $payroll->incentive + $payroll->overtime_pay, 0, ',', '.') }}
                </td>
                <td>TOTAL POTONGAN</td>
                <td class="text-right">
                    {{ number_format($payroll->nwnp_deduction + $payroll->bpjs_deduction, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 30px; border: 2px solid #000; padding: 10px; text-align: center;">
        <h3>TAKE HOME PAY: Rp {{ number_format($payroll->total_salary, 0, ',', '.') }}</h3>
        <small><i>Terbilang: {{ ucwords(terbilang($payroll->total_salary)) }} Rupiah</i></small>
    </div>

    <div style="margin-top: 50px;">
        <table style="width: 100%">
            <tr>
                <td style="text-align: center;">
                    Dibuat Oleh,<br><br><br><br>
                    ( Admin Payroll )
                </td>
                <td style="text-align: center;">
                    Disetujui Oleh,<br><br><br><br>
                    ( Supervisor )
                </td>
            </tr>
        </table>
    </div>

</body>
</html>