<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Kredit Premium - @yield('title')</title>
    
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        darkblue: {
                            50: '#f4f6fa',
                            100: '#e9ecf4',
                            200: '#cdd5e6',
                            300: '#a2b1cf',
                            400: '#7088b2',
                            500: '#4c6594',
                            600: '#3a4e76',
                            700: '#2f3e5f',
                            800: '#1b253b',
                            900: '#0e1423',
                            950: '#070a13',
                        },
                        neon: {
                            cyan: '#06b6d4',
                            emerald: '#10b981',
                            violet: '#8b5cf6',
                            rose: '#f43f5e'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Scrollbar & Glassmorphism styles -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #070a13;
            color: #f1f5f9;
        }
        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #070a13;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
        .glass-panel {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .glass-input {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-input:focus {
            border-color: #06b6d4;
            box-shadow: 0 0 10px rgba(6, 182, 212, 0.15);
        }
        .glow-cyan {
            box-shadow: 0 0 25px rgba(6, 182, 212, 0.15);
        }
        .glow-emerald {
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.15);
        }
    </style>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    @yield('head')
</head>
<body class="h-full antialiased text-slate-200 overflow-x-hidden" x-data="{ mobileMenuOpen: false }">

    <!-- Screen Preloader -->
    <div id="preloader" class="fixed inset-0 z-[9999] flex items-center justify-center bg-[#070a13] transition-opacity duration-500">
        <div class="relative flex flex-col items-center">
            <div class="w-16 h-16 border-4 border-slate-800 border-t-neon-cyan rounded-full animate-spin"></div>
            <div class="mt-4 font-outfit text-lg font-semibold tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-neon-cyan to-neon-violet">SPK KREDIT ANALYTICS</div>
        </div>
    </div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 w-full glass-panel border-b border-white/[0.05] transition-all duration-300">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-8">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="flex items-center gap-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-tr from-neon-cyan to-neon-violet shadow-lg shadow-neon-cyan/20">
                            <i data-lucide="trending-up" class="h-6 w-6 text-white"></i>
                        </div>
                        <span class="font-outfit text-xl font-bold tracking-tight text-white">
                            SPK<span class="text-neon-cyan">Kredit</span>
                        </span>
                    </a>

                    <!-- Desktop Nav Menu -->
                    @auth
                    <nav class="hidden md:flex items-center gap-1">
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white/[0.06] text-white' : 'text-slate-400 hover:text-white hover:bg-white/[0.03]' }}">
                                <i data-lucide="layout-dashboard" class="h-4 w-4"></i> Admin Panel
                            </a>
                        @else
                            <a href="{{ route('nasabah.dashboard') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('nasabah.dashboard') ? 'bg-white/[0.06] text-white' : 'text-slate-400 hover:text-white hover:bg-white/[0.03]' }}">
                                <i data-lucide="layout-dashboard" class="h-4 w-4"></i> Dashboard
                            </a>
                            <a href="{{ route('nasabah.input') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('nasabah.input') ? 'bg-white/[0.06] text-white' : 'text-slate-400 hover:text-white hover:bg-white/[0.03]' }}">
                                <i data-lucide="file-text" class="h-4 w-4"></i> Ajukan Kredit
                            </a>
                            <a href="{{ route('nasabah.simulasi') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('nasabah.simulasi') ? 'bg-white/[0.06] text-white' : 'text-slate-400 hover:text-white hover:bg-white/[0.03]' }}">
                                <i data-lucide="calculator" class="h-4 w-4"></i> Simulasi Kredit
                            </a>
                            <a href="{{ route('nasabah.riwayat') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('nasabah.riwayat') ? 'bg-white/[0.06] text-white' : 'text-slate-400 hover:text-white hover:bg-white/[0.03]' }}">
                                <i data-lucide="history" class="h-4 w-4"></i> Riwayat
                            </a>
                        @endif
                    </nav>
                    @endauth
                </div>

                <!-- Right Menu: Actions / User Profile -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <div class="flex items-center gap-3 pl-4 border-l border-white/[0.08]">
                            <div class="text-right">
                                <div class="text-sm font-medium text-white">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-slate-400 capitalize">{{ Auth::user()->role }}</div>
                            </div>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-darkblue-800 border border-white/[0.1] text-neon-cyan font-bold font-outfit shadow-inner">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                            
                            <!-- Logout Button -->
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/[0.05] hover:border-red-500/30 text-slate-400 hover:text-red-400 hover:bg-red-950/20 transition-all" title="Keluar">
                                    <i data-lucide="log-out" class="h-4 w-4"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('welcome') }}" class="px-5 py-2 rounded-xl text-sm font-semibold border border-white/[0.08] text-white hover:bg-white/[0.05] transition-all">
                            Masuk Portal
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center rounded-lg p-2 text-slate-400 hover:bg-slate-800 hover:text-white transition-all">
                        <i data-lucide="menu" class="h-6 w-6" x-show="!mobileMenuOpen"></i>
                        <i data-lucide="x" class="h-6 w-6" x-show="mobileMenuOpen" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden glass-panel border-b border-white/[0.05] px-4 py-3 space-y-2" x-cloak>
            @auth
                <div class="flex items-center gap-3 pb-3 mb-2 border-b border-white/[0.05]">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-darkblue-800 text-neon-cyan font-bold font-outfit">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="text-sm font-medium text-white">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-slate-400 capitalize">{{ Auth::user()->role }}</div>
                    </div>
                </div>
                
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/[0.05] hover:text-white transition-all">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i> Admin Panel
                    </a>
                @else
                    <a href="{{ route('nasabah.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/[0.05] hover:text-white transition-all">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i> Dashboard
                    </a>
                    <a href="{{ route('nasabah.input') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/[0.05] hover:text-white transition-all">
                        <i data-lucide="file-text" class="h-4 w-4"></i> Ajukan Kredit
                    </a>
                    <a href="{{ route('nasabah.simulasi') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/[0.05] hover:text-white transition-all">
                        <i data-lucide="calculator" class="h-4 w-4"></i> Simulasi Kredit
                    </a>
                    <a href="{{ route('nasabah.riwayat') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/[0.05] hover:text-white transition-all">
                        <i data-lucide="history" class="h-4 w-4"></i> Riwayat Pengajuan
                    </a>
                @endif
                
                <form action="{{ route('logout') }}" method="POST" class="m-0 pt-2 border-t border-white/[0.05]">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-red-400 hover:bg-red-950/20 transition-all">
                        <i data-lucide="log-out" class="h-4 w-4"></i> Keluar Akun
                    </button>
                </form>
            @else
                <a href="{{ route('welcome') }}" class="flex w-full justify-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-neon-cyan to-neon-violet text-white">
                    Masuk Portal
                </a>
            @endauth
        </div>
    </header>

    <!-- Main Container -->
    <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 min-h-[calc(100vh-4rem-3rem)]">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="w-full py-4 border-t border-white/[0.03] bg-[#05070f] text-center text-xs text-slate-500">
        <div class="mx-auto max-w-7xl px-4 flex flex-col sm:flex-row justify-between items-center gap-2">
            <div>&copy; 2026 SPK Kredit Premium. Hak Cipta Dilindungi.</div>
            <div class="flex items-center gap-4">
                <span class="text-slate-600">v2.0 Fintech Core</span>
            </div>
        </div>
    </footer>

    <!-- Interactive Toast Notification Stack -->
    <div id="toast-stack" x-data="toastManager()" class="fixed top-6 right-6 z-50 flex flex-col gap-3 w-full max-w-sm pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="toast.show" 
                 x-transition:enter="transition ease-out duration-300 transform" 
                 x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4" 
                 x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" 
                 x-transition:leave="transition ease-in duration-200 transform" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0 translate-y-2" 
                 class="w-full glass-panel pointer-events-auto rounded-2xl p-4 shadow-xl border flex items-start gap-3"
                 :class="{
                     'border-emerald-500/20 bg-emerald-950/20 text-slate-100 shadow-emerald-950/10': toast.type === 'success',
                     'border-rose-500/20 bg-rose-950/20 text-slate-100 shadow-rose-950/10': toast.type === 'error',
                     'border-cyan-500/20 bg-cyan-950/20 text-slate-100 shadow-cyan-950/10': toast.type === 'info',
                     'border-amber-500/20 bg-amber-950/20 text-slate-100 shadow-amber-950/10': toast.type === 'warning'
                 }">
                <!-- Icon -->
                <div class="flex-shrink-0 mt-0.5">
                    <template x-if="toast.type === 'success'">
                        <i data-lucide="check-circle" class="h-5 w-5 text-emerald-400"></i>
                    </template>
                    <template x-if="toast.type === 'error'">
                        <i data-lucide="alert-triangle" class="h-5 w-5 text-rose-400"></i>
                    </template>
                    <template x-if="toast.type === 'info'">
                        <i data-lucide="info" class="h-5 w-5 text-cyan-400"></i>
                    </template>
                    <template x-if="toast.type === 'warning'">
                        <i data-lucide="alert-circle" class="h-5 w-5 text-amber-400"></i>
                    </template>
                </div>
                
                <!-- Content -->
                <div class="flex-1">
                    <div class="text-sm font-semibold font-outfit" x-text="toast.title"></div>
                    <div class="text-xs mt-1 text-slate-400" x-text="toast.message"></div>
                </div>

                <!-- Close Button -->
                <button @click="remove(toast.id)" class="text-slate-400 hover:text-white transition-all flex-shrink-0">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        </template>
    </div>

    <!-- Scripts -->
    <script>
        // Smoothly fade out the loader on DOMContentLoaded
        document.addEventListener('DOMContentLoaded', () => {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.classList.add('opacity-0');
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }
            
            // Initialize Lucide Icons
            lucide.createIcons();
        });

        // Alpine.js Toast Manager
        function toastManager() {
            return {
                toasts: [],
                init() {
                    // Check for session flash messages
                    @if (session('success'))
                        this.add('success', 'Berhasil', '{{ session("success") }}');
                    @endif
                    
                    @if (session('error'))
                        this.add('error', 'Gagal', '{{ session("error") }}');
                    @endif

                    @if ($errors->any())
                        this.add('error', 'Validasi Gagal', '{{ $errors->first() }}');
                    @endif
                },
                add(type, title, message) {
                    const id = Date.now() + Math.random().toString(36).substr(2, 9);
                    this.toasts.push({
                        id,
                        type,
                        title,
                        message,
                        show: true
                    });
                    
                    // Re-draw icons inside toasts
                    setTimeout(() => {
                        lucide.createIcons();
                    }, 50);

                    // Auto dismiss after 5 seconds
                    setTimeout(() => {
                        this.remove(id);
                    }, 5000);
                },
                remove(id) {
                    const index = this.toasts.findIndex(t => t.id === id);
                    if (index !== -1) {
                        this.toasts[index].show = false;
                        setTimeout(() => {
                            this.toasts = this.toasts.filter(t => t.id !== id);
                        }, 300);
                    }
                }
            }
        }
    </script>
    
    @yield('scripts')
</body>
</html>
