<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Detail Order #<?= $order['no_order'] ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<main x-data="orderDetail" class="pb-12 px-6">
    
    <div class="mb-8 mt-4 border-b border-gray-200 pb-4">
        <div class="flex items-center gap-3 mb-1">
            <a href="/admin/order" class="text-gray-400 hover:text-gray-800 transition-colors">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Detail Order</h1>
        </div>
        <p class="text-gray-500 ml-9">Kelola detail pesanan, status pembayaran, dan invoice pelanggan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <div class="lg:col-span-8 order-2 lg:order-1">
            <div id="invoice-area" class="bg-white border border-gray-200 shadow-sm rounded-none overflow-hidden text-sm relative">
                
                <div class="flex flex-col md:flex-row justify-between p-8 border-b border-gray-200">
                    <div class="w-full md:w-1/2">
                        <img src="/assets/img/logo.png" alt="Logo" class="h-10 mb-3 object-contain">
                        <h2 class="text-lg font-bold text-slate-800">BALI COCONUT ART</h2>
                        <div class="text-gray-500 text-xs leading-relaxed mt-1">
                            <p>Jl. Raya Buleleng No. 123, Bali</p>
                            <p>info@balicoconut.com</p>
                        </div>
                    </div>
                    
                    <div class="w-full md:w-1/2 mt-6 md:mt-0 text-right">
                        <h1 class="text-3xl font-extrabold text-gray-200 uppercase tracking-widest mb-3">INVOICE</h1>
                        <div class="text-xs">
                            <div class="flex justify-end gap-4 mb-1">
                                <span class="text-gray-500 font-bold uppercase">Date:</span>
                                <span class="font-medium text-gray-800 w-24"><?= date('d/m/Y', strtotime($order['tgl_order'])) ?></span>
                            </div>
                            <div class="flex justify-end gap-4 mb-1">
                                <span class="text-gray-500 font-bold uppercase">Invoice #:</span>
                                <span class="font-medium text-blue-700 w-24"><?= $order['no_order'] ?></span>
                            </div>
                            <div class="flex justify-end gap-4">
                                <span class="text-gray-500 font-bold uppercase">Cust ID:</span>
                                <span class="font-medium text-gray-800 w-24">C-<?= $order['client_id'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8 p-8 bg-gray-50/50">
                    <div>
                        <div class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Bill To</div>
                        <div class="text-gray-700 text-xs leading-relaxed">
                            <p class="font-bold text-sm text-gray-900"><?= $order['business_name'] ?></p>
                            <p>Attn: <?= $order['pic_name'] ?></p>
                            <p class="text-gray-500"><?= $order['address'] ?></p>
                            <p class="text-gray-500"><?= $order['phone'] ?></p>
                        </div>
                    </div>
                    <div>
                        <?php if($order['order_type'] == 'event'): ?>
                            <div class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Event Detail</div>
                            <div class="text-xs text-gray-600">
                                <p><span class="text-gray-400 w-16 inline-block">Tanggal:</span> <span class="font-bold text-gray-800"><?= date('d M Y', strtotime($order['tgl_order'])) ?></span></p>
                                <p><span class="text-gray-400 w-16 inline-block">Waktu:</span> <span class="font-bold text-gray-800"><?= $order['event_time_start'] ?> - <?= $order['event_time_end'] ?></span></p>
                            </div>
                        <?php else: ?>
                            <div class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Ship To</div>
                            <p class="text-gray-500 italic text-xs">(Sama dengan alamat penagihan)</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="px-8 py-4">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b-2 border-slate-800 text-slate-800 text-xs uppercase tracking-wider font-bold">
                                <th class="py-2 text-left w-10">No</th>
                                <th class="py-2 text-left">Description</th>
                                <th class="py-2 text-right w-16">Qty</th>
                                <th class="py-2 text-right w-24">Price</th>
                                <th class="py-2 text-right w-24">Total</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 text-xs">
                            <?php $no=1; foreach($items as $item): ?>
                            <tr class="border-b border-gray-100">
                                <td class="py-3 text-gray-400"><?= $no++ ?></td>
                                <td class="py-3 font-medium text-gray-900"><?= $item['product_name'] ?></td>
                                <td class="py-3 text-right"><?= $item['qty'] ?></td>
                                <td class="py-3 text-right text-gray-500"><?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                                <td class="py-3 text-right font-bold"><?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col md:flex-row px-8 pb-8 pt-4 gap-8">
                    <div class="w-full md:w-2/3">
                        <p class="font-bold text-xs text-slate-800 uppercase mb-1">Notes</p>
                        <p class="text-xs text-gray-500 italic"><?= $order['catatan'] ? $order['catatan'] : 'Terima kasih atas pesanan Anda.' ?></p>
                    </div>
                    <div class="w-full md:w-1/3 text-xs">
                        <div class="flex justify-between py-1 border-b border-gray-100">
                            <span class="text-gray-500">Subtotal</span>
                            <span>Rp <?= number_format($order['total_tagihan'], 0, ',', '.') ?></span>
                        </div>
                        <?php if($order['jumlah_uang_muka'] > 0): ?>
                        <div class="flex justify-between py-1 border-b border-gray-100 text-red-500">
                            <span>DP / Down Payment</span>
                            <span>- Rp <?= number_format($order['jumlah_uang_muka'], 0, ',', '.') ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="flex justify-between py-2 mt-2 font-bold text-sm text-slate-800">
                            <span>TOTAL</span>
                            <span>Rp <?= number_format($order['total_tagihan'] - $order['jumlah_uang_muka'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 order-1 lg:order-2 space-y-6">
            
            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Kontrol Status</h3>
                
                <div class="mb-5">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Status Order</label>
                    <div class="relative">
                        <select @change="updateStatus('status_order', $el.value)" class="block w-full pl-3 pr-10 py-2 text-sm border border-gray-300 focus:outline-none focus:ring-primary focus:border-primary rounded-md bg-white text-gray-900 font-medium shadow-sm cursor-pointer">
                            <option value="pending" <?= $order['status_order'] == 'pending' ? 'selected' : '' ?>>🕒 Pending</option>
                            <option value="proses" <?= $order['status_order'] == 'proses' ? 'selected' : '' ?>>⚙️ Sedang Proses</option>
                            <option value="selesai" <?= $order['status_order'] == 'selesai' ? 'selected' : '' ?>>✅ Selesai</option>
                            <option value="batal" <?= $order['status_order'] == 'batal' ? 'selected' : '' ?>>❌ Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Status Pembayaran</label>
                    <div class="relative mb-2">
                        <select @change="updateStatus('status_bayar', $el.value)" class="block w-full pl-3 pr-10 py-2 text-sm border-gray-300 focus:ring-primary focus:border-primary rounded-md shadow-sm font-bold <?= $order['status_bayar']=='lunas' ? 'text-green-600 border-green-200 bg-green-50' : 'text-red-600 border-red-200 bg-red-50' ?>">
                            <option value="belum_bayar" <?= $order['status_bayar'] == 'belum_bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                            <option value="dp" <?= $order['status_bayar'] == 'dp' ? 'selected' : '' ?>>DP / Uang Muka</option>
                            <option value="lunas" <?= $order['status_bayar'] == 'lunas' ? 'selected' : '' ?>>LUNAS</option>
                        </select>
                    </div>
                    
                    <?php if($order['status_bayar'] != 'lunas'): ?>
                        <button @click="updateStatus('status_bayar', 'lunas')" class="w-full py-1.5 text-xs font-bold text-green-700 bg-green-100 hover:bg-green-200 rounded border border-green-300 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-check"></i> Tandai Lunas
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Aksi</h3>
                
                <div class="space-y-3">
                    <a href="/admin/order/edit/<?= $order['id'] ?>" class="flex items-center justify-between w-full px-4 py-3 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-all group">
                        <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Edit Pesanan</span>
                        <i class="fas fa-edit text-gray-400 group-hover:text-yellow-500"></i>
                    </a>

                    <a href="/admin/order/pdf/<?= $order['id'] ?>" target="_blank" class="flex items-center justify-between w-full px-4 py-3 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-all group">
                        <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Download PDF</span>
                        <i class="fas fa-file-pdf text-gray-400 group-hover:text-red-500"></i>
                    </a>

                    <a href="https://wa.me/<?= $order['phone'] ?>?text=Halo Kak <?= $order['pic_name'] ?>, berikut invoice pesanan Anda: ..." target="_blank" class="flex items-center justify-between w-full px-4 py-3 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-all group">
                        <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Kirim WhatsApp</span>
                        <i class="fas fa-share text-gray-400 group-hover:text-green-500 transform group-hover:-translate-y-0.5 transition-transform"></i>
                    </a>
                </div>
            </div>

        </div>

    </div>
</main>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderDetail', () => ({
            init() { },
            async updateStatus(field, value) {
                if(!confirm('Ubah status menjadi ' + value + '?')) {
                    location.reload(); return; 
                }
                try {
                    const response = await fetch('/admin/order/updateStatus/<?= $order['id'] ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ [field]: value })
                    });
                    const result = await response.json();
                    if (result.status === 'success') { window.location.reload(); }
                    else { alert('Gagal: ' + result.message); }
                } catch (error) { alert('Koneksi Error.'); }
            }
        }));
    });
</script>

<?= $this->endSection() ?>