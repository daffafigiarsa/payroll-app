<?php

namespace App\Services;

use App\Models\Employee;
use Carbon\Carbon;

class PayrollCalculator
{
    /**
     * 1. Hitung Insentif
     * Hanya untuk karyawan Tetap.
     */
    public function calculateIncentive(Employee $emp)
    {
        if ($emp->status !== 'Tetap') return 0;

        // Hitung selisih tahun dari Tanggal Bergabung sampai Sekarang
        $masaKerjaTahun = Carbon::parse($emp->tanggal_bergabung)->diffInYears(now());

        if ($masaKerjaTahun < 1) {
            return 1000000;
        } elseif ($masaKerjaTahun == 1) {
            return 1100000;
        } else {
            // Masa kerja > 1 tahun: 1.1jt + ((tahun - 1) * 100rb)
            return 1100000 + (($masaKerjaTahun - 1) * 100000);
        }
    }

    /**
     * 2. Hitung Lembur
     * Rumus Progresif: Jam 1-4 (x1), Jam >4 (x2)
     */
    public function calculateOvertime(Employee $emp, $jamLembur)
    {
        if ($jamLembur <= 0) return 0;

        // Tentukan Upah Per Jam (Pembagi)
        if ($emp->status == 'HL') {
            $pembagi = 200;
            $basisGaji = $emp->gaji_pokok; // HL cuma Gaji Pokok
        } else {
            $pembagi = 173;
            $basisGaji = $emp->gaji_pokok + $emp->tunjangan_tetap; // Tetap/Kontrak
        }

        $upahPerJam = $basisGaji / $pembagi;

        // Logic Multiplier
        $lemburX1 = min($jamLembur, 4);       // Maksimal 4 jam pertama
        $lemburX2 = max(0, $jamLembur - 4);   // Sisa jam setelah jam ke-4

        $totalUpah = ($lemburX1 * 1 * $upahPerJam) + ($lemburX2 * 2 * $upahPerJam);

        return $totalUpah;
    }

    /**
     * 3. Hitung NWNP (Integrasi API Presensi)
     */
    public function calculateNWNP(Employee $emp, $bulan, $tahun)
    {
        // --- MULAI SIMULASI API ---
        
        // Seolah-olah kita memanggil API:
        // $response = Http::get("https://api-presensi.trisakti.com/v1?nip={$emp->nip}&periode={$tahun}-{$bulan}");
        // $apiData = $response->json();

        // Kita panggil fungsi simulasi di bawah
        $apiData = $this->simulateApiAttendance($emp->nip, "$tahun-$bulan");
        
        // --- SELESAI SIMULASI ---

        // Ambil jumlah hari Alpha (Tanpa Keterangan)
        // Requirement: "ketidakhadiran non hari libur langsung dianggap NWNP"
        $jumlahAlpha = $apiData['data']['alpha'];

        // Rumus NWNP: (Jumlah Hari Tidak Hadir x Gaji Pokok) / 30
        $potongan = ($jumlahAlpha * $emp->gaji_pokok) / 30;

        return [
            'days' => $jumlahAlpha,
            'amount' => $potongan,
            'details' => $apiData // Menyimpan data mentah API jika butuh debug
        ];
    }

    /**
     * 4. Hitung BPJS
     * 3% dari (Gaji Pokok + Tunjangan Tetap)
     */
    public function calculateBPJS(Employee $emp)
    {
        // Cek flag di database apakah karyawan ini dipotong BPJS
        if (!$emp->potong_bpjs) return 0;

        return ($emp->gaji_pokok + $emp->tunjangan_tetap) * 0.03;
    }

    /**
     * FUNGSI SIMULASI SERVER API
     * Ini bertindak sebagai "Server Luar" yang mengembalikan JSON
     */
    private function simulateApiAttendance($nip, $periode)
    {
        // Supaya terlihat realistis, kita acak jumlah alpha (0 sampai 3 hari)
        // Dalam real-case, angka ini fix dari database mesin fingerprint
        $randomAlpha = rand(0, 3); 

        // Struktur JSON Response
        return [
            "meta" => [
                "code" => 200,
                "status" => "success"
            ],
            "data" => [
                "nip" => $nip,
                "periode" => $periode,
                "total_hari_kerja" => 22, // Asumsi hari kerja sebulan
                "hadir" => 22 - $randomAlpha,
                "sakit" => 0,
                "izin" => 0,
                "alpha" => $randomAlpha // Ini yang akan jadi pengurang gaji
            ]
        ];
    }
}