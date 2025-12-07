<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Services\PayrollCalculator;
use Illuminate\Http\Request;
use PDF; // Library DomPDF

class PayrollController extends Controller
{
    protected $calculator;

    public function __construct(PayrollCalculator $calculator)
    {
        $this->calculator = $calculator;
    }

    // Halaman Staff: Form Hitung Gaji
    public function create()
    {
        $employees = Employee::all();
        return view('payroll.create', compact('employees'));
    }

    // Proses Hitung & Simpan (Logic User Staff Requirement 1)
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'jam_lembur' => 'required|numeric|min:0',
            'bulan' => 'required', // Format YYYY-MM
        ]);

        $emp = Employee::findOrFail($request->employee_id);
        $date = explode('-', $request->bulan); // [2025, 05]
        
        // Panggil Service Calculator
        $insentif = $this->calculator->calculateIncentive($emp);
        $lembur = $this->calculator->calculateOvertime($emp, $request->jam_lembur);
        $nwnpData = $this->calculator->calculateNWNP($emp, $date[1], $date[0]);
        $bpjs = $this->calculator->calculateBPJS($emp);

        // Total
        $total = ($emp->gaji_pokok + $emp->tunjangan_tetap + $insentif + $lembur) 
                 - ($nwnpData['amount'] + $bpjs);

        // Simpan ke DB
        Payroll::create([
            'employee_id' => $emp->id,
            'bulan' => $request->bulan,
            'basic_salary' => $emp->gaji_pokok,
            'allowance_fixed' => $emp->tunjangan_tetap,
            'incentive' => $insentif,
            'overtime_pay' => $lembur,
            'absent_days' => $nwnpData['days'],
            'nwnp_deduction' => $nwnpData['amount'],
            'bpjs_deduction' => $bpjs,
            'total_salary' => $total,
            'status' => 'draft' // Default draft menunggu Supervisor
        ]);

        return redirect()->back()->with('success', 'Gaji berhasil dihitung!');
    }

    // Halaman Supervisor: Approval (Requirement 2)
    public function indexSupervisor()
    {
        $payrolls = Payroll::with('employee')->where('status', 'draft')->get();
        return view('payroll.approval', compact('payrolls'));
    }

    public function approve($id)
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Data Payroll Disahkan.');
    }

    // Export PDF (Requirement 4)
    public function exportPdf($id)
    {
        $payroll = Payroll::with('employee')->findOrFail($id);
        
        $pdf = PDF::loadView('payroll.pdf_slip', compact('payroll'));
        return $pdf->download('slip-gaji-'.$payroll->employee->nama.'.pdf');
    }
}
