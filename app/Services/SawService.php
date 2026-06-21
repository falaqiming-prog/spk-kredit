<?php

namespace App\Services;

class SawService
{
    // Weights configuration
    public static $bobot = [
        'penghasilan' => 0.35,
        'umur' => 0.15,
        'pekerjaan' => 0.20,
        'riwayat' => 0.30
    ];

    // Reference limit configurations
    public static $max_penghasilan = 10000000; // 10 Million IDR
    public static $min_umur = 20; // 20 years old as reference (Cost metric)
    public static $max_pekerjaan = 5; // PNS/BUMN
    public static $max_riwayat = 100; // BI Checking max score

    /**
     * Compute SAW score and detailed metrics
     */
    public function calculate(array $data)
    {
        $penghasilan = (float) $data['penghasilan'];
        $umur = (float) $data['umur'];
        $pekerjaan = (float) $data['pekerjaan'];
        $riwayat = (float) $data['riwayat_kredit'];

        $nominal_pengajuan = isset($data['nominal_pengajuan']) ? (float) $data['nominal_pengajuan'] : 0;
        $tenor = isset($data['tenor']) ? (int) $data['tenor'] : 0;

        // 1. Normalization (R Matrix)
        $r_penghasilan = $penghasilan >= self::$max_penghasilan ? 1.0 : $penghasilan / self::$max_penghasilan;
        $r_umur = $umur <= self::$min_umur ? 1.0 : self::$min_umur / $umur;
        $r_pekerjaan = $pekerjaan / self::$max_pekerjaan;
        $r_riwayat = $riwayat >= self::$max_riwayat ? 1.0 : $riwayat / self::$max_riwayat;

        // 2. Weighted Sum Calculation (V Vector)
        $v_penghasilan = self::$bobot['penghasilan'] * $r_penghasilan;
        $v_umur = self::$bobot['umur'] * $r_umur;
        $v_pekerjaan = self::$bobot['pekerjaan'] * $r_pekerjaan;
        $v_riwayat = self::$bobot['riwayat'] * $r_riwayat;

        $skor = $v_penghasilan + $v_umur + $v_pekerjaan + $v_riwayat;
        
        // Ensure rounding for precision
        $skor = round($skor, 4);

        // 3. Status and Risk Assessment
        $status = $skor >= 0.70 ? 'Layak' : 'Tidak Layak';

        if ($skor >= 0.71) {
            $risiko = 'Rendah';
        } elseif ($skor >= 0.41) {
            $risiko = 'Sedang';
        } else {
            $risiko = 'Tinggi';
        }

        // 4. Estimasi Limit Kredit (Credit Limit Estimation)
        $plafon_rekomendasi = 0;
        if ($risiko === 'Rendah') {
            $plafon_rekomendasi = min($penghasilan * 4, 50000000); // 4x income, cap at 50jt
        } elseif ($risiko === 'Sedang') {
            $plafon_rekomendasi = min($penghasilan * 2, 15000000); // 2x income, cap at 15jt
        }

        // Round limit to nearest 100k
        $plafon_rekomendasi = floor($plafon_rekomendasi / 100000) * 100000;

        // Calculate installment (pokok + bunga flat 0.99% per bulan)
        $angsuran_bulanan = 0;
        if ($nominal_pengajuan > 0 && $tenor > 0) {
            $angsuran_pokok = $nominal_pengajuan / $tenor;
            $angsuran_bunga = $nominal_pengajuan * 0.0099;
            $angsuran_bulanan = $angsuran_pokok + $angsuran_bunga;
        }

        // 5. Reasons and Recommendations Generation
        $reasons = [];
        $recommendations = [];

        // Check income
        if ($penghasilan < 4000000) {
            $reasons[] = "Penghasilan bulanan Anda (Rp " . number_format($penghasilan, 0, ',', '.') . ") di bawah batas ideal Rp 4.000.000, meningkatkan risiko gagal bayar.";
            $recommendations[] = "Upayakan meningkatkan penghasilan bulanan atau lampirkan bukti pendapatan tambahan (joint income) untuk memperbaiki pilar solvabilitas.";
        } else {
            $reasons[] = "Rasio pendapatan bulanan sudah mencukupi untuk menopang cicilan kredit.";
        }

        // Check loan details if provided
        if ($nominal_pengajuan > 0) {
            if ($nominal_pengajuan > $plafon_rekomendasi) {
                $reasons[] = "Nominal pengajuan (Rp " . number_format($nominal_pengajuan, 0, ',', '.') . ") melebihi batas aman rekomendasi limit (Rp " . number_format($plafon_rekomendasi, 0, ',', '.') . ").";
                $recommendations[] = "Ajukan nominal pinjaman yang lebih rendah (maksimal Rp " . number_format($plafon_rekomendasi, 0, ',', '.') . ") agar pengajuan Anda lebih mudah disetujui.";
            } else {
                $reasons[] = "Nominal pengajuan berada dalam batas aman plafon rekomendasi.";
            }

            if ($penghasilan > 0 && $tenor > 0) {
                $rasio_cicilan = $angsuran_bulanan / $penghasilan;
                if ($rasio_cicilan > 0.30) {
                    $reasons[] = "Estimasi cicilan bulanan (Rp " . number_format($angsuran_bulanan, 0, ',', '.') . ") adalah " . round($rasio_cicilan * 100, 1) . "% dari penghasilan Anda (melebihi batas aman 30%).";
                    $recommendations[] = "Pilihlah tenor angsuran yang lebih panjang atau kurangi jumlah pinjaman agar rasio cicilan Anda di bawah 30% pendapatan bulanan.";
                } else {
                    $reasons[] = "Estimasi cicilan bulanan aman (" . round($rasio_cicilan * 100, 1) . "% dari penghasilan bulanan).";
                }
            }
        }

        // Check age
        if ($umur > 45) {
            $reasons[] = "Usia Anda saat ini (" . $umur . " tahun) di luar rentang usia produktif optimal finansial (< 35 tahun) dalam penilaian SPK.";
            $recommendations[] = "Pilihlah tenor pengembalian yang lebih singkat (misal 6 - 12 bulan) agar jatuh tempo tidak melebihi masa produktif kerja Anda.";
        } elseif ($umur < 21) {
            $reasons[] = "Usia Anda masih di bawah kategori usia prima finansial, disarankan memiliki penjamin.";
        } else {
            $reasons[] = "Usia Anda tergolong produktif dan memenuhi standar kriteria optimal SPK.";
        }

        // Check employment status
        if ($pekerjaan <= 2) {
            $reasons[] = "Pekerjaan non-tetap atau freelance berpotensi memicu ketidakstabilan arus kas bulanan Anda.";
            $recommendations[] = "Pertahankan masa kerja minimal 1-2 tahun atau usahakan memiliki status kontrak tetap/swasta profesional guna menaikkan skor stabilitas kriteria pekerjaan.";
        } else {
            $reasons[] = "Kategori pekerjaan Anda memberikan stabilitas penghasilan yang memadai.";
        }

        // Check BI checking
        if ($riwayat < 70) {
            $reasons[] = "Skor BI checking Anda (" . $riwayat . ") tergolong rendah, mengindikasikan adanya tunggakan kredit masa lalu.";
            $recommendations[] = "Lunasi seluruh kewajiban berjalan tepat waktu dan ajukan surat keterangan lunas OJK (SLIK) untuk mempercepat perbaikan rekam jejak BI Checking Anda.";
        } else {
            $reasons[] = "Rekam jejak BI checking/kolektibilitas kredit Anda sangat baik dan kredibel.";
        }

        // Final aggregate logic
        if ($skor >= 0.70) {
            array_unshift($reasons, "Selamat! Profil finansial dan rekam jejak Anda memenuhi kriteria aman standardisasi bank digital kami.");
            $recommendations[] = "Pertahankan kedisiplinan keuangan Anda untuk meningkatkan penawaran limit kredit yang lebih tinggi di masa mendatang.";
        } else {
            array_unshift($reasons, "Hasil analisis menunjukkan total skor kelayakan SPK SAW Anda (" . $skor . ") masih di bawah batas minimum kelayakan 0.70.");
        }

        return [
            'skor' => $skor,
            'status' => $status,
            'risiko' => $risiko,
            'plafon_rekomendasi' => $plafon_rekomendasi,
            'alasan_keputusan' => implode('|', $reasons),
            'rekomendasi_finansial' => implode('|', $recommendations),
            'kriteria_detail' => [
                'original' => [
                    'penghasilan' => $penghasilan,
                    'umur' => $umur,
                    'pekerjaan' => $pekerjaan,
                    'riwayat' => $riwayat,
                ],
                'normalized' => [
                    'penghasilan' => round($r_penghasilan, 4),
                    'umur' => round($r_umur, 4),
                    'pekerjaan' => round($r_pekerjaan, 4),
                    'riwayat' => round($r_riwayat, 4),
                ],
                'weighted' => [
                    'penghasilan' => round($v_penghasilan, 4),
                    'umur' => round($v_umur, 4),
                    'pekerjaan' => round($v_pekerjaan, 4),
                    'riwayat' => round($v_riwayat, 4),
                ],
                'bobot' => self::$bobot,
                'loan' => [
                    'nominal_pengajuan' => $nominal_pengajuan,
                    'tenor' => $tenor,
                    'angsuran_bulanan' => round($angsuran_bulanan, 2),
                ]
            ]
        ];
    }
}
