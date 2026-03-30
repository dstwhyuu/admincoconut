<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Laporan Bisnis
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<style>
    html {
        overflow-y: scroll; /* Memaksa track scrollbar browser selalu ada */
    }
</style>
<main class="">
    <div class="fixed top-0 w-full z-40">
        <?= $this->include('components/header'); ?>
    </div>

    <div class="flex">
        <?= $this->include('components/sidebar'); ?>

        <div x-data="reports()" class="flex flex-col flex-1 font-secondary overflow-y-auto min-h-screen">
            
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center pt-18 px-5 pb-4 md:pt-24 md:px-8 md:pb-6 lg:p-8 gap-4 md:gap-5">                
        <div class="w-full lg:w-auto flex justify-between items-center gap-3">
                    
                    <div class="min-w-0 flex-1">
                        <h1 class="text-xl md:text-2xl text-primary font-primary font-bold truncate">Laporan Bisnis</h1>
                        <p class="text-gray-600 text-[13px] md:text-base mt-0.5 md:mt-0 truncate">Analisis performa bisnis Anda.</p>
                    </div>

                    <div class="lg:hidden relative shrink-0" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" 
                                class="bg-primary/10 border border-primary/20 hover:bg-primary/20 text-primary px-3 py-1.5 md:px-4 md:py-2 rounded-lg md:rounded-xl text-xs md:text-sm font-bold shadow-sm transition-all duration-300 flex items-center justify-center gap-1.5 md:gap-2 outline-none"
                                :class="open ? 'ring-2 ring-primary/30 bg-primary/20' : ''">
                            <i class="fas fa-file-export"></i> 
                            <span>Export</span> 
                        </button>
                        
                        <div x-show="open" 
                             x-transition
                             style="display: none;"
                             class="absolute right-0 mt-2 w-48 md:w-52 bg-white/95 backdrop-blur-sm rounded-xl md:rounded-2xl shadow-lg z-50 border border-gray-100 p-1.5 md:p-1.5 ring-1 ring-black/5">
                            <div class="px-3 pt-2 pb-1.5 text-[10px] md:text-[11px] font-bold text-gray-400 uppercase tracking-wider">Format Laporan</div>
                            <a href="#" @click.prevent="exportData('pdf'); open = false" class="flex items-center px-2 py-2 text-xs md:text-sm font-semibold text-gray-600 hover:bg-red-50 hover:text-red-600 rounded-lg md:rounded-xl mb-1 transition-colors">
                                <i class="fas fa-file-pdf text-red-500 mr-2 w-5 text-center"></i> Laporan PDF
                            </a>
                            <a href="#" @click.prevent="exportData('excel'); open = false" class="flex items-center px-2 py-2 text-xs md:text-sm font-semibold text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg md:rounded-xl transition-colors">
                                <i class="fas fa-file-excel text-emerald-500 mr-2 w-5 text-center"></i> Data Excel
                            </a>
                        </div>
                    </div>

                </div>

                <div class="flex flex-row items-center gap-1.5 md:gap-3 w-full lg:w-auto mt-2 lg:mt-0">
                    
                    <div class="relative flex-1 lg:w-auto min-w-0">
                        <div class="absolute inset-y-0 left-0 pl-2 md:pl-3 flex items-center pointer-events-none text-primary">
                            <i class="fas fa-calendar-alt text-xs md:text-sm"></i>
                        </div>
                        <input type="date" x-model="startDate" class="w-full pl-7 md:pl-10 pr-1 py-2 h-10 rounded-lg border border-transparent bg-primary/5 text-primary text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>
                    
                    <span class="text-gray-400 text-xs md:text-base font-bold">-</span>
                    
                    <div class="relative flex-1 lg:w-auto min-w-0">
                        <div class="absolute inset-y-0 left-0 pl-2 md:pl-3 flex items-center pointer-events-none text-primary">
                            <i class="fas fa-calendar-alt text-xs md:text-sm"></i>
                        </div>
                        <input type="date" x-model="endDate" class="w-full pl-7 md:pl-10 pr-1 py-2 h-10 rounded-lg border border-transparent bg-primary/5 text-primary text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>
                    
                    <button @click="fetchData()" class="bg-primary hover:bg-primary/90 text-white px-3 md:px-5 py-2 h-10 rounded-lg text-sm font-semibold shadow-md transition-all flex items-center justify-center shrink-0">
                        <i class="fas fa-filter"></i>
                    </button>

                    <div class="hidden lg:block h-8 w-px bg-gray-300 mx-1"></div>

                    <div class="hidden lg:block relative w-full lg:w-auto" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" 
                                class="w-full lg:w-auto bg-primary/10 border border-primary/20 hover:bg-primary/20 text-primary px-4 py-2 h-10 rounded-xl text-sm font-bold shadow-sm transition-all duration-300 flex items-center justify-center gap-2 outline-none"
                                :class="open ? 'ring-2 ring-primary/30 bg-primary/20' : ''">
                            <i class="fas fa-file-export"></i> 
                            <span>Export</span> 
                            <span class="transition-transform duration-300 inline-flex items-center justify-center ml-1" 
                                  :class="open ? 'rotate-180' : 'rotate-0'">
                                <i class="fas fa-chevron-down text-[10px]"></i>
                            </span>
                        </button>
                        
                        <div x-show="open" 
                             x-transition
                             style="display: none;"
                             class="absolute right-0 mt-3 w-52 bg-white/95 backdrop-blur-sm rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] z-50 border border-gray-100 p-1.5 ring-1 ring-black/5">
                            
                            <div class="px-3 pt-2 pb-1.5 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                Pilih Format
                            </div>
                            
                            <a href="#" @click.prevent="exportData('pdf'); open = false" 
                               class="flex items-center px-2 py-2 text-sm font-semibold text-gray-600 hover:bg-red-50 hover:text-red-600 rounded-xl transition-all duration-200 group mb-1">
                                <div class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center mr-3 group-hover:bg-red-500 group-hover:text-white transition-colors shadow-sm border border-red-100 group-hover:border-red-500">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                Laporan PDF
                            </a>
                            
                            <a href="#" @click.prevent="exportData('excel'); open = false" 
                               class="flex items-center px-2 py-2 text-sm font-semibold text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition-all duration-200 group">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center mr-3 group-hover:bg-emerald-500 group-hover:text-white transition-colors shadow-sm border border-emerald-100 group-hover:border-emerald-500">
                                    <i class="fas fa-file-excel"></i>
                                </div>
                                Data Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="border-gray-200 mx-5 md:mx-8 lg:mx-8">

            <div class="px-5 md:px-8 lg:px-8 mt-4 mb-1 w-full overflow-x-auto no-scrollbar flex md:justify-center">                
                <div class="relative bg-gray-100 p-1 rounded-lg w-full max-w-xl grid grid-cols-3">
                    
                    <div class="absolute top-1 bottom-1 left-1 right-1 pointer-events-none">
                        <div class="h-full w-1/3 bg-white rounded-md shadow-sm transition-transform duration-300 ease-out"
                             :style="activeTab === 'summary' ? 'transform: translateX(0%)' : (activeTab === 'profit' ? 'transform: translateX(100%)' : 'transform: translateX(200%)')">
                        </div>
                    </div>

                    <button @click="activeTab = 'summary'" 
                        :class="activeTab === 'summary' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'"
                        class="relative z-10 py-2 text-sm font-bold transition-colors duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-chart-pie text-sm"></i> 
                        <span class="hidden sm:inline">Ringkasan</span>
                    </button>

                    <button @click="activeTab = 'profit'" 
                        :class="activeTab === 'profit' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'"
                        class="relative z-10 py-2 text-sm font-bold transition-colors duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-coins text-sm"></i> 
                        <span class="hidden sm:inline">Detail Profit</span>
                    </button>

                    <button @click="activeTab = 'customers'" 
                        :class="activeTab === 'customers' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'"
                        class="relative z-10 py-2 text-sm font-bold transition-colors duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-users text-sm"></i> <span class="hidden sm:inline">Pelanggan</span>
                    </button>
                </div>
            </div>
            
            <div class="p-5 md:p-8 lg:p-8 space-y-6 max-w-7xl mx-auto w-full">
            
            <div x-show="activeTab === 'summary'" x-transition.opacity.duration.300ms class="space-y-6">
                    
                    <div class="flex flex-col space-y-4">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
                            
                            <div class="bg-white rounded-xl shadow-md flex justify-between items-center p-3 md:p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300 border border-gray-100">
                                <div class="flex flex-col space-y-0.5 md:space-y-1 z-10 flex-1">
                                    <span class="text-[10px] md:text-sm text-gray-500 font-medium leading-tight">Total Pendapatan</span>
                                    <span class="text-sm md:text-lg lg:text-lg font-bold text-primary tracking-tighter" x-text="formatRupiah(data.summary.omset)"></span>
                                </div>
                                <div class="shrink-0 hidden lg:flex items-center justify-center aspect-square w-10 lg:w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-md text-white z-10">
                                    <i class="fas fa-coins text-lg lg:text-xl"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-2 pointer-events-none z-0">
                                    <i class="fas fa-coins text-3xl text-primary/10"></i>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-xl shadow-md flex justify-between items-center p-3 md:p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300 border border-gray-100">
                                <div class="flex flex-col space-y-0.5 md:space-y-1 z-10 flex-1">
                                    <span class="text-[10px] md:text-sm text-gray-500 font-medium leading-tight">Uang Masuk</span>
                                    <span class="text-sm md:text-lg lg:text-lg font-bold text-emerald-600 tracking-tighter" x-text="formatRupiah(data.summary.cash_in)"></span>
                                </div>
                                <div class="shrink-0 hidden lg:flex items-center justify-center aspect-square w-10 lg:w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-md text-white z-10">
                                    <i class="fas fa-money-bill-wave text-lg lg:text-xl"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-2 pointer-events-none z-0">
                                    <i class="fas fa-money-bill-wave text-3xl text-primary/10"></i>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl shadow-md flex justify-between items-center p-3 md:p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300 border border-gray-100">
                                <div class="flex flex-col space-y-0.5 md:space-y-1 z-10 flex-1">
                                    <span class="text-[10px] md:text-sm text-gray-500 font-medium leading-tight">Keuntungan</span>
                                    <span class="text-sm md:text-lg lg:text-lg font-bold text-emerald-600 tracking-tighter" x-text="formatRupiah(data.summary.profit)"></span>
                                </div>
                                <div class="shrink-0 hidden lg:flex items-center justify-center aspect-square w-10 lg:w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-md text-white z-10">
                                    <i class="fas fa-hand-holding-usd text-lg lg:text-xl"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-2 pointer-events-none z-0">
                                    <i class="fas fa-hand-holding-usd text-3xl text-primary/10"></i>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl shadow-md flex justify-between items-center p-3 md:p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300 border border-gray-100">
                                <div class="flex flex-col space-y-0.5 md:space-y-1 z-10 flex-1">
                                    <span class="text-[10px] md:text-sm text-gray-500 font-medium leading-tight">Piutang</span>
                                    <span class="text-sm md:text-lg lg:text-lg font-bold text-rose-600 tracking-tighter" x-text="formatRupiah(data.summary.piutang)"></span>
                                </div>
                                <div class="shrink-0 hidden lg:flex items-center justify-center aspect-square w-10 lg:w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-md text-white z-10">
                                    <i class="fas fa-wallet text-lg lg:text-xl"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-2 pointer-events-none z-0">
                                    <i class="fas fa-wallet text-3xl text-primary/10"></i>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                            
                    <div class="bg-white px-3 pt-4 md:px-6 md:pt-6 pb-0 rounded-xl shadow-md border border-gray-100 lg:col-span-2 overflow-hidden">
                            
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-3 md:gap-4">
                                <h3 class="font-bold text-gray-700 text-xs md:text-sm uppercase tracking-wide">
                                    Tren Pendapatan & Keuntungan
                                </h3>
                                
                                <div class="flex items-center justify-end gap-3 md:gap-6 w-full sm:w-auto">
                                    <button @click="toggleDataset(0)" class="flex items-center gap-1.5 md:gap-2 group focus:outline-none">
                                        <div class="w-6 md:w-8 h-2.5 md:h-3 border-2 border-[#6366f1] rounded-[2px] bg-[#6366f1]/5 transition-colors"
                                             :class="isDatasetHidden(0) ? '!bg-gray-100 !border-gray-300' : ''"></div>
                                        <span class="text-[10px] md:text-xs font-semibold text-gray-600 group-hover:text-gray-800 transition-colors"
                                              :class="isDatasetHidden(0) ? 'line-through text-gray-400' : ''">Pendapatan</span>
                                    </button>
                                    <button @click="toggleDataset(1)" class="flex items-center gap-1.5 md:gap-2 group focus:outline-none">
                                        <div class="w-6 md:w-8 h-2.5 md:h-3 border-2 border-[#10b981] rounded-[2px] bg-[#10b981]/5 transition-colors"
                                             :class="isDatasetHidden(1) ? '!bg-gray-100 !border-gray-300' : ''"></div>
                                        <span class="text-[10px] md:text-xs font-semibold text-gray-600 group-hover:text-gray-800 transition-colors"
                                              :class="isDatasetHidden(1) ? 'line-through text-gray-400' : ''">Keuntungan</span>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="h-[240px] md:h-80 relative w-full">
                                <canvas id="dailyTrendChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white px-3 pt-4 pb-4 md:px-6 md:pt-6 md:pb-6 rounded-xl shadow-md border border-gray-100 flex flex-col">
                            <div class="flex items-center justify-between mb-2"> 
                                <h3 class="font-bold text-gray-700 text-xs md:text-sm uppercase tracking-wide">
                                    Tipe Pelanggan
                                </h3>
                            </div>

                            <div class="h-[220px] md:h-[240px] relative w-full flex items-center justify-center mb-4">
                                <canvas id="clientTypeChart"></canvas>
                                <div x-show="!data.charts.client_types || data.charts.client_types.length === 0" 
                                        class="absolute inset-0 flex flex-col items-center justify-center text-gray-400"
                                        style="display: none;">
                                    <img src="<?= base_url('images/illustration/nodata.png') ?>" class="w-24 h-auto mb-2 opacity-90">
                                    <span class="text-xs">Data Tipe Client Kosong</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-x-6 md:gap-x-8 gap-y-2 md:gap-y-3 border-t border-gray-50 pt-4 mx-auto w-fit" 
                                x-show="data.charts.client_types && data.charts.client_types.length > 0">
                                <template x-for="(type, index) in data.charts.client_types" :key="index">
                                    <button @click="toggleClientType(index)" 
                                            class="flex items-center gap-1.5 md:gap-2 group cursor-pointer transition-all focus:outline-none text-left"
                                            :class="hiddenClientTypes.includes(index) ? 'opacity-40 grayscale' : 'hover:opacity-80'">
                                        <span class="w-2.5 h-2.5 md:w-3 md:h-3 rounded-full flex-shrink-0 shadow-sm transition-transform group-hover:scale-110"
                                            :style="'background-color: ' + getChartColor(index)"></span>
                                        <div class="flex flex-col leading-none min-w-0 transition-colors">
                                            <span class="text-[10px] md:text-xs font-semibold text-gray-600 truncate max-w-[100px] md:max-w-[120px]" 
                                                :class="hiddenClientTypes.includes(index) ? 'line-through text-gray-400' : ''"
                                                x-text="type.type_name || 'Tanpa Tipe'"></span>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>

                    </div> 
                </div>
                <div x-show="activeTab === 'profit'" x-transition.opacity.duration.300ms class="space-y-6" style="display: none;">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        
                        <div class="lg:col-span-2 flex flex-col space-y-3">
                            
                        <h1 class="font-bold text-base md:text-lg text-gray-700 flex items-center mb-1">
                                <i class="fas fa-sack-dollar text-base md:text-lg text-primary mr-2"></i> Profit Produk
                            </h1>

                            <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                                <div class="overflow-x-auto no-scrollbar">
                                <table class="w-full text-center">
                                        <thead class="bg-primary text-white text-[9px] md:text-xs uppercase font-bold">
                                            <tr>
                                                <th class="px-3 md:px-6 py-3 md:py-4 rounded-tl-lg text-center">Produk</th> 
                                                <th class="px-2 md:px-6 py-3 md:py-4 text-center">Qty</th>
                                                <th class="px-3 md:px-6 py-3 md:py-4 text-center">Omset</th>
                                                <th class="px-3 md:px-6 py-3 md:py-4 text-center rounded-tr-lg">Profit Bersih</th> 
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100 text-xs md:text-sm">
                                            <template x-for="(item, index) in data.tables.product_performance" :key="index">
                                                <tr class="hover:bg-gray-50 transition-colors">
                                                    
                                                    <td class="px-3 md:px-6 py-2.5 md:py-4 font-bold text-gray-700 text-[11px] md:text-sm leading-tight text-left" x-text="item.nama_product"></td>
                                                    
                                                    <td class="px-2 md:px-6 py-2.5 md:py-4 text-center">
                                                        <div class="flex justify-center">
                                                            <span class="flex items-center justify-center w-5 h-5 md:w-6 md:h-6 rounded-full bg-gray-100 text-gray-700 font-bold text-[10px] md:text-xs shadow-sm border border-gray-200" 
                                                                  x-text="item.terjual">
                                                            </span>
                                                        </div>
                                                    </td>

                                                    <td class="px-3 md:px-6 py-2.5 md:py-4 text-center text-gray-500 font-medium text-[10px] md:text-sm whitespace-nowrap" x-text="formatRupiah(item.omset)"></td>
                                                    
                                                    <td class="px-3 md:px-6 py-2.5 md:py-4 text-center whitespace-nowrap">
                                                        <div class="font-bold text-emerald-600 text-[11px] md:text-sm" x-text="formatRupiah(item.profit)"></div>
                                                        <div class="text-[9px] md:text-[10px] mt-0.5" 
                                                             :class="(item.profit / item.omset) * 100 >= 40 ? 'text-emerald-500' : 'text-orange-500'">
                                                            <span x-text="'Margin: ' + ((item.profit / item.omset) * 100).toFixed(0) + '%'"></span>
                                                        </div>
                                                    </td>

                                                </tr>
                                            </template>
                                            
                                            <tr x-show="!data.tables.product_performance || data.tables.product_performance.length === 0">
                                                <td colspan="4" class="text-center py-8 md:py-10">
                                                    <div class="flex flex-col items-center justify-center">
                                                        <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-24 md:w-36 h-auto mb-2 md:mb-3 opacity-90 hover:scale-105 transition-transform duration-300">
                                                        <h4 class="text-gray-700 font-bold text-xs md:text-sm mb-1">Belum Ada Penjualan!</h4>
                                                        <p class="text-gray-500 font-medium text-[10px] md:text-xs text-center">Data profit produk belum tersedia di periode ini.</p>
                                                    </div>
                                                </td>
                                            </tr>                                        
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col space-y-6"> 
                            
                            <div class="hidden lg:block h-7"></div>
                            
                            <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                                <div class="p-3 md:p-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                                    <h3 class="font-bold text-gray-700 text-xs md:text-sm flex items-center gap-2">
                                        <i class="fas fa-chart-line text-primary"></i> Trend Profit: Event vs Regular
                                    </h3>
                                </div>
                                
                                <div class="p-3 md:p-4">
                                    <div class="relative h-48 md:h-56 w-full">
                                        <canvas id="chartProfitTrend"></canvas>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col space-y-2 md:space-y-3">
                                
                                <h1 class="font-bold text-base md:text-lg text-gray-700 flex items-center">
                                    <i class="fas fa-tags text-base md:text-lg text-primary mr-2"></i> Profitabilitas Kategori
                                </h1>
                                
                                <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                                    <div class="overflow-x-auto no-scrollbar">
                                    <table class="w-full text-center">
                                            <thead class="bg-primary text-white text-[9px] md:text-[10px] uppercase font-bold">
                                                <tr>
                                                    <th class="px-3 md:px-4 py-2.5 md:py-3 text-center">Kategori</th>
                                                    <th class="px-3 md:px-4 py-2.5 md:py-3 text-center">Profit</th>
                                                    <th class="px-3 md:px-4 py-2.5 md:py-3 text-center">Margin</th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody class="divide-y divide-gray-50 text-[11px] md:text-xs">
                                                <template x-for="(cat, index) in data.charts.profit_by_category" :key="index">
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="px-3 md:px-4 py-2.5 md:py-3 font-medium text-gray-700 whitespace-nowrap text-left" x-text="cat.category_name || 'Lainnya'"></td>
                                                        <td class="px-3 md:px-4 py-2.5 md:py-3 font-bold text-gray-800 whitespace-nowrap text-center" x-text="formatRupiah(cat.total_profit)"></td>
                                                        <td class="px-3 md:px-4 py-2.5 md:py-3 text-center">
                                                            <span class="font-bold" 
                                                                  :class="((cat.total_profit / cat.omset) * 100) >= 50 ? 'text-emerald-500' : 'text-gray-500'"
                                                                  x-text="((cat.total_profit / cat.omset) * 100).toFixed(0) + '%'"></span>
                                                        </td>
                                                    </tr>
                                                </template>
                                                
                                                <tr x-show="!data.charts.profit_by_category || data.charts.profit_by_category.length === 0">
                                                    <td colspan="3" class="text-center py-6 md:py-8">
                                                        <div class="flex flex-col items-center justify-center">
                                                            <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-20 md:w-28 h-auto mb-2 opacity-90 hover:scale-105 transition-transform duration-300">
                                                            <p class="text-gray-500 font-medium text-[10px] md:text-xs text-center">Kategori masih kosong.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                    </div>
                </div>

                <div x-show="activeTab === 'customers'" x-transition.opacity.duration.300ms class="space-y-6" style="display: none;">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <div class="lg:col-span-2 flex flex-col space-y-2 md:space-y-3">
                            
                            <h1 class="font-bold text-base md:text-lg text-gray-700 flex items-center mb-1">
                                <i class="fas fa-award text-base md:text-lg text-primary mr-2"></i> Top Pelanggan
                            </h1>
                            
                            <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                                <div class="overflow-x-auto no-scrollbar">
                                    <table class="w-full text-left">
                                        
                                        <thead class="bg-primary text-white text-[9px] md:text-xs uppercase font-bold">
                                            <tr>
                                                <th class="px-2 md:px-5 py-2.5 md:py-3.5 rounded-tl-lg w-10 md:w-14 text-center">Rank</th>
                                                <th class="px-3 md:px-5 py-2.5 md:py-3.5">Pelanggan</th>
                                                
                                                <th class="hidden md:table-cell px-5 py-3.5 text-center">Jml Order</th>
                                                
                                                <th class="px-3 md:px-5 py-2.5 md:py-3.5 text-right rounded-tr-lg md:rounded-none">Total Belanja</th>
                                                
                                                <th class="hidden md:table-cell px-5 py-3.5 rounded-tr-lg text-right">Terakhir Datang</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody class="divide-y divide-gray-100 text-[11px] md:text-sm">
                                            <template x-for="(cust, index) in data.tables.top_customers" :key="index">
                                                <tr class="hover:bg-gray-50 transition-colors">
                                                    
                                                    <td class="px-2 md:px-5 py-2.5 md:py-3.5 text-center font-bold">
                                                        <span x-show="index === 0" class="text-yellow-500 text-sm md:text-lg drop-shadow-sm" title="Juara 1"><i class="fas fa-trophy"></i></span>
                                                        <span x-show="index > 0" class="text-gray-400 text-[10px] md:text-sm" x-text="index + 1"></span>
                                                    </td>
                                                    
                                                    <td class="px-3 md:px-5 py-2.5 md:py-3.5">
                                                        <div class="font-bold text-gray-700 text-[11px] md:text-sm whitespace-nowrap" x-text="cust.customer_name"></div>
                                                        
                                                        <div class="md:hidden flex items-center gap-1.5 mt-1">
                                                            <span class="bg-blue-50 text-blue-600 px-1.5 py-0.5 rounded text-[8px] font-bold border border-blue-100" x-text="cust.total_trx + 'x'"></span>
                                                            <span class="text-[9px] text-gray-400" x-text="formatDate(cust.last_order)"></span>
                                                        </div>
                                                    </td>
                                                    
                                                    <td class="hidden md:table-cell px-5 py-3.5 text-center">
                                                        <span class="bg-blue-50 text-blue-600 py-1 px-2 rounded-md text-xs font-bold border border-blue-100" 
                                                              x-text="cust.total_trx + 'x'"></span>
                                                    </td>

                                                    <td class="px-3 md:px-5 py-2.5 md:py-3.5 text-right font-bold text-gray-800 text-[11px] md:text-sm whitespace-nowrap" x-text="formatRupiah(cust.total_spent)"></td>
                                                    
                                                    <td class="hidden md:table-cell px-5 py-3.5 text-right text-gray-500 text-xs whitespace-nowrap" x-text="formatDate(cust.last_order)"></td>

                                                </tr>
                                            </template>
                                            
                                            <tr x-show="!data.tables.top_customers || data.tables.top_customers.length === 0">
                                                <td colspan="5" class="text-center py-8 md:py-10">
                                                    <div class="flex flex-col items-center justify-center">
                                                        <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-24 md:w-36 h-auto mb-2 md:mb-3 opacity-90 hover:scale-105 transition-transform duration-300">
                                                        <h4 class="text-gray-700 font-bold text-xs md:text-sm mb-1">Belum Ada Pelanggan!</h4>
                                                        <p class="text-gray-500 font-medium text-[10px] md:text-xs text-center">Data pelanggan top belum tersedia di periode ini.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col space-y-2 md:space-y-3">
                            
                            <h1 class="font-bold text-base md:text-lg text-gray-700 flex items-center mb-1">
                                <i class="fas fa-user-clock text-base md:text-lg text-rose-500 mr-2"></i> Pelanggan Hilang
                            </h1>

                            <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden flex flex-col h-full">
                                
                                <div class="p-3 md:p-4 border-b border-gray-50 bg-rose-50/30">
                                    <p class="text-[10px] md:text-xs text-gray-500 leading-relaxed">
                                        Pelanggan di bawah ini dulu pernah beli, tapi sudah lebih dari 30 hari tidak kembali. <span class="font-bold text-rose-500">Hubungi mereka!</span>
                                    </p>
                                </div>
                                
                                <div class="divide-y divide-gray-50 overflow-y-auto max-h-[400px]">
                                    <template x-for="lost in data.tables.lost_customers" :key="lost.customer_name">
                                        <div class="p-3 md:p-4 hover:bg-gray-50 transition-colors group">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <h4 class="font-bold text-gray-700 text-[11px] md:text-sm whitespace-nowrap" x-text="lost.customer_name"></h4>
                                                    <p class="text-[9px] md:text-[10px] text-gray-400 mt-0.5">
                                                        Terakhir: <span x-text="formatDate(lost.last_order)"></span>
                                                    </p>
                                                </div>
                                                <div class="text-right pl-2">
                                                    <span class="block text-[11px] md:text-sm font-bold text-gray-800 whitespace-nowrap" x-text="formatRupiah(lost.total_spent)"></span>
                                                </div>
                                            </div>
                                            
                                            <a :href="'https://api.whatsapp.com/send?text=Halo ' + encodeURIComponent(lost.customer_name) + ', apa kabar? Sudah lama nih tidak mampir ke toko, kami ada menu baru lho!'" 
                                               target="_blank"
                                               class="mt-2.5 md:mt-3 w-full py-1.5 md:py-2 text-[10px] md:text-xs font-bold text-primary bg-primary/5 hover:bg-primary hover:text-white rounded border border-primary/20 transition-all flex items-center justify-center gap-1.5 md:gap-2 cursor-pointer no-underline">
                                                <i class="fab fa-whatsapp text-sm md:text-base"></i> Sapa Pelanggan
                                            </a>
                                        </div>
                                    </template>

                                    <div x-show="!data.tables.lost_customers || data.tables.lost_customers.length === 0" class="p-8 text-center flex flex-col items-center justify-center h-full">
                                        <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Aman" class="w-24 md:w-28 h-auto mb-3 opacity-90 hover:scale-105 transition-transform duration-300">
                                        <h4 class="text-gray-700 font-bold text-sm mb-1">Aman Terkendali!</h4>
                                        <p class="text-gray-500 font-medium text-xs text-center">Tidak ada pelanggan yang tidak aktif / hilang.</p>
                                    </div>
                                </div>
                            </div>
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