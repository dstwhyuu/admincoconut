<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Dashboard Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="">
    <div class="fixed top-0 w-full z-40">
        <?= $this->include('components/header'); ?>
    </div>

    <div class="flex">
        <?= $this->include('components/sidebar'); ?>

        <div x-data="dashboard()" x-init="init()" @resize.window="renderCharts()"
            class="flex flex-col flex-1 font-secondary overflow-y-auto min-h-screen">
            
            <!-- Header dengan tanggal -->
            <div class="flex flex-row justify-between items-center pt-18 px-4 pb-4 md:pt-24 md:px-6 md:pb-6 lg:p-8 gap-3">
                <div class="min-w-0 flex-1">
                    <h1 class="text-xl md:text-2xl text-primary font-primary font-bold truncate">Dashboard Admin</h1>
                    <p class="text-gray-500 text-[13px] md:text-base mt-0.5 md:mt-0 truncate">Selamat datang, <span class="font-semibold text-primary"><?= session()->get('nama_lengkap') ?></span></p>
                </div>
                <div class="shrink-0 hidden md:block border border-gray-200 rounded-md px-3 py-2 bg-white text-sm shadow-sm">
                    <?= date('l, d M Y'); ?>
                </div>
            </div>

            <hr class="border-gray-200 mx-4 md:mx-6 lg:mx-8">

            
            <div class="mt-4 md:mt-6 lg:mt-8 px-4 md:px-6 lg:px-8 pb-6 md:pb-8">
                <!-- Statistik Order (4 kartu persis seperti contoh) -->
                <div class="flex flex-col space-y-2">
                <h1 class="font-bold text-base md:text-lg text-gray-700 mb-2">
                        <i class="fas fa-calculator text-base md:text-lg text-primary inline-flex mr-1"></i>
                        Statistik Cepat
                    </h1>
                    <div id="order-stats-container">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-6">
                            
                            <div class="bg-white rounded-md shadow-md flex justify-between items-center p-3 md:p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col space-y-0.5 md:space-y-1 z-10 w-full">
                                    <span class="text-[10px] md:text-sm text-gray-500 font-medium leading-tight">Omset Hari Ini</span>
                                    <span class="text-sm md:text-lg lg:text-xl font-bold text-primary truncate" x-text="formatRupiah(data.todaySales)"></span>
                                </div>
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-wallet text-xl text-white"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-2 md:pr-4 pointer-events-none">
                                    <i class="fas fa-wallet text-3xl md:text-5xl text-primary/10"></i>
                                </div>
                            </div>

                            <div class="bg-white rounded-md shadow-md flex justify-between items-center p-3 md:p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col space-y-0.5 md:space-y-1 z-10 w-full">
                                    <span class="text-[10px] md:text-sm text-gray-500 font-medium leading-tight">Order Hari Ini</span>
                                    <span class="text-sm md:text-lg lg:text-xl font-bold text-primary truncate" x-text="data.todayOrders"></span>
                                </div>
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-shopping-cart text-xl text-white"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-2 md:pr-4 pointer-events-none">
                                    <i class="fas fa-shopping-cart text-3xl md:text-5xl text-primary/10"></i>
                                </div>
                            </div>

                            <div class="bg-white rounded-md shadow-md flex justify-between items-center p-3 md:p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col space-y-0.5 md:space-y-1 z-10 w-full">
                                    <span class="text-[10px] md:text-sm text-gray-500 font-medium leading-tight">Order Diproses</span>
                                    <span class="text-sm md:text-lg lg:text-xl font-bold text-primary truncate" x-text="data.activeOrders"></span>
                                </div>
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-hourglass-half text-xl text-white"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-2 md:pr-4 pointer-events-none">
                                    <i class="fas fa-hourglass-half text-3xl md:text-5xl text-primary/10"></i>
                                </div>
                            </div>

                            <div class="bg-white rounded-md shadow-md flex justify-between items-center p-3 md:p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col space-y-0.5 md:space-y-1 z-10 w-full">
                                    <span class="text-[10px] md:text-sm text-gray-500 font-medium leading-tight">Piutang Berjalan</span>
                                    <span class="text-sm md:text-lg lg:text-xl font-bold text-rose-600 truncate" x-text="formatRupiah(data.totalPiutang)"></span>
                                </div>
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-file-invoice-dollar text-xl text-white"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-2 md:pr-4 pointer-events-none">
                                    <i class="fas fa-file-invoice-dollar text-3xl md:text-5xl text-primary/10"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

               <!-- Baris Pertama: Grafik Tren + Top Produk -->
               <div class="mt-6 flex flex-col space-y-4">
               <div class="flex flex-col space-y-2 mb-2">
                        <h1 class="font-bold text-base md:text-lg text-gray-700">
                            <i class="fas fa-chart-simple text-base md:text-lg text-primary inline-flex mr-1"></i>
                            Grafik Data
                        </h1>
                    </div>
                    <div class="flex flex-col lg:flex-row gap-4 items-stretch">

                    <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 lg:w-2/3 flex flex-col">
                        <h2 class="font-bold text-gray-700 mb-4">Tren Omset 7 Hari Terakhir</h2>
                        <div class="flex-1 relative min-h-[220px] md:min-h-[300px]">
                            <canvas id="salesChart" class="absolute inset-0 w-full h-full"></canvas>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 lg:w-1/3 flex flex-col max-h-[350px] lg:max-h-[390px]">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-bold text-gray-700">Top Produk (Bulan Ini)</h2>
                            <a href="<?= base_url('admin/product') ?>" class="text-xs text-primary hover:underline">Lihat Semua</a>
                        </div>
                        <div class="flex-1 overflow-y-auto pr-1">
                            <template x-if="!data.topProducts || data.topProducts.length === 0">
                                <div class="flex flex-col items-center justify-center h-full">
                                    <img src="<?= base_url('images/illustration/nodata.png') ?>" class="w-24 md:w-36 h-auto opacity-80" alt="No Data">
                                    <p class="text-gray-500 text-center text-sm mt-2">Belum ada penjualan bulan ini.</p>
                                </div>
                            </template>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-1.5 md:gap-3" x-show="data.topProducts && data.topProducts.length > 0">
                                
                                <template x-for="(product, index) in data.topProducts.slice(0, 4)" :key="index">
                                    <div class="bg-white border border-gray-100 rounded-lg p-1 md:p-2 hover:shadow-md transition-shadow duration-200 flex flex-col overflow-hidden">
                                        
                                        <div class="w-full h-[70px] sm:h-[90px] md:h-auto md:aspect-square bg-gray-50 rounded overflow-hidden relative shrink-0 mb-1">
                                            <template x-if="product.photo">
                                                <img :src="product.photo" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!product.photo">
                                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                    <i class="fas fa-image text-xs md:text-base"></i>
                                                </div>
                                            </template>
                                            
                                            <div class="absolute top-1 left-1 bg-black/60 backdrop-blur-[1px] text-white text-[7px] font-bold px-1.5 py-0.5 rounded leading-none">
                                                <span x-text="'#' + (index + 1)"></span>
                                            </div>
                                        </div>

                                        <div class="flex flex-col flex-1 min-w-0 justify-between">
                                            <h3 class="text-[9px] md:text-[11px] font-bold text-gray-800 leading-tight truncate w-full" :title="product.name" x-text="product.name"></h3>
                                            
                                            <div class="flex items-center justify-between mt-1 pt-1 border-t border-gray-100/70 w-full">
                                                <span class="text-[8px] md:text-[11px] font-extrabold text-primary truncate pr-1" x-text="formatRupiah(product.price)"></span>
                                                <div class="text-[7px] md:text-[10px] font-medium text-gray-500 whitespace-nowrap bg-gray-50 px-1 py-0.5 rounded" x-text="product.total_sold + ' Sold'"></div>
                                            </div>
                                        </div>

                                    </div>
                                </template>

                            </div>
                        </div>
                    </div>
                </div>
                   <!-- Baris Kedua: Status Pembayaran + Transaksi Terakhir -->
                <div class="flex flex-col lg:flex-row gap-4 mt-4">
                    <!-- Status Pembayaran (Doughnut) -->
                    <div class="bg-white rounded-lg shadow-md p-3 md:p-6 lg:w-1/3 flex flex-col">
                        <h2 class="text-sm md:text-base font-bold text-gray-700 mb-2 md:mb-4 text-left">Status Pembayaran (Bulan Ini)</h2>
                        
                        <div class="flex-1 flex flex-col min-h-0 justify-center">
                            
                            <div x-show="!data.paymentStatus || data.paymentStatus.reduce((a, b) => a + b, 0) === 0" class="flex flex-col items-center justify-center h-full w-full py-6">
                                <img src="<?= base_url('images/illustration/nodata.png') ?>" class="w-24 md:w-32 h-auto opacity-80" alt="No Data">
                                <p class="text-gray-500 text-center text-sm mt-3">Belum ada transaksi bulan ini.</p>
                            </div>
                    
                            <div x-show="data.paymentStatus && data.paymentStatus.reduce((a, b) => a + b, 0) > 0" class="flex flex-col w-full h-full">
                                
                                <div class="w-full max-w-xs relative h-[180px] md:h-[260px] flex-shrink-0 m-auto">
                                    <canvas id="paymentStatusChart" class="absolute inset-0 w-full h-full"></canvas>
                                </div>
                                
                                <div class="flex items-center justify-center gap-3 md:gap-5 mt-4 md:mt-6 pt-4 w-full border-t border-gray-50/0">
                                    
                                    <button @click="togglePaymentStatus(0)" class="flex items-center gap-1.5 md:gap-2 group focus:outline-none transition-all" :class="hiddenPaymentStatus.includes(0) ? 'opacity-40 grayscale' : 'hover:opacity-80'">
                                        <span class="w-2.5 h-2.5 md:w-3 md:h-3 rounded-full shadow-sm bg-[#10B981] transition-transform group-hover:scale-110"></span>
                                        <span class="text-[10px] md:text-xs font-semibold text-gray-600 transition-colors" :class="hiddenPaymentStatus.includes(0) ? 'line-through text-gray-400' : 'group-hover:text-gray-800'">Lunas</span>
                                    </button>
                                    
                                    <button @click="togglePaymentStatus(1)" class="flex items-center gap-1.5 md:gap-2 group focus:outline-none transition-all" :class="hiddenPaymentStatus.includes(1) ? 'opacity-40 grayscale' : 'hover:opacity-80'">
                                        <span class="w-2.5 h-2.5 md:w-3 md:h-3 rounded-full shadow-sm bg-[#F59E0B] transition-transform group-hover:scale-110"></span>
                                        <span class="text-[10px] md:text-xs font-semibold text-gray-600 transition-colors" :class="hiddenPaymentStatus.includes(1) ? 'line-through text-gray-400' : 'group-hover:text-gray-800'">DP</span>
                                    </button>
                                    
                                    <button @click="togglePaymentStatus(2)" class="flex items-center gap-1.5 md:gap-2 group focus:outline-none transition-all" :class="hiddenPaymentStatus.includes(2) ? 'opacity-40 grayscale' : 'hover:opacity-80'">
                                        <span class="w-2.5 h-2.5 md:w-3 md:h-3 rounded-full shadow-sm bg-[#EF4444] transition-transform group-hover:scale-110"></span>
                                        <span class="text-[10px] md:text-xs font-semibold text-gray-600 transition-colors" :class="hiddenPaymentStatus.includes(2) ? 'line-through text-gray-400' : 'group-hover:text-gray-800'">Belum Bayar</span>
                                    </button>
                    
                                </div>
                            </div>
                    
                        </div>
                    </div>
                    <!-- Transaksi Terakhir -->
                    <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 lg:w-2/3 flex flex-col">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-bold text-gray-700">Transaksi Terakhir</h2>
                        </div>
                        <div class="overflow-x-auto overflow-y-hidden">
                            <table class="w-full text-xs md:text-sm text-left text-gray-500">
                                <thead class="text-[10px] md:text-xs text-gray-700 uppercase bg-gray-50 border-b sticky top-0">
                                    <tr>
                                        <th class="px-2 md:px-4 py-2 md:py-3">Waktu</th>
                                        <th class="px-2 md:px-4 py-2 md:py-3">Pelanggan</th>
                                        <th class="px-2 md:px-4 py-2 md:py-3 text-center">Status</th>
                                        <th class="px-2 md:px-4 py-2 md:py-3 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="data.recentTransactions && data.recentTransactions.length">
                                        <template x-for="(trx, index) in data.recentTransactions.slice(0, 5)" :key="index">
                                            <tr class="bg-white border-b hover:bg-gray-50">
                                            <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-[10px] md:text-sm" x-text="formatDate(trx.transaction_date)"></td>                                                
                                                <td class="px-2 md:px-4 py-2 md:py-3 font-medium text-gray-800 text-[10px] md:text-sm truncate max-w-[80px] md:max-w-none" x-text="trx.customer_name || 'Pelanggan Umum'"></td>
                                                
                                                <td class="px-2 md:px-4 py-2 md:py-3 text-center">
                                                    
                                                    <div class="flex flex-col items-center space-y-1">
                                                        
                                                        <span class="px-1.5 md:px-2 py-0.5 text-[8px] md:text-[10px] font-bold uppercase rounded-sm w-max"
                                                            :class="{
                                                                'bg-green-100 text-green-700': trx.status_order === 'selesai',
                                                                'bg-blue-100 text-blue-700': trx.status_order === 'proses',
                                                                'bg-yellow-100 text-yellow-700': trx.status_order === 'pending',
                                                                'bg-red-100 text-red-700': trx.status_order === 'batal'
                                                            }" x-text="trx.status_order"></span>
                                                        
                                                        <span class="hidden md:block text-[10px] uppercase font-bold"
                                                            :class="{
                                                                'text-green-600': trx.status_bayar === 'lunas',
                                                                'text-orange-500': trx.status_bayar === 'dp',
                                                                'text-red-500': trx.status_bayar === 'belum_bayar'
                                                            }" x-text="trx.status_bayar === 'belum_bayar' ? 'Belum Bayar' : trx.status_bayar"></span>
                                                    </div>
                                                </td>
                                                <td class="px-2 md:px-4 py-2 md:py-3 text-right font-bold text-gray-800 text-[10px] md:text-sm whitespace-nowrap" x-text="formatRupiah(trx.total)"></td>                                            
                                            </tr>
                                        </template>
                                    </template>
                                    <template x-if="!data.recentTransactions || data.recentTransactions.length === 0">
                                        <tr>
                                            <td colspan="4" class="text-center py-6">
                                                <div class="flex flex-col items-center justify-center min-h-[150px]">
                                                    <img src="<?= base_url('images/illustration/nodata.png') ?>" class="w-24 md:w-36 h-auto opacity-80" alt="No Data">
                                                    <p class="text-gray-500 mt-2 text-xs md:text-sm">Belum ada transaksi.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const API_DASHBOARD_URL = "<?= base_url('admin/dashboard/data') ?>";
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= base_url('js/main/admin/dashboard.js') ?>?v=<?= time() ?>"></script>
<?= $this->endSection() ?>