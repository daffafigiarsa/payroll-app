<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    // Daftar kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'employee_id',
        'bulan',
        'basic_salary',     // Gaji Pokok
        'allowance_fixed',  // Tunjangan Tetap
        'incentive',        // Insentif
        'overtime_pay',     // Lembur
        'absent_days',      // Jumlah Alpha
        'nwnp_deduction',   // Potongan NWNP
        'bpjs_deduction',   // Potongan BPJS
        'total_salary',     // Total Gaji Bersih
        'status'            // Draft / Approved
    ];

    // Relasi: Satu Payroll milik Satu Employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}