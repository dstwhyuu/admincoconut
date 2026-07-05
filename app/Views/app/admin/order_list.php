<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Manajemen Order
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="min-h-screen flex flex-col" x-data="orderManagement">
    
    <div class="fixed top-0 w-full z-40">
        <?= $this->include('components/header'); ?>
    </div>

    <div class="flex">        
        <?= $this->include('components/sidebar'); ?>

        <main class="flex flex-col flex-1 bg-gray-50/30 font-secondary overflow-y-auto overflow-x-hidden min-h-screen">
                
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center pt-18 px-4 pb-4 md:pt-24 md:px-6 md:pb-6 lg:p-8 gap-3 md:gap-4">
                    
                    <div class="min-w-0 flex-1 w-full lg:w-auto">
                        <h1 class="text-xl md:text-2xl text-primary font-primary font-bold truncate">Manajemen Order</h1>
                        <p class="text-gray-600 text-[13px] md:text-base mt-0.5 md:mt-0 truncate">Kelola Reguler & Event Order.</p>
                    </div>

                    <div class="shrink-0 flex items-center gap-2 w-full lg:w-auto mt-1 lg:mt-0">

                        <div class="relative group flex-1 md:flex-none">
                            <div class="hidden md:flex absolute inset-y-0 left-0 pl-3 items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-primary"></i>
                            </div>
                            <input type="date" id="startDate" value="<?= $startDate ?? date('Y-m-01') ?>" 
                                   class="w-full pl-2 md:pl-10 pr-1 py-2 rounded-lg border-none bg-primary/5 text-primary font-bold text-xs md:text-sm focus:ring-2 focus:ring-primary/30 cursor-pointer transition-all hover:bg-primary/10 shadow-sm text-center md:text-left">
                        </div>
                        
                        <span class="text-gray-400 font-bold text-xs">-</span>

                        <div class="relative group flex-1 md:flex-none">
                             <div class="hidden md:flex absolute inset-y-0 left-0 pl-3 items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-primary"></i>
                            </div>
                            <input type="date" id="endDate" value="<?= $endDate ?? date('Y-m-t') ?>" 
                                   class="w-full pl-2 md:pl-10 pr-1 py-2 rounded-lg border-none bg-primary/5 text-primary font-bold text-xs md:text-sm focus:ring-2 focus:ring-primary/30 cursor-pointer transition-all hover:bg-primary/10 shadow-sm text-center md:text-left">
                        </div>

                        <button @click="applyDateFilter()" class="w-9 h-9 flex items-center justify-center bg-primary text-white rounded-lg hover:bg-primary/90 transition-all shadow-md active:scale-95 shrink-0" title="Terapkan Filter">
                            <i class="fas fa-filter text-xs md:text-sm"></i>
                        </button>
                    </div>
                </div>

                <hr class="border-gray-200 mx-4 md:mx-6 lg:mx-8">

                <div class="mt-2 md:mt-3 lg:mt-4 px-4 md:px-6 lg:px-8 pb-20 flex flex-col">
                                
                <div class="flex justify-center mb-5 relative z-10">
                <div class="relative grid grid-cols-2 bg-gray-100 p-1 rounded-lg md:rounded-xl border border-gray-200 w-full max-w-[320px] md:max-w-none md:w-auto md:min-w-[400px]">
                    
                    <div class="absolute top-1 bottom-1 left-1 w-[calc(50%-4px)] bg-white rounded-md md:rounded-lg shadow-sm transition-transform duration-300 ease-out z-0"
                         :class="currentTab === 'history' ? 'translate-x-full' : 'translate-x-0'">
                    </div>

                    <button @click="switchTab('active')" 
                            class="relative z-10 flex items-center justify-center gap-1.5 md:gap-2 px-2 py-1.5 md:px-4 md:py-2.5 text-xs md:text-sm font-bold rounded-md md:rounded-lg transition-colors duration-300"
                            :class="currentTab === 'active' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'">
                        <i class="fas fa-clipboard-list text-xs md:text-base" :class="currentTab === 'active' ? 'text-primary' : 'text-gray-400'"></i>
                        <span>Berjalan</span>
                    </button>

                    <button @click="switchTab('history')" 
                            class="relative z-10 flex items-center justify-center gap-1.5 md:gap-2 px-2 py-1.5 md:px-4 md:py-2.5 text-xs md:text-sm font-bold rounded-md md:rounded-lg transition-colors duration-300"
                            :class="currentTab === 'history' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'">
                        <i class="fas fa-history text-xs md:text-base" :class="currentTab === 'history' ? 'text-primary' : 'text-gray-400'"></i>
                        <span>Riwayat</span>
                    </button>

                </div>
            </div>
            
            <div class="hidden md:flex justify-between items-center mb-4 relative z-10">
                <h1 class="font-bold text-lg text-gray-700 flex items-center">
                    <i class="fas fa-list-alt text-lg text-primary mr-2"></i> 
                    <span>
                        Daftar List Order
                        <?php 
                            if(!empty($activeClientId) && !empty($clients)){
                                foreach($clients as $c){
                                    if($c['id_client'] == $activeClientId){
                                        echo '<span class="text-gray-400 mx-2">/</span><span class="text-primary">' . $c['business_name'] . '</span>';
                                        break;
                                    }
                                }
                            }
                        ?>
                    </span>
                </h1>
            </div>
            
            <div class="flex flex-col md:flex-row gap-2.5 md:gap-3 mb-4 items-stretch md:items-center relative z-10">
    
                <div class="relative w-full md:flex-1 group">
                    <div class="absolute inset-y-0 left-0 pl-3 md:pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 text-xs md:text-base group-focus-within:text-primary transition-colors"></i>
                    </div>

                    <input type="text" 
                        x-model.debounce.500ms="keyword" 
                        class="block w-full pl-9 md:pl-10 pr-9 md:pr-10 py-2 md:py-2.5 border border-gray-200 rounded-lg leading-5 bg-white text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-xs md:text-sm shadow-sm" 
                        placeholder="Cari nomor invoice, pelanggan, atau PIC...">

                    <button x-show="keyword.length > 0" 
                            @click="keyword = ''"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-90"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 cursor-pointer focus:outline-none"
                            style="display: none;">
                        <i class="fas fa-times-circle text-xs md:text-base"></i>
                    </button>
                </div>

                <div class="flex gap-2 w-full md:w-auto shrink-0">
                    
                    <button @click="openModal()" class="flex-1 md:flex-none px-3 md:px-5 py-2 md:py-2.5 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs md:text-sm font-bold hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm flex items-center justify-center gap-1.5 md:gap-2 whitespace-nowrap">
                        <i class="fas fa-sliders-h text-primary text-xs md:text-base"></i>
                        <span>Filter & Urutkan</span>
                        
                        <span x-show="activeFilter !== 'all' || activePayment !== 'all' || activeOrder !== 'all' || activeSort !== 'newest'" 
                              style="display: none;" 
                              class="w-2 md:w-2.5 h-2 md:h-2.5 bg-red-500 rounded-full ml-1 md:ml-1">
                        </span>
                    </button>

                    <a href="/admin/order/new" class="flex-1 md:flex-none px-3 md:px-5 py-2 md:py-2.5 bg-primary text-white text-xs md:text-sm font-bold rounded-lg shadow hover:brightness-90 transition-all flex items-center justify-center gap-1.5 md:gap-2 whitespace-nowrap">
                        <i class="fas fa-plus text-xs md:text-base"></i>
                        <span>Order Baru</span>
                    </a>        
                    
                </div>
                </div>



                <div class="relative z-0 w-full">                
                    <div x-show="isLoading" class="absolute inset-0 bg-white/60 z-20 flex items-center justify-center transition-opacity" style="display: none;">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-circle-notch fa-spin text-3xl text-primary"></i>
                        <span class="text-xs font-bold text-gray-500 mt-2">Memuat data...</span>
                    </div>
                </div>

                <div id="order-list-container" class="w-full bg-transparent p-2 sm:p-0 relative z-10">

    <?php if(empty($activeClientId)): ?>
        <?php if(empty($groupedOrders)): ?>
            <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
                <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-32 md:w-40 h-auto mx-auto mb-5 opacity-80">
                <h4 class="text-gray-800 font-extrabold text-lg mb-1">Tidak Ada Pesanan</h4>
                <p class="text-gray-500 font-medium text-sm">Belum ada transaksi di periode ini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php foreach ($groupedOrders as $group): ?>
                    <a href="?client_id=<?= $group['client_id'] ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>&tab=<?= $currentTab ?? 'active' ?>" 
                       class="bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-100 hover:border-primary/30 hover:-translate-y-1 transition-all duration-300 flex flex-col p-4 cursor-pointer group block" style="text-decoration: none;">
                        
                        <div class="flex justify-between items-start mb-3 gap-2">
                            <h3 class="font-bold text-[15px] text-gray-800 leading-tight group-hover:text-primary transition-colors line-clamp-2"><?= $group['business_name'] ?></h3>
                            <span class="shrink-0 text-[10px] font-black text-primary bg-primary/10 px-2 py-1 rounded border border-primary/20 uppercase tracking-wide">
                                <?= count($group['orders']) ?> Order
                            </span>
                        </div>
                        
                        <p class="text-xs font-medium text-gray-500 mb-4 flex items-center">
                            <i class="fas fa-user-tie text-gray-400 mr-2"></i> <?= $group['pic_name'] ?>
                        </p>
                        
                        <div class="mt-auto pt-3 border-t border-gray-100 flex justify-between items-end">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total</span>
                            <span class="text-sm font-black text-gray-800">Rp <?= number_format($group['total_tagihan'], 0, ',', '.') ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4 mt-2">
            
            <a href="?tab=<?= $currentTab ?? 'active' ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>" 
               class="text-sm font-bold text-gray-500 hover:text-primary transition-colors flex items-center gap-2 group">
                <div class="w-7 h-7 rounded-md bg-white border border-gray-200 flex items-center justify-center group-hover:border-primary group-hover:bg-primary/5 transition-all">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                Kembali ke Grid
            </a>
            
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="button" @click="openLunasModal('<?= $activeClientId ?>', '<?= $startDate ?>', '<?= $endDate ?>')" 
                        class="flex-1 sm:flex-none px-4 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white rounded-lg text-xs font-bold transition-all flex items-center justify-center gap-2 border border-emerald-100 shadow-sm active:scale-95">
                    <i class="fas fa-check-double"></i> Lunas Semua
                </button>
                
                <button type="button" 
                    @click="openRecapModal('<?= $activeClientId ?>', '<?= $startDate ?>', '<?= $endDate ?>')"
                    class="flex-1 sm:flex-none px-4 py-2 bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 hover:text-primary rounded-lg text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-sm active:scale-95">
                    <i class="fas fa-print"></i> 
                    <span>Cetak Rekap</span>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
            <div class="hidden md:block overflow-x-auto w-full">
                <table class="w-full min-w-max text-sm font-sans">
                    <thead class="bg-primary text-white sticky top-0 z-10">
                        <tr>
                            <th class="px-4 py-3 text-center w-16 font-bold tracking-wide">No</th>
                            <th class="px-4 py-3 text-left font-bold tracking-wide">Invoice Info</th>
                            <th class="px-4 py-3 text-center font-bold tracking-wide">Status Order</th>
                            <th class="px-4 py-3 text-center font-bold tracking-wide">Status Pembayaran</th>
                            <th class="px-4 py-3 text-right font-bold tracking-wide">Total</th>
                            <th class="px-4 py-3 text-center font-bold tracking-wide">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="order-tbody" class="divide-y divide-gray-100 bg-white">
                        <?php 
                        $no = 1; 
                        foreach ($orders as $o): 
                            // Styling Status
                            $bgOrder = 'bg-gray-100 text-gray-600';
                            if($o['status_order']=='proses') $bgOrder = 'bg-blue-50 text-blue-700 border border-blue-200';
                            if($o['status_order']=='selesai') $bgOrder = 'bg-green-50 text-green-700 border border-green-200';
                            
                            $textBayar = ($o['status_bayar'] == 'lunas') ? 'text-green-600 bg-green-50 border border-green-200' : 'text-red-500 bg-red-50 border border-red-200';
                            if($o['status_bayar'] == 'dp') $textBayar = 'text-yellow-600 bg-yellow-50 border border-yellow-200';
                        ?>
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-4 py-3 text-center text-gray-600 font-semibold"><?= $no++ ?></td>
                            <td class="px-4 py-3 text-left">
                                <div class="font-bold text-gray-800 text-[15px]">#<?= $o['no_order'] ?></div>
                                <div class="text-xs text-gray-500 mt-0.5"><i class="far fa-calendar-alt mr-1"></i> <?= date('d/m/Y', strtotime($o['tgl_order'])) ?></div>
                                <?php if(!empty($o['catatan'])): ?>
                                    <div class="mt-1.5 p-1.5 bg-gray-50 border-l-2 border-primary/30 rounded text-[11px] text-gray-600 italic leading-snug break-words max-w-[200px]">
                                        <i class="fas fa-info-circle text-primary/50 mr-1"></i> <?= htmlspecialchars($o['catatan']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button @click="openStatusModal(<?= $o['id'] ?>, 'order', '<?= $o['status_order'] ?>')" class="px-3 py-1 rounded text-[10px] font-bold uppercase hover:brightness-95 transition-all shadow-sm w-24 <?= $bgOrder ?>">
                                    <?= $o['status_order'] ?>
                                </button>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button @click="openStatusModal(<?= $o['id'] ?>, 'payment', '<?= $o['status_bayar'] ?>')" class="px-3 py-1 rounded text-[10px] font-bold uppercase hover:brightness-95 transition-all shadow-sm w-24 <?= $textBayar ?>">
                                    <?= str_replace('_', ' ', $o['status_bayar']) ?>
                                </button>
                            </td>
                            <td class="px-4 py-3 text-right text-gray-800 font-bold text-[14px]">Rp <?= number_format($o['total_tagihan'], 0, ',', '.') ?></td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-2">
                                    <button type="button" @click="viewInvoice(<?= htmlspecialchars(json_encode($o), ENT_QUOTES, 'UTF-8') ?>)" class="w-8 h-8 flex items-center justify-center bg-primary text-white rounded-md shadow-sm transition-all"><i class="fas fa-eye"></i></button>
                                    <a href="/admin/order/edit/<?= $o['id'] ?>" class="w-8 h-8 flex items-center justify-center bg-yellow-500 text-white rounded-md shadow-sm transition-colors"><i class="fas fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div id="order-mobile-list" class="block md:hidden p-4 space-y-3">
                <?php foreach ($orders as $o): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <div class="flex justify-between mb-2">
                            <span class="font-extrabold text-gray-900 text-sm">#<?= $o['no_order'] ?></span>
                            <span class="text-[10px] text-gray-500 font-bold bg-gray-100 px-2 py-1 rounded"><i class="far fa-calendar-alt"></i> <?= date('d M Y', strtotime($o['tgl_order'])) ?></span>
                        </div>
                        <?php if(!empty($o['catatan'])): ?>
                            <div class="mb-2 px-2 py-1 border-l-2 border-primary/30 bg-gray-50 text-[11px] text-gray-600 italic rounded-r">
                                <?= htmlspecialchars($o['catatan']) ?>
                            </div>
                        <?php endif; ?>
                        <div class="flex justify-between items-end pt-3 border-t border-gray-100 mt-2">
                            <div class="font-black text-gray-800">Rp <?= number_format($o['total_tagihan'], 0, ',', '.') ?></div>
                            <div class="flex gap-1.5">
                                <button type="button" @click="viewInvoice(<?= htmlspecialchars(json_encode($o), ENT_QUOTES, 'UTF-8') ?>)" class="w-8 h-8 flex items-center justify-center bg-primary text-white rounded-lg shadow-sm"><i class="fas fa-eye text-xs"></i></button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    </div>
                        <div id="order-pagination" class="px-4 py-3 border-t border-gray-200 bg-gray-50 flex items-center justify-between sm:px-6">
                            <span class="text-xs text-gray-500 font-medium">
                                <?php if(isset($pager)): ?>
                                    <?php
                                        $currentPage = $pager->getCurrentPage();
                                        $perPage = $pager->getPerPage();
                                        $total = $pager->getTotal();
                                        $start = ($currentPage - 1) * $perPage + 1;
                                        $end = min($currentPage * $perPage, $total);
                                        $totalPages = $pager->getPageCount();
                                    ?>
                                    <span class="hidden sm:inline">Menampilkan</span> 
                                    <span class="font-bold text-gray-700"><?= $start ?>-<?= $end ?></span> 
                                    <span class="hidden sm:inline">dari</span> 
                                    <span class="sm:hidden">/</span>
                                    <span class="font-bold text-gray-700"><?= $total ?></span>
                                <?php else: ?>
                                    0 Data
                                <?php endif; ?>
                            </span>

                            <div>
                                <?php if(isset($pager) && $totalPages > 1): ?>
                                    <div class="flex items-center gap-1">
                                        <?php $prevPage = $pager->getPreviousPageURI(); ?>
                                        <a href="<?= $prevPage ?? '#' ?>" 
                                        class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 hover:text-primary transition-colors bg-white shadow-sm <?= !$prevPage ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' ?>">
                                            <i class="fas fa-chevron-left text-xs"></i>
                                        </a>

                                        <?php 
                                        $startPage = max(1, $currentPage - 1);
                                        $endPage = min($totalPages, $currentPage + 1);
                                        
                                        if($startPage > 1) { 
                                            echo '<a href="'.$pager->getPageURI(1).'" class="hidden sm:flex w-8 h-8 items-center justify-center rounded-lg text-xs font-bold bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition-colors">1</a>';
                                            if($startPage > 2) echo '<span class="hidden sm:block text-xs text-gray-400 px-1">...</span>';
                                        }

                                        for ($i = $startPage; $i <= $endPage; $i++) : 
                                            $isActive = ($i == $currentPage);
                                            $activeClass = "bg-primary border-primary text-white shadow-sm";
                                            $inactiveClass = "bg-white border-gray-200 text-gray-600 hover:bg-gray-100";
                                        ?>
                                            <a href="<?= $pager->getPageURI($i) ?>" class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold transition-all border <?= $isActive ? $activeClass : $inactiveClass ?>">
                                                <?= $i ?>
                                            </a>
                                        <?php endfor; 

                                        if($endPage < $totalPages) { 
                                            if($endPage < $totalPages - 1) echo '<span class="hidden sm:block text-xs text-gray-400 px-1">...</span>';
                                            echo '<a href="'.$pager->getPageURI($totalPages).'" class="hidden sm:flex w-8 h-8 items-center justify-center rounded-lg text-xs font-bold bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition-colors">'.$totalPages.'</a>';
                                        }
                                        ?>

                                        <?php $nextPage = $pager->getNextPageURI(); ?>
                                        <a href="<?= $nextPage ?? '#' ?>" 
                                        class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 hover:text-primary transition-colors bg-white shadow-sm <?= !$nextPage ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' ?>">
                                            <i class="fas fa-chevron-right text-xs"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div> <?php endif; ?>
                </div>
                </div> 
            </main>
              </div>
    <div x-show="showDeleteModal" style="display: none; z-index: 9999;" 
         class="fixed inset-0 overflow-y-auto" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div x-show="showDeleteModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" 
             @click="showDeleteModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            
            <div x-show="showDeleteModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                
                <div class="bg-primary px-4 py-3 sm:px-6 flex justify-between items-center">
                    <h3 class="text-base font-bold leading-6 text-white" id="modal-title">Hapus Data</h3>
                    <button @click="showDeleteModal = false" class="text-white/70 hover:text-white transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="px-4 py-5 sm:p-6">
                    <div class="flex flex-col items-center justify-center text-center">
                        <div class="mx-auto flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-full bg-red-50 mb-4">
                            <i class="fas fa-trash-alt text-2xl text-red-500"></i>
                        </div>
                        
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Apakah Anda yakin ingin menghapus Order <br>
                                <span class="font-bold text-gray-800 text-lg" x-text="deleteTarget.invoice"></span>?
                            </p>
                            <p class="text-xs text-gray-400 mt-2">
                                Anda tidak dapat membatalkan tindakan ini nanti.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                    <button type="button" 
                            @click="deleteOrder()"
                            class="inline-flex w-full justify-center rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto transition-all">
                        Hapus
                    </button>
                    <button type="button" 
                            @click="showDeleteModal = false"
                            class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-5 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showStatusModal" style="display: none; z-index: 9995;" class="fixed inset-0 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showStatusModal = false"></div>
        
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div class="relative w-full max-w-sm transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all border border-gray-100">
                
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-gray-50/50">
                    <div>
                        <h3 class="text-base font-bold text-gray-800">Update Status</h3>
                        <p class="text-xs text-gray-500 mt-0.5" x-text="statusForm.type === 'order' ? 'Ubah status pengerjaan order ini.' : 'Ubah status pembayaran pelanggan.'"></p>
                    </div>
                    <button @click="showStatusModal = false" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-all">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-5">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-3">Pilih Status Baru</label>
                    
                    <div class="grid grid-cols-1 gap-2">
                        <template x-for="opt in statusForm.options" :key="opt.value">
                            <button @click="statusForm.selected = opt.value"
                                    class="relative flex items-center w-full px-4 py-3 rounded-lg border-2 transition-all group"
                                    :class="statusForm.selected === opt.value 
                                        ? 'border-primary bg-primary/5 text-primary' 
                                        : 'border-gray-100 bg-white text-gray-600 hover:border-gray-200 hover:bg-gray-50'">
                                
                                <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 transition-colors"
                                     :class="statusForm.selected === opt.value ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200'">
                                    <i :class="'fas ' + opt.icon + ' text-xs'"></i>
                                </div>
                                
                                <span class="text-sm font-bold flex-1 text-left" x-text="opt.label"></span>
                                
                                <div x-show="statusForm.selected === opt.value" class="text-primary">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
                    <button @click="showStatusModal = false" 
                            class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-xs font-bold text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                        Batal
                    </button>
                    <button @click="saveStatus()" 
                            class="px-6 py-2 bg-primary text-white rounded-lg text-xs font-bold hover:bg-primary/90 shadow-md transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>

            </div>
        </div>
    </div>

    <div x-show="toast.show" 
                style="display: none;"
                x-transition:enter="transform ease-out duration-300 transition"
                x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed top-5 right-5 z-[100000] w-full max-w-sm overflow-hidden rounded-lg bg-white shadow-lg border-l-4"
                :class="toast.type === 'success' ? 'border-green-500' : 'border-red-500'">
                
                <div class="p-4">
                    <div class="flex items-start">
                        
                        <div class="flex-shrink-0">
                            <i x-show="toast.type === 'success'" class="fas fa-check-circle text-green-500 text-xl"></i>
                            <i x-show="toast.type === 'error'" class="fas fa-times-circle text-red-500 text-xl"></i>
                        </div>
                        
                        <div class="ml-3 w-0 flex-1 pt-0.5">
                            <p class="text-sm font-bold text-gray-900" x-text="toast.title"></p>
                            <p class="mt-1 text-sm text-gray-500" x-text="toast.message"></p>
                        </div>
                        
                        <div class="ml-4 flex flex-shrink-0">
                            <button @click="toast.show = false" class="inline-flex rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none">
                                <span class="sr-only">Close</span>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="showFilterModal" style="display: none; z-index: 9990;" class="fixed inset-0 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="closeModal()"></div>
        
        <div class="flex min-h-full items-center justify-center p-4">
            
            <div x-show="showFilterModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                 class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all border border-gray-100">
                
                <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="text-base font-bold text-gray-800">Filter Order</h3>
                    <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-all">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="px-5 py-4 space-y-4 max-h-[65vh] overflow-y-auto no-scrollbar">
                    
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wide mb-2">Tipe Order</label>
                        <div class="flex flex-wrap gap-2">
                            <button @click="tempFilter = 'all'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempFilter === 'all' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Semua</button>
                            <button @click="tempFilter = 'event'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempFilter === 'event' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Event</button>
                            <button @click="tempFilter = 'regular'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempFilter === 'regular' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Reguler</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wide mb-2">Status Pembayaran</label>
                        <div class="flex flex-wrap gap-2">
                            <button @click="tempPayment = 'all'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempPayment === 'all' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Semua</button>
                            <button @click="tempPayment = 'belum_bayar'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempPayment === 'belum_bayar' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Belum Bayar</button>
                            <button @click="tempPayment = 'dp'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempPayment === 'dp' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">DP</button>
                            <button @click="tempPayment = 'lunas'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempPayment === 'lunas' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Lunas</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wide mb-2">Status Order</label>
                        <div class="flex flex-wrap gap-2">
                            <button @click="tempOrder = 'all'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempOrder === 'all' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Semua</button>
                            <button @click="tempOrder = 'pending'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempOrder === 'pending' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Pending</button>
                            <button @click="tempOrder = 'proses'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempOrder === 'proses' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Proses</button>
                            <button @click="tempOrder = 'selesai'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempOrder === 'selesai' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Selesai</button>
                            <button @click="tempOrder = 'batal'" class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all" :class="tempOrder === 'batal' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">Batal</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wide mb-2">Urutkan Berdasarkan</label>
                        <div class="grid grid-cols-2 gap-2.5">
                            
                            <div @click="tempSort = 'newest'" class="cursor-pointer border rounded-lg p-2.5 flex items-center gap-2 transition-all hover:bg-gray-50" :class="tempSort === 'newest' ? 'border-primary bg-primary/5 ring-1 ring-primary' : 'border-gray-200'">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 transition-colors" :class="tempSort === 'newest' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                    <i class="fas fa-clock text-[10px]"></i>
                                </div>
                                <div class="flex-1 min-w-0"><p class="text-xs font-bold text-gray-800 truncate">Terbaru</p></div>
                                <div class="w-3 flex justify-end shrink-0">
                                    <i x-show="tempSort === 'newest'" class="fas fa-check-circle text-primary text-[10px]"></i>
                                </div>
                            </div>

                            <div @click="tempSort = 'oldest'" class="cursor-pointer border rounded-lg p-2.5 flex items-center gap-2 transition-all hover:bg-gray-50" :class="tempSort === 'oldest' ? 'border-primary bg-primary/5 ring-1 ring-primary' : 'border-gray-200'">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 transition-colors" :class="tempSort === 'oldest' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                    <i class="fas fa-history text-[10px]"></i>
                                </div>
                                <div class="flex-1 min-w-0"><p class="text-xs font-bold text-gray-800 truncate">Terlama</p></div>
                                <div class="w-3 flex justify-end shrink-0">
                                    <i x-show="tempSort === 'oldest'" class="fas fa-check-circle text-primary text-[10px]"></i>
                                </div>
                            </div>

                            <div @click="tempSort = 'price_high'" class="cursor-pointer border rounded-lg p-2.5 flex items-center gap-2 transition-all hover:bg-gray-50" :class="tempSort === 'price_high' ? 'border-primary bg-primary/5 ring-1 ring-primary' : 'border-gray-200'">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 transition-colors" :class="tempSort === 'price_high' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                    <i class="fas fa-sort-amount-up text-[10px]"></i>
                                </div>
                                <div class="flex-1 min-w-0"><p class="text-xs font-bold text-gray-800 truncate">Tertinggi</p></div>
                                <div class="w-3 flex justify-end shrink-0">
                                    <i x-show="tempSort === 'price_high'" class="fas fa-check-circle text-primary text-[10px]"></i>
                                </div>
                            </div>

                            <div @click="tempSort = 'price_low'" class="cursor-pointer border rounded-lg p-2.5 flex items-center gap-2 transition-all hover:bg-gray-50" :class="tempSort === 'price_low' ? 'border-primary bg-primary/5 ring-1 ring-primary' : 'border-gray-200'">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 transition-colors" :class="tempSort === 'price_low' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                    <i class="fas fa-sort-amount-down-alt text-[10px]"></i>
                                </div>
                                <div class="flex-1 min-w-0"><p class="text-xs font-bold text-gray-800 truncate">Terendah</p></div>
                                <div class="w-3 flex justify-end shrink-0">
                                    <i x-show="tempSort === 'price_low'" class="fas fa-check-circle text-primary text-[10px]"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 border-t border-gray-100 flex items-center justify-end gap-2 bg-gray-50/80 backdrop-blur-sm">
                    <button @click="resetFilter()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-xs font-bold shadow-sm hover:bg-gray-100 transition-all active:scale-95">
                        Reset
                    </button>
                    <button @click="applyFilter()" class="px-5 py-2 bg-primary text-white rounded-lg text-xs font-bold shadow-md hover:bg-primary/90 transition-all active:scale-95">
                        Terapkan Filter
                    </button>
                </div>

            </div>
        </div>
    </div>

    <div x-show="showRecapModal" style="display: none; z-index: 9995;" class="fixed inset-0 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showRecapModal = false"></div>
        
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div x-show="showRecapModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                 class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all border border-gray-100">
                
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-gray-50/50">
                    <div>
                        <h3 class="text-base font-bold text-gray-800">Cetak Rekap Invoice</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Pilih jenis data invoice yang ingin dicetak.</p>
                    </div>
                    <button @click="showRecapModal = false" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-all">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-5">
                    <div class="grid grid-cols-1 gap-3">
                        <button @click="recapOption = 'all'"
                                class="relative flex items-center w-full px-4 py-3 rounded-lg border-2 transition-all group"
                                :class="recapOption === 'all' ? 'border-primary bg-primary/5 text-primary' : 'border-gray-100 bg-white text-gray-600 hover:border-gray-200 hover:bg-gray-50'">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 transition-colors"
                                 :class="recapOption === 'all' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200'">
                                <i class="fas fa-list text-xs"></i>
                            </div>
                            <div class="flex-1 text-left">
                                <span class="text-sm font-bold block">Semua</span>
                                <span class="text-[10px] text-gray-500 font-normal leading-tight mt-0.5 block">Gabungan invoice yang sudah lunas & belum</span>
                            </div>
                            <div x-show="recapOption === 'all'" class="text-primary"><i class="fas fa-check-circle"></i></div>
                        </button>

                        <button @click="recapOption = 'belum_bayar'"
                                class="relative flex items-center w-full px-4 py-3 rounded-lg border-2 transition-all group"
                                :class="recapOption === 'belum_bayar' ? 'border-primary bg-primary/5 text-primary' : 'border-gray-100 bg-white text-gray-600 hover:border-gray-200 hover:bg-gray-50'">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 transition-colors"
                                 :class="recapOption === 'belum_bayar' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200'">
                                <i class="fas fa-file-invoice-dollar text-xs"></i>
                            </div>
                            <div class="flex-1 text-left">
                                <span class="text-sm font-bold block">Belum Lunas</span>
                                <span class="text-[10px] text-gray-500 font-normal leading-tight mt-0.5 block">Fokus pada sisa hutang yang harus dibayar</span>
                            </div>
                            <div x-show="recapOption === 'belum_bayar'" class="text-primary"><i class="fas fa-check-circle"></i></div>
                        </button>

                        <button @click="recapOption = 'lunas'"
                                class="relative flex items-center w-full px-4 py-3 rounded-lg border-2 transition-all group"
                                :class="recapOption === 'lunas' ? 'border-primary bg-primary/5 text-primary' : 'border-gray-100 bg-white text-gray-600 hover:border-gray-200 hover:bg-gray-50'">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 transition-colors"
                                 :class="recapOption === 'lunas' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200'">
                                <i class="fas fa-check-double text-xs"></i>
                            </div>
                            <div class="flex-1 text-left">
                                <span class="text-sm font-bold block">Lunas</span>
                                <span class="text-[10px] text-gray-500 font-normal leading-tight mt-0.5 block">Riwayat transaksi yang sudah terselesaikan</span>
                            </div>
                            <div x-show="recapOption === 'lunas'" class="text-primary"><i class="fas fa-check-circle"></i></div>
                        </button>
                    </div>
                </div>

                <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
                    <button @click="showRecapModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-xs font-bold text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button @click="executeDownloadRecap()" :disabled="isDownloadingRecap" class="px-6 py-2 bg-primary text-white rounded-lg text-xs font-bold hover:bg-primary/90 shadow-md transition-all flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                        <i class="fas" :class="isDownloadingRecap ? 'fa-circle-notch fa-spin' : 'fa-print'"></i> 
                        <span x-text="isDownloadingRecap ? 'Memproses PDF...' : 'Cetak PDF'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showLunasModal" style="display: none; z-index: 9999;" class="fixed inset-0 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" @click="showLunasModal = false"></div>
        
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="showLunasModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                
                <div class="bg-primary px-4 py-3 sm:px-6 flex justify-between items-center">
                    <h3 class="text-base font-bold leading-6 text-white">Konfirmasi Pelunasan</h3>
                    <button @click="showLunasModal = false" class="text-white/70 hover:text-white transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="px-4 py-6 sm:p-6">
                    <div class="flex flex-col items-center justify-center text-center">
                        <div class="mx-auto flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-full bg-emerald-50 mb-4">
                            <i class="fas fa-check-double text-2xl text-emerald-500"></i>
                        </div>
                        
                        <div class="mt-2">
                            <p class="text-sm text-gray-800 font-medium">
                                Apakah Anda yakin ingin melunaskan<br>semua tagihan di periode ini?
                            </p>
                            <p class="text-xs text-gray-400 mt-2">
                                Pastikan pembayaran sudah benar-benar diterima.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white px-4 py-4 sm:flex sm:flex-row justify-center sm:px-6 gap-3 pb-6">
                    <button @click="showLunasModal = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-5 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">
                        Batal
                    </button>
                    <button @click="executeLunasSemua()" :disabled="isLoading" class="inline-flex w-full justify-center rounded-md bg-emerald-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 sm:w-auto transition-all disabled:opacity-70 disabled:cursor-not-allowed items-center gap-2">
                        <i class="fas" :class="isLoading ? 'fa-circle-notch fa-spin' : ''" x-show="isLoading"></i> 
                        <span x-text="isLoading ? 'Memproses...' : 'Ya, Lunaskan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showInvoiceModal" 
         style="display: none; z-index: 9999;" 
         class="fixed inset-0 flex items-center justify-center overflow-hidden p-4 sm:p-0" 
         role="dialog" aria-modal="true">
        
        <div class="absolute inset-0 bg-gray-900/70 backdrop-blur-sm transition-opacity" 
             @click="closeInvoiceModal()"></div>

        <div class="relative w-full max-w-sm max-h-[85vh] sm:w-auto sm:max-w-[95vw] sm:max-h-[90vh] bg-white rounded-xl shadow-2xl flex flex-col overflow-hidden transition-all border border-gray-200"
             x-data="{ zoom: window.innerWidth < 640 ? 0.55 : 0.55 }"> <div class="flex items-center justify-between px-4 py-3 bg-primary border-b border-white/10 shrink-0 select-none">
                <div class="flex items-center gap-3 sm:gap-4">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2 uppercase tracking-wide">
                        <i class="fas fa-file-invoice"></i> <span class="hidden sm:inline">Preview</span>
                    </h3>
                    
                    <div class="flex items-center bg-black/20 rounded-md text-white text-xs overflow-hidden border border-white/10">
                        <button @click="zoom = Math.max(0.2, zoom - 0.1)" class="hover:bg-white/10 px-2 py-1 transition-colors"><i class="fas fa-minus"></i></button>
                        <span class="w-10 text-center font-mono bg-black/10 py-1" x-text="Math.round(zoom * 100) + '%'"></span>
                        <button @click="zoom = Math.min(1.5, zoom + 0.1)" class="hover:bg-white/10 px-2 py-1 transition-colors"><i class="fas fa-plus"></i></button>
                    </div>
                </div>

                <button @click="closeInvoiceModal()" class="text-white/70 hover:text-white transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <div class="flex-1 bg-gray-200 overflow-y-auto overflow-x-auto relative no-scrollbar">
                <div class="min-h-full flex flex-col items-center justify-start sm:justify-center py-4 px-2 sm:py-12 sm:px-8">
                    
                    <div :style="'zoom: ' + zoom" class="transition-all duration-200 ease-out shadow-md sm:shadow-[0_20px_50px_rgba(0,0,0,0.3)] bg-white origin-top">
                        <div x-html="invoiceHtml"></div>
                    </div>

                </div>
            </div>

            <div class="px-4 py-3 sm:px-6 sm:py-4 bg-gray-50 flex justify-end gap-2 sm:gap-3 rounded-b-xl border-t">
                
                <button type="button" @click="shareInvoice(previewOrderData)"
                        class="px-3 sm:px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none flex items-center gap-2">
                    <i class="fab fa-whatsapp"></i>
                </button>

                <button type="button" @click="downloadSinglePdf()" 
                        :disabled="isDownloadingSingle"
                        class="px-3 sm:px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                    <i class="fas" :class="isDownloadingSingle ? 'fa-circle-notch fa-spin' : 'fa-file-pdf'"></i>
                </button>
                
                <button type="button" @click="closeInvoiceModal()" 
                        class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                    Tutup
                </button>
                    
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="<?= base_url('js/main/admin/master-data/order.js') ?>?v=<?= time() ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            try {
                if (typeof initOrderPage === 'function') {
                    initOrderPage(
                        '<?= $activeFilter ?? "all" ?>', 
                        '<?= $activeSort ?? "newest" ?>'
                    );
                }
            } catch (e) {
                console.error("Gagal inisialisasi order.js:", e);
            }
        });
    </script>
<?= $this->endSection() ?>