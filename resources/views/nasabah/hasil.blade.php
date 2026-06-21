@extends('layouts.app')

@section('title', 'Laporan Analisis Kredit')

@section('head')
<!-- Import ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Header action bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
                <a href="{{ route('nasabah.dashboard') }}" class="hover:text-neon-cyan transition-all">Dashboard</a>
                <span>&rsaquo;</span>
                <span class="text-slate-300">Laporan Analisis Kredit #{{ $nasabah->id }}</span>
            </div>
            <h1 class="font-outfit text-3xl font-extrabold text-white mt-1">Laporan Hasil Penilaian Kredit</h1>
            <p class="text-xs text-slate-500">Dihitung otomatis melalui metode Simple Additive Weighting (SAW) &bull; {{ $nasabah->created_at->format('d F Y, H:i') }} WIB</p>
        </div>

        <div class="flex gap-3">
            <button onclick="window.print()" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold border border-white/[0.08] hover:bg-white/[0.05] rounded-xl text-white transition-all">
                <i data-lucide="printer" class="h-4 w-4"></i> Cetak Laporan
            </button>
            <a href="{{ route('nasabah.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-bold bg-white hover:bg-slate-200 rounded-xl text-slate-950 transition-all">
                <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- KPI Dashboard Summary grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- KPI 1: Skor SAW -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="absolute -right-10 -top-10 h-24 w-24 rounded-full bg-neon-cyan/5 blur-xl"></div>
            <div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">SKOR SAW AKHIR</div>
            <div class="font-outfit text-3xl font-black text-white mt-2">{{ number_format($nasabah->skor, 4) }}</div>
            <div class="text-[10px] text-slate-500 mt-1">Skor minimum kelayakan: 0.7000</div>
        </div>

        <!-- KPI 2: Kelayakan Status -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">STATUS KELAYAKAN</div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold mt-3
                {{ $nasabah->status === 'Disetujui' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 
                   ($nasabah->status === 'Ditolak' ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20') }}">
                <span class="h-1.5 w-1.5 rounded-full 
                    {{ $nasabah->status === 'Disetujui' ? 'bg-emerald-400' : ($nasabah->status === 'Ditolak' ? 'bg-rose-400' : 'bg-cyan-400 animate-pulse') }}"></span>
                {{ $nasabah->status === 'Disetujui' ? 'LAYAK (Disetujui)' : ($nasabah->status === 'Ditolak' ? 'TIDAK LAYAK (Ditolak)' : 'AUDIT (Review)') }}
            </div>
            <div class="text-[10px] text-slate-500 mt-2">Ditentukan berdasarkan ambang skor SAW.</div>
        </div>

        <!-- KPI 3: Risiko Kategori -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">PROFIL RISIKO</div>
            <div class="font-outfit text-2xl font-bold mt-2
                {{ $nasabah->risiko === 'Rendah' ? 'text-neon-emerald' : ($nasabah->risiko === 'Sedang' ? 'text-amber-400' : 'text-neon-rose') }}">
                {{ $nasabah->risiko ?? 'Tinggi' }}
            </div>
            <div class="text-[10px] text-slate-500 mt-2">Berdasarkan kluster risiko total SPK.</div>
        </div>

        <!-- KPI 4: Plafon Limit -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 h-24 w-24 rounded-full bg-neon-violet/5 blur-xl"></div>
            <div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">REKOMENDASI LIMIT</div>
            <div class="font-outfit text-2xl font-black text-white mt-2">Rp {{ number_format($nasabah->plafon_rekomendasi ?? 0, 0, ',', '.') }}</div>
            <div class="text-[10px] text-slate-500 mt-2">Kapasitas pembiayaan aman.</div>
        </div>
    </div>

    <!-- Loan Request Details Row -->
    @if($nasabah->nominal_pengajuan)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">NOMINAL PENGAJUAN</div>
            <div class="font-outfit text-2xl font-black text-neon-cyan mt-2">Rp {{ number_format($nasabah->nominal_pengajuan, 0, ',', '.') }}</div>
            <div class="text-[10px] text-slate-500 mt-2">Nominal dana yang diajukan nasabah.</div>
        </div>
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">TENOR PINJAMAN</div>
            <div class="font-outfit text-2xl font-bold text-white mt-2">{{ $nasabah->tenor }} Bulan</div>
            <div class="text-[10px] text-slate-500 mt-2">Jangka waktu pengembalian.</div>
        </div>
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">ESTIMASI ANGSURAN BULANAN</div>
            <div class="font-outfit text-2xl font-black text-white mt-2">
                Rp {{ number_format($nasabah->kriteria_detail['loan']['angsuran_bulanan'] ?? (($nasabah->nominal_pengajuan / ($nasabah->tenor ?: 12)) + ($nasabah->nominal_pengajuan * 0.0099)), 0, ',', '.') }}
            </div>
            <div class="text-[10px] text-slate-500 mt-2">Sudah termasuk bunga flat 0.99% / bulan.</div>
        </div>
    </div>
    @endif

    <!-- Visual Charts section (ApexCharts Radar and Donut) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Radar Chart: Original Criteria Coordinates -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] flex flex-col justify-between min-h-[350px]">
            <h3 class="font-outfit text-base font-bold text-white mb-4">Pemetaan Nilai Asli Kriteria</h3>
            <div id="criteriaRadarChart" class="w-full h-72"></div>
        </div>

        <!-- Donut Chart: Weighted Contributions -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] flex flex-col justify-between min-h-[350px]">
            <h3 class="font-outfit text-base font-bold text-white mb-4">Analisis Distribusi Kontribusi Bobot</h3>
            <div id="criteriaDonutChart" class="w-full h-72"></div>
        </div>
    </div>

    <!-- Detailed SAW Normalization Table -->
    <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] overflow-hidden">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="font-outfit text-lg font-bold text-white">Transparansi Perhitungan Metode SAW</h3>
                <p class="text-xs text-slate-500 mt-0.5">Penjelasan matematis langkah demi langkah normalisasi dan pembobotan kriteria.</p>
            </div>
            <div class="px-3 py-1 rounded bg-slate-900 border border-slate-800 text-[10px] font-mono text-neon-cyan uppercase">
                V = &sum; (W_j * R_ij)
            </div>
        </div>

        @php
            $details = $nasabah->kriteria_detail;
            $pekerjaanLabels = [
                1 => 'Lainnya / Tidak Bekerja (1)',
                2 => 'Kontrak / Freelance (2)',
                3 => 'Wirausaha (3)',
                4 => 'Pegawai Swasta Tetap (4)',
                5 => 'PNS / Pegawai BUMN (5)',
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead>
                    <tr class="border-b border-white/[0.06] text-slate-400">
                        <th class="pb-3 font-semibold">Nama Kriteria (Tipe)</th>
                        <th class="pb-3 font-semibold">Nilai Referensi</th>
                        <th class="pb-3 font-semibold">Nilai Input Nasabah</th>
                        <th class="pb-3 font-semibold">Normalisasi (Matrix R)</th>
                        <th class="pb-3 font-semibold">Bobot (W)</th>
                        <th class="pb-3 font-semibold text-right">Skor Terbobot (V)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04] text-slate-300">
                    <!-- Kriteria 1: Penghasilan -->
                    <tr>
                        <td class="py-4">
                            <span class="font-semibold text-slate-200">C1: Pendapatan Tetap Bulanan</span> <br>
                            <span class="text-[10px] text-slate-500">Benefit (Nilai Maksimum Ideal)</span>
                        </td>
                        <td class="py-4">Rp 10.000.000 (Max)</td>
                        <td class="py-4">Rp {{ number_format($details['original']['penghasilan'], 0, ',', '.') }}</td>
                        <td class="py-4 font-mono font-bold text-neon-cyan">{{ number_format($details['normalized']['penghasilan'], 4) }}</td>
                        <td class="py-4 font-mono">{{ number_format($details['bobot']['penghasilan'], 2) }} (35%)</td>
                        <td class="py-4 font-mono font-bold text-white text-right">{{ number_format($details['weighted']['penghasilan'], 4) }}</td>
                    </tr>

                    <!-- Kriteria 2: Umur -->
                    <tr>
                        <td class="py-4">
                            <span class="font-semibold text-slate-200">C2: Rentang Umur Nasabah</span> <br>
                            <span class="text-[10px] text-slate-500">Cost (Usia Lebih Muda Lebih Produktif)</span>
                        </td>
                        <td class="py-4">20 Tahun (Min)</td>
                        <td class="py-4">{{ $details['original']['umur'] }} Tahun</td>
                        <td class="py-4 font-mono font-bold text-neon-cyan">{{ number_format($details['normalized']['umur'], 4) }}</td>
                        <td class="py-4 font-mono">{{ number_format($details['bobot']['umur'], 2) }} (15%)</td>
                        <td class="py-4 font-mono font-bold text-white text-right">{{ number_format($details['weighted']['umur'], 4) }}</td>
                    </tr>

                    <!-- Kriteria 3: Pekerjaan -->
                    <tr>
                        <td class="py-4">
                            <span class="font-semibold text-slate-200">C3: Status Pekerjaan Utama</span> <br>
                            <span class="text-[10px] text-slate-500">Benefit (Keandalan Stabilitas Cashflow)</span>
                        </td>
                        <td class="py-4">5 (PNS/BUMN - Max)</td>
                        <td class="py-4">{{ $pekerjaanLabels[$details['original']['pekerjaan']] ?? $details['original']['pekerjaan'] }}</td>
                        <td class="py-4 font-mono font-bold text-neon-cyan">{{ number_format($details['normalized']['pekerjaan'], 4) }}</td>
                        <td class="py-4 font-mono">{{ number_format($details['bobot']['pekerjaan'], 2) }} (20%)</td>
                        <td class="py-4 font-mono font-bold text-white text-right">{{ number_format($details['weighted']['pekerjaan'], 4) }}</td>
                    </tr>

                    <!-- Kriteria 4: Riwayat Kredit -->
                    <tr>
                        <td class="py-4 text-slate-300">
                            <span class="font-semibold text-slate-200">C4: Riwayat Kredit (BI Checking)</span> <br>
                            <span class="text-[10px] text-slate-500">Benefit (Kredibilitas Kolektibilitas OJK)</span>
                        </td>
                        <td class="py-4">100 (Sempurna - Max)</td>
                        <td class="py-4">{{ $details['original']['riwayat'] }} / 100</td>
                        <td class="py-4 font-mono font-bold text-neon-cyan">{{ number_format($details['normalized']['riwayat'], 4) }}</td>
                        <td class="py-4 font-mono">{{ number_format($details['bobot']['riwayat'], 2) }} (30%)</td>
                        <td class="py-4 font-mono font-bold text-white text-right">{{ number_format($details['weighted']['riwayat'], 4) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Total Sum Panel -->
        <div class="mt-6 pt-6 border-t border-white/[0.06] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="text-xs text-slate-500 max-w-lg leading-relaxed">
                <strong>Rumus Normalisasi (Benefit):</strong> $R_{ij} = \frac{x_{ij}}{max(x_{ij})}$ &nbsp;|&nbsp; <strong>Rumus Normalisasi (Cost):</strong> $R_{ij} = \frac{min(x_{ij})}{x_{ij}}$<br>
                Skor akhir terbobot $V$ dihitung dengan mengalikan matriks $R$ dengan vektor bobot $W$, kemudian menjumlahkan seluruh pilar skor.
            </div>
            
            <div class="bg-white/[0.02] border border-white/[0.05] rounded-2xl p-4 text-right flex items-center gap-6">
                <div>
                    <div class="text-[10px] text-slate-500 font-semibold tracking-wider">TOTAL SCORE (V)</div>
                    <div class="font-outfit text-2xl font-black text-neon-cyan mt-1">
                        {{ number_format($details['weighted']['penghasilan'], 4) }} + 
                        {{ number_format($details['weighted']['umur'], 4) }} + 
                        {{ number_format($details['weighted']['pekerjaan'], 4) }} + 
                        {{ number_format($details['weighted']['riwayat'], 4) }} =
                    </div>
                </div>
                <div class="font-outfit text-4xl font-black text-white px-4 border-l border-white/[0.08]">
                    {{ number_format($nasabah->skor, 4) }}
                </div>
            </div>
        </div>
    </div>

    <!-- Auditing & Financial Recovery Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Decision Audit (Reasons) -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] space-y-4">
            <h3 class="font-outfit text-lg font-bold text-white flex items-center gap-2.5">
                <i data-lucide="shield-alert" class="h-5 w-5 text-neon-cyan"></i>
                Laporan Hasil Audit Sistem Keputusan
            </h3>
            
            <div class="space-y-3">
                @php
                    $reasons = explode('|', $nasabah->alasan_keputusan);
                @endphp
                @foreach($reasons as $index => $reason)
                    <div class="p-3 bg-white/[0.01] border border-white/[0.03] rounded-xl flex items-start gap-3">
                        <div class="p-1 rounded bg-slate-900 border border-white/[0.05] font-mono text-[10px] text-slate-400 mt-0.5">
                            #{{ $index + 1 }}
                        </div>
                        <div class="text-xs text-slate-300 leading-relaxed">{{ $reason }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Financial Recommendations (Actions) -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] space-y-4">
            <h3 class="font-outfit text-lg font-bold text-white flex items-center gap-2.5">
                <i data-lucide="lightbulb" class="h-5 w-5 text-amber-400"></i>
                Langkah Strategis Pemulihan Finansial
            </h3>
            
            <div class="space-y-3">
                @php
                    $recommendations = explode('|', $nasabah->rekomendasi_finansial);
                @endphp
                @foreach($recommendations as $index => $rec)
                    <div class="p-3 bg-white/[0.01] border border-white/[0.03] rounded-xl flex items-start gap-3">
                        <div class="p-1 rounded bg-amber-500/10 text-amber-400 mt-0.5">
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                        </div>
                        <div class="text-xs text-slate-300 leading-relaxed font-medium">{{ $rec }}</div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Data derived from database arrays
        const originalData = [
            {{ $details['original']['penghasilan'] / 1000000 }}, // scaled to millions
            {{ $details['original']['umur'] }},
            {{ $details['original']['pekerjaan'] }},
            {{ $details['original']['riwayat'] }}
        ];

        const normalizedData = [
            {{ $details['normalized']['penghasilan'] }},
            {{ $details['normalized']['umur'] }},
            {{ $details['normalized']['pekerjaan'] }},
            {{ $details['normalized']['riwayat'] }}
        ];

        const weightedData = [
            {{ $details['weighted']['penghasilan'] }},
            {{ $details['weighted']['umur'] }},
            {{ $details['weighted']['pekerjaan'] }},
            {{ $details['weighted']['riwayat'] }}
        ];

        // 1. Radar Chart Setup (Coordinate coordinates)
        const radarOptions = {
            series: [{
                name: 'Kekuatan Kriteria (Matriks Normal)',
                data: normalizedData
            }],
            chart: {
                height: 280,
                type: 'radar',
                toolbar: { show: false },
                background: 'transparent',
                foreColor: '#94a3b8'
            },
            stroke: {
                width: 2,
                colors: ['#06b6d4']
            },
            fill: {
                opacity: 0.2,
                colors: ['#06b6d4']
            },
            markers: {
                size: 4,
                colors: ['#070a13'],
                strokeColors: '#06b6d4',
                strokeWidth: 2
            },
            xaxis: {
                categories: ['C1: Pendapatan', 'C2: Umur (Cost)', 'C3: Pekerjaan', 'C4: BI Checking']
            },
            yaxis: {
                show: false,
                min: 0,
                max: 1
            },
            theme: {
                mode: 'dark'
            }
        };

        const radarChart = new ApexCharts(document.querySelector("#criteriaRadarChart"), radarOptions);
        radarChart.render();

        // 2. Donut Chart Setup (Weighted Score contribution)
        const donutOptions = {
            series: weightedData,
            chart: {
                height: 280,
                type: 'donut',
                background: 'transparent',
                foreColor: '#94a3b8'
            },
            labels: ['Pendapatan (35%)', 'Rentang Umur (15%)', 'Stabilitas Pekerjaan (20%)', 'Skor BI Checking (30%)'],
            colors: ['#06b6d4', '#8b5cf6', '#10b981', '#f43f5e'],
            stroke: {
                colors: ['rgba(15, 23, 42, 0.45)']
            },
            legend: {
                position: 'bottom',
                fontSize: '11px',
                horizontalAlign: 'center',
                itemMargin: { horizontal: 8, vertical: 4 }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            name: { show: true, fontSize: '12px', fontFamily: 'Outfit' },
                            value: {
                                show: true,
                                fontSize: '20px',
                                fontFamily: 'Outfit',
                                fontWeight: 'bold',
                                color: '#ffffff',
                                formatter: function (val) {
                                    return parseFloat(val).toFixed(4);
                                }
                            },
                            total: {
                                show: true,
                                label: 'SKOR TOTAL',
                                color: '#94a3b8',
                                fontSize: '10px',
                                fontWeight: 'semibold',
                                formatter: function (w) {
                                    return "{{ number_format($nasabah->skor, 4) }}";
                                }
                            }
                        }
                    }
                }
            },
            theme: {
                mode: 'dark'
            }
        };

        const donutChart = new ApexCharts(document.querySelector("#criteriaDonutChart"), donutOptions);
        donutChart.render();
    });
</script>
@endsection
