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
            <div class="flex justify-between items-center pt-22 px-4 pb-4 md:pt-24 md:px-6 md:pb-6 lg:p-8">
                <div>
                    <h1 class="text-xl text-primary font-primary font-bold">Dashboard Admin</h1>
                    <p class="text-sm md:text-base text-gray-500">Selamat datang, <span class="font-semibold text-primary"><?= session()->get('nama_lengkap') ?></span></p>
                </div>
                <div class="hidden md:block border border-gray-200 rounded-md px-3 py-2 bg-white text-sm shadow-sm">
                    <?= date('l, d M Y'); ?>
                </div>
            </div>

            <hr class="border-gray-200 mx-4 md:mx-6 lg:mx-8">

            <div class="mt-4 md:mt-6 lg:mt-8 px-4 md:px-6 lg:px-8 pb-20">
                
                <!-- Statistik Order (4 kartu persis seperti contoh) -->
                <div class="flex flex-col space-y-2">
                    <h1 class="font-bold text-lg text-gray-700">
                        <i class="fas fa-calculator text-lg text-primary inline-flex mr-1"></i>
                        Statistik Cepat
                    </h1>
                    <div id="order-stats-container">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                            
                            <!-- Omset Hari Ini -->
                            <div class="bg-white rounded-md shadow-md flex justify-between items-center p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col space-y-1 z-10">
                                    <span class="text-sm text-gray-500 font-medium">Omset Hari Ini</span>
                                    <span class="text-lg lg:text-xl font-bold text-primary" x-text="formatRupiah(data.todaySales)"></span>
                                </div>
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-wallet text-xl text-white"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-4 pointer-events-none">
                                    <i class="fas fa-wallet text-5xl text-primary/10"></i>
                                </div>
                            </div>

                            <!-- Total Order Hari Ini -->
                            <div class="bg-white rounded-md shadow-md flex justify-between items-center p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col space-y-1 z-10">
                                    <span class="text-sm text-gray-500 font-medium">Total Order Hari Ini</span>
                                    <span class="text-lg lg:text-xl font-bold text-primary" x-text="data.todayOrders"></span>
                                </div>
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-shopping-cart text-xl text-white"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-4 pointer-events-none">
                                    <i class="fas fa-shopping-cart text-5xl text-primary/10"></i>
                                </div>
                            </div>

                            <!-- Order Diproses -->
                            <div class="bg-white rounded-md shadow-md flex justify-between items-center p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col space-y-1 z-10">
                                    <span class="text-sm text-gray-500 font-medium">Order Diproses</span>
                                    <span class="text-lg lg:text-xl font-bold text-primary" x-text="data.activeOrders"></span>
                                </div>
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-hourglass-half text-xl text-white"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-4 pointer-events-none">
                                    <i class="fas fa-hourglass-half text-5xl text-primary/10"></i>
                                </div>
                            </div>

                            <!-- Piutang Berjalan -->
                            <div class="bg-white rounded-md shadow-md flex justify-between items-center p-4 lg:p-6 overflow-hidden relative group hover:shadow-lg transition-all duration-300">
                                <div class="flex flex-col space-y-1 z-10">
                                    <span class="text-sm text-gray-500 font-medium">Piutang Berjalan</span>
                                    <span class="text-lg lg:text-xl font-bold text-rose-600" x-text="formatRupiah(data.totalPiutang)"></span>
                                </div>
                                <div class="hidden lg:flex items-center justify-center aspect-square w-12 rounded-md bg-gradient-to-br from-primary to-accent-2 shadow-secondary shadow-md">
                                    <i class="fas fa-file-invoice-dollar text-xl text-white"></i>
                                </div>
                                <div class="lg:hidden flex items-center absolute right-0 top-0 bottom-0 pr-4 pointer-events-none">
                                    <i class="fas fa-file-invoice-dollar text-5xl text-primary/10"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

               <!-- Baris Pertama: Grafik Tren + Top Produk -->
               <div class="mt-6 flex flex-col space-y-4">
                    <div class="flex flex-col space-y-2">
                        <h1 class="font-bold text-lg text-gray-700">
                            <i class="fas fa-chart-simple text-lg text-primary inline-flex mr-1"></i>
                            Grafik Data
                        </h1>
                    </div>
                    <div class="flex flex-col lg:flex-row gap-4 items-stretch">

                    <!-- Grafik Tren 7 Hari -->
                    <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 lg:w-2/3 flex flex-col">
                        <h2 class="font-bold text-gray-700 mb-4">Tren Omset 7 Hari Terakhir</h2>
                        <div class="flex-1" style="position: relative; min-height: 300px;">
                            <canvas id="salesChart" style="position: absolute; width:100%; height:100%;"></canvas>
                        </div>
                    </div>

                    <!-- Top Produk Bulan Ini -->
                    <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 lg:w-1/3 flex flex-col h-full">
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
                            <div class="grid grid-cols-3 gap-2" x-show="data.topProducts && data.topProducts.length > 0">
                                <template x-for="(product, index) in data.topProducts.slice(0, 6)" :key="index">
                                    <div class="bg-white border border-gray-100 rounded-lg p-1.5 hover:shadow-md transition-shadow duration-200 flex flex-col">
                                        <!-- Gambar Produk -->
                                        <div class="aspect-square w-full bg-gray-50 rounded-md overflow-hidden border border-gray-100 mb-1.5 relative group">
                                            <template x-if="product.photo">
                                                <img :src="product.photo" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                            </template>
                                            <template x-if="!product.photo">
                                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                    <i class="fas fa-image text-base"></i>
                                                </div>
                                            </template>
                                            <div class="absolute top-0.5 left-0.5 bg-black/50 backdrop-blur-[1px] text-white text-[7px] font-bold px-1 py-0.5 rounded">
                                                <span x-text="'#' + (index + 1)"></span>
                                            </div>
                                        </div>
                                        <!-- Info Produk -->
                                        <div class="flex flex-col min-w-0">
                                            <div class="mb-0.5">
                                                <div class="text-[8px] uppercase tracking-wider text-gray-500 font-medium truncate" x-text="product.category_name || 'Lainnya'"></div>
                                                <h3 class="text-[10px] font-bold text-gray-800 leading-tight truncate" :title="product.name" x-text="product.name"></h3>
                                            </div>
                                            <div class="flex items-center justify-between mt-0.5">
                                                <span class="text-[9px] font-bold text-primary" x-text="formatRupiah(product.price)"></span>
                                                <div class="text-[7px] font-medium text-gray-500 bg-gray-100 px-1 py-0.5 rounded-full" x-text="product.total_sold + ' Sold'"></div>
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
                    <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 lg:w-1/3 flex flex-col">
                        <h2 class="font-bold text-gray-700 mb-4 text-left">Status Pembayaran (Bulan Ini)</h2>
                        <div class="flex-1 flex items-center justify-center">
                            <div class="w-full max-w-xs" style="height: 280px;">
                                <canvas id="paymentStatusChart" style="height:100%; width:100%"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Transaksi Terakhir -->
                    <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 lg:w-2/3 flex flex-col">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-bold text-gray-700">Transaksi Terakhir</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3">Waktu</th>
                                        <th class="px-4 py-3">Pelanggan</th>
                                        <th class="px-4 py-3">Status Order</th>
                                        <th class="px-4 py-3 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="data.recentTransactions && data.recentTransactions.length">
                                        <!-- Batasi hanya 4 transaksi terbaru -->
                                        <template x-for="(trx, index) in data.recentTransactions.slice(0, 4)" :key="index">
                                            <tr class="bg-white border-b hover:bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap" x-text="new Date(trx.transaction_date).toLocaleDateString('id-ID', {day:'2-digit', month:'short', hour:'2-digit', minute:'2-digit'})"></td>
                                                <td class="px-4 py-3 font-medium text-gray-800" x-text="trx.customer_name || 'Pelanggan Umum'"></td>
                                                <td class="px-4 py-3">
                                                    <div class="flex flex-col space-y-1">
                                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-sm w-max"
                                                            :class="{
                                                                'bg-green-100 text-green-700': trx.status_order === 'selesai',
                                                                'bg-blue-100 text-blue-700': trx.status_order === 'proses',
                                                                'bg-yellow-100 text-yellow-700': trx.status_order === 'pending',
                                                                'bg-red-100 text-red-700': trx.status_order === 'batal'
                                                            }" x-text="trx.status_order"></span>
                                                        <span class="text-[10px] uppercase font-bold"
                                                            :class="{
                                                                'text-green-600': trx.status_bayar === 'lunas',
                                                                'text-orange-500': trx.status_bayar === 'dp',
                                                                'text-red-500': trx.status_bayar === 'belum_bayar'
                                                            }" x-text="trx.status_bayar === 'belum_bayar' ? 'Belum Bayar' : trx.status_bayar"></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 text-right font-bold text-gray-900" x-text="formatRupiah(trx.total)"></td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template x-if="!data.recentTransactions || data.recentTransactions.length === 0">
                                        <tr>
                                            <td colspan="4" class="text-center py-6">
                                                <div class="flex flex-col items-center justify-center min-h-[150px]">
                                                    <img src="<?= base_url('images/illustration/nodata.png') ?>" class="w-24 md:w-36 h-auto opacity-80" alt="No Data">
                                                    <p class="text-gray-500 mt-2">Belum ada transaksi.</p>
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