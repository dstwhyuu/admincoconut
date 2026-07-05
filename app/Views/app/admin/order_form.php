<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
<?= $title ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
// Buat keranjang kosong untuk nampung semua ID
$umumIds = []; 
foreach($clients as $c) {
    // Kalau nomornya 0, masukkan ID-nya ke dalam keranjang
    if(trim($c['phone']) == '0') { 
        $umumIds[] = $c['id_client'];
    }
    // Tidak ada lagi perintah 'break;' di sini
}
$jsConfig = [
    'mode'         => $mode ?? 'create',
    'orderId'      => $order['id'] ?? null,
    'client_id'    => $order['client_id'] ?? '',
    'umumIds'      => $umumIds,
    'type'         => $order['order_type'] ?? 'reguler',
    'date'         => isset($order['tgl_order']) ? $order['tgl_order'] : date('Y-m-d'),
    'notes'        => $order['catatan'] ?? '',
    'delivery_address' => $order['alamat_pengiriman'] ?? '',
    'down_payment' => isset($order['jumlah_uang_muka']) ? (int)$order['jumlah_uang_muka'] : 0,
    'items'        => isset($jsItems) && !empty($jsItems) ? $jsItems : []
];
?>

<div class="min-h-screen flex flex-col font-secondary bg-gray-50" 
     x-data="orderForm(<?= htmlspecialchars(json_encode($jsConfig)) ?>)"
     x-cloak>
    
     <style> 
        [x-cloak] { display: none !important; } 
        
        /* Menghilangkan panah (spinner) bawaan pada input type number */
        input[type="number"]::-webkit-inner-spin-button, 
        input[type="number"]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }
        input[type="number"] { 
            -moz-appearance: textfield; /* Khusus untuk Firefox */
        }
        .ts-dropdown .ts-dropdown-content {
            /* 240px ini setara dengan tinggi sekitar 4-5 baris item produk kita */
            max-height: 240px !important; 
            overflow-y: auto !important;
            padding-bottom: 5px;
        }
    </style>

    <div class="fixed top-0 w-full z-40 bg-white border-b border-gray-200 shadow-sm">
        <?= $this->include('components/header'); ?>
    </div>

    <div class="flex">
        <?= $this->include('components/sidebar'); ?>

        <main class="flex-1 pt-18 px-4 pb-20 md:pt-6 md:px-6 lg:p-8 overflow-y-auto h-[calc(100vh-64px)]">            
        <div class="mb-1 flex flex-col md:flex-row md:items-end justify-between gap-4">
                
        <div class="w-full flex justify-between items-center gap-3 mb-5 mt-1">
                <div class="min-w-0 flex-1">
                    <h1 class="text-xl md:text-2xl text-primary font-primary font-bold truncate">Form Order</h1>
                    <p class="text-gray-600 text-[13px] md:text-base mt-0.5 md:mt-0 truncate">Silakan isi form dibawah ini dengan lengkap.</p>
                </div>
            </div>
            </div>

            <div class="flex flex-col xl:flex-row gap-6">
                
                <div class="flex-1 space-y-4">
                    
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-5">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-2">Bill To <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select x-model="form.client_id" 
                                            x-init="new TomSelect($el, { create: false, placeholder: 'Cari atau pilih pelanggan...' })"
                                            class="w-full text-sm font-semibold cursor-pointer" required>                                        
                                        <option value="">Pilih Pelanggan</option>
                                        <?php foreach($clients as $c): ?>
                                            <option value="<?= $c['id_client'] ?>"><?= $c['business_name'] ?> (<?= $c['name'] ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Tipe Layanan</label>
                                <div class="relative flex bg-gray-100 p-1 rounded-lg border border-gray-200 h-[42px] cursor-pointer">
                                    <div class="absolute top-1 bottom-1 left-1 w-[calc(50%-4px)] bg-white rounded-md shadow-sm transition-transform duration-300 ease-out z-0"
                                         :class="form.type === 'event' ? 'translate-x-full' : 'translate-x-0'">
                                    </div>
                                    <button type="button" @click="form.type = 'reguler'; updateAllPrices()"
                                            class="relative z-10 flex-1 rounded-md text-xs font-bold transition-colors duration-300 flex items-center justify-center gap-2"
                                            :class="form.type === 'reguler' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'">
                                        <i class="fas fa-store"></i> Reguler
                                    </button>
                                    <button type="button" @click="form.type = 'event'; updateAllPrices()"
                                            class="relative z-10 flex-1 rounded-md text-xs font-bold transition-colors duration-300 flex items-center justify-center gap-2"
                                            :class="form.type === 'event' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'">
                                        <i class="fas fa-glass-cheers"></i> Event
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-2">Tanggal</label>
                                <input type="date" x-model="form.date" class="w-full py-2 px-3 bg-gray-50 border border-gray-300 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all h-[42px]">
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">Alamat Pengiriman</label>
                                </div>
                                <input type="text" x-model="form.delivery_address" placeholder="Opsional..." class="w-full py-2 px-3 bg-gray-50 border border-gray-300 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all h-[42px]">
                            </div>

                        </div>

                        <div class="md:col-span-2 mt-2" 
                        x-show="umumIds.includes(String(form.client_id)) || umumIds.includes(Number(form.client_id))" 
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        style="display: none;">
                            
                            <label class="block text-[11px] font-bold text-primary uppercase tracking-wide mb-2">
                                <i class="fas fa-user-tag mr-1"></i> Identitas Nama Pembeli.
                            </label>
                            <input type="text" 
                                x-model="form.notes" 
                                placeholder="Ketik nama pembeli di sini... (Contoh: Pak Budi Lovina)" 
                                class="w-full py-2 px-3 bg-white border-2 border-primary/20 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all h-[42px] font-bold text-primary">
                            <p class="text-[10px] text-gray-400 mt-1 italic">*Identitas ini akan muncul di bagian 'BILL TO' pada Invoice.</p>
                        </div>

                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 min-h-[350px] flex flex-col">
                        
                        <div class="px-5 py-4 border-b border-gray-100 bg-primary/5 rounded-t-xl">
                            <label class="block text-xs font-bold text-primary uppercase tracking-wide mb-2 flex items-center gap-2">
                                <i class="fas fa-barcode"></i> Cari & Tambah Produk
                            </label>
                            <div class="relative">
                                <select id="master-product-search" 
                                        x-init="initMasterSearch($el)"
                                        class="w-full text-sm font-bold cursor-pointer">
                                    <option value="">Pilih atau Cari Produk...</option>
                                    <?php foreach($products as $p): ?>
                                        <option value="<?= $p['id_product'] ?>" 
                                                data-name="<?= htmlspecialchars($p['nama_product']) ?>"
                                                data-price-reguler="<?= $p['price_regular'] ?>" 
                                                data-price-event="<?= $p['price_event'] ?>"
                                                
                                                data-image="<?= !empty($p['image']) ? base_url('uploads/products/' . $p['image']) : '' ?>">
                                                
                                            <?= $p['nama_product'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div id="area-item-pesanan" class="flex-1 bg-gray-50/30 rounded-b-xl">
                            
                            <div class="hidden md:block overflow-x-auto px-5 pt-4 pb-5"> 
                                <div class="rounded-lg border border-gray-200 overflow-hidden shadow-sm bg-white">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-primary text-white font-bold uppercase text-[10px] tracking-wider">
                                            <tr>
                                                <th class="px-5 py-3 w-10 text-center">NO</th>
                                                <th class="px-5 py-3 min-w-[200px]">Produk</th>
                                                <th class="px-5 py-3 w-38 text-center">Harga</th>
                                                <th class="px-5 py-3 w-36 text-center">Qty</th>
                                                <th class="px-5 py-3 w-36 text-right">Subtotal</th>
                                                <th class="px-5 py-3 w-16 text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="orderTableBody" class="divide-y divide-gray-100">
                                            <template x-for="(item, index) in form.items" :key="index">
                                                <tr class="hover:bg-gray-50 transition-colors group bg-white">
                                                    <td class="px-5 py-3 text-center text-gray-400 text-xs font-bold" x-text="index + 1"></td>
                                                    
                                                    <td class="px-5 py-3">
                                                        <span class="text-sm font-bold text-gray-800" x-text="item.name"></span>
                                                    </td>
                                                    
                                                    <td class="px-5 py-3">
                                                        <div class="relative">
                                                            <span class="absolute left-2 top-1.5 text-gray-400 text-xs font-bold">Rp</span>
                                                            <input type="number" x-model.number="item.price" 
                                                                   class="w-full pl-7 pr-2 py-1.5 text-right bg-white border border-gray-300 rounded text-sm font-bold focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                                                        </div>
                                                    </td>
                                                    
                                                    <td class="px-5 py-3 text-center">
                                                        <div class="inline-flex items-center border border-gray-300 rounded-md bg-white shadow-sm">
                                                            <button @click="decreaseQty(index)" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-gray-100 hover:text-primary rounded-l-md transition-colors"><i class="fas fa-minus text-xs"></i></button>
                                                            <input type="number" x-model.number="item.qty" min="1" class="w-10 h-8 text-center border-x border-y-0 border-gray-200 text-sm font-bold text-gray-800 focus:ring-0 p-0">
                                                            <button @click="increaseQty(index)" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-gray-100 hover:text-primary rounded-r-md transition-colors"><i class="fas fa-plus text-xs"></i></button>
                                                        </div>
                                                    </td>
                                                    
                                                    <td class="px-5 py-3 text-right">
                                                        <span class="text-sm font-bold text-gray-800" x-text="formatRupiah(item.qty * item.price)"></span>
                                                    </td>
                                                    
                                                    <td class="px-5 py-3 text-center">
                                                        <button @click="removeItem(index)" class="w-8 h-8 inline-flex items-center justify-center rounded text-red-300 hover:text-red-500 hover:bg-red-50 transition-all">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </template>
                                            
                                            <tr x-show="form.items.length === 0">
                                                <td colspan="6" class="py-16 text-center bg-white">
                                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                                            <i class="fas fa-shopping-basket text-2xl text-gray-300"></i>
                                                        </div>
                                                        <p class="text-sm font-bold text-gray-500">Keranjang Belum Ada Isinya</p>
                                                        <p class="text-xs mt-1 text-gray-400 max-w-xs mx-auto">Gunakan kotak pencarian di atas untuk mulai menambahkan produk.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="block md:hidden p-4 space-y-3">
                                <template x-for="(item, index) in form.items" :key="index">
                                    <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm relative">
                                        <button @click="removeItem(index)" class="absolute top-3 right-3 w-8 h-8 flex items-center justify-center text-red-300 hover:text-red-500 bg-red-50 rounded-full transition-all">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        
                                        <div class="pr-10 mb-3">
                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Item #<span x-text="index + 1"></span></span>
                                            <h4 class="font-bold text-gray-800 text-sm leading-tight mt-0.5" x-text="item.name"></h4>
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-4 mb-3">
                                            <div>
                                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Harga</label>
                                                <input type="number" x-model.number="item.price" class="w-full px-2 py-1.5 bg-gray-50 border border-gray-300 rounded text-xs font-bold text-gray-700 focus:ring-1 focus:ring-primary focus:border-primary">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1 text-center">Qty</label>
                                                <div class="flex items-center justify-center border border-gray-300 rounded bg-white">
                                                    <button @click="decreaseQty(index)" class="flex-1 py-1.5 text-gray-500 hover:bg-gray-100 hover:text-primary rounded-l transition-colors"><i class="fas fa-minus text-[10px]"></i></button>
                                                    <input type="number" x-model.number="item.qty" min="1" class="w-10 text-center border-x border-y-0 border-gray-200 text-xs font-bold focus:ring-0 p-0">
                                                    <button @click="increaseQty(index)" class="flex-1 py-1.5 text-gray-500 hover:bg-gray-100 hover:text-primary rounded-r transition-colors"><i class="fas fa-plus text-[10px]"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex justify-between items-center border-t border-gray-100 pt-3 mt-1">
                                            <span class="text-xs font-bold text-gray-500">Subtotal</span>
                                            <span class="font-extrabold text-primary text-sm" x-text="formatRupiah(item.qty * item.price)"></span>
                                        </div>
                                    </div>
                                </template>

                                <div x-show="form.items.length === 0" class="py-12 flex flex-col items-center justify-center text-gray-400 bg-white rounded-xl border border-gray-200 border-dashed">
                                    <i class="fas fa-shopping-basket text-2xl text-gray-300 mb-2"></i>
                                    <p class="text-sm font-bold text-gray-500">Keranjang Kosong</p>
                                </div>
                            </div>
                            
                        </div>
                </div>
                </div>


                <div class="w-full xl:w-80 flex-shrink-0">
                    <div class="sticky top-24 space-y-4">
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs font-bold text-gray-600 shadow-sm flex items-center justify-center gap-2">
                                <i class="fas fa-file-invoice text-primary"></i> 
                                <span class="font-mono text-gray-700 tracking-wide truncate"><?= $invoice_no ?></span>
                            </div>

                            <div class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs font-bold text-gray-600 shadow-sm flex items-center justify-center gap-2">
                                <i class="far fa-calendar-alt text-primary"></i> 
                                <span><?= date('d M Y') ?></span>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-full h-1 bg-primary"></div>
                            
                            <h3 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">Ringkasan</h3>
                            
                            <div class="space-y-2 mb-4 text-sm">
                                <div class="flex justify-between text-gray-500">
                                    <span>Total Item</span>
                                    <span class="font-bold text-gray-700" x-text="form.items.length"></span>
                                </div>
                                <div class="flex justify-between text-gray-500">
                                    <span>Tipe Harga</span>
                                    <span class="font-bold uppercase text-[10px] px-2 py-0.5 rounded border border-gray-200 bg-gray-50 text-gray-600" 
                                          x-text="form.type"></span>
                                </div>
                            </div>

                            <div class="border-t border-gray-100 my-3"></div>

                            <div class="flex flex-col items-end mb-5">
                                <span class="text-[10px] font-bold text-gray-400 uppercase">Grand Total</span>
                                <span class="text-2xl font-extrabold text-primary tracking-tight" x-text="formatRupiah(grandTotal)"></span>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 mb-4">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Uang Muka (DP)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-gray-400 text-xs font-bold">Rp</span>
                                    <input type="number" x-model.number="form.down_payment" class="w-full pl-8 py-1.5 text-right bg-white border border-gray-300 rounded text-sm font-bold text-gray-800 focus:ring-1 focus:ring-primary focus:border-primary">
                                </div>
                                <div class="flex justify-between mt-2 pt-2 border-t border-gray-200/50 text-xs">
                                    <span class="font-bold text-gray-400">Sisa</span>
                                    <span class="font-bold text-gray-700" x-text="formatRupiah(Math.max(0, grandTotal - form.down_payment))"></span>
                                </div>
                            </div>

                            <div class="hidden xl:grid gap-2">
                                <button @click="submitOrder()" 
                                        :disabled="isSubmitting || !form.client_id"
                                        class="w-full py-2.5 bg-primary text-white font-bold rounded-lg shadow-sm hover:brightness-90 transition-all disabled:opacity-70 disabled:cursor-not-allowed flex justify-center items-center gap-2 text-sm">
                                    <i x-show="isSubmitting" class="fas fa-circle-notch fa-spin"></i>
                                    <span x-text="isSubmitting ? 'Memproses...' : 'Simpan Order'"></span>
                                </button>

                                <a href="/admin/order" class="block w-full py-2.5 text-center bg-white border border-gray-300 text-gray-600 font-bold rounded-lg hover:bg-gray-50 transition-colors text-sm">
                                    Batal
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <div x-show="deleteModal.open" 
                 style="display: none; z-index: 9999;" 
                 class="fixed inset-0 overflow-y-auto" 
                 aria-labelledby="modal-title" role="dialog" aria-modal="true">
                
                <div x-show="deleteModal.open"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" 
                     @click="deleteModal.open = false"></div>

                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    
                    <div x-show="deleteModal.open"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                        
                        <div class="bg-primary px-4 py-3 sm:px-6 flex justify-between items-center">
                            <h3 class="text-base font-bold leading-6 text-white" id="modal-title">Hapus Item</h3>
                            <button @click="deleteModal.open = false" class="text-white/70 hover:text-white transition-colors">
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
                                        Apakah Anda yakin ingin menghapus baris item ini?
                                    </p>
                                    <p class="text-xs text-gray-400 mt-2">
                                        Item akan dihapus dari daftar pesanan sementara.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                            <button type="button" 
                                    @click="confirmDelete()"
                                    class="inline-flex w-full justify-center rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto transition-all">
                                Hapus
                            </button>
                            <button type="button" 
                                    @click="deleteModal.open = false"
                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-5 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 p-3 px-4 z-30 xl:hidden shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] flex justify-between items-center transition-all">                
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Grand Total</span>
                    <span class="text-lg font-black text-primary leading-none" x-text="formatRupiah(grandTotal)"></span>
                </div>
                
                <button @click="submitOrder()" 
                        :disabled="isSubmitting || !form.client_id || form.items.length === 0"
                        class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-md hover:bg-primary/90 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 text-sm">
                    <i x-show="isSubmitting" class="fas fa-circle-notch fa-spin"></i>
                    <span x-text="isSubmitting ? 'Memproses...' : 'Simpan Order'"></span>
                </button>
                
            </div>

        </main>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderForm', (initData = {}) => ({
            isSubmitting: false,
            tsInstance: null, // Menyimpan instance TomSelect Master
            deleteModal: { open: false, index: null },

            umumIds: initData.umumIds || [],
            
            form: {
                client_id: initData.client_id || '',
                type: initData.type || 'reguler',
                date: initData.date || new Date().toISOString().split('T')[0],
                notes: initData.notes || '',
                delivery_address: initData.delivery_address || '',
                down_payment: initData.down_payment || 0,
                // KITA MULAI DENGAN KERANJANG KOSONG!
                items: (initData.items && initData.items.length > 0) ? initData.items : []
            },
            
            mode: initData.mode || 'create',
            orderId: initData.orderId || null,
            urls: { create: '/admin/order/create', update: '/admin/order/update/', redirect: '/admin/order' },

            init() {
                // Jika sedang edit, ambil nama produk dari element select
                this.$nextTick(() => {
                    const selectEl = document.getElementById('master-product-search');
                    if(selectEl && this.form.items.length > 0) {
                        this.form.items.forEach(item => {
                            if(!item.name) { // Hydrate name jika kosong
                                const opt = selectEl.querySelector(`option[value="${item.product_id}"]`);
                                if(opt) {
                                    item.name = opt.getAttribute('data-name');
                                    item.price_reguler = parseFloat(opt.getAttribute('data-price-reguler')) || 0;
                                    item.price_event = parseFloat(opt.getAttribute('data-price-event')) || 0;
                                } else {
                                    item.name = 'Produk ID: ' + item.product_id;
                                }
                            }
                        });
                    }
                });
            },

            initMasterSearch(el) {
                this.tsInstance = new TomSelect(el, {
                    create: false,
                    placeholder: 'Pilih atau Cari Produk...',
                    
                   render: {
                        option: function(data, escape) {
                            let imgHtml = data.image 
                                ? `<img src="${escape(data.image)}" class="w-8 h-8 rounded object-cover mr-2.5 border border-gray-200" alt="Produk">` 
                                : `<div class="w-8 h-8 rounded bg-gray-50 mr-2.5 flex items-center justify-center text-gray-400 border border-gray-200 text-xs"><i class="fas fa-box"></i></div>`;

                            return `
                                <div class="flex items-center py-1.5 px-3 transition-colors">
                                    ${imgHtml}
                                    <div class="flex flex-col justify-center">
                                        <span class="text-xs font-bold text-gray-800 leading-none mb-1">${escape(data.text)}</span>
                                        <span class="text-[9px] text-gray-400 font-medium leading-none">Klik untuk tambah</span>
                                    </div>
                                </div>
                            `;
                        },
                        item: function(data, escape) {
                            return `<div class="font-bold text-gray-800 text-sm">${escape(data.text)}</div>`;
                        }
                    },
                    onChange: (value) => {
                        if (value) {
                            this.addProductToCart(value);
                        }
                    }
                });
            },

            // --- 2. LOGIKA MEMASUKKAN PRODUK KE KERANJANG ---
            addProductToCart(productId) {
                const selectEl = document.getElementById('master-product-search');
                const option = selectEl.querySelector(`option[value="${productId}"]`);

                if (option) {
                    const name = option.getAttribute('data-name');
                    const priceReguler = parseFloat(option.getAttribute('data-price-reguler')) || 0;
                    const priceEvent = parseFloat(option.getAttribute('data-price-event')) || 0;
                    const activePrice = (this.form.type === 'event') ? priceEvent : priceReguler;

                    // Cek apakah produk sudah ada di keranjang
                    const existingIndex = this.form.items.findIndex(item => item.product_id === productId);

                    if (existingIndex !== -1) {
                        // Jika sudah ada, tambah Qty saja (Auto Increase)
                        this.form.items[existingIndex].qty++;
                    } else {
                        // Jika belum ada, buat baris/kartu baru
                        this.form.items.push({
                            product_id: productId,
                            name: name,
                            price_reguler: priceReguler,
                            price_event: priceEvent,
                            price: activePrice,
                            qty: 1
                        });
                    }

                    // KOSONGKAN KEMBALI KOLOM SEARCH (Tanpa trigger onChange)
                    this.tsInstance.clear(true); 

                    this.$nextTick(() => {
                        const isMobile = window.innerWidth < 768; 
                        let elements;
                        
                        if (isMobile) {
                            elements = document.querySelectorAll('.block.md\\:hidden > div.relative.shadow-sm');
                        } else {
                            elements = document.querySelectorAll('#orderTableBody > tr.group');
                        }

                        if (elements && elements.length > 0) {
                            const lastElement = elements[elements.length - 1];
                            lastElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    });
                }
            },

            // --- 3. KONTROL QTY & HARGA ---
            increaseQty(index) {
                this.form.items[index].qty++;
            },
            
            decreaseQty(index) {
                if (this.form.items[index].qty > 1) {
                    this.form.items[index].qty--;
                }
            },

            updateAllPrices() {
                // Berubah ke Event/Reguler, update SEMUA harga di keranjang otomatis
                this.form.items.forEach((item) => {
                    item.price = (this.form.type === 'event') ? item.price_event : item.price_reguler;
                });
            },

            // --- 4. HAPUS BARIS ---
            removeItem(index) {
                this.deleteModal.index = index;
                this.deleteModal.open = true;
            },
            confirmDelete() {
                if (this.deleteModal.index !== null) {
                    this.form.items.splice(this.deleteModal.index, 1);
                }
                this.deleteModal.open = false;
                this.deleteModal.index = null;
            },

            // --- 5. UTILITAS ---
            get grandTotal() { return this.form.items.reduce((sum, item) => sum + (item.qty * item.price), 0); },
            formatRupiah(number) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number); },

            // --- 6. SUBMIT ---
            async submitOrder() {
                if (!this.form.client_id) { alert('Harap pilih Pelanggan!'); return; }
                if (this.form.items.length === 0) { alert('Keranjang pesanan masih kosong!'); return; }
                
                this.isSubmitting = true;
                let url = this.urls.create;
                if (this.mode === 'edit' && this.orderId) url = this.urls.update + this.orderId;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify(this.form)
                    });
                    const result = await response.json();
                    if (result.status === 'success') { window.location.href = this.urls.redirect; } 
                    else { alert(result.message || 'Gagal menyimpan data'); }
                } catch (error) { alert('Terjadi kesalahan sistem.'); } 
                finally { this.isSubmitting = false; }
            }
        }));
    });
</script>
<?= $this->endSection() ?>