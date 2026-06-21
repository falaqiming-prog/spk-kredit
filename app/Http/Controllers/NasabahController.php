<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nasabah;
use App\Services\SawService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NasabahController extends Controller
{
    protected $sawService;

    public function __construct(SawService $sawService)
    {
        $this->sawService = $sawService;
    }

    /**
     * User Dashboard Space
     */
    public function dashboard()
    {
        $latestApp = Nasabah::where('user_id', Auth::id())->latest()->first();
        $recentApps = Nasabah::where('user_id', Auth::id())->latest()->take(5)->get();

        return view('nasabah.dashboard', compact('latestApp', 'recentApps'));
    }

    /**
     * Tampilkan form pengajuan kredit
     */
    public function input()
    {
        return view('nasabah.input');
    }

    /**
     * Proses perhitungan SAW & Simpan Pengajuan
     */
    public function hitung(Request $request)
    {
        // 1. Validation Frontend & Backend Security
        $request->validate([
            'nama' => 'required|string|max:100',
            'penghasilan' => 'required|numeric|min:500000|max:1000000000',
            'umur' => 'required|numeric|min:17|max:100',
            'pekerjaan' => 'required|numeric|min:1|max:5',
            'riwayat_kredit' => 'required|numeric|min:0|max:100',
            'nominal_pengajuan' => 'required|numeric|min:1000000|max:1000000000',
            'tenor' => 'required|integer|min:3|max:36',
            'ktp' => 'required|file|image|mimes:jpeg,png,jpg|max:2048',
            'slip_gaji' => 'required|file|image|mimes:jpeg,png,jpg|max:2048',
            'selfie' => 'required|file|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'ktp.required' => 'Dokumen KTP wajib diunggah.',
            'ktp.image' => 'File KTP harus berupa gambar.',
            'ktp.max' => 'Ukuran file KTP maksimal 2MB.',
            'slip_gaji.required' => 'Dokumen slip gaji wajib diunggah.',
            'selfie.required' => 'Foto selfie wajib diunggah.',
        ]);

        // 2. Secure File Upload Handler
        $ktpPath = null;
        $slipPath = null;
        $selfiePath = null;

        if ($request->hasFile('ktp')) {
            $ktpPath = $request->file('ktp')->store('uploads/documents', 'public');
        }
        if ($request->hasFile('slip_gaji')) {
            $slipPath = $request->file('slip_gaji')->store('uploads/documents', 'public');
        }
        if ($request->hasFile('selfie')) {
            $selfiePath = $request->file('selfie')->store('uploads/documents', 'public');
        }

        // 3. Call SAW Service Core Calculation
        $calcData = [
            'penghasilan' => $request->penghasilan,
            'umur' => $request->umur,
            'pekerjaan' => $request->pekerjaan,
            'riwayat_kredit' => $request->riwayat_kredit,
            'nominal_pengajuan' => $request->nominal_pengajuan,
            'tenor' => $request->tenor,
        ];

        $result = $this->sawService->calculate($calcData);

        // 4. Save to Database
        Nasabah::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'phone' => Auth::user()->phone,
            'penghasilan' => $request->penghasilan,
            'umur' => $request->umur,
            'pekerjaan' => $request->pekerjaan,
            'riwayat_kredit' => $request->riwayat_kredit,
            'nominal_pengajuan' => $request->nominal_pengajuan,
            'tenor' => $request->tenor,
            'skor' => $result['skor'],
            'status' => 'Review', // Set default to Review for admin auditing
            'risiko' => $result['risiko'],
            'plafon_rekomendasi' => $result['plafon_rekomendasi'],
            'alasan_keputusan' => $result['alasan_keputusan'],
            'rekomendasi_finansial' => $result['rekomendasi_finansial'],
            'kriteria_detail' => $result['kriteria_detail'],
            'ktp_path' => $ktpPath,
            'slip_gaji_path' => $slipPath,
            'selfie_path' => $selfiePath,
        ]);

        return redirect()->route('nasabah.dashboard')->with('success', 'Pengajuan kredit Anda berhasil dikirim! Silakan pantau progress analisis di dashboard.');
    }

    /**
     * Halaman Hasil Analisis Detail
     */
    public function hasil($id)
    {
        $nasabah = Nasabah::findOrFail($id);

        // Security check: Only the owning user or an admin can access this details page
        if (Auth::user()->role !== 'admin' && $nasabah->user_id !== Auth::id()) {
            abort(403, 'Akses tidak sah ke laporan penilaian kredit.');
        }

        return view('nasabah.hasil', compact('nasabah'));
    }

    /**
     * Halaman Simulasi Kredit & SAW
     */
    public function simulasi()
    {
        return view('nasabah.simulasi');
    }

    /**
     * Riwayat Pengajuan User
     */
    public function riwayat()
    {
        $nasabahs = Nasabah::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();

        return view('nasabah.riwayat', compact('nasabahs'));
    }
}