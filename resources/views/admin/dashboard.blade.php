@extends('layouts.app')

@section('title', 'Admin Command Center')

@section('head')
<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endsection

@section('content')
<div class="space-y-8" x-data="adminDashboard()">
    
    <!-- Top Greeting Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-outfit text-3xl font-extrabold text-white">Analisis SPK Admin Utama</h1>
            <p class="text-sm text-slate-400 mt-1">Pantau performa sistem pendukung keputusan SAW dan kelola pengajuan kredit nasabah secara real-time.</p>
        </div>
        
        <!-- Exports & Quick Actions -->
        <div class="flex items-center gap-3">
            <button @click="exportToCSV()" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold border border-white/[0.08] hover:bg-white/[0.05] rounded-xl text-white transition-all">
                <i data-lucide="download" class="h-4 w-4 text-neon-cyan"></i> Ekspor CSV/Excel
            </button>
            <button @click="window.print()" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold border border-white/[0.08] hover:bg-white/[0.05] rounded-xl text-white transition-all">
                <i data-lucide="printer" class="h-4 w-4"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- KPI Grid Analytics -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- KPI 1 -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Total Nasabah</div>
            <div class="font-outfit text-2xl font-black text-white mt-1">{{ $totalNasabah }}</div>
            <div class="text-[9px] text-slate-500 mt-1">Akun nasabah terdaftar</div>
        </div>
        <!-- KPI 2 -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Total Pengajuan</div>
            <div class="font-outfit text-2xl font-black text-white mt-1">{{ $totalPengajuan }}</div>
            <div class="text-[9px] text-slate-500 mt-1">Total berkas dihitung SAW</div>
        </div>
        <!-- KPI 3 -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Disetujui (Layak)</div>
            <div class="font-outfit text-2xl font-black text-neon-emerald mt-1">{{ $jumlahLayak }}</div>
            <div class="text-[9px] text-slate-500 mt-1">Tingkat kelayakan: {{ $totalPengajuan > 0 ? round(($jumlahLayak/$totalPengajuan)*100, 1) : 0 }}%</div>
        </div>
        <!-- KPI 4 -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden">
            <div class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Ditolak (Tidak)</div>
            <div class="font-outfit text-2xl font-black text-neon-rose mt-1">{{ $jumlahTidakLayak }}</div>
            <div class="text-[9px] text-slate-500 mt-1">Pengajuan risiko tinggi</div>
        </div>
        <!-- KPI 5 -->
        <div class="glass-panel rounded-3xl p-5 border border-white/[0.08] relative overflow-hidden col-span-2 lg:col-span-1">
            <div class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Rata-Rata Skor SAW</div>
            <div class="font-outfit text-2xl font-black text-neon-cyan mt-1">{{ number_format($avgScore, 4) }}</div>
            <div class="text-[9px] text-slate-500 mt-1">Nilai tengah kelayakan total</div>
        </div>
    </div>

    <!-- Charts Grid Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Chart 1: Monthly application trend -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] min-h-[350px]">
            <h3 class="font-outfit text-base font-bold text-white mb-4">Volume Pengajuan Kredit Bulanan</h3>
            <div id="monthlyTrendChart" class="w-full"></div>
        </div>

        <!-- Chart 2: Risk Profile distribution -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] min-h-[350px]">
            <h3 class="font-outfit text-base font-bold text-white mb-4">Segmentasi Tingkat Risiko Nasabah</h3>
            <div id="riskPieChart" class="w-full"></div>
        </div>

        <!-- Chart 3: Job Distribution Horizontal Bar -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] min-h-[350px]">
            <h3 class="font-outfit text-base font-bold text-white mb-4">Statistik Kategori Pekerjaan Nasabah</h3>
            <div id="jobBarChart" class="w-full"></div>
        </div>

        <!-- Chart 4: Income distribution brackets -->
        <div class="glass-panel rounded-3xl p-6 border border-white/[0.08] min-h-[350px]">
            <h3 class="font-outfit text-base font-bold text-white mb-4">Distribusi Rentang Pendapatan Nasabah</h3>
            <div id="incomeAreaChart" class="w-full"></div>
        </div>
    </div>

    <!-- Applicants Management Table -->
    <div class="glass-panel rounded-3xl border border-white/[0.08] p-6 space-y-6 relative overflow-hidden">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-outfit text-lg font-bold text-white">Daftar Pengajuan Kredit Masuk</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelola audit dokumen, validasi perhitungan kriteria SAW, dan tetapkan status keputusan.</p>
            </div>
            
            <!-- Filters bar -->
            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <input type="text" x-model="searchQuery" placeholder="Cari nama / no. HP..." class="px-4 py-2 text-xs rounded-xl text-white glass-input outline-none transition-all placeholder-slate-600 w-full sm:w-48">
                
                <select x-model="filterStatus" class="px-3 py-2 text-xs rounded-xl text-white glass-input outline-none transition-all">
                    <option value="Semua">Semua Status</option>
                    <option value="Review">Dalam Review</option>
                    <option value="Disetujui">Disetujui (Layak)</option>
                    <option value="Ditolak">Ditolak (Tidak Layak)</option>
                </select>

                <select x-model="filterRisk" class="px-3 py-2 text-xs rounded-xl text-white glass-input outline-none transition-all">
                    <option value="Semua">Semua Risiko</option>
                    <option value="Rendah">Risiko Rendah</option>
                    <option value="Sedang">Risiko Sedang</option>
                    <option value="Tinggi">Risiko Tinggi</option>
                </select>
            </div>
        </div>

        <!-- Table container -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead>
                    <tr class="border-b border-white/[0.06] text-slate-400">
                        <th class="pb-3 font-semibold cursor-pointer select-none" @click="sortBy('created_at')">
                            Tanggal Masuk <span x-show="sortField === 'created_at'" x-text="sortOrder === 'asc' ? '▲' : '▼'" class="ml-1 text-neon-cyan"></span>
                        </th>
                        <th class="pb-3 font-semibold cursor-pointer select-none" @click="sortBy('nama')">
                            Nama Nasabah / Penghasilan <span x-show="sortField === 'nama'" x-text="sortOrder === 'asc' ? '▲' : '▼'" class="ml-1 text-neon-cyan"></span>
                        </th>
                        <th class="pb-3 font-semibold">Nomor HP</th>
                        <th class="pb-3 font-semibold cursor-pointer select-none text-right" @click="sortBy('skor')">
                            Skor SAW <span x-show="sortField === 'skor'" x-text="sortOrder === 'asc' ? '▲' : '▼'" class="ml-1 text-neon-cyan"></span>
                        </th>
                        <th class="pb-3 font-semibold">Risiko</th>
                        <th class="pb-3 font-semibold">Status</th>
                        <th class="pb-3 font-semibold text-center">Tindakan Audit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04] text-slate-300">
                    <template x-for="item in paginatedItems()" :key="item.id">
                        <tr class="hover:bg-white/[0.01] transition-colors">
                            <td class="py-4 text-slate-400" x-text="formatDate(item.created_at)"></td>
                            <td class="py-4">
                                <span class="font-semibold text-slate-200" x-text="item.nama"></span> <br>
                                <span class="text-[10px] text-slate-500" x-text="formatRupiah(item.penghasilan) + ' / bln' + (item.nominal_pengajuan ? ' &bull; Diajukan: ' + formatRupiah(item.nominal_pengajuan) + ' (' + item.tenor + ' bln)' : '')"></span>
                            </td>
                            <td class="py-4 text-slate-400" x-text="item.phone || '-'"></td>
                            <td class="py-4 font-mono font-bold text-white text-right" x-text="parseFloat(item.skor).toFixed(4)"></td>
                            <td class="py-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold"
                                      :class="{
                                          'bg-emerald-500/10 text-emerald-400': item.risiko === 'Rendah',
                                          'bg-amber-500/10 text-amber-400': item.risiko === 'Sedang',
                                          'bg-rose-500/10 text-rose-400': item.risiko === 'Tinggi'
                                      }" x-text="item.risiko"></span>
                            </td>
                            <td class="py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black"
                                      :class="{
                                          'bg-emerald-500/10 text-emerald-400': item.status === 'Disetujui',
                                          'bg-rose-500/10 text-rose-400': item.status === 'Ditolak',
                                          'bg-cyan-500/10 text-cyan-400': item.status === 'Review'
                                      }" x-text="item.status"></span>
                            </td>
                            <td class="py-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <!-- View/Review button -->
                                    <button @click="openAuditingModal(item)" class="px-3 py-1 bg-white/[0.04] hover:bg-white text-slate-300 hover:text-slate-950 font-bold font-outfit rounded-lg text-[10px] border border-white/[0.06] transition-all">
                                        Audit & Review
                                    </button>
                                    
                                    <!-- Delete button -->
                                    <form :action="'/admin/nasabah/' + item.id + '/delete'" method="POST" class="m-0" @submit="confirmDelete($event)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 hover:bg-rose-950/20 text-slate-500 hover:text-rose-400 rounded-lg transition-all" title="Hapus Data">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <template x-if="filteredItems().length === 0">
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500">Tidak ditemukan pengajuan dengan filter tersebut.</td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-4 border-t border-white/[0.04] text-xs" x-show="filteredItems().length > 0">
            <div class="text-slate-500">
                Menampilkan <span class="text-white font-semibold" x-text="((page - 1) * itemsPerPage) + 1"></span> sampai 
                <span class="text-white font-semibold" x-text="Math.min(page * itemsPerPage, filteredItems().length)"></span> dari 
                <span class="text-white font-semibold" x-text="filteredItems().length"></span> pengajuan.
            </div>
            
            <div class="flex items-center gap-2">
                <button @click="prevPage()" :disabled="page === 1" class="px-3 py-1.5 rounded-lg border border-white/[0.08] hover:bg-white/[0.05] disabled:opacity-30 disabled:pointer-events-none transition-all">Sebelumnya</button>
                <div class="px-3 py-1 bg-white/[0.03] border border-white/[0.08] rounded-lg text-white font-semibold" x-text="page"></div>
                <button @click="nextPage()" :disabled="page * itemsPerPage >= filteredItems().length" class="px-3 py-1.5 rounded-lg border border-white/[0.08] hover:bg-white/[0.05] disabled:opacity-30 disabled:pointer-events-none transition-all">Berikutnya</button>
            </div>
        </div>

    </div>

    <!-- =======================================
         AUDIT & REVIEW MODAL (Alpine & Tailwind)
         ======================================= -->
    <div id="auditReviewModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
        <div class="w-full max-w-4xl glass-panel rounded-3xl border border-white/[0.08] shadow-2xl relative overflow-hidden transition-all duration-300 max-h-[90vh] overflow-y-auto">
            <template x-if="activeAuditItem">
                <div class="p-6 sm:p-8 space-y-6">
                    <!-- Close Button -->
                    <button class="absolute top-5 right-5 text-slate-400 hover:text-white transition-all z-20" @click="closeAuditingModal()">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                    
                    <div class="pb-4 border-b border-white/[0.05]">
                        <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-cyan-500/15 text-neon-cyan uppercase font-mono tracking-widest" x-text="'SAW KREDIT AUDIT FILE #' + activeAuditItem.id"></span>
                        <h2 class="font-outfit text-2xl font-extrabold text-white mt-1" x-text="'Review Berkas: ' + activeAuditItem.nama"></h2>
                        <p class="text-xs text-slate-400 mt-1" x-text="'Nomor Telepon terdaftar: ' + (activeAuditItem.phone || '-')"></p>
                    </div>

                    <!-- Layout: Left Kriteria & Decisions, Right Uploaded Files -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        <!-- Left Panel: Kriteria breakdown and status form -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="font-outfit text-sm font-bold text-white mb-3">Rincian Variabel Kriteria SPK</h3>
                                <div class="grid grid-cols-2 gap-3 text-xs bg-white/[0.01] border border-white/[0.04] p-4 rounded-2xl">
                                    <div>
                                        <div class="text-slate-500">C1: Penghasilan</div>
                                        <div class="font-outfit font-extrabold text-white mt-0.5" x-text="formatRupiah(activeAuditItem.penghasilan) + ' / bln'"></div>
                                    </div>
                                    <div>
                                        <div class="text-slate-500">C2: Rentang Umur</div>
                                        <div class="font-outfit font-extrabold text-white mt-0.5" x-text="activeAuditItem.umur + ' Tahun'"></div>
                                    </div>
                                    <div class="pt-2">
                                        <div class="text-slate-500">C3: Skor Stabilitas Kerja</div>
                                        <div class="font-outfit font-extrabold text-white mt-0.5" x-text="activeAuditItem.pekerjaan + ' / 5'"></div>
                                    </div>
                                    <div class="pt-2">
                                        <div class="text-slate-500">C4: Skor BI Checking</div>
                                        <div class="font-outfit font-extrabold text-white mt-0.5" x-text="activeAuditItem.riwayat_kredit + ' / 100'"></div>
                                    </div>
                                    <!-- Loan details -->
                                    <template x-if="activeAuditItem.nominal_pengajuan">
                                        <div class="pt-2 border-t border-white/[0.04] col-span-2 grid grid-cols-2 gap-3">
                                            <div>
                                                <div class="text-slate-500">Nominal Pengajuan</div>
                                                <div class="font-outfit font-extrabold text-neon-cyan mt-0.5" x-text="formatRupiah(activeAuditItem.nominal_pengajuan)"></div>
                                            </div>
                                            <div>
                                                <div class="text-slate-500">Tenor</div>
                                                <div class="font-outfit font-extrabold text-white mt-0.5" x-text="activeAuditItem.tenor + ' Bulan'"></div>
                                            </div>
                                        </div>
                                    </template>
                                    <div class="pt-3 border-t border-white/[0.04] col-span-2 flex justify-between items-center text-xs">
                                        <span class="text-slate-400 font-semibold">Skor SAW & Risiko:</span>
                                        <span class="font-mono font-black text-neon-cyan" x-text="parseFloat(activeAuditItem.skor).toFixed(4) + ' (' + activeAuditItem.risiko + ')'"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Decision status update form -->
                            <form :action="'/admin/nasabah/' + activeAuditItem.id + '/status'" method="POST" class="space-y-4 m-0 p-4 bg-white/[0.02] border border-white/[0.05] rounded-2xl">
                                @csrf
                                <h3 class="font-outfit text-sm font-bold text-white">Panel Keputusan Kredit</h3>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <label class="text-[10px] text-slate-400 font-semibold">TETAPKAN STATUS</label>
                                        <select name="status" x-model="modalForm.status" required class="w-full px-3 py-2 text-xs rounded-lg text-white glass-input outline-none">
                                            <option value="Review">Dalam Review</option>
                                            <option value="Disetujui">Setujui (Layak Kredit)</option>
                                            <option value="Ditolak">Tolak (Risiko Tinggi)</option>
                                        </select>
                                    </div>

                                    <div class="space-y-1">
                                        <label class="text-[10px] text-slate-400 font-semibold">LIMIT KREDIT (RUPIAH)</label>
                                        <input type="number" name="plafon" x-model="modalForm.plafon" required class="w-full px-3 py-2 text-xs rounded-lg text-white glass-input outline-none font-bold text-right">
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-neon-cyan to-blue-600 text-white font-bold font-outfit text-xs rounded-xl shadow-lg shadow-neon-cyan/15 hover:scale-[1.01] active:scale-[0.99] transition-all">
                                    Simpan Perubahan Keputusan &rarr;
                                </button>
                            </form>
                        </div>

                        <!-- Right Panel: Document verification previews -->
                        <div class="space-y-4">
                            <h3 class="font-outfit text-sm font-bold text-white">Verifikasi Dokumen Fisik Nasabah</h3>
                            
                            <div class="space-y-3 max-h-[350px] overflow-y-auto pr-1">
                                <!-- Document 1: KTP -->
                                <div class="p-3 bg-white/[0.01] border border-white/[0.03] rounded-xl flex items-center justify-between gap-3 group">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 rounded bg-slate-900 text-slate-400"><i data-lucide="credit-card" class="h-4 w-4"></i></div>
                                        <div>
                                            <div class="text-xs font-semibold text-slate-200">Foto KTP Nasabah</div>
                                            <div class="text-[10px] text-slate-500">Tersimpan dalam database</div>
                                        </div>
                                    </div>
                                    <a :href="'/storage/' + activeAuditItem.ktp_path" target="_blank" class="px-2.5 py-1.5 bg-white/[0.04] group-hover:bg-white text-slate-400 group-hover:text-slate-950 text-[10px] font-bold rounded-lg transition-all">
                                        Buka Gambar
                                    </a>
                                </div>

                                <!-- Document 2: Slip Gaji -->
                                <div class="p-3 bg-white/[0.01] border border-white/[0.03] rounded-xl flex items-center justify-between gap-3 group">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 rounded bg-slate-900 text-slate-400"><i data-lucide="file-spreadsheet" class="h-4 w-4"></i></div>
                                        <div>
                                            <div class="text-xs font-semibold text-slate-200">Foto Bukti Slip Gaji</div>
                                            <div class="text-[10px] text-slate-500">Tersimpan dalam database</div>
                                        </div>
                                    </div>
                                    <a :href="'/storage/' + activeAuditItem.slip_gaji_path" target="_blank" class="px-2.5 py-1.5 bg-white/[0.04] group-hover:bg-white text-slate-400 group-hover:text-slate-950 text-[10px] font-bold rounded-lg transition-all">
                                        Buka Gambar
                                    </a>
                                </div>

                                <!-- Document 3: Selfie -->
                                <div class="p-3 bg-white/[0.01] border border-white/[0.03] rounded-xl flex items-center justify-between gap-3 group">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 rounded bg-slate-900 text-slate-400"><i data-lucide="camera" class="h-4 w-4"></i></div>
                                        <div>
                                            <div class="text-xs font-semibold text-slate-200">Foto Selfie dengan KTP</div>
                                            <div class="text-[10px] text-slate-500">Tersimpan dalam database</div>
                                        </div>
                                    </div>
                                    <a :href="'/storage/' + activeAuditItem.selfie_path" target="_blank" class="px-2.5 py-1.5 bg-white/[0.04] group-hover:bg-white text-slate-400 group-hover:text-slate-950 text-[10px] font-bold rounded-lg transition-all">
                                        Buka Gambar
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function adminDashboard() {
        return {
            items: @json($nasabahs),
            searchQuery: '',
            filterStatus: 'Semua',
            filterRisk: 'Semua',
            page: 1,
            itemsPerPage: 10,
            sortField: 'created_at',
            sortOrder: 'desc',
            activeAuditItem: null,
            modalForm: {
                status: 'Review',
                plafon: 0
            },
            init() {
                // Initialize ApexCharts based on injected metrics
                const data = @json($chartData);
                this.renderMonthlyChart(data.monthly);
                this.renderRiskChart(data.risk);
                this.renderJobChart(data.job);
                this.renderIncomeChart(data.income);
            },
            filteredItems() {
                return this.items.filter(item => {
                    // Search filter
                    const matchesSearch = item.nama.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                                          (item.phone && item.phone.includes(this.searchQuery));
                    
                    // Status filter
                    const matchesStatus = this.filterStatus === 'Semua' || item.status === this.filterStatus;

                    // Risk filter
                    const matchesRisk = this.filterRisk === 'Semua' || item.risiko === this.filterRisk;

                    return matchesSearch && matchesStatus && matchesRisk;
                }).sort((a, b) => {
                    let fieldA = a[this.sortField];
                    let fieldB = b[this.sortField];

                    if (this.sortField === 'skor' || this.sortField === 'penghasilan') {
                        fieldA = parseFloat(fieldA);
                        fieldB = parseFloat(fieldB);
                    }

                    if (fieldA < fieldB) return this.sortOrder === 'asc' ? -1 : 1;
                    if (fieldA > fieldB) return this.sortOrder === 'asc' ? 1 : -1;
                    return 0;
                });
            },
            paginatedItems() {
                const start = (this.page - 1) * this.itemsPerPage;
                const end = start + this.itemsPerPage;
                return this.filteredItems().slice(start, end);
            },
            nextPage() {
                if (this.page * this.itemsPerPage < this.filteredItems().length) {
                    this.page++;
                }
            },
            prevPage() {
                if (this.page > 1) {
                    this.page--;
                }
            },
            sortBy(field) {
                if (this.sortField === field) {
                    this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sortField = field;
                    this.sortOrder = 'desc';
                }
                this.page = 1;
            },
            openAuditingModal(item) {
                this.activeAuditItem = item;
                this.modalForm.status = item.status;
                this.modalForm.plafon = item.plafon_rekomendasi || 0;
                
                const modal = document.getElementById('auditReviewModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    // Reinitialize Lucide
                    setTimeout(() => {
                        lucide.createIcons();
                    }, 50);
                }
            },
            closeAuditingModal() {
                const modal = document.getElementById('auditReviewModal');
                if (modal) {
                    modal.classList.add('hidden');
                }
                this.activeAuditItem = null;
            },
            confirmDelete(e) {
                if (!confirm('Apakah Anda yakin ingin menghapus data pengajuan ini secara permanen dari database?')) {
                    e.preventDefault();
                }
            },
            formatDate(str) {
                const date = new Date(str);
                return date.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            },
            formatRupiah(val) {
                return "Rp " + new Intl.NumberFormat('id-ID').format(val);
            },
            exportToCSV() {
                let csvContent = "data:text/csv;charset=utf-8,";
                csvContent += "ID,Tanggal Masuk,Nama Nasabah,Nomor HP,Skor SAW,Kategori Risiko,Status Kelayakan,Estimasi Limit\n";

                this.filteredItems().forEach(item => {
                    const date = new Date(item.created_at).toISOString().split('T')[0];
                    csvContent += `${item.id},${date},"${item.nama}",${item.phone || '-'},${parseFloat(item.skor).toFixed(4)},${item.risiko},${item.status},${item.plafon_rekomendasi || 0}\n`;
                });

                const encodedUri = encodeURI(csvContent);
                const link = document.createElement("a");
                link.setAttribute("href", encodedUri);
                link.setAttribute("download", `laporan_spk_kredit_${new Date().toISOString().split('T')[0]}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },

            // ============================
            // APEXCHARTS RENDER ENGINE
            // ============================
            renderMonthlyChart(monthly) {
                const options = {
                    series: [{
                        name: 'Jumlah Pengajuan',
                        data: monthly.data
                    }],
                    chart: {
                        height: 250,
                        type: 'area',
                        toolbar: { show: false },
                        background: 'transparent'
                    },
                    colors: ['#8b5cf6'],
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.3,
                            opacityTo: 0.05,
                            stops: [0, 90, 100]
                        }
                    },
                    xaxis: {
                        categories: monthly.labels,
                        axisBorder: { show: false },
                        axisTicks: { show: false }
                    },
                    theme: { mode: 'dark' }
                };
                new ApexCharts(document.querySelector("#monthlyTrendChart"), options).render();
            },
            renderRiskChart(risk) {
                const options = {
                    series: risk.data,
                    chart: {
                        height: 250,
                        type: 'donut',
                        background: 'transparent'
                    },
                    labels: risk.labels,
                    colors: ['#10b981', '#f59e0b', '#f43f5e'],
                    stroke: { colors: ['rgba(15, 23, 42, 0.45)'] },
                    legend: { position: 'bottom', fontSize: '11px' },
                    theme: { mode: 'dark' }
                };
                new ApexCharts(document.querySelector("#riskPieChart"), options).render();
            },
            renderJobChart(job) {
                const options = {
                    series: [{
                        name: 'Nasabah',
                        data: job.data
                    }],
                    chart: {
                        height: 250,
                        type: 'bar',
                        toolbar: { show: false },
                        background: 'transparent'
                    },
                    colors: ['#06b6d4'],
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 4,
                            barHeight: '60%'
                        }
                    },
                    dataLabels: { enabled: false },
                    xaxis: {
                        categories: job.labels
                    },
                    theme: { mode: 'dark' }
                };
                new ApexCharts(document.querySelector("#jobBarChart"), options).render();
            },
            renderIncomeChart(income) {
                const options = {
                    series: income.data,
                    chart: {
                        height: 250,
                        type: 'pie',
                        background: 'transparent'
                    },
                    labels: income.labels,
                    colors: ['#3b82f6', '#8b5cf6', '#10b981', '#f43f5e'],
                    stroke: { colors: ['rgba(15, 23, 42, 0.45)'] },
                    legend: { position: 'bottom', fontSize: '11px' },
                    theme: { mode: 'dark' }
                };
                new ApexCharts(document.querySelector("#incomeAreaChart"), options).render();
            }
        }
    }
</script>
@endsection
