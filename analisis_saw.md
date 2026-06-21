# Dokumen Analisis Perhitungan SAW (Simple Additive Weighting)

Dokumen ini menjelaskan struktur data kriteria, pembobotan, formulasi matematis normalisasi, pemetaan file/kode program, serta potongan kode (code snippets) yang terlibat dalam perhitungan kelayakan kredit menggunakan metode SAW pada aplikasi ini.

---

## 1. Parameter Kriteria dan Pembobotan

Sistem menggunakan 4 Kriteria Utama ($C_1$ sampai $C_4$) untuk menilai kelayakan nasabah:

| Kriteria | Keterangan | Sifat (Attribute) | Bobot ($W$) | Nilai Referensi Maks/Min |
| :--- | :--- | :--- | :---: | :---: |
| **$C_1$** | Pendapatan Tetap Bulanan | **Benefit** (Makin besar makin baik) | 35% (`0.35`) | Rp 10.000.000 (Maks) |
| **$C_2$** | Rentang Umur Nasabah | **Cost** (Makin muda makin baik/produktif) | 15% (`0.15`) | 20 Tahun (Min) |
| **$C_3$** | Stabilitas Pekerjaan Utama | **Benefit** (Makin stabil makin baik) | 20% (`0.20`) | Skala 5 (Maks) |
| **$C_4$** | Skor BI Checking / SLIK OJK | **Benefit** (Makin tinggi/bersih makin baik) | 30% (`0.30`) | Skala 100 (Maks) |

### Detail Kriteria Pekerjaan ($C_3$)
Nilai bobot pekerjaan direpresentasikan dalam skala 1 - 5:
- **5**: Aparatur Sipil Negara (PNS) / BUMN
- **4**: Pegawai Swasta Tetap
- **3**: Wirausaha / Pemilik Usaha
- **2**: Pegawai Kontrak / Freelancer
- **1**: Lainnya / Tidak Bekerja

---

## 2. Rumus dan Mekanisme Perhitungan

### Langkah Awal: Normalisasi Nilai Input (Matriks $R$)
Setiap nilai input mentah ($x_{ij}$) dinormalisasi menjadi nilai ternormalisasi ($r_{ij}$) di mana rentangnya adalah $0$ hingga $1$.

- **Untuk Kriteria Benefit ($C_1, C_3, C_4$):**
  $$r_{ij} = \frac{x_{ij}}{\text{Nilai Referensi Maks}}$$
  *(Jika $x_{ij} \ge \text{Nilai Referensi Maks}$, maka $r_{ij} = 1.0$)*

- **Untuk Kriteria Cost ($C_2$):**
  $$r_{ij} = \frac{\text{Nilai Referensi Min}}{x_{ij}}$$
  *(Jika $x_{ij} \le \text{Nilai Referensi Min}$, maka $r_{ij} = 1.0$)*

### Langkah Kedua: Menghitung Skor Kelayakan Akhir ($V$)
Nilai ternormalisasi dikalikan dengan bobot kriteria masing-masing, kemudian dijumlahkan:
$$V = (r_{i1} \times 0.35) + (r_{i2} \times 0.15) + (r_{i3} \times 0.20) + (r_{i4} \times 0.30)$$

### Langkah Ketiga: Klasifikasi Hasil
1. **Status Kelayakan:**
   - **Layak (Disetujui)** jika total skor $V \ge 0.70$.
   - **Tidak Layak (Ditolak)** jika total skor $V < 0.70$.
2. **Kategori Risiko:**
   - **Risiko Rendah**: $V \ge 0.71$
   - **Risiko Sedang**: $0.41 \le V \le 0.70$
   - **Risiko Tinggi**: $V < 0.41$
3. **Plafon Rekomendasi:**
   - Risiko Rendah: $\min(\text{Pendapatan} \times 4, \text{Rp } 50.000.000)$
   - Risiko Sedang: $\min(\text{Pendapatan} \times 2, \text{Rp } 15.000.000)$
   - Risiko Tinggi: $\text{Rp } 0$ (Ditolak)

---

## 3. Peta File & Potongan Kode (Code Snippets)

Berikut potongan kode program utama dari masing-masing lapisan sistem yang memproses metode SAW:

