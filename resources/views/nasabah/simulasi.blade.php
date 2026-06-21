@extends('layouts.app')

@section('title', 'Kalkulator & Simulator Kredit')

@section('content')
<div class="space-y-8" x-data="creditSimulator()">
    <!-- Header -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
            <a href="{{ route('nasabah.dashboard') }}" class="hover:text-neon-cyan transition-all">Dashboard</a>
            <span>&rsaquo;</span>
            <span class="text-slate-300">Simulator Finansial</span>
        </div>
        <h1 class="font-outfit text-3xl font-extrabold text-white mt-1">Simulator Pinjaman & Kredit SAW</h1>
        <p class="text-xs text-slate-500">Gunakan simulator interaktif untuk mengukur cicilan pinjaman dan memproyeksikan skor SAW Anda.</p>
    </div>

    <!-- Dual Layout: Left Simulator Sliders, Right Results Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Simulator Inputs Sliders (Grid spanning 2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- BLOCK 1: LOAN SIMULATOR -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] relative overflow-hidden space-y-5">
                <div class="absolute -top-24 -left-24 h-48 w-48 rounded-full bg-neon-violet/5 blur-3xl"></div>
                
                <div class="flex items-center gap-2.5 pb-2 border-b border-white/[0.04] text-white">
                    <i data-lucide="calculator" class="h-5 w-5 text-neon-violet"></i>
                    <h3 class="font-outfit text-lg font-bold">1. Simulasi Angsuran Bulanan</h3>
                </div>

                <!-- Slider 1: Plafon Pinjaman -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <label class="text-slate-400 font-semibold">Jumlah Pinjaman (Plafon)</label>
                        <span class="font-outfit font-black text-neon-violet text-lg" x-text="formatRupiah(loan.plafon)"></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <input type="range" min="1000000" max="50000000" step="1000000" x-model="loan.plafon" class="flex-1 accent-neon-violet bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                        <input type="number" x-model="loan.plafon" step="1000000" class="w-32 px-3 py-1.5 text-xs rounded-xl text-white glass-input outline-none text-right font-bold">
                    </div>
                </div>

                <!-- Slider 2: Tenor -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <label class="text-slate-400 font-semibold">Jangka Waktu (Tenor)</label>
                        <span class="font-outfit font-black text-white text-lg" x-text="loan.tenor + ' Bulan'"></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <input type="range" min="3" max="36" step="3" x-model="loan.tenor" class="flex-1 accent-neon-violet bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                        <input type="number" x-model="loan.tenor" step="3" class="w-20 px-3 py-1.5 text-xs rounded-xl text-white glass-input outline-none text-right font-bold">
                    </div>
                </div>
            </div>

            <!-- BLOCK 2: SAW SCORE SIMULATOR -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] relative overflow-hidden space-y-6">
                <div class="absolute -bottom-24 -left-24 h-48 w-48 rounded-full bg-neon-cyan/5 blur-3xl"></div>

                <div class="flex items-center justify-between pb-2 border-b border-white/[0.04]">
                    <div class="flex items-center gap-2.5 text-white">
                        <i data-lucide="gauge" class="h-5 w-5 text-neon-cyan"></i>
                        <h3 class="font-outfit text-lg font-bold">2. Simulator Pengaruh Kriteria SAW</h3>
                    </div>
                    <button @click="resetSawParams()" class="text-slate-500 hover:text-white transition-all text-xs font-semibold">Reset Parameter</button>
                </div>

                <!-- Parameter 1: Pendapatan -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <div>
                            <span class="text-slate-400 font-semibold">C1: Pendapatan Tetap Bulanan</span>
                            <span class="text-[9px] text-slate-500 block">Bobot Benefit: 35% &bull; Max Ref: 10jt</span>
                        </div>
                        <span class="font-outfit font-bold text-neon-cyan" x-text="formatRupiah(saw.penghasilan)"></span>
                    </div>
                    <input type="range" min="1000000" max="15000000" step="500000" x-model="saw.penghasilan" @input="recalculate()" class="w-full accent-neon-cyan bg-slate-800 h-1 rounded-lg appearance-none cursor-pointer">
                </div>

                <!-- Parameter 2: Umur -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <div>
                            <span class="text-slate-400 font-semibold">C2: Rentang Umur Nasabah</span>
                            <span class="text-[9px] text-slate-500 block">Bobot Cost: 15% &bull; Min Ref: 20 thn</span>
                        </div>
                        <span class="font-outfit font-bold text-white" x-text="saw.umur + ' Tahun'"></span>
                    </div>
                    <input type="range" min="18" max="70" step="1" x-model="saw.umur" @input="recalculate()" class="w-full accent-neon-cyan bg-slate-800 h-1 rounded-lg appearance-none cursor-pointer">
                </div>

                <!-- Parameter 3: Pekerjaan -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <div>
                            <span class="text-slate-400 font-semibold">C3: Status Pekerjaan Utama</span>
                            <span class="text-[9px] text-slate-500 block">Bobot Benefit: 20% &bull; Max Ref: 5</span>
                        </div>
                        <span class="font-outfit font-bold text-white" x-text="jobLabels[saw.pekerjaan]"></span>
                    </div>
                    <input type="range" min="1" max="5" step="1" x-model="saw.pekerjaan" @input="recalculate()" class="w-full accent-neon-cyan bg-slate-800 h-1 rounded-lg appearance-none cursor-pointer">
                </div>

                <!-- Parameter 4: Riwayat Kredit -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <div>
                            <span class="text-slate-400 font-semibold">C4: Skor BI Checking / SLIK OJK</span>
                            <span class="text-[9px] text-slate-500 block">Bobot Benefit: 30% &bull; Max Ref: 100</span>
                        </div>
                        <span class="font-outfit font-bold" :class="saw.riwayat >= 70 ? 'text-neon-emerald' : (saw.riwayat >= 41 ? 'text-amber-400' : 'text-neon-rose')" x-text="saw.riwayat + ' / 100'"></span>
                    </div>
                    <input type="range" min="0" max="100" step="1" x-model="saw.riwayat" @input="recalculate()" class="w-full accent-neon-cyan bg-slate-800 h-1 rounded-lg appearance-none cursor-pointer">
                </div>

            </div>

        </div>

        <!-- Right: Real-time Projection Summary Card -->
        <div class="space-y-6">
            
            <!-- Result Panel 1: Monthly installment calculations -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] relative overflow-hidden space-y-4">
                <div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">ESTIMASI ANGSURAN BULANAN</div>
                
                <div class="space-y-1">
                    <div class="font-outfit text-3xl font-black text-white" x-text="formatRupiah(installment.total)"></div>
                    <div class="text-[10px] text-slate-500 font-medium">Bunga Flat 0.99% per Bulan sudah termasuk</div>
                </div>

                <div class="divide-y divide-white/[0.04] text-xs pt-2">
                    <div class="py-2.5 flex justify-between items-center text-slate-400">
                        <span>Pokok Pinjaman</span>
                        <span class="font-semibold text-white" x-text="formatRupiah(installment.pokok)"></span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center text-slate-400">
                        <span>Bunga Bulanan (0.99%)</span>
                        <span class="font-semibold text-white" x-text="formatRupiah(installment.bunga)"></span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center text-slate-400">
                        <span>Total Pengembalian</span>
                        <span class="font-semibold text-neon-violet" x-text="formatRupiah(installment.totalPengembalian)"></span>
                    </div>
                </div>
            </div>

            <!-- Result Panel 2: Live SAW Score projection -->
            <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] relative overflow-hidden flex flex-col items-center space-y-6">
                <div class="absolute -right-20 -top-20 h-40 w-40 rounded-full bg-neon-cyan/5 blur-2xl"></div>
                <div class="w-full text-slate-400 text-xs font-semibold uppercase tracking-wider text-left">PROYEKSI SKOR SPK SAW</div>

                <!-- Circular score projection meter -->
                <div class="relative flex items-center justify-center my-2">
                    <svg class="w-32 h-32 transform -rotate-90">
                        <circle cx="64" cy="64" r="54" stroke="rgba(255,255,255,0.03)" stroke-width="8" fill="transparent" />
                        <circle cx="64" cy="64" r="54" 
                                :stroke="result.skor >= 0.70 ? '#10b981' : (result.skor >= 0.41 ? '#f59e0b' : '#f43f5e')" 
                                stroke-width="8" fill="transparent" 
                                :stroke-dasharray="2 * Math.PI * 54"
                                :stroke-dashoffset="2 * Math.PI * 54 * (1 - result.skor)"
                                stroke-linecap="round"
                                class="transition-all duration-300 ease-out" />
                    </svg>
                    <div class="absolute flex flex-col items-center justify-center text-center">
                        <span class="font-outfit text-2xl font-black text-white" x-text="result.skor.toFixed(4)"></span>
                        <span class="text-[9px] text-slate-500 font-bold uppercase tracking-wider mt-0.5">Skor Proyeksi</span>
                    </div>
                </div>

                <!-- Status Badges -->
                <div class="w-full space-y-3 pt-3 border-t border-white/[0.04]">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400">Status Kelayakan:</span>
                        <span class="px-2.5 py-0.5 rounded-full font-bold text-[10px]"
                              :class="result.status === 'Disetujui' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-rose-500/10 text-rose-400'"
                              x-text="result.status === 'Disetujui' ? 'LAYAK (Disetujui)' : 'TIDAK LAYAK (Ditolak)'"></span>
                    </div>

                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400">Kategori Risiko:</span>
                        <span class="font-bold" 
                              :class="result.risiko === 'Rendah' ? 'text-neon-emerald' : (result.risiko === 'Sedang' ? 'text-amber-400' : 'text-neon-rose')"
                              x-text="result.risiko"></span>
                    </div>

                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400">Rekomendasi Limit:</span>
                        <span class="font-extrabold text-white font-outfit" x-text="formatRupiah(result.plafon)"></span>
                    </div>
                </div>

                <!-- Apply quick link -->
                <a href="{{ route('nasabah.input') }}" class="w-full py-3 bg-gradient-to-r from-neon-cyan to-blue-600 text-white text-center font-bold font-outfit text-xs rounded-xl shadow-lg shadow-neon-cyan/15 hover:scale-[1.01] active:scale-[0.99] transition-all">
                    Ajukan Sekarang Sesuai Profil &rarr;
                </a>
            </div>

        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    function creditSimulator() {
        return {
            loan: {
                plafon: 10000000,
                tenor: 12,
                rate: 0.0099 // 0.99% flat monthly interest
            },
            saw: {
                penghasilan: 5000000,
                umur: 28,
                pekerjaan: 4, // Swasta tetap
                riwayat: 80
            },
            jobLabels: {
                1: 'Tidak Bekerja / Lainnya (1)',
                2: 'Freelance / Pegawai Kontrak (2)',
                3: 'Wirausaha (3)',
                4: 'Pegawai Swasta Tetap (4)',
                5: 'Aparatur Sipil Negara / BUMN (5)'
            },
            installment: {
                pokok: 0,
                bunga: 0,
                total: 0,
                totalPengembalian: 0
            },
            result: {
                skor: 0,
                status: 'Ditolak',
                risiko: 'Tinggi',
                plafon: 0
            },
            init() {
                // Calculate monthly payment
                this.$watch('loan.plafon', () => this.calcInstallments());
                this.$watch('loan.tenor', () => this.calcInstallments());
                this.calcInstallments();
                this.recalculate();
            },
            calcInstallments() {
                const plafon = parseFloat(this.loan.plafon);
                const tenor = parseFloat(this.loan.tenor);
                const rate = parseFloat(this.loan.rate);

                const pokok = plafon / tenor;
                const bunga = plafon * rate;
                
                this.installment.pokok = pokok;
                this.installment.bunga = bunga;
                this.installment.total = pokok + bunga;
                this.installment.totalPengembalian = (pokok + bunga) * tenor;
            },
            recalculate() {
                // Simple Additive Weighting client-side logic
                const income = parseFloat(this.saw.penghasilan);
                const age = parseFloat(this.saw.umur);
                const job = parseFloat(this.saw.pekerjaan);
                const biScore = parseFloat(this.saw.riwayat);

                // Normalization Matrix R
                const rIncome = income >= 10000000 ? 1.0 : income / 10000000;
                const rAge = age <= 20 ? 1.0 : 20 / age;
                const rJob = job / 5;
                const rRiwayat = biScore / 100;

                // Weighted Sum V
                const vIncome = 0.35 * rIncome;
                const vAge = 0.15 * rAge;
                const vJob = 0.20 * rJob;
                const vRiwayat = 0.30 * rRiwayat;

                const score = vIncome + vAge + vJob + vRiwayat;
                this.result.skor = score;

                // Classification
                this.result.status = score >= 0.70 ? 'Disetujui' : 'Ditolak';

                if (score >= 0.71) {
                    this.result.risiko = 'Rendah';
                } else if (score >= 0.41) {
                    this.result.risiko = 'Sedang';
                } else {
                    this.result.risiko = 'Tinggi';
                }

                // Credit Limit Estimation
                let limit = 0;
                if (this.result.risiko === 'Rendah') {
                    limit = Math.min(income * 4, 50000000);
                } else if (this.result.risiko === 'Sedang') {
                    limit = Math.min(income * 2, 15000000);
                }
                this.result.plafon = Math.floor(limit / 100000) * 100000;
            },
            resetSawParams() {
                this.saw.penghasilan = 5000000;
                this.saw.umur = 28;
                this.saw.pekerjaan = 4;
                this.saw.riwayat = 80;
                this.recalculate();
            },
            formatRupiah(val) {
                return "Rp " + new Intl.NumberFormat('id-ID').format(Math.round(val));
            }
        }
    }
</script>
@endsection
