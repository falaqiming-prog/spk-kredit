@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<div class="space-y-8">
    <!-- Greeting & Status Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-outfit text-3xl font-extrabold text-white">Halo, {{ Auth::user()->name }}!</h1>
            <p class="text-sm text-slate-400 mt-1">Selamat datang kembali di pusat kendali kredit Anda.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-400 font-medium">Status Akun:</span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Terverifikasi
            </span>
        </div>
    </div>

    @if(!$latestApp)
        <!-- Empty State Dashboard (No prior applications) -->
        <div class="relative overflow-hidden glass-panel rounded-3xl p-8 border border-white/[0.08] text-center max-w-2xl mx-auto space-y-6 my-12">
            <div class="absolute -top-24 -left-24 h-48 w-48 rounded-full bg-neon-cyan/10 blur-3xl"></div>
            
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-neon-cyan/15 text-neon-cyan mx-auto shadow-inner">
                <i data-lucide="file-plus" class="h-8 w-8"></i>
            </div>
            
            <div class="space-y-2">
                <h2 class="font-outfit text-2xl font-bold text-white">Ajukan Penilaian Kredit Pertama Anda</h2>
                <p class="text-slate-400 text-sm max-w-md mx-auto">
                    Anda belum memiliki riwayat pengajuan analisis kredit. Lengkapi kriteria profil keuangan Anda untuk mendapatkan estimasi limit pinjaman instan.
                </p>
            </div>
            
            <div class="pt-2">
                <a href="{{ route('nasabah.input') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 bg-gradient-to-r from-neon-cyan to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-bold font-outfit rounded-xl shadow-lg shadow-neon-cyan/25 hover:scale-[1.02] active:scale-[0.98] transition-all">
                    <i data-lucide="arrow-right-circle" class="h-5 w-5"></i>
                    <span>Mulai Ajukan Sekarang</span>
                </a>
            </div>
        </div>
    @else
        <!-- Grid: Main KPIs and Visual Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Card 1: circular Credit Score SAW -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] relative overflow-hidden flex flex-col items-center justify-between min-h-[300px]">
                <div class="absolute -right-20 -top-20 h-40 w-40 rounded-full bg-neon-cyan/5 blur-2xl"></div>
                <div class="w-full flex justify-between items-center text-xs font-semibold text-slate-400">
                    <span>SKOR KREDIT SAW</span>
                    <i data-lucide="gauge" class="h-4 w-4 text-neon-cyan"></i>
                </div>
                
                <!-- Circular Score Meter -->
                <div class="relative flex items-center justify-center my-6" x-data="{ score: {{ $latestApp->skor }} }">
                    <svg class="w-36 h-36 transform -rotate-90">
                        <!-- Background Circle -->
                        <circle cx="72" cy="72" r="60" stroke="rgba(255,255,255,0.03)" stroke-width="8" fill="transparent" />
                        <!-- Active Circle -->
                        <circle cx="72" cy="72" r="60" 
                                :stroke="score >= 0.70 ? '#10b981' : (score >= 0.41 ? '#f59e0b' : '#f43f5e')" 
                                stroke-width="8" fill="transparent" 
                                :stroke-dasharray="2 * Math.PI * 60"
                                :stroke-dashoffset="2 * Math.PI * 60 * (1 - score)"
                                stroke-linecap="round"
                                class="transition-all duration-1000 ease-out" />
                    </svg>
                    <div class="absolute flex flex-col items-center justify-center text-center">
                        <span class="font-outfit text-3xl font-extrabold text-white" x-text="score.toFixed(4)"></span>
                        <span class="text-[10px] text-slate-500 font-semibold tracking-wider uppercase mt-1">Total Skor</span>
                    </div>
                </div>

                <div class="text-center w-full space-y-1">
                    <div class="text-xs text-slate-400 font-medium">Status Kelayakan:</div>
                    <div class="font-outfit text-base font-extrabold 
                        {{ $latestApp->status === 'Disetujui' ? 'text-neon-emerald' : ($latestApp->status === 'Ditolak' ? 'text-neon-rose' : 'text-neon-cyan') }}">
                        {{ $latestApp->status === 'Disetujui' ? 'LAYAK (Disetujui)' : ($latestApp->status === 'Ditolak' ? 'TIDAK LAYAK (Ditolak)' : 'DALAM AUDIT (Review)') }}
                    </div>
                </div>
            </div>

            <!-- Card 2: Estimasi Limit Kredit -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] relative overflow-hidden flex flex-col justify-between min-h-[300px]">
                <div class="absolute -right-20 -bottom-20 h-40 w-40 rounded-full bg-neon-violet/5 blur-2xl"></div>
                <div class="w-full flex justify-between items-center text-xs font-semibold text-slate-400">
                    <span>ESTIMASI LIMIT KREDIT</span>
                    <i data-lucide="credit-card" class="h-4 w-4 text-neon-violet"></i>
                </div>

                <div class="my-auto py-6 space-y-3">
                    <div class="text-slate-400 text-xs">Plafon Maksimal Rekomendasi:</div>
                    <div class="font-outfit text-4xl font-extrabold text-white tracking-tight">
                        Rp {{ number_format($latestApp->plafon_rekomendasi ?? 0, 0, ',', '.') }}
                    </div>
                    
                    <div class="text-[11px] text-slate-500 flex items-center gap-1.5 pt-1">
                        <span class="h-1.5 w-1.5 rounded-full 
                            {{ $latestApp->risiko === 'Rendah' ? 'bg-neon-emerald' : ($latestApp->risiko === 'Sedang' ? 'bg-amber-400' : 'bg-neon-rose') }}"></span>
                        Kategori Risiko: <strong class="text-slate-300">{{ $latestApp->risiko ?? 'Tinggi' }}</strong>
                    </div>
                </div>

                <div class="w-full pt-4 border-t border-white/[0.04] flex items-center justify-between">
                    <span class="text-xs text-slate-500">Kalkulasi Suku Bunga:</span>
                    <span class="text-xs font-bold text-white">0.99% Flat / bln</span>
                </div>
            </div>

            <!-- Card 3: Quick Action Board & Mini Stats -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] flex flex-col justify-between min-h-[300px]">
                <div class="w-full flex justify-between items-center text-xs font-semibold text-slate-400">
                    <span>NAVIGASI CEPAT</span>
                    <i data-lucide="compass" class="h-4 w-4 text-neon-cyan"></i>
                </div>

                <div class="grid grid-cols-2 gap-3 my-auto py-4">
                    <a href="{{ route('nasabah.input') }}" class="p-3 bg-white/[0.02] border border-white/[0.05] hover:bg-white/[0.05] hover:border-neon-cyan/20 rounded-2xl flex flex-col gap-2 transition-all">
                        <i data-lucide="file-plus" class="h-5 w-5 text-neon-cyan"></i>
                        <span class="text-xs font-semibold text-slate-200">Ajukan Baru</span>
                    </a>
                    <a href="{{ route('nasabah.simulasi') }}" class="p-3 bg-white/[0.02] border border-white/[0.05] hover:bg-white/[0.05] hover:border-neon-violet/20 rounded-2xl flex flex-col gap-2 transition-all">
                        <i data-lucide="calculator" class="h-5 w-5 text-neon-violet"></i>
                        <span class="text-xs font-semibold text-slate-200">Simulator</span>
                    </a>
                    <a href="{{ route('nasabah.riwayat') }}" class="p-3 bg-white/[0.02] border border-white/[0.05] hover:bg-white/[0.05] rounded-2xl flex flex-col gap-2 transition-all">
                        <i data-lucide="clock" class="h-5 w-5 text-indigo-400"></i>
                        <span class="text-xs font-semibold text-slate-200">Riwayat</span>
                    </a>
                    <a href="#" class="p-3 bg-white/[0.02] border border-white/[0.05] hover:bg-white/[0.05] rounded-2xl flex flex-col gap-2 transition-all">
                        <i data-lucide="graduation-cap" class="h-5 w-5 text-emerald-400"></i>
                        <span class="text-xs font-semibold text-slate-200">Edukasi SAW</span>
                    </a>
                </div>

                <div class="text-xs text-slate-500 pt-3 border-t border-white/[0.04] flex items-center justify-between">
                    <span>Pengajuan Terakhir:</span>
                    <span class="font-medium text-slate-300">{{ $latestApp->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Section: Progress Analisis Timeline -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08]">
            <h3 class="font-outfit text-lg font-bold text-white mb-6">Progress Analisis Pengajuan Terkini</h3>
            
            <!-- Horizontal Timeline Progress -->
            <div class="relative">
                <div class="absolute top-5 left-8 right-8 h-0.5 bg-slate-800 pointer-events-none"></div>
                <!-- Dynamic active bar -->
                <div class="absolute top-5 left-8 h-0.5 bg-gradient-to-r from-neon-cyan to-neon-violet pointer-events-none transition-all duration-1000"
                     style="width: {{ $latestApp->status === 'Review' ? '50%' : '100%' }}"></div>
                
                <div class="relative grid grid-cols-3 text-center">
                    <!-- Step 1: Submit -->
                    <div class="flex flex-col items-center gap-2">
                        <div class="h-10 w-10 rounded-full bg-emerald-500/10 text-neon-emerald border border-neon-emerald flex items-center justify-center z-10 shadow-lg shadow-emerald-950/20">
                            <i data-lucide="check" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Data Diterima</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">{{ $latestApp->created_at->format('d M, H:i') }}</div>
                        </div>
                    </div>
                    
                    <!-- Step 2: Analysis -->
                    <div class="flex flex-col items-center gap-2">
                        <div class="h-10 w-10 rounded-full border flex items-center justify-center z-10 transition-all duration-500
                            {{ $latestApp->status === 'Review' ? 'bg-cyan-500/10 border-neon-cyan text-neon-cyan animate-pulse' : 'bg-emerald-500/10 border-neon-emerald text-neon-emerald' }}">
                            <i data-lucide="cpu" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Analisis SAW</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">{{ $latestApp->status === 'Review' ? 'Sedang Diproses' : 'Selesai Dihitung' }}</div>
                        </div>
                    </div>
                    
                    <!-- Step 3: Decisions -->
                    <div class="flex flex-col items-center gap-2">
                        <div class="h-10 w-10 rounded-full border flex items-center justify-center z-10 transition-all duration-500
                            {{ $latestApp->status === 'Review' ? 'bg-slate-900 border-slate-700 text-slate-500' : 
                               ($latestApp->status === 'Disetujui' ? 'bg-emerald-500/10 border-neon-emerald text-neon-emerald' : 'bg-rose-500/10 border-neon-rose text-neon-rose') }}">
                            <i data-lucide="award" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Hasil Keputusan</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">
                                {{ $latestApp->status === 'Review' ? 'Menunggu Audit' : 'Hasil Rilis' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Button link to detailed analysis report -->
            @if ($latestApp->status !== 'Review')
            <div class="mt-8 pt-6 border-t border-white/[0.04] text-center">
                <a href="{{ route('nasabah.hasil', $latestApp->id) }}" class="inline-flex items-center gap-2 text-xs font-bold text-neon-cyan hover:underline hover:scale-[1.01] transition-all">
                    <i data-lucide="bar-chart-2" class="h-4 w-4"></i> Lihat Rincian Laporan SAW & Bobot Kriteria Anda &rarr;
                </a>
            </div>
            @endif
        </div>

        <!-- Two Columns: Financial Advice & Recent History list -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Col 1: Financial Recommendations Tailored -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] space-y-4">
                <h3 class="font-outfit text-lg font-bold text-white flex items-center gap-2">
                    <i data-lucide="lightbulb" class="h-5 w-5 text-neon-cyan"></i>
                    Rekomendasi Pemulihan Keuangan
                </h3>
                
                <div class="space-y-3">
                    @php
                        $tips = explode('|', $latestApp->rekomendasi_finansial);
                    @endphp
                    @foreach ($tips as $tip)
                        <div class="flex items-start gap-3 p-3 bg-white/[0.01] border border-white/[0.03] rounded-xl">
                            <div class="p-1 rounded bg-neon-cyan/15 text-neon-cyan mt-0.5">
                                <i data-lucide="check-check" class="h-3.5 w-3.5"></i>
                            </div>
                            <div class="text-xs text-slate-300 leading-relaxed">{{ $tip }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Col 2: Recent History Table Mini -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] flex flex-col justify-between">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-outfit text-lg font-bold text-white">Riwayat Pengajuan</h3>
                    <a href="{{ route('nasabah.riwayat') }}" class="text-xs text-neon-cyan hover:underline">Lihat Semua</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-white/[0.06] text-slate-400">
                                <th class="pb-3 font-semibold">Tanggal</th>
                                <th class="pb-3 font-semibold">Skor SAW</th>
                                <th class="pb-3 font-semibold">Risiko</th>
                                <th class="pb-3 font-semibold text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @foreach ($recentApps as $app)
                                <tr>
                                    <td class="py-3 text-slate-300">{{ $app->created_at->format('d/m/Y') }}</td>
                                    <td class="py-3 font-semibold font-outfit text-slate-100">{{ number_format($app->skor, 4) }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold
                                            {{ $app->risiko === 'Rendah' ? 'bg-emerald-500/10 text-emerald-400' : ($app->risiko === 'Sedang' ? 'bg-amber-500/10 text-amber-400' : 'bg-rose-500/10 text-rose-400') }}">
                                            {{ $app->risiko }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold
                                            {{ $app->status === 'Disetujui' ? 'bg-emerald-500/10 text-emerald-400' : ($app->status === 'Ditolak' ? 'bg-rose-500/10 text-rose-400' : 'bg-cyan-500/10 text-cyan-400') }}">
                                            {{ $app->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    @endif
</div>
@endsection
