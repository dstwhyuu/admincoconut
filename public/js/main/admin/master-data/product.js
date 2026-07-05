document.addEventListener('alpine:init', () => {
    Alpine.data('productManagement', () => ({
        // ==========================================================
        // 1. DATA
        // ==========================================================
        products: [],
        categories: [],
        clients: [],
        searchQuery: '',
        isSaving: false,

        // ==========================================================
        // 2. UI STATES
        // ==========================================================
        isLoadingProduct: false,
        isLoadingCategory: false,

        openProductModal: false,
        openAddCategoryModal: false,
        isEditMode: false,
        viewProduct: null,
        

        // STATE DETAIL PRODUK (YANG DULU HILANG/ERROR)
        openDetailModal: false,
        detailProduct: {}, 
        
        // TRASH STATES
        showProductTrash: false,
        showCategoryTrash: false,
        showCategoryManageModal: false,

        selectedProductIds: [],
        selectedCategoryIds: [],

        // BULK MODAL
        bulkModal: {
            show: false,
            type: 'product',
            action: 'restore',
            count: 0
        },

        // TOAST & DELETE MODAL
        toast: { show: false, type: 'success', title: '', message: '' },
        toastTimeout: null,
        showDeleteModal: false,
        deleteTarget: { id: null, type: 'product', action: 'delete', name: '' },
        
        // FORMS
        editingCategoryId: null,
        newCategoryName: '',
        formProduct: { 
            id: null, 
            nama_product: '', 
            harga_beli_supplier: '', 
            price_regular: '',       
            price_event: '',       
            category_id: '', 
            deskripsi: '', 
            photo: null, 
            client_prices: [] 
        },
        // FILTER
        openFilterModal: false,
        filter: { category: '', sortBy: 'newest' },
        tempFilter: { category: '', sortBy: 'newest' },

        // PAGINATION
        currentPage: 1,
        itemsPerPage: 5,

        // ==========================================================
        // 3. INIT & FETCH
        // ==========================================================
        async init() {
            await this.fetchData();
        },

        async fetchData() {
            await Promise.all([
                this.fetchProducts(),
                this.fetchCategories()
            ]);
        },

        async fetchProducts() {
            this.isLoadingProduct = true;
            try {
                await new Promise(r => setTimeout(r, 150));
                let url = this.showProductTrash ? '/admin/product/trashData' : '/admin/product/data';
                let res = await fetch(url);
                if(res.ok) {
                    let data = await res.json();
                    this.products = Array.isArray(data.products) ? data.products : [];
                    if(!this.showProductTrash && data.clients) {
                        this.clients = data.clients;
                    }
                }
            } catch(e) { console.error(e); }
            finally { this.isLoadingProduct = false; }
        },

        async fetchCategories() {
            this.isLoadingCategory = true;
            try {
                await new Promise(r => setTimeout(r, 150));
                let url = this.showCategoryTrash ? '/admin/product/trashCategoryData' : '/admin/product/data';
                let res = await fetch(url);
                if(res.ok) {
                    let data = await res.json();
                    this.categories = Array.isArray(data.categories) ? data.categories : [];
                }
            } catch(e) { console.error(e); }
            finally { this.isLoadingCategory = false; }
        },

        // ==========================================================
        // 4. FUNGSI UTAMA (ACTION)
        // ==========================================================

        // --- FILTER KATEGORI (PILL BUTTONS) ---
        setCategoryFilter(id) {
            this.filter.category = id;
            this.tempFilter.category = id; // Sinkronkan ke modal filter
            this.currentPage = 1;
        },
        
        // --- DETAIL PRODUK (WAJIB ADA UNTUK MENCEGAH ERROR) ---
        openDetailProduct(p) {
            this.detailProduct = p;      // Simpan data produk
            this.openDetailModal = true; // Buka modal
        },

        // --- FILTER ---
        openFilter() { this.tempFilter = { ...this.filter }; this.openFilterModal = true; },
        applyFilter() { this.filter = { ...this.tempFilter }; this.openFilterModal = false; },
        resetFilter() { 
            this.tempFilter = { category: '', sortBy: 'newest' }; 
            this.filter = { ...this.tempFilter }; // Terapkan reset ke tabel
            this.openFilterModal = false; // Tutup modal otomatis
        },

        // --- TOGGLE TRASH ---
        async toggleTrashProducts() {
            this.showProductTrash = !this.showProductTrash;
            this.selectedProductIds = [];
            this.searchQuery = '';
            this.currentPage = 1;
            await this.fetchProducts();
        },
        async toggleTrashCategories() {
            this.showCategoryTrash = !this.showCategoryTrash;
            this.selectedCategoryIds = [];
            await this.fetchCategories();
        },

        // --- SELECTION LOGIC ---
        toggleSelectProduct(id) {
            if (this.selectedProductIds.includes(id)) this.selectedProductIds = this.selectedProductIds.filter(i => i !== id);
            else this.selectedProductIds.push(id);
        },
        toggleAllProducts() {
            const pageIds = this.paginatedProducts.map(p => p.id_product);
            const allSelected = pageIds.every(id => this.selectedProductIds.includes(id));
            if (allSelected) this.selectedProductIds = this.selectedProductIds.filter(id => !pageIds.includes(id));
            else this.selectedProductIds = [...new Set([...this.selectedProductIds, ...pageIds])];
        },
        get isAllProductsSelected() {
            if (this.paginatedProducts.length === 0) return false;
            return this.paginatedProducts.every(p => this.selectedProductIds.includes(p.id_product));
        },

        toggleSelectCategory(id) {
            if (this.selectedCategoryIds.includes(id)) this.selectedCategoryIds = this.selectedCategoryIds.filter(i => i !== id);
            else this.selectedCategoryIds.push(id);
        },
        toggleAllCategories() {
            const allIds = this.categories.map(c => c.id);
            if (this.selectedCategoryIds.length === this.categories.length) this.selectedCategoryIds = [];
            else this.selectedCategoryIds = allIds;
        },

        // --- CRUD PRODUCT ---
        openAddProduct() {
            this.isEditMode = false;
            this.formProduct = { 
                id: null, 
                nama_product: '', 
                harga_beli_supplier: '', 
                price_regular: '', 
                price_event: '', 
                category_id: '', 
                deskripsi: '', 
                photo: null
            };
            this.openProductModal = true;
        },

        openEditProduct(p) {
            this.isEditMode = true;
            this.viewProduct = p;
            
            this.formProduct = {
                id: p.id_product,
                nama_product: p.nama_product,
                harga_beli_supplier: p.harga_beli_supplier,
                price_regular: p.price_regular,
                price_event: p.price_event,
                category_id: p.category_id,
                deskripsi: p.deskripsi,
                photo: null
            };
            this.openProductModal = true;
        },
        async saveProduct() {
            if (this.isSaving) return;
            if (!this.formProduct.category_id) {
                this.showToast('Kategori produk wajib dipilih!', 'error');
                return;
            }
            if (!this.formProduct.price_regular || this.formProduct.price_regular <= 0) {
                this.showToast('Harga Reguler wajib diisi!', 'error');
                return;
            }
            
            this.isSaving = true;

            // --- LOGIKA CERDAS AUTO-FILL ---
            let modalPrice = this.formProduct.harga_beli_supplier || 0;
            let eventPrice = this.formProduct.price_event || this.formProduct.price_regular;

            const fd = new FormData();
            fd.append('nama_product', this.formProduct.nama_product);
            fd.append('category_id', this.formProduct.category_id);
            fd.append('deskripsi', this.formProduct.deskripsi || '');
            
            // Masukkan harga yang sudah difilter
            fd.append('harga_beli_supplier', modalPrice);
            fd.append('price_regular', this.formProduct.price_regular);
            fd.append('price_event', eventPrice);
            
            if(this.formProduct.photo) fd.append('photo', this.formProduct.photo);

            let url = this.isEditMode ? `/admin/product/edit/${this.formProduct.id}` : '/admin/product/add';
            
            try {
                const res = await fetch(url, { method: 'POST', body: fd });
                const data = await res.json();
                if (res.ok) {
                    this.openProductModal = false;
                    this.showToast(data.message, 'success');
                    await this.fetchProducts();
                } else {
                    this.showToast(data.message || "Gagal", 'error');
                }
            } catch (e) { 
                console.error(e);
                this.showToast("Error sistem", 'error'); 
            } finally {
                this.isSaving = false;
            }
        },
        
        handleFileChange(e) { this.formProduct.photo = e.target.files[0]; },

        // --- CRUD CATEGORY ---
        openAddCategory() { this.editingCategoryId = null; this.newCategoryName = ''; this.openAddCategoryModal = true; },
        openEditCategory(c) { this.editingCategoryId = c.id; this.newCategoryName = c.category_name; this.openAddCategoryModal = true; },

        async saveCategory() {
            if (this.isSaving) return;
            this.isSaving = true;

            const fd = new FormData();
            fd.append('category_name', this.newCategoryName);
            let url = this.editingCategoryId ? `/admin/product/updateCategory/${this.editingCategoryId}` : '/admin/product/addCategory';
            
            try {
                const res = await fetch(url, { method: 'POST', body: fd });
                
                const data = await res.json(); 

                if (!res.ok) {
                    throw new Error(data.message || 'Gagal menyimpan kategori');
                }

                this.openAddCategoryModal = false;
                this.showToast(data.message || 'Kategori berhasil disimpan', 'success');
                await this.fetchCategories();
                if(!this.editingCategoryId) await this.fetchProducts();

            } catch (e) { 
                this.showToast(e.message || "Terjadi kesalahan sistem", 'error');
            } finally {
                this.isSaving = false;
            }
        },

        // --- BULK ACTIONS & DELETE ---
        bulkAction(type, action) { 
            const ids = (type === 'product') ? this.selectedProductIds : this.selectedCategoryIds;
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
            const isProduct = type === 'product';
            const ids = isProduct ? this.selectedProductIds : this.selectedCategoryIds;

            let url = '';
            let method = action === 'delete' ? 'DELETE' : 'POST';

            if (isProduct) url = action === 'delete' ? '/admin/product/forceDeleteMultiple' : '/admin/product/restoreMultiple';
            else url = action === 'delete' ? '/admin/product/forceDeleteMultipleCategory' : '/admin/product/restoreMultipleCategory';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ ids: ids })
                });

                if (res.ok) {
                    const data = await res.json();
                    this.showToast(data.message, 'success');
                    if (isProduct) { this.selectedProductIds = []; await this.fetchProducts(); }
                    else { this.selectedCategoryIds = []; await this.fetchCategories(); }
                } else {
                    const errData = await res.json();
                    this.showToast(errData.message || "Gagal", 'error');
                }
            } catch (e) { this.showToast("Terjadi kesalahan koneksi", 'error'); }
        },

        // Modal Triggers
        askDeleteProduct(p) { this.deleteTarget = { id: p.id_product, type: 'product', action: 'delete', name: p.nama_product }; this.showDeleteModal = true; },
        askRestoreProduct(p) { this.deleteTarget = { id: p.id_product, type: 'product', action: 'restore', name: p.nama_product }; this.showDeleteModal = true; },
        askForceDeleteProduct(p) { this.deleteTarget = { id: p.id_product, type: 'product', action: 'force_delete', name: p.nama_product }; this.showDeleteModal = true; },
        
        askDeleteCategory(c) { this.deleteTarget = { id: c.id, type: 'category', action: 'delete', name: c.category_name }; this.showDeleteModal = true; },
        askRestoreCategory(c) { this.deleteTarget = { id: c.id, type: 'category', action: 'restore', name: c.category_name }; this.showDeleteModal = true; },
        askForceDeleteCategory(c) { this.deleteTarget = { id: c.id, type: 'category', action: 'force_delete', name: c.category_name }; this.showDeleteModal = true; },

        async confirmDelete() {
            const t = this.deleteTarget;
            let url = '', method = 'DELETE';

            if (t.type === 'product') {
                if (t.action === 'restore') { url = `/admin/product/restore/${t.id}`; method = 'POST'; }
                else if (t.action === 'force_delete') { url = `/admin/product/forceDelete/${t.id}`; }
                else { url = `/admin/product/delete/${t.id}`; }
            } else { 
                if (t.action === 'restore') { url = `/admin/product/restoreCategory/${t.id}`; method = 'POST'; }
                else if (t.action === 'force_delete') { url = `/admin/product/forceDeleteCategory/${t.id}`; }
                else { url = `/admin/product/deleteCategory/${t.id}`; }
            }

            try {
                const res = await fetch(url, { method: method });
                const data = await res.json(); 

                if (res.ok) {
                    if (data.status === 'error' || data.success === false) {
                        this.showDeleteModal = false;
                        this.showToast(data.message, 'error'); 
                    } else {
                        this.showDeleteModal = false;
                        let msg = data.message || (t.action === 'restore' ? 'Data berhasil dipulihkan!' : 'Data berhasil dihapus.');
                        this.showToast(msg, 'success'); 
                        
                        if(t.type === 'product') await this.fetchProducts();
                        else await this.fetchCategories();
                    }
                } else { 
                    this.showToast(data.message || "Gagal memproses tindakan.", 'error'); 
                }
            } catch (e) { 
                this.showToast("Terjadi kesalahan sistem.", 'error'); 
            }
        },

        // ==========================================================
        // 5. HELPER & UTILS
        // ==========================================================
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
        formatRupiah(val) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val); },

        // Pagination & Filter Getters
        get filteredProducts() {
            let result = this.products;
            if (this.searchQuery) {
                const lower = this.searchQuery.toLowerCase();
                result = result.filter(p => p.nama_product.toLowerCase().includes(lower));
            }
            if (this.filter.category) {
                result = result.filter(p => p.category_id == this.filter.category);
            }
            result = [...result].sort((a, b) => {
                switch (this.filter.sortBy) {
                    case 'name_asc': return a.nama_product.localeCompare(b.nama_product);
                    case 'price_high': return parseFloat(b.price_regular) - parseFloat(a.price_regular);
                    case 'price_low': return parseFloat(a.price_regular) - parseFloat(b.price_regular);
                    case 'newest': default: return b.id_product - a.id_product;
                }
            });
            const totalPage = Math.ceil(result.length / this.itemsPerPage) || 1;
            if (this.currentPage > totalPage) this.currentPage = 1;
            return result;
        },
        get paginatedProducts() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            return this.filteredProducts.slice(start, start + this.itemsPerPage);
        },
        get totalPages() { return Math.ceil(this.filteredProducts.length / this.itemsPerPage); },
        get showingText() {
            if (this.filteredProducts.length === 0) return '0 - 0 dari 0';
            const start = (this.currentPage - 1) * this.itemsPerPage + 1;
            const end = Math.min(start + this.itemsPerPage - 1, this.filteredProducts.length);
            return `${start} - ${end} dari ${this.filteredProducts.length}`;
        },
        nextPage() { if (this.currentPage < this.totalPages) this.currentPage++; },
        prevPage() { if (this.currentPage > 1) this.currentPage--; },
        changePage(page) { this.currentPage = page; }
    }));
});