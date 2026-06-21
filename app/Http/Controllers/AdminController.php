<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nasabah;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Admin Analytics Dashboard
     */
    public function dashboard()
    {
        // 1. Core KPIs
        $totalNasabah = User::where('role', 'nasabah')->count();
        $totalPengajuan = Nasabah::count();
        $jumlahLayak = Nasabah::where('status', 'Disetujui')->count();
        $jumlahTidakLayak = Nasabah::where('status', 'Ditolak')->count();
        $avgScore = Nasabah::avg('skor') ?? 0;

        // 2. Safe DB-Agnostic Monthly Volume (Last 6 Months)
        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');
            $monthlyCounts[] = Nasabah::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        // 3. Risk Profile Distribution
        $riskCounts = [
            'Rendah' => Nasabah::where('risiko', 'Rendah')->count(),
            'Sedang' => Nasabah::where('risiko', 'Sedang')->count(),
            'Tinggi' => Nasabah::where('risiko', 'Tinggi')->count(),
        ];

        // 4. Job Distribution Stats
        $jobCounts = [
            'PNS/BUMN' => Nasabah::where('pekerjaan', 5)->count(),
            'Swasta Tetap' => Nasabah::where('pekerjaan', 4)->count(),
            'Wirausaha' => Nasabah::where('pekerjaan', 3)->count(),
            'Freelance/Kontrak' => Nasabah::where('pekerjaan', 2)->count(),
            'Tidak Bekerja' => Nasabah::where('pekerjaan', 1)->count(),
        ];

        // 5. Income Brackets Stats
        $incomeCounts = [
            '< 3 Juta' => Nasabah::where('penghasilan', '<', 3000000)->count(),
            '3Jt - 6Jt' => Nasabah::where('penghasilan', '>=', 3000000)->where('penghasilan', '<=', 6000000)->count(),
            '6Jt - 10Jt' => Nasabah::where('penghasilan', '>', 6000000)->where('penghasilan', '<=', 10000000)->count(),
            '> 10 Juta' => Nasabah::where('penghasilan', '>', 10000000)->count(),
        ];

        // 6. Fetch all nasabah applications with user relations
        $nasabahs = Nasabah::with('user')->orderBy('created_at', 'desc')->get();

        // 7. Prepare charts JSON payload
        $chartData = [
            'monthly' => [
                'labels' => $monthlyLabels,
                'data' => $monthlyCounts
            ],
            'risk' => [
                'labels' => array_keys($riskCounts),
                'data' => array_values($riskCounts)
            ],
            'job' => [
                'labels' => array_keys($jobCounts),
                'data' => array_values($jobCounts)
            ],
            'income' => [
                'labels' => array_keys($incomeCounts),
                'data' => array_values($incomeCounts)
            ]
        ];

        return view('admin.dashboard', compact(
            'totalNasabah', 'totalPengajuan', 'jumlahLayak', 'jumlahTidakLayak', 'avgScore',
            'nasabahs', 'chartData'
        ));
    }

    /**
     * Update application status (Approve/Reject/Review)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Review,Disetujui,Ditolak',
            'plafon' => 'nullable|numeric|min:0'
        ]);

        $nasabah = Nasabah::findOrFail($id);
        
        $nasabah->status = $request->status;
        if ($request->has('plafon')) {
            $nasabah->plafon_rekomendasi = $request->plafon;
        }
        
        // If approved and limit is 0, give standard limit based on SAW income
        if ($request->status === 'Disetujui' && $nasabah->plafon_rekomendasi == 0) {
            $detail = $nasabah->kriteria_detail;
            $income = $detail['original']['penghasilan'] ?? $nasabah->penghasilan;
            $nasabah->plafon_rekomendasi = min($income * 2, 15000000);
        } elseif ($request->status === 'Ditolak') {
            $nasabah->plafon_rekomendasi = 0;
        }

        $nasabah->save();

        return back()->with('success', 'Status pengajuan nasabah ' . $nasabah->nama . ' berhasil diperbarui.');
    }

    /**
     * Delete application record (Replacing the old accept method)
     */
    public function delete($id)
    {
        $nasabah = Nasabah::findOrFail($id);
        $name = $nasabah->nama;
        $nasabah->delete();

        return back()->with('success', 'Data pengajuan nasabah ' . $name . ' berhasil dihapus.');
    }
}
