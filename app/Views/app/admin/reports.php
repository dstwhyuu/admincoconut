<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Laporan Bisnis
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="">
    <div class="fixed top-0 w-full z-40">
        <?= $this->include('components/header'); ?>
    </div>

    <div class="flex">
        <?= $this->include('components/sidebar'); ?>

        <div x-data="reports()" class="flex flex-col flex-1 font-secondary overflow-y-auto min-h-screen">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center pt-24 px-5 pb-4 md:pt-28 md:px-8 md:pb-6 lg:p-8 gap-4">
                <div class="w-full md:w-auto">
                    <h1 class="text-xl md:text-2xl text-primary font-primary font-bold">Laporan Bisnis</h1>
                    <p class="text-gray-600 text-sm md:text-base">Analisis mendalam performa bisnis Anda.</p>
                </div>

                <div class="flex flex-row items-center gap-1 md:gap-2 w-full md:w-auto">
                    <div class="relative flex-1 md:w-auto min-w-0">
                        <div class="absolute inset-y-0 left-0 pl-2 md:pl-3 flex items-center pointer-events-none text-primary">
                            <i class="fas fa-calendar-alt text-xs md:text-sm"></i>
                        </div>
                        <input type="date" x-model="startDate" class="w-full md:w-auto pl-7 md:pl-10 pr-1 py-2 rounded-lg border border-transparent bg-primary/5 text-primary text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>
                    <span class="text-gray-400 text-xs md:text-base">-</span>
                    <div class="relative flex-1 md:w-auto min-w-0">
                        <div class="absolute inset-y-0 left-0 pl-2 md:pl-3 flex items-center pointer-events-none text-primary">
                            <i class="fas fa-calendar-alt text-xs md:text-sm"></i>
                        </div>
                        <input type="date" x-model="endDate" class="w-full md:w-auto pl-7 md:pl-10 pr-1 py-2 rounded-lg border border-transparent bg-primary/5 text-primary text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>
                    <button @click="fetchData()" class="bg-primary hover:bg-primary/90 text-white px-3 py-2 rounded-lg text-sm font-semibold shadow-md transition-all flex items-center justify-center gap-2 shrink-0">
                        <i class="fas fa-filter"></i> <span class="hidden md:inline"></span>
                    </button>

                    <div class="hidden md:block h-8 w-px bg-gray-300 mx-1"></div>

                    <div class="relative w-full md:w-auto" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="w-full md:w-auto bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition-all flex items-center justify-center gap-2 h-9">
                            <i class="fas fa-download text-primary"></i> 
                            <span>Export</span> 
                            <i class="fas fa-chevron-down text-xs ml-1 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </button>
                        <hr class="border-gray-200 mx-5 md:mx-8 lg:mx-8">
                        
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             style="display: none;"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg z-50 border border-gray-100 py-1 ring-1 ring-black ring-opacity-5">
                            
                            <a href="#" @click.prevent="exportData('pdf')" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition-colors group">
                                <i class="fas fa-file-pdf mr-3 text-red-500 group-hover:scale-110 transition-transform"></i> 
                                Laporan PDF
                            </a>
                            <a href="#" @click.prevent="exportData('excel')" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition-colors group">
                                <i class="fas fa-file-excel mr-3 text-green-500 group-hover:scale-110 transition-transform"></i> 
                                Data Excel
                            </a>
                        </div>
                    </div>

                </div>
            </div>
            <hr class="border-gray-200 mx-5 md:mx-8 lg:mx-8">
    

            <div class="px-5 md:px-8 lg:px-8 mt-4 mb-1 w-full overflow-x-auto no-scrollbar flex md:justify-center">                
                
                <div class="relative bg-gray-100 p-1 rounded-lg w-full max-w-xl grid grid-cols-3">
                    
                    <div class="absolute top-1 bottom-1 left-1 w-[calc(33.33%-0.35rem)] bg-white rounded-md shadow-sm transition-all duration-300 ease-out"
                         :style="'transform: translateX(' + (tabIndex * 100) + '%)'">
                    </div>

                    <button @click="activeTab = 'summary'" 
                        :class="activeTab === 'summary' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'"
                        class="relative z-10 py-2 text-sm font-bold transition-colors duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-chart-pie text-sm"></i> 
                        <span class="hidden sm:inline">Ringkasan</span>
                    </button>

                    <button @click="activeTab = 'market'" 
                        :class="activeTab === 'market' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'"
                        class="relative z-10 py-2 text-sm font-bold transition-colors duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-box-open text-sm"></i> 
                        <span class="hidden sm:inline">Produk</span>
                    </button>

                    <button @click="activeTab = 'finance'" 
                        :class="activeTab === 'finance' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'"
                        class="relative z-10 py-2 text-sm font-bold transition-colors duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-file-invoice-dollar text-sm"></i> 
                        <span class="hidden sm:inline">Keuangan</span>
                    </button>

                </div>
            </div>
            <div class="p-5 md:p-8 lg:p-8 space-y-6 max-w-7xl mx-auto w-full">
            <div x-show="activeTab === 'summary'" x-transition.opacity.duration.300ms class="space-y-6">

            <div class="flex flex-col space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            
                            <div class="bg-white rounded-xl shadow-sm flex justify-between items-center p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300 border border-gray-100">
                                <div class="flex flex-col space-y-1 z-10">
                                    <span class="text-sm text-gray-500 font-medium">Total Pendapatan</span>
                                    <span class="text-lg lg:text-xl font-bold text-primary" x-text="formatRupiah(data.summary.omset)"></span>
                                    <span class="text-[10px] text-gray-400 font-medium">
                                    Dari <span x-text="data.summary.total_trx"></span> Transaksi
                                </span>
                                </div>
                                
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                <i class="fas fa-coins text-xl text-white"></i>
                                </div>
                                
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-4 pointer-events-none">
                                     <i class="fas fa-coins text-5xl text-blue-600/10"></i>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl shadow-sm flex justify-between items-center p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300 border border-gray-100">
                                <div class="flex flex-col space-y-1 z-10">
                                    <span class="text-sm text-gray-500 font-medium">Pembayaran Masuk</span>
                                    <span class="text-lg lg:text-xl font-bold text-emerald-600" x-text="formatRupiah(data.summary.cash_in)"></span>
                                </div>
                                
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                <i class="fas fa-money-bill-wave text-xl text-white"></i>
                                </div>
                                
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-4 pointer-events-none">
                                     <i class="fas fa-money-bill-wave text-5xl text-emerald-600/10"></i>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl shadow-sm flex justify-between items-center p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300 border border-gray-100">
                                <div class="flex flex-col space-y-1 z-10">
                                    <span class="text-sm text-gray-500 font-medium">Total Keuntungan</span>
                                    <span class="text-lg lg:text-xl font-bold text-emerald-600" x-text="formatRupiah(data.summary.profit)"></span>
                                    
                                    <span class="text-[10px] text-emerald-500 font-medium flex items-center gap-1" x-show="data.summary.omset > 0">
                                        <i class="fas fa-chart-line"></i>
                                        <span x-text="((data.summary.profit / data.summary.omset) * 100).toFixed(1) + '% Margin'"></span>
                                    </span>
                                </div>
                                
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-hand-holding-usd text-xl text-white"></i>
                                </div>
                                
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-4 pointer-events-none">
                                    <i class="fas fa-hand-holding-usd text-5xl text-emerald-600/10"></i>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl shadow-sm flex justify-between items-center p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300 border border-gray-100">
                                <div class="flex flex-col space-y-1 z-10">
                                    <span class="text-sm text-gray-500 font-medium">Tagihan Pending</span>
                                    <span class="text-lg lg:text-xl font-bold text-rose-600" x-text="formatRupiah(data.summary.piutang)"></span>
                                </div>
                                
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                <i class="fas fa-wallet text-xl text-white"></i>
                                </div>
                                
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-4 pointer-events-none">
                                     <i class="fas fa-wallet text-5xl text-rose-600/10"></i>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                            
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col lg:col-span-3">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <h3 class="font-bold text-gray-700 flex items-center gap-2 text-sm uppercase tracking-wide">
                                <i class="fas fa-chart-line text-primary"></i> Tren Omset & Profit
                            </h3>
                        </div>
                        
                        <div class="p-4 md:p-6 flex-1 min-h-[350px] relative">
                            <canvas id="dailyTrendChart"></canvas>
                        </div>
                        
                        <div class="px-6 pb-4 flex items-center justify-center gap-6 border-t border-gray-50 pt-4 text-sm">
                            
                            <button @click="toggleDataset(0)" 
                                    class="flex items-center gap-2 group transition-all focus:outline-none"
                                    :class="isDatasetHidden(0) ? 'opacity-40 grayscale' : ''">
                                <span class="w-3 h-3 rounded-sm bg-primary group-hover:ring-2 ring-primary/30 transition-all"></span>
                                <span class="font-semibold text-gray-600 group-hover:text-gray-800"
                                    :class="isDatasetHidden(0) ? 'line-through' : ''">
                                    Omset (Kotor)
                                </span>
                            </button>

                            <button @click="toggleDataset(1)" 
                                    class="flex items-center gap-2 group transition-all focus:outline-none"
                                    :class="isDatasetHidden(1) ? 'opacity-40 grayscale' : ''">
                                <span class="w-3 h-3 rounded-sm bg-emerald-500 group-hover:ring-2 ring-emerald-500/30 transition-all"></span>
                                <span class="font-semibold text-gray-600 group-hover:text-gray-800"
                                    :class="isDatasetHidden(1) ? 'line-through' : ''">
                                    Profit (Bersih)
                                </span>
                            </button>
                        </div>
                            </div>

                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                            <div class="flex items-center justify-between mb-1">
                            <h3 class="font-bold text-gray-700 flex items-center gap-2 text-sm uppercase tracking-wide">
                                <i class="fas fa-chart-pie text-primary"></i> Kontribusi Kategori
                            </h3>
                            </div>

                            <div class="relative min-h-[200px] flex items-center justify-center -mt-4">
                                <canvas id="categoryChart"></canvas>
                                <div x-show="!data.charts.categories || data.charts.categories.length === 0" 
                                        class="absolute inset-0 flex flex-col items-center justify-center text-gray-400"
                                        style="display: none;">
                                    <i class="fas fa-folder-open text-3xl mb-2 text-gray-200"></i>
                                    <span class="text-xs">Data kosong</span>
                                </div>
                            </div>

                            <div class="-mt-2 grid grid-cols-2 gap-x-4 gap-y-2">
                            <template x-for="(cat, index) in data.charts.categories" :key="index">
                                <div class="flex items-center gap-2 overflow-hidden">
                                    <span class="w-3 h-3 rounded-full flex-shrink-0 shadow-sm" 
                                        :style="'background-color: ' + getChartColor(index)"></span>
                                    <span x-text="cat.category_name || 'Lainnya'" 
                                        class="text-[10px] text-gray-600 font-medium truncate"></span>
                                </div>
                            </template>
                            </div>
                            </div>
                <div x-show="activeTab === 'market'" x-transition.opacity.duration.300ms class="space-y-6" style="display: none;">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-5 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="font-bold text-gray-800 flex items-center">
                                    <i class="fas fa-crown text-yellow-500 mr-2"></i> Top 5 Pelanggan
                                </h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                                        <tr>
                                            <th class="px-5 py-3">Pelanggan</th>
                                            <th class="px-5 py-3 text-center">Trx</th>
                                            <th class="px-5 py-3 text-right">Total Belanja</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <template x-for="(client, index) in data.tables.top_clients" :key="index">
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-5 py-3">
                                                    <div class="font-bold text-gray-800 text-sm" x-text="client.business_name"></div>
                                                    <div class="text-xs text-gray-500" x-text="client.pic_name"></div>
                                                </td>
                                                <td class="px-5 py-3 text-center text-sm font-medium" x-text="client.total_trx"></td>
                                                <td class="px-5 py-3 text-right font-bold text-primary text-sm" x-text="formatRupiah(client.total_spend)"></td>
                                            </tr>
                                        </template>
                                        <tr x-show="data.tables.top_clients.length === 0">
                                            <td colspan="3" class="px-5 py-8 text-center text-gray-400 text-sm italic">Belum ada data periode ini.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-5 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="font-bold text-gray-800 flex items-center">
                                    <i class="fas fa-coconut text-brown-500 mr-2"></i> Produk Terlaris
                                </h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                                        <tr>
                                            <th class="px-5 py-3">Produk</th>
                                            <th class="px-5 py-3 text-center">Qty</th>
                                            <th class="px-5 py-3 text-right">Kontribusi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <template x-for="(prod, index) in data.tables.top_products" :key="index">
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-5 py-3 font-medium text-gray-800 text-sm" x-text="prod.product_name"></td>
                                                <td class="px-5 py-3 text-center text-sm font-bold text-gray-600" x-text="prod.qty"></td>
                                                <td class="px-5 py-3 text-right font-bold text-emerald-600 text-sm" x-text="formatRupiah(prod.revenue)"></td>
                                            </tr>
                                        </template>
                                        <tr x-show="data.tables.top_products.length === 0">
                                            <td colspan="3" class="px-5 py-8 text-center text-gray-400 text-sm italic">
                                                Data produk belum tersedia.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'finance'" x-transition.opacity.duration.300ms class="space-y-6" style="display: none;">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-red-50/30">
                            <h3 class="font-bold text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i> Daftar Tagihan Belum Lunas (Unpaid)
                            </h3>
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded font-bold uppercase tracking-wide">Prioritas Penagihan</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                                    <tr>
                                        <th class="px-6 py-3">No. Invoice</th>
                                        <th class="px-6 py-3">Pelanggan</th>
                                        <th class="px-6 py-3">Tanggal</th>
                                        <th class="px-6 py-3 text-center">Status</th>
                                        <th class="px-6 py-3 text-right">Total Tagihan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(item, index) in data.tables.unpaid_list" :key="index">
                                        <tr class="hover:bg-red-50/10 transition-colors group">
                                            <td class="px-6 py-4 font-mono text-xs text-gray-500 group-hover:text-primary transition-colors" x-text="'#'+item.no_order"></td>
                                            <td class="px-6 py-4 font-bold text-gray-800 text-sm" x-text="item.business_name"></td>
                                            <td class="px-6 py-4 text-sm text-gray-600" x-text="formatDate(item.tgl_order)"></td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide shadow-sm"
                                                      :class="item.status_bayar === 'dp' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700'"
                                                      x-text="item.status_bayar === 'dp' ? 'DP' : 'BELUM BAYAR'">
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-right font-bold text-red-500 text-sm" x-text="formatRupiah(item.total_tagihan)"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="data.tables.unpaid_list.length === 0">
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                                            <div class="flex flex-col items-center justify-center">
                                                <i class="fas fa-check-circle text-4xl text-emerald-200 mb-3"></i>
                                                <p class="text-sm">Luar biasa! Tidak ada tagihan tertunggak di periode ini.</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= base_url('js/main/admin/reports.js') ?>"></script>
<?= $this->endSection() ?>