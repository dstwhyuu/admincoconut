document.addEventListener('alpine:init', () => {
    Alpine.data('orderManagement', () => ({
        // =====================================================================
        // 1. STATE UTAMA
        // =====================================================================
        activeFilter: 'all',
        activePayment: 'all',
        activeOrder: 'all',  
        activeSort: 'newest',
        keyword: '',
        currentTab: 'active',
        
        startDate: '',
        endDate: '',

        showFilterModal: false,
        tempFilter: 'all',
        tempPayment: 'all',
        tempOrder: 'all',
        tempSort: 'newest',
        
        isLoading: false,

        showInvoiceModal: false,
        invoiceHtml: '<div class="p-10 text-center"><i class="fas fa-circle-notch fa-spin text-3xl text-gray-300"></i><p class="mt-2 text-gray-400">Memuat Invoice...</p></div>',
        activeInvoiceId: null,
        previewOrderData: null,

        isDownloadingSingle: false,
        isDownloadingRecap: false,

        showRecapModal: false,
        recapOption: 'all',
        recapTarget: { clientId: '', startDate: '', endDate: '' },

        // STATE TOAST
        toast: {
            show: false,
            message: '',
            type: 'success',
            title: ''
        },
        toastTimeout: null,

        // STATE MODAL STATUS
        showStatusModal: false,
        statusForm: {
            id: null,
            type: '',
            selected: '', 
            options: []   
        },

        // [PENTING] STATE MODAL DELETE (PASTIKAN INI ADA)
        showDeleteModal: false,
        deleteTarget: {
            id: null,
            invoice: ''
        },

        showLunasModal: false,
        lunasTarget: { clientId: '', startDate: '', endDate: '' },

        // =====================================================================
        // 2. INIT & UTILS
        // =====================================================================
        init() {
            const params = new URLSearchParams(window.location.search);
            this.activeFilter = params.get('filter') || 'all';
            this.activePayment = params.get('payment') || 'all'; 
            this.activeOrder = params.get('order_status') || 'all';
            this.activeSort = params.get('sort') || 'newest';
            this.keyword = params.get('keyword') || '';
            this.currentTab = params.get('tab') || 'active';
            
            const startEl = document.getElementById('startDate');
            const endEl = document.getElementById('endDate');
            
            this.startDate = startEl ? startEl.value : (params.get('start_date') || '');
            this.endDate = endEl ? endEl.value : (params.get('end_date') || '');

            this.tempFilter = this.activeFilter;
            this.tempSort = this.activeSort;

            // Watcher Search Real-time
            this.$watch('keyword', (value) => {
                this.applyFilter();
            });
        },

        showToast(message, type = 'success') {
            if (this.toastTimeout) clearTimeout(this.toastTimeout);
            this.toast.show = false;

            setTimeout(() => {
                this.toast.message = message;
                this.toast.type = type;
                this.toast.title = type === 'success' ? 'Berhasil' : 'Gagal';
                this.toast.show = true;

                this.toastTimeout = setTimeout(() => {
                    this.toast.show = false;
                }, 3000);
            }, 50);
        },

        // =====================================================================
        // 3. LOGIKA DELETE (YANG SEDANG KITA PERBAIKI)
        // =====================================================================
        confirmDelete(id, invoice) {
            console.log('Tombol Delete Diklik:', id, invoice); // Cek Console F12 jika macet
            this.deleteTarget.id = id;
            this.deleteTarget.invoice = invoice;
            this.showDeleteModal = true;
        },

        async deleteOrder() {
            this.isLoading = true;
            this.showDeleteModal = false;

            try {
                const response = await fetch('/admin/order/delete/' + this.deleteTarget.id, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const res = await response.json();

                if (res.success) {
                    await this.applyFilter();
                    this.showToast('Data order berhasil dihapus', 'success');
                } else {
                    this.showToast(res.message || 'Gagal menghapus data', 'error');
                }
            } catch (error) {
                console.error(error);
                this.showToast('Terjadi kesalahan sistem', 'error');
            } finally {
                this.isLoading = false;
            }
        },

        // =====================================================================
        // 4. LOGIKA STATUS UPDATE
        // =====================================================================

        // Buka Pop-up Konfirmasi Lunas
        openLunasModal(clientId, startDate, endDate) {
            if (!clientId) return;
            this.lunasTarget = { clientId, startDate, endDate };
            this.showLunasModal = true;
        },

        // Eksekusi API Pelunasan
        async executeLunasSemua() {
            this.isLoading = true;

            try {
                const response = await fetch('/admin/order/lunasSemua', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        client_id: this.lunasTarget.clientId,
                        start_date: this.lunasTarget.startDate,
                        end_date: this.lunasTarget.endDate
                    })
                });

                const result = await response.json();

                if (result.success) {
                    this.showLunasModal = false; // Tutup pop-up
                    await this.applyFilter(); // Refresh tabel otomatis
                    
                    // Kita pakai Toast bawaan lu, bukan SweetAlert lagi!
                    this.showToast(result.message, 'success');
                } else {
                    this.showToast(result.message || 'Gagal melunaskan tagihan', 'error');
                }
            } catch (error) {
                console.error(error);
                this.showToast('Terjadi kesalahan koneksi', 'error');
            } finally {
                this.isLoading = false;
            }
        },
        
        openStatusModal(id, type, currentStatus) {
            this.statusForm.id = id;
            this.statusForm.type = type;
            this.statusForm.selected = currentStatus;

            if (type === 'order') {
                this.statusForm.options = [
                    { value: 'pending', label: 'Pending', icon: 'fa-clock' },
                    { value: 'proses',  label: 'Proses',  icon: 'fa-spinner' },
                    { value: 'selesai', label: 'Selesai', icon: 'fa-check-circle' },
                    { value: 'batal',   label: 'Batal',   icon: 'fa-times-circle' }
                ];
            } else {
                this.statusForm.options = [
                    { value: 'belum_bayar', label: 'Belum Bayar', icon: 'fa-times' },
                    { value: 'dp',          label: 'DP (Uang Muka)', icon: 'fa-file-invoice-dollar' },
                    { value: 'lunas',       label: 'Lunas', icon: 'fa-check-double' }
                ];
            }
            
            this.showStatusModal = true;
        },

        async saveStatus() {
            this.isLoading = true;
            this.showStatusModal = false;

            try {
                const response = await fetch('/admin/order/updateStatus/' + this.statusForm.id, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        type: this.statusForm.type,
                        status: this.statusForm.selected
                    })
                });

                const result = await response.json();

                if (result.success) {
                    await this.applyFilter();
                    this.showToast('Status berhasil diperbarui', 'success');
                } else {
                    this.showToast(result.message || 'Gagal update data', 'error');
                }
            } catch (error) {
                console.error(error);
                this.showToast('Terjadi kesalahan koneksi', 'error');
            } finally {
                this.isLoading = false;
            }
        },

        // =====================================================================
        // 5. FILTER & NAVIGASI
        // =====================================================================
        switchTab(tabName) {
            this.currentTab = tabName;
            this.applyFilter(); 
        },

        applyDateFilter() {
            const start = document.getElementById('startDate').value;
            const end = document.getElementById('endDate').value;
            this.startDate = start;
            this.endDate = end;
            this.applyFilter();
        },

        async applyFilter() {
            this.isLoading = true;
            this.showFilterModal = false;

            this.activeFilter = this.tempFilter;
            this.activePayment = this.tempPayment;
            this.activeOrder = this.tempOrder;
            this.activeSort = this.tempSort;

            const url = new URL(window.location.href);
            url.searchParams.set('tab', this.currentTab);

            if (this.keyword) url.searchParams.set('keyword', this.keyword);
            else url.searchParams.delete('keyword');

            if (this.activeFilter !== 'all') url.searchParams.set('filter', this.activeFilter);
            else url.searchParams.delete('filter');

            if (this.activeSort !== 'newest') url.searchParams.set('sort', this.activeSort);
            else url.searchParams.delete('sort');

            if (this.startDate) url.searchParams.set('start_date', this.startDate);
            else url.searchParams.delete('start_date');

            if (this.endDate) url.searchParams.set('end_date', this.endDate);
            else url.searchParams.delete('end_date');

            if (this.activePayment !== 'all') url.searchParams.set('payment', this.activePayment);
            else url.searchParams.delete('payment');

            if (this.activeOrder !== 'all') url.searchParams.set('order_status', this.activeOrder);
            else url.searchParams.delete('order_status');

            url.searchParams.delete('page');

            window.history.pushState({}, '', url);

            try {
                const response = await fetch(url);
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                // 1. UPDATE GRID KOTAK CLIENT (UI BARU POIN 2)
                const newContainer = doc.getElementById('order-list-container');
                const currentContainer = document.getElementById('order-list-container');
                if (newContainer && currentContainer) {
                    currentContainer.innerHTML = newContainer.innerHTML;
                }

                // 3. UPDATE PAGINATION
                const newPag = doc.getElementById('order-pagination');
                const currentPag = document.getElementById('order-pagination');
                if (currentPag) {
                    currentPag.innerHTML = newPag ? newPag.innerHTML : '';
                }

            } catch (error) {
                console.error('Error fetching data:', error);
                this.showToast('Gagal memuat data', 'error');
            } finally {
                this.isLoading = false;
            }
        },

        resetFilter() {
            this.tempFilter = 'all';
            this.tempPayment = 'all'; 
            this.tempOrder = 'all';
            this.tempSort = 'newest';
            //this.keyword = '';
            //this.startDate = '';
            //this.endDate = '';
            //if(document.getElementById('startDate')) document.getElementById('startDate').value = '';
            //if(document.getElementById('endDate')) document.getElementById('endDate').value = '';
            this.applyFilter();
        },

        openModal() {
            this.tempFilter = this.activeFilter;
            this.tempPayment = this.activePayment;
            this.tempOrder = this.activeOrder;
            this.tempSort = this.activeSort;
            this.showFilterModal = true;
        },

        closeModal() {
            this.showFilterModal = false;
        },

        setTempFilter(val) {
            this.tempFilter = val;
        },

        setTempSort(val) {
            this.tempSort = val;
        },

        async viewInvoice(order) {
            this.previewOrderData = order;
            this.activeInvoiceId = order.id;
        
            this.showInvoiceModal = true;
            this.invoiceHtml = '<div class="p-10 text-center"><i class="fas fa-circle-notch fa-spin text-3xl text-gray-300"></i><p class="mt-2 text-gray-400">Memuat Invoice...</p></div>';
        
            try {
                // Gunakan order.id untuk fetch URL
                const response = await fetch('/admin/order/preview/' + order.id);
                const html = await response.text();
                this.invoiceHtml = html;
            } catch (error) {
                console.error('Gagal ambil invoice:', error);
                this.invoiceHtml = '<div class="p-5 text-center text-red-500">Gagal memuat data.</div>';
            }
        },

       // Fungsi Unduh Invoice Tunggal yang Ngebut & Rapi
       async downloadSinglePdf() {
        if (this.isDownloadingSingle || !this.activeInvoiceId) return;
        this.isDownloadingSingle = true;
        this.showToast('Menyiapkan PDF, harap tunggu...', 'success');

        try {
            // SUNTIKAN CSS KHUSUS PRINT
            const printStyle = `<style>
                body { margin: 0 !important; padding: 0 !important; background: white !important; }
                .invoice-box {
                    width: 100% !important;
                    min-height: auto !important; /* Cegah halaman kedua kosong */
                    box-shadow: none !important;
                    margin: 0 !important;
                    padding: 10mm 15mm !important; /* Jarak aman tepi kertas */
                }
            </style>`;
            const finalHtml = printStyle + this.invoiceHtml;

            const opt = {
                margin:       0,
                filename:     `Invoice_${this.previewOrderData.no_order}.pdf`,
                image:        { type: 'jpeg', quality: 0.98 },
                // Hapus windowWidth agar canvas menyesuaikan lebar konten 100%
                html2canvas:  { scale: 2, useCORS: true }, 
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            await html2pdf().set(opt).from(finalHtml).save();
            this.showToast('Invoice berhasil diunduh!', 'success');
        } catch (error) {
            console.error(error);
            this.showToast('Gagal mengunduh PDF', 'error');
        } finally {
            this.isDownloadingSingle = false;
        }
    },

    // Buka Pop-up Modal Rekap
    openRecapModal(clientId, startDate, endDate) {
        this.recapTarget = { clientId, startDate, endDate };
        this.recapOption = 'all'; // Set opsi default ke Semua
        this.showRecapModal = true;
    },

    // Eksekusi Download Berdasarkan Pilihan Modal
    async executeDownloadRecap() {
        if (this.isDownloadingRecap) return;
        this.isDownloadingRecap = true;
        this.showToast('Menyiapkan Rekap PDF, harap tunggu...', 'success');

        const { clientId, startDate, endDate } = this.recapTarget;

        try {
            // MENGIRIM PARAMETER STATUS BAYAR KE SERVER (recapOption)
            const url = `/admin/order/recapInvoice?client_id=${clientId}&start_date=${startDate}&end_date=${endDate}&html_only=true&status_bayar=${this.recapOption}`;
            const response = await fetch(url);
            const htmlString = await response.text();

            const printStyle = `<style>
                body { margin: 0 !important; padding: 0 !important; background: white !important; }
                .invoice-box { width: 100% !important; min-height: auto !important; box-shadow: none !important; margin: 0 !important; padding: 10mm 15mm !important; }
            </style>`;
            const finalHtml = printStyle + htmlString;

            const opt = {
                margin:       0,
                filename:     `Rekap_Invoice_${this.recapOption}.pdf`,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true }, 
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            await html2pdf().set(opt).from(finalHtml).save();
            
            this.showToast('Rekap Invoice berhasil diunduh!', 'success');
            this.showRecapModal = false; // Tutup pop-up setelah sukses
        } catch (error) {
            console.error(error);
            this.showToast('Gagal mengunduh Rekap PDF', 'error');
        } finally {
            this.isDownloadingRecap = false;
        }
    },
        closeInvoiceModal() {
            this.showInvoiceModal = false;
            this.activeInvoiceId = null;
        }
    }));

    // =====================================================================
    // KOMPONEN ORDER FORM (untuk halaman tambah/edit order)
    // =====================================================================
    Alpine.data('orderForm', (initData = {}) => ({
        // STATE
        isSubmitting: false,
        form: {
            client_id: initData.client_id || '',
            type: initData.type || 'reguler', // Default type
            date: initData.date || new Date().toISOString().split('T')[0],
            notes: initData.notes || '',
            down_payment: initData.down_payment || 0,
            // Pastikan items adalah array dan minimal ada 1 baris
            items: (initData.items && initData.items.length > 0) 
                   ? initData.items 
                   : [{ product_id: '', qty: 1, price: 0 }]
        },
        
        // CONFIG
        mode: initData.mode || 'create',
        orderId: initData.orderId || null,
        urls: {
            create: '/admin/order/create',
            update: '/admin/order/update/',
            redirect: '/admin/order'
        },

        init() {
            console.log('Order Form Ready. Mode:', this.mode);
        },

        // --- MANAJEMEN ITEM ---
        addItem() {
            this.form.items.push({ product_id: '', qty: 1, price: 0 });

            this.$nextTick(() => {
                const container = document.getElementById('area-item-pesanan');
                if (container) {
                    // Scroll mulus ke bagian paling bawah
                    container.scrollTo({
                        top: container.scrollHeight,
                        behavior: 'smooth'
                    });
                }
            }); 
        },

        removeItem(index) {
            if (this.form.items.length > 1) {
                if (confirm('Hapus baris ini?')) {
                    this.form.items.splice(index, 1);
                }
            } else {
                // Jika tinggal 1 baris, reset saja
                this.form.items[0] = { product_id: '', qty: 1, price: 0 };
            }
        },

        // --- LOGIKA HARGA (INTI MASALAH SEBELUMNYA) ---
        
        // 1. Update harga saat pilih produk
        updatePrice(index, selectEl) {
            if (!selectEl) return;
            
            // Ambil option yang dipilih
            const option = selectEl.options[selectEl.selectedIndex];
            
            if (option && option.value) {
                const priceReguler = parseFloat(option.getAttribute('data-price-reguler')) || 0;
                const priceEvent = parseFloat(option.getAttribute('data-price-event')) || 0;

                // Set harga sesuai tipe layanan yang sedang aktif
                if (this.form.type === 'event') {
                    this.form.items[index].price = priceEvent;
                } else {
                    this.form.items[index].price = priceReguler;
                }
            }
        },

        // 2. Update SEMUA baris saat ganti tipe layanan (Reguler <-> Event)
        updateAllPrices() {
            // Ambil referensi ke tabel
            const tbody = document.getElementById('orderTableBody');
            if (!tbody) return;

            const rows = tbody.querySelectorAll('tr');
            
            this.form.items.forEach((item, index) => {
                if (item.product_id) {
                    // Cari dropdown select di baris yang sesuai
                    const row = rows[index];
                    if (row) {
                        const selectEl = row.querySelector('select');
                        if (selectEl) {
                            // Trigger update harga
                            this.updatePrice(index, selectEl);
                        }
                    }
                }
            });
        },

        // --- HITUNGAN ---
        get grandTotal() {
            return this.form.items.reduce((sum, item) => sum + (item.qty * item.price), 0);
        },

        formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        },

        // --- SUBMIT ---
        async submitOrder() {
            if (!this.form.client_id) {
                alert('Harap pilih Pelanggan terlebih dahulu!');
                return;
            }
            
            this.isSubmitting = true;
            
            // Tentukan URL tujuan
            let url = this.urls.create;
            if (this.mode === 'edit' && this.orderId) {
                url = this.urls.update + this.orderId;
            }

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(this.form)
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    window.location.href = this.urls.redirect;
                } else {
                    alert(result.message || 'Gagal menyimpan data');
                }
            } catch (error) {
                console.error(error);
                alert('Terjadi kesalahan sistem.');
            } finally {
                this.isSubmitting = false;
            }
        }
    }));
});