### 1. Logika Utama SPK (Service)
- **File**: [SawService.php](file:///c:/Saya/SPK/spk-kredit/app/Services/SawService.php)
- **Class**: `App\Services\SawService`

```php
// Definisikan Bobot dan Parameter Acuan
public static $bobot = [
    'penghasilan' => 0.35,
    'umur' => 0.15,
    'pekerjaan' => 0.20,
    'riwayat' => 0.30
];

public static $max_penghasilan = 10000000;
public static $min_umur = 20;
public static $max_pekerjaan = 5;
public static $max_riwayat = 100;

public function calculate(array $data)
{
    $penghasilan = (float) $data['penghasilan'];
    $umur = (float) $data['umur'];
    $pekerjaan = (float) $data['pekerjaan'];
    $riwayat = (float) $data['riwayat_kredit'];

    $nominal_pengajuan = isset($data['nominal_pengajuan']) ? (float) $data['nominal_pengajuan'] : 0;
    $tenor = isset($data['tenor']) ? (int) $data['tenor'] : 0;

    // 1. Normalisasi Matriks R
    $r_penghasilan = $penghasilan >= self::$max_penghasilan ? 1.0 : $penghasilan / self::$max_penghasilan;
    $r_umur = $umur <= self::$min_umur ? 1.0 : self::$min_umur / $umur;
    $r_pekerjaan = $pekerjaan / self::$max_pekerjaan;
    $r_riwayat = $riwayat >= self::$max_riwayat ? 1.0 : $riwayat / self::$max_riwayat;

    // 2. Perkalian Bobot & Penjumlahan Skor Terbobot V
    $v_penghasilan = self::$bobot['penghasilan'] * $r_penghasilan;
    $v_umur = self::$bobot['umur'] * $r_umur;
    $v_pekerjaan = self::$bobot['pekerjaan'] * $r_pekerjaan;
    $v_riwayat = self::$bobot['riwayat'] * $r_riwayat;

    $skor = round($v_penghasilan + $v_umur + $v_pekerjaan + $v_riwayat, 4);

    // 3. Evaluasi Status Kelayakan & Risiko
    $status = $skor >= 0.70 ? 'Layak' : 'Tidak Layak';
    $risiko = $skor >= 0.71 ? 'Rendah' : ($skor >= 0.41 ? 'Sedang' : 'Tinggi');

    // 4. Perhitungan Plafon & Angsuran
    $plafon_rekomendasi = 0;
    if ($risiko === 'Rendah') {
        $plafon_rekomendasi = min($penghasilan * 4, 50000000);
    } elseif ($risiko === 'Sedang') {
        $plafon_rekomendasi = min($penghasilan * 2, 15000000);
    }
    $plafon_rekomendasi = floor($plafon_rekomendasi / 100000) * 100000;

    $angsuran_bulanan = 0;
    if ($nominal_pengajuan > 0 && $tenor > 0) {
        $angsuran_bulanan = ($nominal_pengajuan / $tenor) + ($nominal_pengajuan * 0.0099);
    }

    // (Lanjutan logic membuat deskripsi alasan keputusan & rekomendasi finansial)
    return [
        'skor' => $skor,
        'status' => $status,
        'risiko' => $risiko,
        'plafon_rekomendasi' => $plafon_rekomendasi,
        // ...
    ];
}
```

### 2. Pengendali Aliran Data (Controller)
- **File**: [NasabahController.php](file:///c:/Saya/SPK/spk-kredit/app/Http/Controllers/NasabahController.php)
- **Method**: `hitung(Request $request)`

```php
public function hitung(Request $request)
{
    // Validasi Form Masukan
    $request->validate([
        'nama' => 'required|string|max:100',
        'penghasilan' => 'required|numeric|min:500000',
        'umur' => 'required|numeric|min:17',
        'pekerjaan' => 'required|numeric|min:1|max:5',
        'riwayat_kredit' => 'required|numeric|min:0|max:100',
        'nominal_pengajuan' => 'required|numeric|min:1000000',
        'tenor' => 'required|integer|min:3|max:36',
    ]);

    // Jalankan Perhitungan SAW Service
    $calcData = [
        'penghasilan' => $request->penghasilan,
        'umur' => $request->umur,
        'pekerjaan' => $request->pekerjaan,
        'riwayat_kredit' => $request->riwayat_kredit,
        'nominal_pengajuan' => $request->nominal_pengajuan,
        'tenor' => $request->tenor,
    ];
    $result = $this->sawService->calculate($calcData);

    // Simpan Hasil ke Database
    Nasabah::create(array_merge($calcData, [
        'user_id' => Auth::id(),
        'skor' => $result['skor'],
        'status' => 'Review',
        'risiko' => $result['risiko'],
        'plafon_rekomendasi' => $result['plafon_rekomendasi'],
        'alasan_keputusan' => $result['alasan_keputusan'],
        'rekomendasi_finansial' => $result['rekomendasi_finansial'],
        'kriteria_detail' => $result['kriteria_detail'],
    ]));

    return redirect()->route('nasabah.dashboard')->with('success', 'Pengajuan berhasil dikirim!');
}
```

### 3. Rute HTTP (Routes)
- **File**: [web.php](file:///c:/Saya/SPK/spk-kredit/routes/web.php)

```php
Route::middleware('auth')->group(function () {
    Route::post('/nasabah/hitung', [NasabahController::class, 'hitung'])->name('nasabah.hitung');
    Route::get('/nasabah/hasil/{id}', [NasabahController::class, 'hasil'])->name('nasabah.hasil');
});
```

### 4. Tampilan Proyeksi Real-time Klien (Views - Alpine.js)
- **File**: [input.blade.php](file:///c:/Saya/SPK/spk-kredit/resources/views/nasabah/input.blade.php)

```javascript
recalculate() {
    const income = parseFloat(this.saw.penghasilan);
    const age = parseFloat(this.saw.umur);
    const job = parseFloat(this.saw.pekerjaan);
    const biScore = parseFloat(this.saw.riwayat);

    // Normalisasi Kriteria
    const rIncome = income >= 10000000 ? 1.0 : income / 10000000;
    const rAge = age <= 20 ? 1.0 : 20 / age;
    const rJob = job / 5;
    const rRiwayat = biScore / 100;

    // Jumlahkan dengan Bobot masing-masing
    const score = (0.35 * rIncome) + (0.15 * rAge) + (0.20 * rJob) + (0.30 * rRiwayat);
    this.result.skor = score;
    this.result.status = score >= 0.70 ? 'Disetujui' : 'Ditolak';
}
```
