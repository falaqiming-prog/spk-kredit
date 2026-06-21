@extends('layouts.app')

@section('title', 'Riwayat Pengajuan Kredit')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
                <a href="{{ route('nasabah.dashboard') }}" class="hover:text-neon-cyan transition-all">Dashboard</a>
                <span>&rsaquo;</span>
                <span class="text-slate-300">Riwayat Pengajuan</span>
            </div>
            <h1 class="font-outfit text-3xl font-extrabold text-white mt-1">Riwayat Pengajuan Penilaian Kredit</h1>
            <p class="text-xs text-slate-500">Lihat semua pengajuan, rekam jejak penilaian SAW, dan riwayat profil risiko kredit Anda.</p>
        </div>

        <a href="{{ route('nasabah.input') }}" class="flex items-center gap-2 px-5 py-3.5 bg-gradient-to-r from-neon-cyan to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-xs font-bold font-outfit rounded-xl text-white shadow-lg shadow-neon-cyan/20 hover:scale-[1.01] active:scale-[0.99] transition-all">
            <i data-lucide="file-plus" class="h-4.5 w-4.5"></i> Buat Pengajuan Baru
        </a>
    </div>

    <!-- Timeline Wrapper -->
    @if ($nasabahs->isEmpty())
        <!-- Empty State -->
        <div class="glass-panel rounded-3xl p-12 border border-white/[0.08] text-center space-y-6">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 border border-slate-800 text-slate-500 mx-auto">
                <i data-lucide="clock" class="h-8 w-8"></i>
            </div>
            <div class="space-y-1">
                <h3 class="font-outfit text-xl font-bold text-white">Belum Ada Riwayat</h3>
                <p class="text-slate-500 text-sm max-w-sm mx-auto">Anda belum pernah mengajukan analisis kredit. Mulai isi data kriteria Anda sekarang!</p>
            </div>
            <a href="{{ route('nasabah.input') }}" class="inline-flex px-6 py-3 bg-white text-slate-950 font-bold font-outfit text-xs rounded-xl hover:bg-slate-200 transition-all">
                Ajukan Sekarang
            </a>
        </div>
    @else
        <!-- Timeline vertical track -->
        <div class="relative pl-6 sm:pl-8 border-l border-white/[0.08] space-y-8 ml-4">
            
            @foreach ($nasabahs as $app)
                <!-- Timeline Item -->
                <div class="relative">
                    
                    <!-- Bullet Node Indicator -->
                    <div class="absolute -left-[35px] sm:-left-[43px] top-1 flex h-6 w-6 sm:h-8 sm:w-8 items-center justify-center rounded-full border border-white/[0.08] bg-slate-950 z-10 transition-colors duration-300
                        {{ $app->status === 'Disetujui' ? 'border-neon-emerald/40 text-neon-emerald shadow-[0_0_10px_rgba(16,185,129,0.1)]' : 
                           ($app->status === 'Ditolak' ? 'border-neon-rose/40 text-neon-rose' : 'border-neon-cyan/40 text-neon-cyan animate-pulse') }}">
                        @if ($app->status === 'Disetujui')
                            <i data-lucide="check" class="h-3 w-3 sm:h-4.5 sm:w-4.5"></i>
                        @elseif ($app->status === 'Ditolak')
                            <i data-lucide="x" class="h-3 w-3 sm:h-4.5 sm:w-4.5"></i>
                        @else
                            <i data-lucide="clock" class="h-3 w-3 sm:h-4.5 sm:w-4.5"></i>
                        @endif
                    </div>

                    <!-- Main Timeline Card -->
                    <div class="glass-panel rounded-3xl border border-white/[0.08] p-5 sm:p-6 space-y-4 hover:border-white/[0.15] transition-all duration-300 group">
                        
                        <!-- Header line -->
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                            <div class="flex items-center gap-3">
                                <span class="font-outfit text-sm font-semibold text-slate-400">{{ $app->created_at->format('d M Y, H:i') }}</span>
                                <span class="h-1.5 w-1.5 rounded-full bg-slate-700"></span>
                                <span class="text-xs text-slate-500 font-mono">ID: #{{ $app->id }}</span>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold tracking-wide uppercase
                                    {{ $app->risiko === 'Rendah' ? 'bg-emerald-500/10 text-emerald-400' : ($app->risiko === 'Sedang' ? 'bg-amber-500/10 text-amber-400' : 'bg-rose-500/10 text-rose-400') }}">
                                    Risiko: {{ $app->risiko ?? 'Tinggi' }}
                                </span>
                                
                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[10px] font-black tracking-wide uppercase
                                    {{ $app->status === 'Disetujui' ? 'bg-emerald-500/10 text-emerald-400' : ($app->status === 'Ditolak' ? 'bg-rose-500/10 text-rose-400' : 'bg-cyan-500/10 text-cyan-400') }}">
                                    {{ $app->status }}
                                </span>
                            </div>
                        </div>

                        <!-- Content Grid -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 py-2 border-y border-white/[0.04] text-xs">
                            <div class="space-y-1">
                                <div class="text-slate-500">Skor SAW Akhir:</div>
                                <div class="font-outfit font-extrabold text-white text-sm">{{ number_format($app->skor, 4) }}</div>
                            </div>
                            <div class="space-y-1">
                                <div class="text-slate-500">Pendapatan Input:</div>
                                <div class="font-outfit font-extrabold text-white text-sm">Rp {{ number_format($app->penghasilan, 0, ',', '.') }}</div>
                            </div>
                            <div class="space-y-1">
                                <div class="text-slate-500">BI Checking Score:</div>
                                <div class="font-outfit font-extrabold text-white text-sm">{{ $app->riwayat_kredit }} / 100</div>
                            </div>
                            <div class="space-y-1">
                                <div class="text-slate-500">Nominal Diajukan:</div>
                                <div class="font-outfit font-extrabold text-neon-cyan text-sm">
                                    {{ $app->nominal_pengajuan ? 'Rp ' . number_format($app->nominal_pengajuan, 0, ',', '.') : '-' }}
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="text-slate-500">Tenor:</div>
                                <div class="font-outfit font-extrabold text-white text-sm">
                                    {{ $app->tenor ? $app->tenor . ' Bulan' : '-' }}
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="text-slate-500">Limit Rekomendasi:</div>
                                <div class="font-outfit font-extrabold text-neon-cyan text-sm">Rp {{ number_format($app->plafon_rekomendasi ?? 0, 0, ',', '.') }}</div>
                            </div>
                        </div>

                        <!-- Footer details summary & Link button -->
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-xs pt-1">
                            <div class="text-slate-400 italic max-w-xl truncate">
                                @php
                                    $reasons = explode('|', $app->alasan_keputusan);
                                    $firstReason = reset($reasons);
                                @endphp
                                "{{ $firstReason }}"
                            </div>
                            
                            @if ($app->status !== 'Review')
                            <a href="{{ route('nasabah.hasil', $app->id) }}" class="w-full sm:w-auto text-center px-4 py-2 bg-white/[0.02] border border-white/[0.06] group-hover:bg-white group-hover:text-slate-950 font-bold font-outfit rounded-xl transition-all whitespace-nowrap">
                                Lihat Laporan SAW
                            </a>
                            @else
                            <div class="text-[10px] text-slate-500 font-semibold uppercase flex items-center gap-1.5 py-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-neon-cyan animate-ping"></span> Menunggu Verifikasi Admin
                            </div>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    @endif
</div>
@endsection
