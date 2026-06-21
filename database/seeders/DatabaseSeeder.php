<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Nasabah;
use App\Services\SawService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $sawService = new SawService();

        // 1. Create Admin Utama (Restored credentials: 0000 / admin123)
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@spk.kredit',
            'phone' => '0000',
            'role' => 'admin',
            'password' => Hash::make('admin123')
        ]);

        // 2. Create Test Nasabah (Sams Falaq)
        $sams = User::create([
            'name' => 'Sams Falaq',
            'email' => 'sams@spk.local',
            'phone' => '0882006422538',
            'role' => 'nasabah',
            'password' => Hash::make('password')
        ]);

        // Seed 2 applications for Sams Falaq (one rejected in past, one recently under review)
        $samsDataPast = [
            'penghasilan' => 2500000,
            'umur' => 20,
            'pekerjaan' => 2, // Kontrak/Freelance
            'riwayat_kredit' => 50, // Bad SLIK score
            'nominal_pengajuan' => 15000000,
            'tenor' => 12,
        ];
        $samsPastCalc = $sawService->calculate($samsDataPast);
        Nasabah::create([
            'user_id' => $sams->id,
            'nama' => $sams->name,
            'phone' => $sams->phone,
            'penghasilan' => $samsDataPast['penghasilan'],
            'umur' => $samsDataPast['umur'],
            'pekerjaan' => $samsDataPast['pekerjaan'],
            'riwayat_kredit' => $samsDataPast['riwayat_kredit'],
            'nominal_pengajuan' => $samsDataPast['nominal_pengajuan'],
            'tenor' => $samsDataPast['tenor'],
            'skor' => $samsPastCalc['skor'],
            'status' => 'Ditolak', // Mark as rejected historically
            'risiko' => $samsPastCalc['risiko'],
            'plafon_rekomendasi' => 0,
            'alasan_keputusan' => $samsPastCalc['alasan_keputusan'],
            'rekomendasi_finansial' => $samsPastCalc['rekomendasi_finansial'],
            'kriteria_detail' => $samsPastCalc['kriteria_detail'],
            'ktp_path' => 'uploads/documents/ktp_demo.png',
            'slip_gaji_path' => 'uploads/documents/slip_demo.png',
            'selfie_path' => 'uploads/documents/selfie_demo.png',
            'created_at' => Carbon::now()->subMonths(3),
            'updated_at' => Carbon::now()->subMonths(3)
        ]);

        $samsDataRecent = [
            'penghasilan' => 7500000,
            'umur' => 21,
            'pekerjaan' => 4, // Swasta Tetap (Promoted)
            'riwayat_kredit' => 85, // Better score
            'nominal_pengajuan' => 20000000,
            'tenor' => 18,
        ];
        $samsRecentCalc = $sawService->calculate($samsDataRecent);
        Nasabah::create([
            'user_id' => $sams->id,
            'nama' => $sams->name,
            'phone' => $sams->phone,
            'penghasilan' => $samsDataRecent['penghasilan'],
            'umur' => $samsDataRecent['umur'],
            'pekerjaan' => $samsDataRecent['pekerjaan'],
            'riwayat_kredit' => $samsDataRecent['riwayat_kredit'],
            'nominal_pengajuan' => $samsDataRecent['nominal_pengajuan'],
            'tenor' => $samsDataRecent['tenor'],
            'skor' => $samsRecentCalc['skor'],
            'status' => 'Review', // Current active application in review
            'risiko' => $samsRecentCalc['risiko'],
            'plafon_rekomendasi' => $samsRecentCalc['plafon_rekomendasi'],
            'alasan_keputusan' => $samsRecentCalc['alasan_keputusan'],
            'rekomendasi_finansial' => $samsRecentCalc['rekomendasi_finansial'],
            'kriteria_detail' => $samsRecentCalc['kriteria_detail'],
            'ktp_path' => 'uploads/documents/ktp_demo.png',
            'slip_gaji_path' => 'uploads/documents/slip_demo.png',
            'selfie_path' => 'uploads/documents/selfie_demo.png',
            'created_at' => Carbon::now()->subDays(2),
            'updated_at' => Carbon::now()->subDays(2)
        ]);

        // 3. Mock Nasabah Accounts & Historical Applications
        $mockUsersData = [
            ['name' => 'Raja Fahd Saefudin', 'phone' => '0882006422345'],
            ['name' => 'Adhimas Bima', 'phone' => '0882106924538'],
            ['name' => 'Sawit Sihotang', 'phone' => '089670503450'],
            ['name' => 'Falaq Alamsyah', 'phone' => '0882006422539'],
            ['name' => 'Dewi Lestari', 'phone' => '081234567801'],
            ['name' => 'Budi Santoso', 'phone' => '081234567802'],
            ['name' => 'Citra Kirana', 'phone' => '081234567803'],
            ['name' => 'Eko Prasetyo', 'phone' => '081234567804'],
            ['name' => 'Fitri Handayani', 'phone' => '081234567805'],
            ['name' => 'Gilang Dirga', 'phone' => '081234567806']
        ];

        // Seed mock applications spread across last 6 months
        foreach ($mockUsersData as $index => $u) {
            $user = User::create([
                'name' => $u['name'],
                'email' => $u['phone'] . '@nasabah.spk',
                'phone' => $u['phone'],
                'role' => 'nasabah',
                'password' => Hash::make('password')
            ]);

            // Create 1-2 applications per user
            $appCount = ($index % 3 === 0) ? 2 : 1;
            for ($i = 0; $i < $appCount; $i++) {
                // Generate realistic values
                $income = rand(2200000, 12000000);
                $age = rand(19, 58);
                $job = rand(1, 5);
                $biScore = rand(35, 100);
                $nominal_pengajuan = rand(5, 30) * 1000000;
                $tenor = rand(2, 12) * 3; // 6, 12, 18, 24, 30, 36 months

                $calc = $sawService->calculate([
                    'penghasilan' => $income,
                    'umur' => $age,
                    'pekerjaan' => $job,
                    'riwayat_kredit' => $biScore,
                    'nominal_pengajuan' => $nominal_pengajuan,
                    'tenor' => $tenor,
                ]);

                // Determine realistic dates
                $daysAgo = rand($i * 60 + 1, ($i + 1) * 60 + 20);
                $createdAt = Carbon::now()->subDays($daysAgo);

                // Set status: newer applications have a chance of being in "Review" or approved
                $status = $calc['skor'] >= 0.70 ? 'Disetujui' : 'Ditolak';
                
                // If it is very recent (less than 10 days ago), let's make some "Review"
                if ($daysAgo < 15 && $index % 2 === 0) {
                    $status = 'Review';
                }

                Nasabah::create([
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'phone' => $user->phone,
                    'penghasilan' => $income,
                    'umur' => $age,
                    'pekerjaan' => $job,
                    'riwayat_kredit' => $biScore,
                    'nominal_pengajuan' => $nominal_pengajuan,
                    'tenor' => $tenor,
                    'skor' => $calc['skor'],
                    'status' => $status,
                    'risiko' => $calc['risiko'],
                    'plafon_rekomendasi' => $status === 'Ditolak' ? 0 : $calc['plafon_rekomendasi'],
                    'alasan_keputusan' => $calc['alasan_keputusan'],
                    'rekomendasi_finansial' => $calc['rekomendasi_finansial'],
                    'kriteria_detail' => $calc['kriteria_detail'],
                    'ktp_path' => 'uploads/documents/ktp_demo.png',
                    'slip_gaji_path' => 'uploads/documents/slip_demo.png',
                    'selfie_path' => 'uploads/documents/selfie_demo.png',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt
                ]);
            }
        }
    }
}
