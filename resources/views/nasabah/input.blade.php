@extends('layouts.app')

@section('title', 'Ajukan Penilaian Risiko Kredit')

@section('content')
<div class="max-w-3xl mx-auto space-y-8" x-data="multiStepForm()">
    <!-- Page Header & Steps Tracker -->
    <div class="text-center space-y-4">
        <h1 class="font-outfit text-3xl font-extrabold text-white">Formulir Penilaian Risiko Kredit</h1>
        <p class="text-slate-400 text-sm max-w-md mx-auto">Lengkapi data profil keuangan Anda di bawah ini secara akurat untuk menganalisis kelayakan kredit Anda.</p>
        
        <!-- Step Indicator bar -->
        <div class="flex items-center justify-between max-w-lg mx-auto pt-4 relative">
            <div class="absolute top-8 left-4 right-4 h-0.5 bg-slate-800 pointer-events-none"></div>
            <!-- Active indicator line -->
            <div class="absolute top-8 left-4 h-0.5 bg-gradient-to-r from-neon-cyan to-neon-violet pointer-events-none transition-all duration-300"
                 :style="'width: ' + ((step - 1) * 50) + '%'"></div>

            <!-- Bullet 1 -->
            <button @click="goToStep(1)" class="flex flex-col items-center gap-2 relative z-10 focus:outline-none">
                <div class="h-8 w-8 rounded-full flex items-center justify-center font-bold text-xs border transition-all duration-300"
                     :class="step >= 1 ? 'bg-neon-cyan border-neon-cyan text-slate-950 shadow-lg shadow-neon-cyan/20' : 'bg-slate-900 border-slate-700 text-slate-400'">
                    1
                </div>
                <span class="text-[10px] font-semibold uppercase tracking-wider transition-colors duration-300" :class="step >= 1 ? 'text-white' : 'text-slate-500'">Profil</span>
            </button>

            <!-- Bullet 2 -->
            <button @click="goToStep(2)" :disabled="!validateStep(1)" class="flex flex-col items-center gap-2 relative z-10 focus:outline-none disabled:opacity-50">
                <div class="h-8 w-8 rounded-full flex items-center justify-center font-bold text-xs border transition-all duration-300"
                     :class="step >= 2 ? 'bg-neon-cyan border-neon-cyan text-slate-950 shadow-lg shadow-neon-cyan/20' : 'bg-slate-900 border-slate-700 text-slate-400'">
                    2
                </div>
                <span class="text-[10px] font-semibold uppercase tracking-wider transition-colors duration-300" :class="step >= 2 ? 'text-white' : 'text-slate-500'">Keuangan</span>
            </button>

            <!-- Bullet 3 -->
            <button @click="goToStep(3)" :disabled="!validateStep(1) || !validateStep(2)" class="flex flex-col items-center gap-2 relative z-10 focus:outline-none disabled:opacity-50">
                <div class="h-8 w-8 rounded-full flex items-center justify-center font-bold text-xs border transition-all duration-300"
                     :class="step >= 3 ? 'bg-neon-cyan border-neon-cyan text-slate-950 shadow-lg shadow-neon-cyan/20' : 'bg-slate-900 border-slate-700 text-slate-400'">
                    3
                </div>
                <span class="text-[10px] font-semibold uppercase tracking-wider transition-colors duration-300" :class="step >= 3 ? 'text-white' : 'text-slate-500'">Dokumen</span>
            </button>
        </div>
    </div>

    <!-- Form Container -->
    <div class="glass-panel rounded-3xl border border-white/[0.08] p-6 sm:p-8 relative overflow-hidden">
        <div class="absolute -top-32 -left-32 h-64 w-64 rounded-full bg-neon-cyan/5 blur-3xl pointer-events-none"></div>

        <form action="{{ route('nasabah.hitung') }}" method="POST" enctype="multipart/form-data" class="space-y-6 m-0" @submit="submitForm($event)">
            @csrf

            <!-- STEP 1: PERSONAL & EMPLOYMENT -->
            <div x-show="step === 1" x-transition class="space-y-5">
                <div class="flex items-center gap-2.5 pb-2 border-b border-white/[0.04] text-white">
                    <i data-lucide="user" class="h-5 w-5 text-neon-cyan"></i>
                    <h3 class="font-outfit text-lg font-bold">Identitas Diri & Pekerjaan</h3>
                </div>

                <div class="space-y-1">
                    <label class="text-xs text-slate-400 font-semibold">Nama Lengkap Sesuai KTP</label>
                    <input type="text" name="nama" x-model="formData.nama" required placeholder="Nama Lengkap" class="w-full px-4 py-3 text-sm rounded-xl text-white glass-input outline-none transition-all">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs text-slate-400 font-semibold">Umur (Tahun)</label>
                        <input type="number" name="umur" x-model="formData.umur" required min="18" max="100" placeholder="Contoh: 28" class="w-full px-4 py-3 text-sm rounded-xl text-white glass-input outline-none transition-all">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs text-slate-400 font-semibold">Pekerjaan Saat Ini</label>
                        <select name="pekerjaan" x-model="formData.pekerjaan" required class="w-full px-4 py-3 text-sm rounded-xl text-white glass-input outline-none transition-all">
                            <option value="" disabled selected>-- Pilih Jenis Pekerjaan --</option>
                            <option value="5">Aparatur Sipil Negara (PNS) / Pegawai BUMN</option>
                            <option value="4">Pegawai Swasta Tetap</option>
                            <option value="3">Wirausaha / Pemilik Usaha</option>
                            <option value="2">Pegawai Kontrak / Freelancer</option>
                            <option value="1">Lainnya / Tidak Bekerja</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- STEP 2: FINANCIALS & BI CHECKING -->
            <div x-show="step === 2" x-transition class="space-y-5" x-cloak>
                <div class="flex items-center gap-2.5 pb-2 border-b border-white/[0.04] text-white">
                    <i data-lucide="wallet" class="h-5 w-5 text-neon-cyan"></i>
                    <h3 class="font-outfit text-lg font-bold">Profil Finansial & Riwayat Kredit</h3>
                </div>

                <!-- Income Slider + Input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <label class="text-slate-400 font-semibold">Pendapatan Tetap Bulanan (Rupiah)</label>
                        <span class="font-outfit font-bold text-neon-cyan" x-text="formatRupiah(formData.penghasilan)"></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <input type="range" min="1000000" max="20000000" step="500000" x-model="formData.penghasilan" class="flex-1 accent-neon-cyan bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                        <input type="number" name="penghasilan" x-model="formData.penghasilan" min="500000" required class="w-36 px-3 py-2 text-xs rounded-xl text-white glass-input outline-none text-right font-semibold">
                    </div>
                </div>

                <!-- Nominal Pengajuan Slider + Input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <label class="text-slate-400 font-semibold">Nominal Pengajuan Pinjaman (Rupiah)</label>
                        <span class="font-outfit font-bold text-neon-cyan" x-text="formatRupiah(formData.nominal_pengajuan)"></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <input type="range" min="1000000" max="50000000" step="1000000" x-model="formData.nominal_pengajuan" class="flex-1 accent-neon-cyan bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                        <input type="number" name="nominal_pengajuan" x-model="formData.nominal_pengajuan" min="1000000" required class="w-36 px-3 py-2 text-xs rounded-xl text-white glass-input outline-none text-right font-semibold">
                    </div>
                </div>

                <!-- Tenor Slider + Input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <label class="text-slate-400 font-semibold">Jangka Waktu (Tenor - Bulan)</label>
                        <span class="font-outfit font-bold text-white" x-text="formData.tenor + ' Bulan'"></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <input type="range" min="3" max="36" step="3" x-model="formData.tenor" class="flex-1 accent-neon-cyan bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                        <input type="number" name="tenor" x-model="formData.tenor" min="3" max="36" required class="w-24 px-3 py-2 text-xs rounded-xl text-white glass-input outline-none text-right font-semibold">
                    </div>
                </div>

                <!-- BI Checking (SLIK) slider + input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <label class="text-slate-400 font-semibold">Riwayat Kredit (Skor BI Checking 0 - 100)</label>
                        <span class="font-outfit font-bold" :class="formData.riwayat_kredit >= 70 ? 'text-neon-emerald' : (formData.riwayat_kredit >= 41 ? 'text-amber-400' : 'text-neon-rose')" x-text="formData.riwayat_kredit + ' / 100'"></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <input type="range" min="0" max="100" step="1" x-model="formData.riwayat_kredit" class="flex-1 accent-neon-cyan bg-slate-800 h-1.5 rounded-lg appearance-none cursor-pointer">
                        <input type="number" name="riwayat_kredit" x-model="formData.riwayat_kredit" min="0" max="100" required class="w-24 px-3 py-2 text-xs rounded-xl text-white glass-input outline-none text-right font-semibold">
                    </div>
                    <p class="text-[10px] text-slate-500 leading-normal">
                        Skor BI Checking mengindikasikan rekam jejak kelancaran pembayaran cicilan Anda di masa lalu. (Skor tinggi = Sangat Lancar, Skor rendah = Macet).
                    </p>
                </div>
            </div>

            <!-- STEP 3: DOCUMENT UPLOAD -->
            <div x-show="step === 3" x-transition class="space-y-6" x-cloak>
                <div class="flex items-center gap-2.5 pb-2 border-b border-white/[0.04] text-white">
                    <i data-lucide="files" class="h-5 w-5 text-neon-cyan"></i>
                    <h3 class="font-outfit text-lg font-bold">Dokumen Kelengkapan Pengajuan</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- KTP Upload Dropzone -->
                    <div class="space-y-2">
                        <label class="text-xs text-slate-400 font-semibold">Foto KTP Sesuai Identitas</label>
                        <div class="relative group border-2 border-dashed border-white/[0.08] hover:border-neon-cyan/40 bg-white/[0.01] rounded-2xl p-4 flex flex-col items-center justify-center text-center cursor-pointer min-h-[160px] transition-all"
                             @click="$refs.ktpInput.click()">
                            <input type="file" name="ktp" x-ref="ktpInput" accept="image/*" class="hidden" @change="previewImage($event, 'ktp')">
                            
                            <template x-if="!previews.ktp">
                                <div class="space-y-2">
                                    <i data-lucide="credit-card" class="h-8 w-8 text-slate-500 mx-auto group-hover:text-neon-cyan transition-colors"></i>
                                    <div class="text-[10px] font-semibold text-slate-300">Pilih atau Seret Foto KTP</div>
                                    <div class="text-[9px] text-slate-500">Maks. file 2MB</div>
                                </div>
                            </template>
                            <template x-if="previews.ktp">
                                <div class="relative w-full h-28 rounded-lg overflow-hidden border border-white/[0.1]">
                                    <img :src="previews.ktp" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white text-[10px] font-bold">Ubah Foto</div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Slip Gaji Upload Dropzone -->
                    <div class="space-y-2">
                        <label class="text-xs text-slate-400 font-semibold">Foto Slip Gaji 3 Bulan Terakhir</label>
                        <div class="relative group border-2 border-dashed border-white/[0.08] hover:border-neon-cyan/40 bg-white/[0.01] rounded-2xl p-4 flex flex-col items-center justify-center text-center cursor-pointer min-h-[160px] transition-all"
                             @click="$refs.slipInput.click()">
                            <input type="file" name="slip_gaji" x-ref="slipInput" accept="image/*" class="hidden" @change="previewImage($event, 'slip_gaji')">
                            
                            <template x-if="!previews.slip_gaji">
                                <div class="space-y-2">
                                    <i data-lucide="file-spreadsheet" class="h-8 w-8 text-slate-500 mx-auto group-hover:text-neon-cyan transition-colors"></i>
                                    <div class="text-[10px] font-semibold text-slate-300">Pilih atau Seret Slip Gaji</div>
                                    <div class="text-[9px] text-slate-500">Maks. file 2MB</div>
                                </div>
                            </template>
                            <template x-if="previews.slip_gaji">
                                <div class="relative w-full h-28 rounded-lg overflow-hidden border border-white/[0.1]">
                                    <img :src="previews.slip_gaji" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white text-[10px] font-bold">Ubah Foto</div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Selfie Upload Dropzone -->
                    <div class="space-y-2">
                        <label class="text-xs text-slate-400 font-semibold">Foto Selfie Memegang KTP</label>
                        <div class="relative group border-2 border-dashed border-white/[0.08] hover:border-neon-cyan/40 bg-white/[0.01] rounded-2xl p-4 flex flex-col items-center justify-center text-center cursor-pointer min-h-[160px] transition-all"
                             @click="$refs.selfieInput.click()">
                            <input type="file" name="selfie" x-ref="selfieInput" accept="image/*" class="hidden" @change="previewImage($event, 'selfie')">
                            
                            <template x-if="!previews.selfie">
                                <div class="space-y-2">
                                    <i data-lucide="camera" class="h-8 w-8 text-slate-500 mx-auto group-hover:text-neon-cyan transition-colors"></i>
                                    <div class="text-[10px] font-semibold text-slate-300">Pilih atau Seret Foto Selfie</div>
                                    <div class="text-[9px] text-slate-500">Maks. file 2MB</div>
                                </div>
                            </template>
                            <template x-if="previews.selfie">
                                <div class="relative w-full h-28 rounded-lg overflow-hidden border border-white/[0.1]">
                                    <img :src="previews.selfie" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white text-[10px] font-bold">Ubah Foto</div>
                                </div>
                            </template>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer: Navigation Buttons inside card -->
            <div class="flex items-center justify-between pt-6 border-t border-white/[0.04]">
                <button type="button" x-show="step > 1" @click="prevStep()" class="flex items-center gap-2 px-5 py-2.5 rounded-xl border border-white/[0.08] hover:bg-white/[0.05] text-xs font-semibold font-outfit text-white transition-all">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i> Sebelumnya
                </button>
                <div x-show="step === 1"></div> <!-- Spacer if at step 1 -->

                <button type="button" x-show="step < 3" @click="nextStep()" :disabled="!validateStep(step)" class="flex items-center gap-2 px-6 py-2.5 bg-white text-slate-950 hover:bg-slate-200 disabled:opacity-50 disabled:pointer-events-none text-xs font-bold font-outfit rounded-xl transition-all">
                    Berikutnya <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </button>

                <!-- Glowing submit button on step 3 -->
                <button type="submit" x-show="step === 3" :disabled="submitting || !validateStep(3)" class="flex items-center justify-center gap-2.5 px-8 py-3.5 bg-gradient-to-r from-neon-cyan to-blue-600 hover:from-cyan-400 hover:to-blue-500 disabled:opacity-50 disabled:pointer-events-none text-xs font-bold font-outfit rounded-xl text-white shadow-lg shadow-neon-cyan/20 transition-all">
                    <span x-show="!submitting" class="flex items-center gap-2">Mulai Hitung SAW <i data-lucide="zap" class="h-4.5 w-4.5"></i></span>
                    <span x-show="submitting" class="flex items-center gap-2"><div class="h-4 w-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div> Memproses...</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function multiStepForm() {
        return {
            step: 1,
            submitting: false,
            formData: {
                nama: "{{ old('nama', Auth::user()->name) }}",
                umur: "{{ old('umur') }}",
                pekerjaan: "{{ old('pekerjaan') }}",
                penghasilan: 5000000,
                riwayat_kredit: 80,
                nominal_pengajuan: 10000000,
                tenor: 12
            },
            previews: {
                ktp: null,
                slip_gaji: null,
                selfie: null
            },
            goToStep(val) {
                if (val < this.step) {
                    this.step = val;
                } else if (val === 2 && this.validateStep(1)) {
                    this.step = 2;
                } else if (val === 3 && this.validateStep(1) && this.validateStep(2)) {
                    this.step = 3;
                }
                setTimeout(() => { lucide.createIcons(); }, 50);
            },
            nextStep() {
                if (this.step < 3 && this.validateStep(this.step)) {
                    this.step++;
                    setTimeout(() => { lucide.createIcons(); }, 50);
                }
            },
            prevStep() {
                if (this.step > 1) {
                    this.step--;
                    setTimeout(() => { lucide.createIcons(); }, 50);
                }
            },
            validateStep(currentStep) {
                if (currentStep === 1) {
                    return this.formData.nama.trim() !== '' && 
                           this.formData.umur !== '' && 
                           parseInt(this.formData.umur) >= 18 && 
                           this.formData.pekerjaan !== '';
                }
                if (currentStep === 2) {
                    return this.formData.penghasilan >= 500000 && 
                           this.formData.riwayat_kredit !== '' && 
                           this.formData.riwayat_kredit >= 0 && 
                           this.formData.riwayat_kredit <= 100 &&
                           this.formData.nominal_pengajuan >= 1000000 &&
                           this.formData.tenor >= 3 &&
                           this.formData.tenor <= 36;
                }
                if (currentStep === 3) {
                    return this.previews.ktp !== null && 
                           this.previews.slip_gaji !== null && 
                           this.previews.selfie !== null;
                }
                return false;
            },
            previewImage(event, field) {
                const file = event.target.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file maksimal adalah 2MB');
                        event.target.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.previews[field] = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            },
            formatRupiah(val) {
                return "Rp " + new Intl.NumberFormat('id-ID').format(val);
            },
            submitForm(e) {
                if (this.submitting || !this.validateStep(3)) {
                    e.preventDefault();
                    return;
                }
                this.submitting = true;
            }
        }
    }
</script>
@endsection
