<?php

namespace App\Services;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class PayrollCalculator
{
    // 1. Hitung Insentif
    public function calculateIncentive(Employee $emp)
    {
        if ($emp->status !== 'Tetap') return 0;

        $masaKerjaTahun = Carbon::parse($emp->tanggal_bergabung)->diffInYears(now());

        if ($masaKerjaTahun < 1) {
            return 1000000;
        } elseif ($masaKerjaTahun == 1) {
            return 1100000;
        } else {
            // Rumus: 1.1jt + (selisih tahun * 100rb)
            // Contoh 3 tahun: 1.1jt + (2 * 100rb) = 1.3jt
            return 1100000 + (($masaKerjaTahun - 1) * 100000);
        }
    }

    // 2. Hitung Lembur
    public function calculateOvertime(Employee $emp, $jamLembur)
    {
        if ($jamLembur <= 0) return 0;

        // Tentukan Upah Per Jam
        if ($emp->status == 'HL') {
            $upahPerJam = $emp->gaji_pokok / 200;
        } else {
            $upahPerJam = ($emp->gaji_pokok + $emp->tunjangan_tetap) / 173;
        }

        // Logic Multiplier (1-4 jam x1, >4 jam x2)
        // Asumsi: Ini progresif. Jika lembur 5 jam, maka (4x1) + (1x2)
        $lemburX1 = min($jamLembur, 4);
        $lemburX2 = max(0, $jamLembur - 4);

        $totalJamHitung = ($lemburX1 * 1) + ($lemburX2 * 2);

        return $upahPerJam * $totalJamHitung;
    }

    // 3. Hitung NWNP (Integrasi API Simulasi)
    public function calculateNWNP(Employee $emp, $bulan, $tahun)
    {
        // Panggil Fungsi Simulasi API di bawah
        $absentData = $this->fetchAttendanceApi($emp->id, $bulan, $tahun);
        
        // Filter hari libur (Sabtu/Minggu) tidak dihitung NWNP
        // Namun requirement bilang: "ketidakhadiran non hari libur langsung dianggap NWNP"
        // Kita asumsikan API sudah mengembalikan jumlah hari TIDAK MASUK di hari kerja.
        
        $jumlahHariAlpha = $absentData['total_absent_days']; 

        $potongan = ($jumlahHariAlpha * $emp->gaji_pokok) / 30;
        
        return [
            'days' => $jumlahHariAlpha,
            'amount' => $potongan
        ];
    }

    // 4. Hitung BPJS
    public function calculateBPJS(Employee $emp)
    {
        if (!$emp->potong_bpjs) return 0;
        return ($emp->gaji_pokok + $emp->tunjangan_tetap) * 0.03;
    }

    // --- SIMULASI API ---
    private function fetchAttendanceApi($employeeId, $bulan, $tahun)
    {
        // Dalam real case, ini pakai Http::get('url-api-presensi')
        // Kita simulasi return JSON
        
        // Logika acak untuk simulasi
        $randomAbsent = rand(0, 3); 
        
        return [
            'employee_id' => $employeeId,
            'period' => "$bulan-$tahun",
            'total_absent_days' => $randomAbsent 
        ];
    }
}
