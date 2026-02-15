<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
<?= $title ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$jsConfig = [
    'mode'         => $mode ?? 'create',
    'orderId'      => $order['id'] ?? null,
    'client_id'    => $order['client_id'] ?? '',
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
    
    <style> [x-cloak] { display: none !important; } </style>

    <div class="fixed top-0 w-full z-40 bg-white border-b border-gray-200 shadow-sm">
        <?= $this->include('components/header'); ?>
    </div>

    <div class="flex">
        <?= $this->include('components/sidebar'); ?>

        <main class="flex-1 p-4 md:p-6 overflow-y-auto h-[calc(100vh-64px)]">
            
        <div class="mb-1 flex flex-col md:flex-row md:items-end justify-between gap-4">
                
        <div class="flex flex-col md:flex-row justify-between items-end mb-4 gap-4">
                <div class="w-full md:w-auto">
                    <h1 class="text-xl text-primary font-primary font-bold">Form Order</h1>
                    <p class="text-gray-600 text-sm mt-1">Silakan isi form dibawah ini dengan lengkap.</p>
                </div>
            </div>
            </div>

            <div class="flex flex-col xl:flex-row gap-6">
                
                <div class="flex-1 space-y-4">
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">
                            
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-1.5">Bill To<span class="text-red-500">*</span></label>
                                <div class="relative">
                                <select x-model="form.client_id" class="appearance-none w-full pl-3 pr-8 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all cursor-pointer">                                        
                                    <option value="">Pilih Pelanggan</option>
                                        <?php foreach($clients as $c): ?>
                                            <option value="<?= $c['id_client'] ?>"><?= $c['business_name'] ?> (<?= $c['name'] ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            <div>
                                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Tipe Layanan</label>
                                    
                                    <div class="relative flex bg-gray-100 p-1 rounded-lg border border-gray-200 h-[42px] cursor-pointer">
                                        
                                        <div class="absolute top-1 bottom-1 left-1 w-[calc(50%-4px)] bg-white rounded-md shadow-sm transition-transform duration-300 ease-out z-0"
                                             :class="form.type === 'event' ? 'translate-x-full' : 'translate-x-0'">
                                        </div>

                                        <button type="button" 
                                                @click="form.type = 'reguler'; updateAllPrices()"
                                                class="relative z-10 flex-1 rounded-md text-xs font-bold transition-colors duration-300 flex items-center justify-center gap-2"
                                                :class="form.type === 'reguler' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'">
                                            <i class="fas fa-store"></i> Reguler
                                        </button>
                                        
                                        <button type="button" 
                                                @click="form.type = 'event'; updateAllPrices()"
                                                class="relative z-10 flex-1 rounded-md text-xs font-bold transition-colors duration-300 flex items-center justify-center gap-2"
                                                :class="form.type === 'event' ? 'text-primary' : 'text-gray-500 hover:text-gray-700'">
                                            <i class="fas fa-glass-cheers"></i> Event
                                        </button>
                                        
                                    </div>
                                </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-1.5">Tanggal</label>
                                <input type="date" x-model="form.date" class="w-full py-2 px-3 bg-gray-50 border border-gray-300 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-1.5">Catatan</label>
                                <input type="text" x-model="form.notes" placeholder="Opsional" class="w-full py-2 px-3 bg-gray-50 border border-gray-300 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex justify-between items-center mb-1.5">
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">Alamat Pengiriman</label>
                                <span class="text-[10px] text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full border border-gray-200">Opsional</span>
                            </div>
                            <textarea x-model="form.delivery_address" rows="2" 
                                    placeholder="Contoh: Jl. Raya Kuta No. 88..." 
                                    class="w-full py-2 px-3 bg-gray-50 border border-gray-300 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-none">
                                </textarea>
                        </div>

                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden min-h-[350px] flex flex-col">
                        
                        <div class="px-5 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <h3 class="font-bold text-gray-700 text-sm flex items-center gap-2">
                                <i class="fas fa-list-ul text-primary"></i> Item Pesanan
                            </h3>
                            <button @click="addItem()" class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-xs font-bold rounded-md shadow-sm hover:bg-gray-50 hover:text-primary transition-all flex items-center gap-1">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </div>

                        <div class="overflow-x-auto flex-1">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-white text-gray-500 font-bold uppercase text-[10px] tracking-wider border-b border-gray-200">
                                    <tr>
                                        <th class="px-4 py-3 w-10 text-center">#</th>
                                        <th class="px-4 py-3 min-w-[200px]">Produk</th>
                                        <th class="px-4 py-3 w-20 text-center">Qty</th>
                                        <th class="px-4 py-3 w-36 text-right">Harga</th>
                                        <th class="px-4 py-3 w-36 text-right">Total</th>
                                        <th class="px-4 py-3 w-10 text-center"></th>
                                    </tr>
                                </thead>
                                <tbody id="orderTableBody" class="divide-y divide-gray-100">
                                    <template x-for="(item, index) in form.items" :key="index">
                                        <tr class="hover:bg-gray-50 transition-colors group">
                                            <td class="px-4 py-2 text-center text-gray-400 text-xs font-bold" x-text="index + 1"></td>
                                            
                                            <td class="px-4 py-2">
                                                <div class="relative">
                                                    <select x-model="item.product_id" 
                                                            @change="updatePrice(index, $event.target)" 
                                                            class="appearance-none w-full pl-3 pr-8 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all cursor-pointer">
                                                        <option value="">Pilih Produk</option>
                                                        <?php foreach($products as $p): ?>
                                                            <option value="<?= $p['id_product'] ?>" 
                                                                    data-price-reguler="<?= $p['price_regular'] ?>" 
                                                                    data-price-event="<?= $p['price_event'] ?>">
                                                                <?= $p['nama_product'] ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    
                                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                                        <i class="fas fa-chevron-down text-xs"></i>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td class="px-4 py-2">
                                                <input type="number" x-model.number="item.qty" min="1" class="w-full p-2 text-center bg-white border border-gray-300 rounded-md text-sm font-bold text-gray-700 focus:ring-1 focus:ring-primary focus:border-primary">
                                            </td>
                                            
                                            <td class="px-4 py-2">
                                                <div class="relative">
                                                    <span class="absolute left-2 top-2 text-gray-400 text-xs font-bold">Rp</span>
                                                    <input type="number" x-model.number="item.price" 
                                                           class="w-full pl-7 pr-2 py-2 text-right bg-white border border-gray-300 rounded-md text-sm font-bold focus:ring-1 focus:ring-primary focus:border-primary transition-colors"
                                                           :class="form.type === 'event' ? 'text-primary' : 'text-gray-700'">
                                                </div>
                                            </td>
                                            
                                            <td class="px-4 py-2 text-right">
                                                <span class="text-sm font-bold text-gray-800" x-text="formatRupiah(item.qty * item.price)"></span>
                                            </td>
                                            
                                            <td class="px-4 py-2 text-center">
                                                <button @click="removeItem(index)" class="w-7 h-7 flex items-center justify-center rounded text-gray-300 hover:text-red-500 hover:bg-red-50 transition-all">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                            
                            <div x-show="form.items.length === 0" class="py-12 flex flex-col items-center justify-center text-gray-400 border-t border-gray-100 border-dashed">
                                <i class="fas fa-shopping-basket text-3xl mb-2 opacity-20"></i>
                                <p class="text-xs font-medium uppercase tracking-wide">Belum ada item</p>
                                <button @click="addItem()" class="mt-2 text-primary text-xs font-bold hover:underline">Tambah Sekarang</button>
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

                            <div class="grid gap-2">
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

        </main>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderForm', (initData = {}) => ({
            isSubmitting: false,
            deleteModal: {
                open: false,
                index: null
            },
            form: {
                client_id: initData.client_id || '',
                type: initData.type || 'reguler',
                date: initData.date || new Date().toISOString().split('T')[0],
                notes: initData.notes || '',
                delivery_address: initData.delivery_address || '',
                down_payment: initData.down_payment || 0,
                items: (initData.items && initData.items.length > 0) 
                       ? initData.items 
                       : [{ product_id: '', qty: 1, price: 0 }]
            },
            mode: initData.mode || 'create',
            orderId: initData.orderId || null,
            urls: { create: '/admin/order/create', update: '/admin/order/update/', redirect: '/admin/order' },

            // --- ITEM ACTIONS ---
            addItem() { this.form.items.push({ product_id: '', qty: 1, price: 0 }); },
            removeItem(index) {
                if (this.form.items.length <= 1) {
                    // Opsional: Beri tahu user tidak bisa hapus baris terakhir
                    return; 
                }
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
            // --- PRICE LOGIC ---
            updatePrice(index, selectEl) {
                if (!selectEl) return;
                const option = selectEl.options[selectEl.selectedIndex];
                if (option && option.value) {
                    const priceReguler = parseFloat(option.getAttribute('data-price-reguler')) || 0;
                    const priceEvent = parseFloat(option.getAttribute('data-price-event')) || 0;
                    this.form.items[index].price = (this.form.type === 'event') ? priceEvent : priceReguler;
                }
            },
            updateAllPrices() {
                const tbody = document.getElementById('orderTableBody');
                if (!tbody) return;
                const rows = tbody.querySelectorAll('tr');
                this.form.items.forEach((item, index) => {
                    if (item.product_id) {
                        const row = rows[index];
                        if (row) {
                            const selectEl = row.querySelector('select');
                            if (selectEl) this.updatePrice(index, selectEl);
                        }
                    }
                });
            },

            // --- UTILS ---
            get grandTotal() { return this.form.items.reduce((sum, item) => sum + (item.qty * item.price), 0); },
            formatRupiah(number) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number); },

            // --- SUBMIT ---
            async submitOrder() {
                if (!this.form.client_id) { alert('Harap pilih Pelanggan!'); return; }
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