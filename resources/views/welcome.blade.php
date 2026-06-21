@extends('layouts.app')

@section('title', 'Analisis Risiko Kredit Terbaik')

@section('content')
<div class="relative overflow-hidden py-12 sm:py-16 lg:py-24">
    <!-- Ambient glowing lights -->
    <div class="absolute -top-40 -left-40 h-[600px] w-[600px] rounded-full bg-neon-cyan/10 blur-[120px] pointer-events-none"></div>
    <div class="absolute top-1/2 -right-40 h-[500px] w-[500px] rounded-full bg-neon-violet/10 blur-[100px] pointer-events-none"></div>

    <div class="relative flex flex-col lg:flex-row items-center justify-between gap-16">
        
        <!-- Left: Hero Text & Call to Actions -->
        <div class="flex-1 text-center lg:text-left space-y-8 max-w-2xl">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full glass-panel text-neon-cyan text-xs font-semibold tracking-wide uppercase border-white/[0.08]">
                <span class="flex h-2 w-2 rounded-full bg-neon-cyan animate-ping"></span>
                Fintech SPK Core Engine v2.0
            </div>
            
            <h1 class="font-outfit text-5xl sm:text-6xl font-extrabold tracking-tight leading-none text-white">
                Analisis Kredit Cepat, <br class="hidden sm:inline">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-neon-cyan via-blue-500 to-neon-violet">Adil & Transparan</span>
            </h1>
            
            <p class="text-slate-400 text-lg leading-relaxed max-w-xl mx-auto lg:mx-0">
                Gunakan kecanggihan metode <strong class="text-slate-200">Simple Additive Weighting (SAW)</strong> untuk memproses kelayakan kredit Anda secara otomatis. Dapatkan limit kredit hingga <strong class="text-white">Rp 50 Juta</strong> hanya dalam hitungan detik.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                <button onclick="openWelcomeModal('registerModal')" class="w-full sm:w-auto flex items-center justify-center gap-3 px-8 py-4 bg-gradient-to-r from-neon-cyan to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-bold font-outfit rounded-2xl shadow-lg shadow-neon-cyan/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300">
                    <i data-lucide="user-plus" class="h-5 w-5"></i>
                    <span>Buka Akun Sekarang</span>
                </button>
                <button onclick="openWelcomeModal('loginStep1Modal')" class="w-full sm:w-auto flex items-center justify-center gap-3 px-8 py-4 glass-panel border border-white/[0.08] hover:bg-white/[0.08] text-white font-semibold font-outfit rounded-2xl transition-all duration-300">
                    <i data-lucide="log-in" class="h-5 w-5 text-neon-cyan"></i>
                    <span>Masuk ke Akun</span>
                </button>
            </div>

            <!-- Mini statistics block -->
            <div class="grid grid-cols-3 gap-6 pt-8 border-t border-white/[0.06] text-center lg:text-left">
                <div>
                    <div class="font-outfit text-2xl font-bold text-white">0.3 Detik</div>
                    <div class="text-xs text-slate-500 mt-1">Analisis Cepat</div>
                </div>
                <div>
                    <div class="font-outfit text-2xl font-bold text-white">99.8%</div>
                    <div class="text-xs text-slate-500 mt-1">Akurasi SPK SAW</div>
                </div>
                <div>
                    <div class="font-outfit text-2xl font-bold text-white">Rp 2.4T+</div>
                    <div class="text-xs text-slate-500 mt-1">Total Limit Rilis</div>
                </div>
            </div>
        </div>

        <!-- Right: Animated Mockup Card / Visual Grid -->
        <div class="flex-1 w-full max-w-md lg:max-w-lg relative">
            <div class="absolute -inset-0.5 rounded-3xl bg-gradient-to-r from-neon-cyan to-neon-violet opacity-30 blur-[20px] pointer-events-none animate-pulse"></div>
            
            <div class="relative glass-panel rounded-3xl p-6 border border-white/[0.08] space-y-6">
                <!-- Top Visa-style card representation -->
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0c1833] via-slate-900 to-[#120a2b] p-6 border border-white/[0.1] shadow-2xl">
                    <div class="absolute -right-10 -bottom-10 h-40 w-40 rounded-full bg-neon-cyan/20 blur-2xl"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-xs text-slate-400 font-medium">Estimasi Limit Anda</div>
                            <div class="font-outfit text-3xl font-extrabold text-white mt-1">Rp 50.000.000</div>
                        </div>
                        <i data-lucide="credit-card" class="h-8 w-8 text-neon-cyan"></i>
                    </div>
                    
                    <div class="mt-10 flex justify-between items-end">
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase tracking-widest">Kredit Skor SAW</div>
                            <div class="font-outfit text-sm font-semibold text-neon-emerald flex items-center gap-1.5 mt-0.5">
                                <span class="h-1.5 w-1.5 rounded-full bg-neon-emerald"></span> 0.9412 (Sangat Layak)
                            </div>
                        </div>
                        <div class="text-[10px] text-slate-500 uppercase font-mono tracking-widest">VISA GOLD</div>
                    </div>
                </div>

                <!-- Simulation mini slider visualization -->
                <div class="space-y-4">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400">Parameter Kriteria Utama</span>
                        <span class="text-neon-cyan hover:underline cursor-pointer flex items-center gap-1">Pelajari Formula <i data-lucide="chevron-right" class="h-3 w-3"></i></span>
                    </div>

                    <div class="space-y-3">
                        <div class="p-3 bg-white/[0.02] border border-white/[0.05] rounded-xl flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="p-2 rounded-lg bg-blue-500/10 text-blue-400">
                                    <i data-lucide="wallet" class="h-4 w-4"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-200">Pendapatan Tetap</div>
                                    <div class="text-[10px] text-slate-500">Bobot Benefit: 35%</div>
                                </div>
                            </div>
                            <div class="font-outfit text-xs font-bold text-white">Rp 10.000.000 Max</div>
                        </div>

                        <div class="p-3 bg-white/[0.02] border border-white/[0.05] rounded-xl flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="p-2 rounded-lg bg-emerald-500/10 text-emerald-400">
                                    <i data-lucide="shield-check" class="h-4 w-4"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-200">BI Checking (SLIK)</div>
                                    <div class="text-[10px] text-slate-500">Bobot Benefit: 30%</div>
                                </div>
                            </div>
                            <div class="font-outfit text-xs font-bold text-white">100/100 Skor Maksimal</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- =======================================
     MODALS BLOCK (Tailwind & Alpine)
     ======================================= -->

<!-- Register Modal -->
<div id="registerModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
    <div class="w-full max-w-md glass-panel rounded-3xl border border-white/[0.08] shadow-2xl relative overflow-hidden transition-all duration-300">
        <div class="p-6 sm:p-8 space-y-6">
            <!-- Close Button -->
            <button class="absolute top-5 right-5 text-slate-400 hover:text-white transition-all" onclick="closeWelcomeModal('registerModal')">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
            
            <div class="text-center space-y-2">
                <h2 class="font-outfit text-2xl font-extrabold text-white">Buka Akun Kredit Anda</h2>
                <p class="text-xs text-slate-400">Isi form berikut untuk mendaftarkan akun nasabah baru.</p>
            </div>
            
            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4 m-0">
                @csrf
                <div class="space-y-1">
                    <label class="text-xs text-slate-400 font-medium">Nama Lengkap Sesuai KTP</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 pointer-events-none">
                            <i data-lucide="user" class="h-4.5 w-4.5"></i>
                        </span>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Lengkap" class="w-full pl-10 pr-4 py-3 text-sm rounded-xl text-white glass-input outline-none transition-all placeholder-slate-600">
                    </div>
                    @error('name')<span class="text-[10px] text-rose-400 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="h-3 w-3"></i> {{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="text-xs text-slate-400 font-medium">Nomor Telepon Aktif</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 pointer-events-none">
                            <i data-lucide="phone" class="h-4.5 w-4.5"></i>
                        </span>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 081234567890" class="w-full pl-10 pr-4 py-3 text-sm rounded-xl text-white glass-input outline-none transition-all placeholder-slate-600">
                    </div>
                    @error('phone')<span class="text-[10px] text-rose-400 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="h-3 w-3"></i> {{ $message }}</span>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs text-slate-400 font-medium">Kata Sandi</label>
                        <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full px-4 py-3 text-sm rounded-xl text-white glass-input outline-none transition-all placeholder-slate-600">
                        @error('password')<span class="text-[10px] text-rose-400 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="h-3 w-3"></i> {{ $message }}</span>@enderror
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs text-slate-400 font-medium">Ulangi Sandi</label>
                        <input type="password" name="password_confirmation" required placeholder="Konfirmasi sandi" class="w-full px-4 py-3 text-sm rounded-xl text-white glass-input outline-none transition-all placeholder-slate-600">
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-neon-cyan to-blue-600 text-white font-bold font-outfit text-sm rounded-xl shadow-lg shadow-neon-cyan/15 hover:scale-[1.01] active:scale-[0.99] transition-all mt-4">
                    Buat Akun Sekarang
                </button>
            </form>
            
            <div class="text-center pt-2 border-t border-white/[0.04]">
                <button type="button" class="text-xs text-slate-400 hover:text-white transition-all underline" onclick="closeWelcomeModal('registerModal'); openWelcomeModal('loginStep1Modal')">
                    Sudah punya akun? Masuk
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Login Step 1 Modal (Input Phone) -->
<div id="loginStep1Modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
    <div class="w-full max-w-md glass-panel rounded-3xl border border-white/[0.08] shadow-2xl relative overflow-hidden transition-all duration-300">
        <div class="p-6 sm:p-8 space-y-6">
            <!-- Close Button -->
            <button class="absolute top-5 right-5 text-slate-400 hover:text-white transition-all" onclick="closeWelcomeModal('loginStep1Modal')">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
            
            <div class="text-center space-y-2">
                <h2 class="font-outfit text-2xl font-extrabold text-white">Selamat Datang Kembali</h2>
                <p class="text-xs text-slate-400">Masukkan nomor telepon terdaftar Anda untuk memulai analisis kelayakan.</p>
            </div>
            
            <form action="{{ route('login.step1.submit') }}" method="POST" class="space-y-4 m-0">
                @csrf
                <div class="space-y-1">
                    <label class="text-xs text-slate-400 font-medium">Nomor Telepon Terdaftar</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 pointer-events-none">
                            <i data-lucide="phone" class="h-4.5 w-4.5"></i>
                        </span>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 081234567890" class="w-full pl-10 pr-4 py-3.5 text-sm rounded-xl text-white glass-input outline-none transition-all placeholder-slate-600">
                    </div>
                    @error('phone')<span class="text-[10px] text-rose-400 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="h-3 w-3"></i> {{ $message }}</span>@enderror
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-neon-cyan to-blue-600 text-white font-bold font-outfit text-sm rounded-xl shadow-lg shadow-neon-cyan/15 hover:scale-[1.01] active:scale-[0.99] transition-all mt-4">
                    Lanjutkan <i data-lucide="arrow-right" class="inline h-4 w-4 ml-1"></i>
                </button>
                
                <div class="flex flex-col gap-2.5 pt-4 text-center border-t border-white/[0.04]">
                    <a href="{{ route('forgot.password') }}" class="text-xs text-neon-cyan hover:underline transition-all">Lupa Kata Sandi?</a>
                    <button type="button" class="text-xs text-slate-400 hover:text-white transition-all underline" onclick="closeWelcomeModal('loginStep1Modal'); openWelcomeModal('registerModal')">
                        Belum punya akun? Buka akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Login Step 2 Modal (Input Password) -->
<div id="loginStep2Modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
    <div class="w-full max-w-md glass-panel rounded-3xl border border-white/[0.08] shadow-2xl relative overflow-hidden transition-all duration-300">
        <div class="p-6 sm:p-8 space-y-6">
            <!-- Close Button -->
            <button class="absolute top-5 right-5 text-slate-400 hover:text-white transition-all" onclick="closeWelcomeModal('loginStep2Modal')">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
            
            <div class="text-center space-y-2">
                <h2 class="font-outfit text-2xl font-extrabold text-white">Masukkan Kata Sandi</h2>
                <p class="text-xs text-slate-400">Langkah terakhir, masukkan kata sandi akun Anda.</p>
            </div>
            
            @if(isset($user))
            <div class="p-4 bg-white/[0.02] border border-white/[0.05] rounded-2xl flex flex-col items-center justify-center text-center gap-1.5">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-neon-cyan/15 text-neon-cyan font-bold font-outfit border border-neon-cyan/25">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <div class="text-sm font-semibold text-white">{{ $user->name }}</div>
                    <div class="text-[10px] text-slate-400">{{ $user->phone }}</div>
                </div>
            </div>
            @endif
            
            <form action="{{ route('login.step2.submit') }}" method="POST" class="space-y-4 m-0">
                @csrf
                <div class="space-y-1">
                    <label class="text-xs text-slate-400 font-medium">Kata Sandi Anda</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 pointer-events-none">
                            <i data-lucide="lock" class="h-4.5 w-4.5"></i>
                        </span>
                        <input type="password" name="password" required placeholder="Ketik kata sandi" autofocus autocomplete="off" class="w-full pl-10 pr-4 py-3.5 text-sm rounded-xl text-white glass-input outline-none transition-all placeholder-slate-600">
                    </div>
                    @error('password')<span class="text-[10px] text-rose-400 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="h-3 w-3"></i> {{ $message }}</span>@enderror
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-neon-cyan to-blue-600 text-white font-bold font-outfit text-sm rounded-xl shadow-lg shadow-neon-cyan/15 hover:scale-[1.01] active:scale-[0.99] transition-all mt-4">
                    Masuk ke Dashboard <i data-lucide="log-in" class="inline h-4 w-4 ml-1"></i>
                </button>
                
                <div class="text-center pt-4 border-t border-white/[0.04]">
                    <a href="{{ route('forgot.password') }}" class="text-xs text-neon-cyan hover:underline transition-all">Lupa Kata Sandi?</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openWelcomeModal(id) {
        document.querySelectorAll('.fixed.inset-0.z-50').forEach(el => {
            el.classList.add('hidden');
        });
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            // Re-render Lucide icons in case they loaded dynamically
            lucide.createIcons();
        }
    }

    function closeModalWelcome(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    // Export closeWelcomeModal globally
    window.closeWelcomeModal = closeModalWelcome;
    window.openWelcomeModal = openWelcomeModal;

    document.addEventListener('DOMContentLoaded', () => {
        @if(session('modal') === 'register' || $errors->has('name') || ($errors->has('phone') && !session('modal')))
            openWelcomeModal('registerModal');
        @elseif(session('modal') === 'login_step1')
            openWelcomeModal('loginStep1Modal');
        @elseif(session('modal') === 'login_step2' || $errors->has('password'))
            openWelcomeModal('loginStep2Modal');
        @endif
    });
</script>
@endsection
