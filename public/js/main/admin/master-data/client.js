document.addEventListener('alpine:init', () => {
    Alpine.data('clientManagement', () => ({
        // --- DATA UTAMA ---
        clients: [],
        types: [],
        searchQuery: '',
        isSaving: false,

        // --- DATA FITUR BARU (DETAIL & HARGA) ---
        openDetailModal: false,
        detailClient: {},
        specialPrices: [],
        productList: [], // Dropdown produk
        formPrice: { product_id: '', price: '' },

        // --- UI STATES ---
        isLoadingClient: false,
        isLoadingType: false,
        
        openClientModal: false,
        openTypeModal: false,
        isEditMode: false,

        // --- TRASH STATES ---
        showClientTrash: false,
        showTypeTrash: false,
        selectedClientIds: [],
        selectedTypeIds: [],

        // --- FORMS ---
        formClient: {
            id_client: '',
            name: '',
            business_name: '',
            phone: '',
            client_type_id: '',
            address: '',
            notes: ''
        },
        formType: {
            id: null,
            type_name: ''
        },

        // --- MODALS & TOAST ---
        toast: { show: false, type: 'success', title: '', message: '' },
        toastTimeout: null,
        
        showDeleteModal: false,
        deleteTarget: { id: null, type: 'client', action: 'delete', name: '' },

        bulkModal: {
            show: false,
            type: 'client',
            action: 'restore',
            count: 0
        },

        confirmDeletePriceModal: false,
        priceIdToDelete: null,

        // --- PAGINATION ---
        currentPage: 1,
        itemsPerPage: 10,

        async init() {
            await this.fetchData();
        },

        async fetchData() {
            await Promise.all([this.fetchClients(), this.fetchTypes()]);
        },

        // ==================================================================
        // 1. FETCH DATA DASAR
        // ==================================================================
        async fetchClients() {
            this.isLoadingClient = true;
            try {
                await new Promise(r => setTimeout(r, 150));
                let url = this.showClientTrash ? '/admin/client/trashData' : '/admin/client/data';
                let res = await fetch(url);
                if (res.ok) {
                    let data = await res.json();
                    this.clients = data.clients || [];
                }
            } catch (e) { console.error(e); }
            finally { this.isLoadingClient = false; }
        },

        async fetchTypes() {
            this.isLoadingType = true;
            try {
                let url = this.showTypeTrash ? '/admin/client/trashTypeData' : '/admin/client/typeData';
                let res = await fetch(url);
                if (res.ok) {
                    let data = await res.json();
                    this.types = data.types || [];
                }
            } catch (e) { console.error(e); }
            finally { this.isLoadingType = false; }
        },

        // ==================================================================
        // 2. FITUR BARU: DETAIL & HARGA KHUSUS (SUPER MODAL)
        // ==================================================================
        
        // Membuka Modal Detail
        async openDetail(id) {
            this.formPrice = { product_id: '', price: '' }; // Reset form harga
            
            try {
                // Ambil data dari Controller baru kita
                const res = await fetch(`/admin/client/detail/${id}`);
                if(!res.ok) throw new Error('Gagal mengambil detail');
                
                const data = await res.json();
                
                // Isi Variable State
                this.detailClient = data.client;
                this.specialPrices = data.special_prices;
                this.productList = data.product_list;
                
                this.openDetailModal = true;
            } catch (error) {
                this.showToast('Gagal memuat detail pelanggan', 'error');
            }
        },

        // Menyimpan Harga Khusus
        async saveSpecialPrice() {
            if (!this.formPrice.product_id || !this.formPrice.price) {
                this.showToast('Pilih produk dan isi harga!', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('client_id', this.detailClient.id_client);
            formData.append('product_id', this.formPrice.product_id);
            formData.append('price', this.formPrice.price);

            try {
                const res = await fetch('/admin/client/addSpecialPrice', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (res.ok) {
                    this.showToast('Harga khusus tersimpan', 'success');
                    // Refresh data modal agar tabel terupdate
                    await this.openDetail(this.detailClient.id_client);
                    await this.fetchClients();
                } else {
                    this.showToast(data.message, 'error');
                }
            } catch (e) {
                this.showToast('Terjadi kesalahan server', 'error');
            }
        },

        // Menghapus Harga Khusus
        askDeletePrice(id) {
            this.priceIdToDelete = id;
            this.confirmDeletePriceModal = true;
        },

        // Fungsi B: EKSEKUSI HAPUS (Dipanggil tombol "Ya, Hapus" di modal)
        async executeDeletePrice() {
            try {
                const res = await fetch(`/admin/client/deleteSpecialPrice/${this.priceIdToDelete}`, { method: 'DELETE' });
                if (res.ok) {
                    this.showToast('Harga dikembalikan ke normal', 'success');
                    
                    // Refresh data
                    await this.openDetail(this.detailClient.id_client);
                    await this.fetchClients();
                    
                    // Tutup modal konfirmasi
                    this.confirmDeletePriceModal = false;
                }
            } catch (e) {
                this.showToast('Gagal menghapus harga', 'error');
            }
        },

        // Format Rupiah untuk Tabel Harga
        formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
        },


        // ==================================================================
        // 3. GETTERS (FILTER & PAGINATION) - KODE LAMA
        // ==================================================================
        get filteredClients() {
            let result = this.clients;
            if (this.searchQuery) {
                const lower = this.searchQuery.toLowerCase();
                result = result.filter(c => 
                    c.name.toLowerCase().includes(lower) || 
                    (c.business_name && c.business_name.toLowerCase().includes(lower))
                );
            }
            const totalPage = Math.ceil(result.length / this.itemsPerPage) || 1;
            if (this.currentPage > totalPage) this.currentPage = 1;
            return result;
        },

        get paginatedClients() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            return this.filteredClients.slice(start, start + this.itemsPerPage);
        },

        get totalPages() {
            return Math.ceil(this.filteredClients.length / this.itemsPerPage);
        },

        get showingText() {
            if (this.filteredClients.length === 0) return '0 - 0 dari 0';
            const start = (this.currentPage - 1) * this.itemsPerPage + 1;
            const end = Math.min(start + this.itemsPerPage - 1, this.filteredClients.length);
            return `${start} - ${end} dari ${this.filteredClients.length}`;
        },

        // ==================================================================
        // 4. CRUD CLIENT (LAMA)
        // ==================================================================
        openAddClient() {
            this.isEditMode = false;
            this.resetForm();
            this.openClientModal = true;
        },

        openEditClient(client) {
            this.isEditMode = true;
            this.resetForm(); // Reset dulu biar bersih

            // Salin data ke form
            // Pastikan properti id_client ini sesuai dengan response JSON dari server
            this.formClient.id_client = client.id_client || client.id; 
            
            this.formClient.name = client.name;
            this.formClient.business_name = client.business_name;
            this.formClient.phone = client.phone;
            this.formClient.client_type_id = client.client_type_id;
            this.formClient.address = client.address;
            this.formClient.notes = client.notes;
        
            this.openClientModal = true;
        },

        resetForm() {
            this.formClient = { 
                id_client: '',
                name: '', 
                business_name: '', 
                phone: '', 
                address: '', 
                notes: '', 
                client_type_id: '' 
            };
        },
        async saveClient() {
            if (this.isSaving) return;
            this.isSaving = true;

            const fd = new FormData();
            Object.keys(this.formClient).forEach(key => {
                fd.append(key, this.formClient[key] || '');
            });

            try {
                const res = await fetch('/admin/client/save', { method: 'POST', body: fd });
                const data = await res.json();
                if (res.ok) {
                    this.showToast(data.message, 'success');
                    this.openClientModal = false;
                    await this.fetchClients();
                } else {
                    this.showToast(data.message || 'Gagal menyimpan data', 'error');
                }
            } catch (e) { this.showToast('Error sistem', 'error'); 
            } finally {
                this.isSaving = false;
            }
        },

        // ==================================================================
        // 5. CRUD TYPE (LAMA)
        // ==================================================================
        openAddType() {
            this.isEditMode = false;
            this.formType = { id: null, type_name: '' };
            this.openTypeModal = true;
        },
        openEditType(t) {
            this.isEditMode = true;
            this.formType = { id: t.id, type_name: t.type_name };
            this.openTypeModal = true;
        },
        async saveType() {
            if (this.isSaving) return;
            this.isSaving = true;

            const fd = new FormData();
            fd.append('id', this.formType.id || '');
            fd.append('type_name', this.formType.type_name);

            try {
                const res = await fetch('/admin/client/saveType', { method: 'POST', body: fd });
                const data = await res.json();
                if (res.ok) {
                    this.showToast(data.message, 'success');
                    this.openTypeModal = false;
                    await this.fetchTypes();
                    if (!this.formType.id) await this.fetchClients(); 
                } else {
                    this.showToast('Gagal menyimpan tipe', 'error');
                }
            } catch (e) { this.showToast('Error sistem', 'error'); 
            } finally {
                this.isSaving = false;
            }
        },

        // ==================================================================
        // 6. TRASH & BULK ACTIONS (LAMA)
        // ==================================================================
        async toggleTrashClients() {
            this.showClientTrash = !this.showClientTrash;
            this.selectedClientIds = [];
            this.searchQuery = '';
            this.currentPage = 1;
            await this.fetchClients();
        },
        async toggleTrashTypes() {
            this.showTypeTrash = !this.showTypeTrash;
            this.selectedTypeIds = [];
            await this.fetchTypes();
        },

        toggleSelectClient(id) {
            if (this.selectedClientIds.includes(id)) this.selectedClientIds = this.selectedClientIds.filter(i => i !== id);
            else this.selectedClientIds.push(id);
        },
        toggleAllClients() {
            const pageIds = this.paginatedClients.map(c => c.id_client);
            const allSelected = pageIds.every(id => this.selectedClientIds.includes(id));
            if (allSelected) this.selectedClientIds = this.selectedClientIds.filter(id => !pageIds.includes(id));
            else this.selectedClientIds = [...new Set([...this.selectedClientIds, ...pageIds])];
        },
        get isAllClientsSelected() {
            if (this.paginatedClients.length === 0) return false;
            return this.paginatedClients.every(c => this.selectedClientIds.includes(c.id_client));
        },

        toggleSelectType(id) {
            if (this.selectedTypeIds.includes(id)) this.selectedTypeIds = this.selectedTypeIds.filter(i => i !== id);
            else this.selectedTypeIds.push(id);
        },
        toggleAllTypes() {
            const allIds = this.types.map(t => t.id);
            if (this.selectedTypeIds.length === this.types.length) this.selectedTypeIds = [];
            else this.selectedTypeIds = allIds;
        },

        bulkAction(type, action) { 
            const ids = (type === 'client') ? this.selectedClientIds : this.selectedTypeIds;
            if (ids.length === 0) return;
            this.bulkModal.type = type;
            this.bulkModal.action = action;
            this.bulkModal.count = ids.length;
            this.bulkModal.show = true; 
        },

        async executeBulkAction() {
            this.bulkModal.show = false;
            const type = this.bulkModal.type;
            const action = this.bulkModal.action;
            const isClient = type === 'client';
            const ids = isClient ? this.selectedClientIds : this.selectedTypeIds;

            let url = '', method = action === 'delete' ? 'DELETE' : 'POST';
            if (isClient) url = action === 'delete' ? '/admin/client/forceDeleteMultiple' : '/admin/client/restoreMultiple';
            else url = action === 'delete' ? '/admin/client/forceDeleteMultipleType' : '/admin/client/restoreMultipleType';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ ids: ids })
                });

                if (res.ok) {
                    const data = await res.json();
                    this.showToast(data.message, 'success');
                    if (isClient) { this.selectedClientIds = []; await this.fetchClients(); }
                    else { this.selectedTypeIds = []; await this.fetchTypes(); }
                } else {
                    const errData = await res.json();
                    this.showToast(errData.message || "Gagal memproses data", 'error');
                }
            } catch (e) { this.showToast("Terjadi kesalahan koneksi", 'error'); }
        },

        // --- SINGLE DELETE/RESTORE HANDLERS ---
        askDeleteClient(c) { this.deleteTarget = { id: c.id_client, type: 'client', action: 'delete', name: c.name }; this.showDeleteModal = true; },
        askRestoreClient(c) { this.deleteTarget = { id: c.id_client, type: 'client', action: 'restore', name: c.name }; this.showDeleteModal = true; },
        askForceDeleteClient(c) { this.deleteTarget = { id: c.id_client, type: 'client', action: 'force_delete', name: c.name }; this.showDeleteModal = true; },
        
        askDeleteType(t) { this.deleteTarget = { id: t.id, type: 'type', action: 'delete', name: t.type_name }; this.showDeleteModal = true; },
        askRestoreType(t) { this.deleteTarget = { id: t.id, type: 'type', action: 'restore', name: t.type_name }; this.showDeleteModal = true; },
        askForceDeleteType(t) { this.deleteTarget = { id: t.id, type: 'type', action: 'force_delete', name: t.type_name }; this.showDeleteModal = true; },

        async confirmDelete() {
            const t = this.deleteTarget;
            let url = '', method = 'DELETE';

            // REUSE LOGIC BULK UNTUK RESTORE & FORCE DELETE SINGLE
            if (t.action === 'restore' || t.action === 'force_delete') {
                 method = t.action === 'force_delete' ? 'DELETE' : 'POST';
                 let ids = [t.id];
                 if(t.type === 'client') url = t.action === 'force_delete' ? '/admin/client/forceDeleteMultiple' : '/admin/client/restoreMultiple';
                 else url = t.action === 'force_delete' ? '/admin/client/forceDeleteMultipleType' : '/admin/client/restoreMultipleType';
                 
                 try {
                    const res = await fetch(url, {
                        method: method,
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ ids: ids })
                    });
                    // Parse response JSON dulu untuk ambil pesan dari Controller
                    const data = await res.json(); 

                    if(res.ok) {
                        this.showDeleteModal = false;
                        
                        // GUNAKAN PESAN DARI CONTROLLER (data.message)
                        // Gunakan status dari controller juga (data.status) agar warnanya sesuai (hijau/merah)
                        this.showToast(data.message, data.status || 'success'); 
                        
                        if(t.type === 'client') await this.fetchClients(); 
                        else await this.fetchTypes();
                    }
                 } catch(e) { this.showToast('Error', 'error'); }
                 return;
            }

            // SOFT DELETE BIASA
            if (t.type === 'client') url = `/admin/client/delete/${t.id}`;
            else url = `/admin/client/deleteType/${t.id}`;

            try {
                const res = await fetch(url, { method: method });
                const data = await res.json(); 

                if (res.ok) {
                    if (data.status === 'error' || data.success === false) {
                        this.showDeleteModal = false;
                        this.showToast(data.message, 'error'); 
                    } else {
                        this.showDeleteModal = false;
                        this.showToast(data.message || 'Berhasil dipindahkan ke sampah', 'success'); 
                        
                        if(t.type === 'client') await this.fetchClients();
                        else await this.fetchTypes();
                    }
                } else {
                    this.showToast(data.message || "Gagal memproses tindakan.", 'error'); 
                }
            } catch (e) { 
                this.showToast("Error sistem", 'error'); 
            }
        },

        // --- UTILS ---
        showToast(message, type = 'success') {
            if (this.toastTimeout) clearTimeout(this.toastTimeout);
            this.toast.show = false;
            setTimeout(() => {
                this.toast.message = message;
                this.toast.type = type;
                this.toast.title = type === 'success' ? 'Berhasil' : 'Gagal';
                this.toast.show = true;
                this.toastTimeout = setTimeout(() => { this.toast.show = false; }, 3000);
            }, 50);
        },
        
        nextPage() { if (this.currentPage < this.totalPages) this.currentPage++; },
        prevPage() { if (this.currentPage > 1) this.currentPage--; },
        changePage(page) { this.currentPage = page; }
    }));
});