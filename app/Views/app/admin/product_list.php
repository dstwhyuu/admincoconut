<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Manajemen Produk
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main>
    <div class="fixed top-0 w-full z-40">
        <?= $this->include('components/header'); ?>
    </div>

    <div class="flex">
        <?= $this->include('components/sidebar'); ?>

        <div class="flex flex-col flex-1 font-secondary overflow-y-auto overflow-x-hidden min-h-screen" 
             x-data="productManagement()"
             x-init="init()">
             
            <div class="flex justify-between items-center pt-22 px-4 pb-4 md:pt-24 md:px-6 md:pb-6 lg:p-8">
                <div>
                    <h1 class="text-xl text-primary font-primary font-bold">Manajemen Produk</h1>
                    <p class="text-gray-600">Kelola katalog dan harga produk.</p>
                </div>
                <div class="hidden md:block border border-gray-200 rounded-md px-3 py-2 bg-white text-sm shadow-sm">
                    <?= date('l, d M Y'); ?>
                </div>
            </div>

            <hr class="border-gray-200 mx-4 md:mx-6 lg:mx-8">

            <div class="mt-4 md:mt-6 lg:mt-8 px-4 md:px-6 lg:px-8 pb-20 flex flex-col lg:flex-row gap-5">
                
            <div class="flex flex-col space-y-2 w-full lg:flex-1 min-w-0">
    
    <div class="flex justify-between items-center">
        <h1 class="font-bold text-lg text-gray-700 flex items-center">
            <i class="fas fa-box text-lg text-primary mr-2"></i> 
            <span x-text="showProductTrash ? 'Sampah Produk' : 'Daftar Produk'"></span>
        </h1>
        
        <div class="flex items-center gap-2">
            <button @click="toggleTrashProducts()" 
                :class="showProductTrash ? 'bg-red-50 text-red-600' : 'text-primary hover:bg-gray-100'"
                class="w-9 h-9 flex items-center justify-center rounded-md transition-colors" 
                title="Sampah Produk">
                <i class="fas fa-trash-alt"></i>
            </button>

            <button @click="openAddProduct()" class="w-9 h-9 flex items-center justify-center text-primary hover:bg-gray-100 rounded-md transition-colors" title="Tambah Produk">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <div class="mt-4 mb-2 flex gap-3">
            <div class="relative flex-1 group">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                <input type="text" x-model="searchQuery" placeholder="Cari nama produk..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 text-sm outline-none transition-all">
            </div>
            <button @click="openFilter()" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 text-sm font-medium transition-colors shadow-sm whitespace-nowrap">
                <i class="fas fa-sliders-h text-primary"></i>
                <span>Filter & Urutkan</span>
                <div x-show="filter.category !== '' || filter.sortBy !== 'newest'" class="w-2 h-2 bg-red-500 rounded-full ml-1"></div>
            </button>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden mt-4 border border-gray-100 relative">
            
            <div x-show="!showProductTrash">
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-max text-sm font-sans">
                        <thead class="bg-primary text-white sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-3 text-center w-16 font-bold tracking-wide">No</th>
                                <th class="px-4 py-3 text-center w-20 font-bold tracking-wide">Foto</th>
                                <th class="px-4 py-3 text-center font-bold tracking-wide">Nama Produk</th>
                                <th class="px-4 py-3 text-center font-bold tracking-wide">Harga Jual</th>
                                <th class="px-4 py-3 text-center font-bold tracking-wide">Kategori</th>
                                <th class="px-4 py-3 text-center font-bold tracking-wide">Aksi</th>
                            </tr>
                        </thead>

                        <tbody x-show="isLoadingProduct" class="divide-y divide-gray-100 bg-white">
                            <template x-for="i in 3">
                                <tr class="animate-pulse">
                                    <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-8 mx-auto"></div></td>
                                    <td class="px-4 py-4"><div class="h-10 w-10 bg-gray-200 rounded mx-auto"></div></td>
                                    <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-32 mx-auto"></div></td>
                                    <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-20 mx-auto"></div></td>
                                    <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-16 mx-auto"></div></td>
                                    <td class="px-4 py-4"><div class="h-8 bg-gray-200 rounded w-24 mx-auto"></div></td>
                                </tr>
                            </template>
                        </tbody>

                        <tbody x-show="!isLoadingProduct" class="divide-y divide-gray-100 bg-white">
                            <template x-if="filteredProducts.length === 0">
                                <tr>
                                    <td colspan="6" class="text-center py-16">
                                        <div class="flex flex-col items-center justify-center">
                                            <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-40 md:w-48 h-auto mb-4 opacity-90 hover:scale-105 transition-transform duration-300">
                                            <h4 class="text-gray-700 font-bold text-lg mb-1">Data Produk Kosong!</h4>
                                            <p class="text-gray-500 font-medium text-sm text-center">Belum ada produk yang ditambahkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            </template>

                            <template x-for="(p, index) in paginatedProducts" :key="p.id_product">
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-3 text-center text-gray-600 font-semibold" x-text="index + 1 + (currentPage - 1) * itemsPerPage"></td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="w-10 h-10 bg-gray-100 rounded border border-gray-200 flex items-center justify-center mx-auto overflow-hidden">
                                            <template x-if="p.image_url"><img :src="p.image_url" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110"></template>
                                            <template x-if="!p.image_url"><i class="fas fa-image text-gray-400"></i></template>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-gray-800 text-[15px]" x-text="p.nama_product"></td>
                                    <td class="px-4 py-3 text-center text-gray-600 font-semibold text-[14px]" x-text="formatRupiah(p.price_regular)"></td>
                                    <td class="px-4 py-3 text-center text-gray-600 font-semibold text-sm" x-text="p.category_name || '-'"></td>
                                    
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex justify-center gap-2">
                                            <button @click="openDetailProduct(p)" class="w-9 h-9 flex items-center justify-center bg-primary hover:brightness-75 text-white rounded-md shadow-sm transition-all"><i class="fas fa-eye"></i></button>
                                            <button @click="openEditProduct(p)" class="w-9 h-9 flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white rounded-md shadow-sm transition-colors"><i class="fas fa-pen"></i></button>
                                            <button @click="askDeleteProduct(p)" class="w-9 h-9 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-md shadow-sm transition-colors"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="showProductTrash" style="display: none;" class="w-full">
                
                <div class="px-4 py-3 flex items-center justify-between border-b"
                     :class="selectedProductIds.length > 0 ? 'bg-red-50/70 border-red-100' : 'bg-rose-50/30 border-rose-50'">
                    
                    <div class="flex items-center gap-3">
                        <input type="checkbox" @click="toggleAllProducts()" :checked="isAllProductsSelected" 
                               class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer accent-white bg-white">
                        <span class="text-sm font-medium text-gray-700">
                            <span x-text="selectedProductIds.length"></span> dipilih
                        </span>
                    </div>

                    <div x-show="selectedProductIds.length > 0" class="flex items-center gap-3" x-transition>
                        <button @click="bulkAction('product', 'restore')" class="text-green-600 hover:text-green-800 text-sm font-bold flex items-center gap-1 transition-colors">
                            <i class="fas fa-undo"></i> <span class="hidden sm:inline">Pulihkan</span>
                        </button>
                        <button @click="bulkAction('product', 'delete')" class="text-red-600 hover:text-red-800 text-sm font-bold flex items-center gap-1 transition-colors">
                            <i class="fas fa-trash-alt"></i> <span class="hidden sm:inline">Hapus Permanen</span>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-max text-sm font-sans">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 w-12 border-b border-gray-200"></th> <th class="px-4 py-3 text-center font-bold border-b border-gray-200">Foto</th>
                                <th class="px-4 py-3 text-center font-bold border-b border-gray-200">Nama Produk</th>
                                <th class="px-4 py-3 text-center font-bold border-b border-gray-200">Kategori</th>
                                <th class="px-4 py-3 text-center font-bold border-b border-gray-200">Dihapus Pada</th>
                                <th class="px-4 py-3 text-center font-bold border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>

                        <tbody x-show="isLoadingProduct" class="divide-y divide-gray-100 bg-white">
                            <tr><td colspan="6" class="text-center py-6 text-gray-400">Memuat data sampah...</td></tr>
                        </tbody>

                        <tbody x-show="!isLoadingProduct" class="divide-y divide-gray-100 bg-white">
                            <template x-if="filteredProducts.length === 0">
                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-trash-restore text-4xl text-gray-300 mb-3"></i>
                                            <p class="text-gray-500 font-medium text-sm">Tempat sampah kosong.</p>
                                        </div>
                                    </td>
                                </tr>
                            </template>

                            <template x-for="(p, index) in paginatedProducts" :key="p.id_product">
                                <tr class="hover:bg-gray-50 transition duration-150 group">
                                    
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" :value="p.id_product" x-model="selectedProductIds" 
                                               class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer">
                                    </td>
                                    
                                    <td class="px-4 py-3 text-center">
                                        <div class="w-10 h-10 bg-gray-100 rounded border border-gray-200 flex items-center justify-center mx-auto overflow-hidden opacity-70 grayscale">
                                            <template x-if="p.image_url"><img :src="p.image_url" class="w-full h-full object-cover"></template>
                                            <template x-if="!p.image_url"><i class="fas fa-image text-gray-400"></i></template>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-center font-bold text-gray-800" x-text="p.nama_product"></td>
                                    
                                    <td class="px-4 py-3 text-center text-gray-600 font-medium text-sm" x-text="p.category_name || '-'"></td>
                                    
                                    <td class="px-4 py-3 text-center text-gray-500 text-sm">
                                        <span x-text="p.deleted_at ? new Date(p.deleted_at).toLocaleString('id-ID', {day:'numeric', month:'numeric', year:'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit'}).replace(/\./g, ':') : 'Tanpa Tanggal'"></span>
                                    </td>
                                    
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex justify-center gap-3">
                                            <button @click="askRestoreProduct(p)" class="text-green-600 hover:text-green-800 transition-colors text-lg" title="Pulihkan">
                                                <i class="fas fa-undo"></i> 
                                            </button>
                                            <button @click="askForceDeleteProduct(p)" class="text-red-500 hover:text-red-700 transition-colors text-lg" title="Hapus Permanen">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>

                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-between sticky bottom-0 z-20">
                <span class="text-xs text-gray-500 font-medium">Menampilkan <span class="font-bold text-gray-700" x-text="showingText"></span> data</span>
                <div class="flex items-center gap-1" x-show="totalPages > 1">
                    <button @click="prevPage()" :disabled="currentPage === 1" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-primary transition-colors disabled:opacity-50 disabled:cursor-not-allowed"><i class="fas fa-chevron-left text-xs"></i></button>
                    <template x-for="page in totalPages">
                        <button x-show="page === 1 || page === totalPages || (page >= currentPage - 1 && page <= currentPage + 1)" @click="changePage(page)" class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold transition-all border" :class="currentPage === page ? 'bg-primary border-primary text-white shadow-sm' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50'"><span x-text="page"></span></button>
                    </template>
                    <span x-show="totalPages > 4 && currentPage < totalPages - 2" class="text-gray-400 text-xs px-1">...</span>
                    <button @click="nextPage()" :disabled="currentPage === totalPages" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-primary transition-colors disabled:opacity-50 disabled:cursor-not-allowed"><i class="fas fa-chevron-right text-xs"></i></button>
                </div>
            </div>

        </div>
    </div> 

    <div class="w-full lg:w-1/3 flex flex-col space-y-2 min-w-0">
        <div class="flex justify-between items-center h-[36px]">
            <h1 class="font-bold text-lg text-gray-700 flex items-center">
                <i class="fas fa-tags text-lg text-primary mr-2"></i> 
                <span x-text="showCategoryTrash ? 'Sampah Kategori' : 'Daftar Kategori'"></span>
            </h1>
            <div class="flex items-center gap-2">
                <button @click="toggleTrashCategories()" :class="showCategoryTrash ? 'bg-red-50 text-red-600' : 'text-primary hover:bg-gray-100'" class="w-9 h-9 flex items-center justify-center rounded-md transition-colors" title="Sampah Kategori">
                    <i class="fas fa-trash-alt"></i>
                </button>
                <button @click="openAddCategory()" class="w-9 h-9 flex items-center justify-center text-primary hover:bg-gray-100 rounded-md transition-colors" title="Tambah Kategori">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden mt-4 border border-gray-100 relative">
            
            <div x-show="!showCategoryTrash">
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-max text-sm font-sans">
                        <thead class="bg-primary text-white sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold tracking-wide">Nama Kategori</th>
                                <th class="px-4 py-3 text-center w-20 font-bold tracking-wide">Aksi</th>
                            </tr>
                        </thead>
                        <tbody x-show="isLoadingCategory" class="bg-white divide-y divide-gray-100">
                            <template x-for="i in 3">
                                <tr class="animate-pulse">
                                    <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-3/4"></div></td>
                                    <td class="px-4 py-4"><div class="h-8 bg-gray-200 rounded w-16 mx-auto"></div></td>
                                </tr>
                            </template>
                        </tbody>
                        <tbody x-show="!isLoadingCategory" class="divide-y divide-gray-100 bg-white">
                            <template x-if="categories.length === 0">
                                <tr>
                                    <td colspan="2" class="text-center py-10">
                                        <div class="flex flex-col items-center justify-center">
                                            <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-28 md:w-32 h-auto mb-3 opacity-90 hover:scale-105 transition-transform duration-300">
                                            <h4 class="text-gray-700 font-bold text-base mb-1">Kategori Kosong!</h4>
                                            <p class="text-gray-500 font-medium text-xs text-center">Belum ada kategori yang ditambahkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template x-for="c in categories" :key="c.id">
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-3 font-semibold text-gray-700" x-text="c.category_name"></td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex justify-center gap-2">
                                            <button @click="openEditCategory(c)" class="w-9 h-9 flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white rounded-md shadow-sm transition-colors"><i class="fas fa-pen"></i></button>
                                            <button @click="askDeleteCategory(c)" class="w-9 h-9 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-md shadow-sm transition-colors"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="showCategoryTrash" style="display: none;" class="w-full">
                
                <div class="px-4 py-3 flex items-center justify-between border-b"
                     :class="selectedCategoryIds.length > 0 ? 'bg-red-50/70 border-red-100' : 'bg-rose-50/30 border-rose-50'">
                    
                    <div class="flex items-center gap-2">
                        <input type="checkbox" @click="toggleAllCategories()" :checked="categories.length > 0 && selectedCategoryIds.length === categories.length" 
                               class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer accent-white bg-white">
                        <span class="text-xs font-bold text-gray-700">
                            <span x-text="selectedCategoryIds.length"></span> dipilih
                        </span>
                    </div>
                    
                    <div x-show="selectedCategoryIds.length > 0" class="flex items-center gap-3" x-transition>
                        <button @click="bulkAction('category', 'restore')" class="text-green-600 hover:text-green-800 text-xs font-bold flex items-center gap-1 transition-colors" title="Pulihkan">
                            <i class="fas fa-undo"></i>
                        </button>
                        <button @click="bulkAction('category', 'delete')" class="text-red-600 hover:text-red-800 text-xs font-bold flex items-center gap-1 transition-colors" title="Hapus Permanen">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-max text-sm font-sans">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="px-3 py-3 w-10 border-b border-gray-200"></th>
                                <th class="px-3 py-3 text-left font-bold border-b border-gray-200">Kategori</th>
                                <th class="px-3 py-3 text-center font-bold border-b border-gray-200">Dihapus</th>
                                <th class="px-3 py-3 text-center font-bold border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody x-show="isLoadingCategory" class="bg-white divide-y divide-gray-100">
                            <tr><td colspan="4" class="text-center py-6 text-gray-400 text-xs">Memuat data sampah...</td></tr>
                        </tbody>
                        <tbody x-show="!isLoadingCategory" class="divide-y divide-gray-100 bg-white">
                            <template x-if="categories.length === 0">
                                <tr>
                                    <td colspan="4" class="text-center py-10">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-trash-restore text-3xl text-gray-300 mb-2"></i>
                                            <p class="text-gray-500 font-medium text-xs">Sampah kategori kosong.</p>
                                        </div>
                                    </td>
                                </tr>
                            </template>

                            <template x-for="c in categories" :key="c.id">
                                <tr class="hover:bg-gray-50 transition duration-150 group">
                                    <td class="px-3 py-3 text-center">
                                        <input type="checkbox" :value="c.id" x-model="selectedCategoryIds" class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer">
                                    </td>
                                    <td class="px-3 py-3 font-semibold text-gray-800" x-text="c.category_name"></td>
                                    
                                    <td class="px-3 py-3 text-center text-gray-500 text-[11px]">
                                        <span x-text="c.deleted_at ? new Date(c.deleted_at).toLocaleString('id-ID', {day:'numeric', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit'}).replace(/\./g, ':') : '-'"></span>
                                    </td>
                                    
                                    <td class="px-3 py-3 text-center">
                                        <div class="flex justify-center gap-2">
                                            <button @click="askRestoreCategory(c)" class="text-green-600 hover:text-green-800 transition-colors text-base" title="Pulihkan"><i class="fas fa-undo"></i></button>
                                            <button @click="askForceDeleteCategory(c)" class="text-red-500 hover:text-red-700 transition-colors text-base" title="Hapus Permanen"><i class="fas fa-trash-alt"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="px-4 py-3 border-t border-gray-100 text-xs text-gray-500 bg-gray-50">
                <span x-text="categories.length > 0 ? '1 - ' + categories.length + ' dari ' + categories.length : '0 data'"></span>
            </div>
        </div>

</div>
<div x-show="openProductModal" 
                style="display: none;" 
                class="fixed inset-0 z-[99999] overflow-y-auto"
                aria-labelledby="modal-title" role="dialog" aria-modal="true">

                <div x-show="openProductModal"
                    class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
                    @click="openProductModal = false"></div>

                <div class="fixed inset-0 z-[99999] w-screen overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        
                        <div x-show="openProductModal"
                            x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                            class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all">

                            <div class="flex items-center justify-between bg-primary px-5 py-3 text-white">
                                <h3 class="text-sm font-bold tracking-wide" x-text="isEditMode ? 'Edit Produk' : 'Tambah Produk'"></h3>
                                <button @click="openProductModal = false" class="text-white/70 hover:text-white transition-colors w-6 h-6 flex items-center justify-center rounded-full hover:bg-white/10">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <form @submit.prevent="saveProduct" class="px-6 py-5 space-y-5">
                                
                                <div class="flex gap-4">
                                    <div class="w-24 flex-shrink-0">
                                        <div class="relative w-full aspect-square border-2 border-dashed border-gray-300 rounded-lg hover:bg-gray-50 transition-colors group cursor-pointer overflow-hidden bg-gray-50">
                                            <input type="file" @change="handleFileChange" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                            
                                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-1 pointer-events-none">
                                                <template x-if="formProduct.photo">
                                                    <div class="flex flex-col items-center justify-center w-full h-full bg-green-50/50">
                                                        <i class="fas fa-check-circle text-green-500 text-xl mb-1"></i>
                                                        <p class="text-[9px] text-green-700 font-bold w-full truncate px-1" x-text="formProduct.photo.name"></p>
                                                    </div>
                                                </template>
                                                <template x-if="!formProduct.photo && isEditMode && viewProduct?.image_url">
                                                    <img :src="viewProduct.image_url" class="w-full h-full object-cover">
                                                </template>
                                                <template x-if="!formProduct.photo && (!isEditMode || !viewProduct?.image_url)">
                                                    <div class="text-gray-400 group-hover:text-primary transition-colors">
                                                        <i class="fas fa-camera text-2xl mb-1"></i>
                                                        <p class="text-[9px] font-bold uppercase">Upload</p>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex-1 space-y-3">
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Nama Produk <span class="text-red-500">*</span></label>
                                            <input type="text" x-model="formProduct.nama_product" required
                                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary text-xs font-semibold placeholder-gray-400 transition-all" 
                                                placeholder="Contoh: Kelapa Muda">
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Kategori <span class="text-red-500">*</span></label>
                                            <div class="relative">
                                                <select x-model="formProduct.category_id" required
                                                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary text-xs font-semibold text-gray-700 bg-white appearance-none cursor-pointer">
                                                    <option value="" disabled selected>Pilih Kategori</option>
                                                    <template x-for="c in categories" :key="c.id"><option :value="c.id" x-text="c.category_name"></option></template>
                                                </select>
                                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"><i class="fas fa-chevron-down text-gray-400 text-[10px]"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Deskripsi</label>
                                    <textarea x-model="formProduct.deskripsi" rows="2"
                                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary text-xs resize-none placeholder-gray-400 transition-all"
                                            placeholder="Info singkat produk..."></textarea>
                                </div>

                                <div class="border-t border-gray-100"></div>

                                <div>
                                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-3 flex items-center gap-1">
                                        <i class="fas fa-tag"></i> Harga
                                    </h4>

                                    <div class="space-y-3">
                                        <div>
                                            <div class="flex justify-between mb-1">
                                                <label class="text-[10px] font-bold text-gray-600 uppercase">Modal (Supplier)</label>
                                                <span class="text-[9px] text-gray-400 italic">Internal</span>
                                            </div>
                                            <div class="relative">
                                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 text-[10px] font-bold">Rp</span>
                                                <input type="number" x-model="formProduct.harga_beli_supplier" required
                                                    class="block w-full pl-8 pr-3 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-200 focus:border-gray-400 text-sm font-semibold text-gray-600 transition-all placeholder-gray-300" 
                                                    placeholder="0">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <div class="flex justify-between mb-1">
                                                    <label class="text-[10px] font-bold text-blue-600 uppercase">Reguler</label>
                                                </div>
                                                <div class="relative">
                                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-blue-300 text-[10px] font-bold">Rp</span>
                                                    <input type="number" x-model="formProduct.price_regular" required
                                                        class="block w-full pl-8 pr-3 py-2 bg-blue-50/20 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-blue-400 text-sm font-bold text-gray-700 transition-all placeholder-gray-300" 
                                                        placeholder="0">
                                                </div>
                                            </div>

                                            <div>
                                                <div class="flex justify-between mb-1">
                                                    <label class="text-[10px] font-bold text-purple-600 uppercase">Event</label>
                                                </div>
                                                <div class="relative">
                                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-purple-300 text-[10px] font-bold">Rp</span>
                                                    <input type="number" x-model="formProduct.price_event" required
                                                        class="block w-full pl-8 pr-3 py-2 bg-purple-50/20 border border-purple-200 rounded-lg focus:ring-2 focus:ring-purple-100 focus:border-purple-400 text-sm font-bold text-gray-700 transition-all placeholder-gray-300" 
                                                        placeholder="0">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-2">
                                    <button type="button" @click="openProductModal = false"
                                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-colors">
                                        Batal
                                    </button>
                                    <button type="submit" :disabled="isSaving"
                                            class="rounded-lg bg-primary px-5 py-2 text-xs font-bold text-white shadow-md hover:bg-primary/90 hover:shadow-lg transition-all transform active:scale-95 disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none">
                                        <span x-show="!isSaving">Simpan</span>
                                        <span x-show="isSaving"><i class="fas fa-circle-notch fa-spin mr-1"></i> Proses...</span>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div x-show="bulkModal.show" 
                style="display: none;" 
                class="fixed inset-0 z-[100000] overflow-y-auto"
                aria-labelledby="modal-bulk-title" role="dialog" aria-modal="true">

                <div x-show="bulkModal.show"
                    x-transition:enter="ease-out duration-300" 
                    x-transition:enter-start="opacity-0" 
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200" 
                    x-transition:leave-start="opacity-100" 
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
                    @click="bulkModal.show = false"></div>

                <div class="fixed inset-0 z-[100000] w-screen overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        
                        <div x-show="bulkModal.show"
                            x-transition:enter="ease-out duration-300" 
                            x-transition:enter-start="opacity-0 scale-95 translate-y-4" 
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                            x-transition:leave="ease-in duration-200" 
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                            class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all">

                            <div class="flex items-center justify-between bg-primary px-6 py-4 text-white">
                                <h3 class="text-lg font-bold tracking-wide" 
                                    x-text="bulkModal.action === 'delete' ? 'Hapus Permanen' : 'Pulihkan Data'">
                                </h3>
                                <button @click="bulkModal.show = false" class="text-white/70 hover:text-white transition-colors">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>

                            <div class="px-6 py-8 flex flex-col items-center text-center">
                                
                                <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-full"
                                    :class="bulkModal.action === 'delete' ? 'bg-red-50' : 'bg-green-50'">
                                    
                                    <i x-show="bulkModal.action === 'delete'" class="fas fa-trash-alt text-3xl text-red-500"></i>
                                    <i x-show="bulkModal.action === 'restore'" class="fas fa-undo text-3xl text-green-500"></i>
                                </div>

                                <p class="text-gray-600 text-lg mb-1">
                                    Apakah Anda yakin ingin <span x-text="bulkModal.action === 'delete' ? 'menghapus' : 'memulihkan'"></span>
                                </p>
                                <p class="text-xl font-bold text-gray-800 mb-4">
                                    <span x-text="bulkModal.count"></span> data terpilih?
                                </p>

                                <div x-show="bulkModal.action === 'delete'" 
                                    class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-1.5 text-xs font-bold text-red-600 border border-red-100">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Permanen (Tidak bisa dibatalkan)
                                </div>

                                <p x-show="bulkModal.action === 'restore'" class="text-sm text-gray-400">
                                    Anda dapat membatalkan tindakan ini nanti.
                                </p>

                            </div>

                            <div class="flex items-center justify-center gap-3 pb-8 px-6">
                                <button type="button" @click="bulkModal.show = false"
                                        class="min-w-[100px] rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                                    Batal
                                </button>

                                <button type="button" @click="executeBulkAction()"
                                        class="min-w-[100px] rounded-lg px-5 py-2.5 text-sm font-semibold text-white shadow-md transition-all hover:brightness-90 focus:ring-2 focus:ring-offset-1"
                                        :class="bulkModal.action === 'delete' 
                                            ? 'bg-red-600 focus:ring-red-600' 
                                            : 'bg-green-600 focus:ring-green-600'">
                                    <span x-text="bulkModal.action === 'delete' ? 'Hapus Permanen' : 'Pulihkan'"></span>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div x-show="openAddCategoryModal" style="display: none;" class="fixed inset-0 z-[9999] overflow-y-auto">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="openAddCategoryModal = false"></div>
                
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative bg-white rounded-lg shadow-xl w-full max-w-md overflow-hidden transform transition-all z-10">
                        
                        <div class="bg-primary px-6 py-4 flex justify-between items-center text-white">
                            <h3 class="text-lg font-bold" x-text="editingCategoryId ? 'Edit Kategori' : 'Tambah Kategori'"></h3>                            
                            <button @click="openAddCategoryModal = false" class="text-white hover:text-gray-200 transition-colors">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        
                        <div class="p-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tags text-gray-400"></i>
                                </div>
                                <input type="text" x-model="newCategoryName" 
                                    class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary sm:text-sm transition-colors" 
                                    placeholder="snack">
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 border-t border-gray-100">
                            <button @click="openAddCategoryModal = false" 
                                class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm transition-colors">
                                Batal
                            </button>
                            <button @click="saveCategory()" :disabled="isSaving"
                                    class="px-4 py-2 bg-primary text-white rounded-md text-sm font-bold shadow hover:bg-primary/90 transition-colors disabled:opacity-70 disabled:cursor-not-allowed">
                                <span x-show="!isSaving">Simpan</span>
                                <span x-show="isSaving"><i class="fas fa-circle-notch fa-spin mr-1"></i> Menyimpan...</span>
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
            <div x-show="openDetailModal" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                    
                    <div x-show="openDetailModal" 
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                         class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" 
                         @click="openDetailModal = false"></div>

                    <div x-show="openDetailModal"
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                        
                        <div class="flex items-center justify-between bg-primary px-5 py-4">
                            <h3 class="text-base font-bold text-white flex items-center gap-2 tracking-wide">
                                <i class="fas fa-box-open text-white/80"></i> Detail Produk
                            </h3>
                            <button @click="openDetailModal = false" class="text-white/70 hover:text-white transition-colors w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/10">
                                <i class="fas fa-times text-lg"></i>
                            </button>
                        </div>

                        <div class="p-6">
                            
                            <div class="flex flex-col sm:flex-row gap-5 mb-6">
                                <div class="w-full sm:w-1/3 flex-shrink-0">
                                    <div class="aspect-square rounded-xl bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center relative shadow-sm">
                                        <template x-if="detailProduct.image_url">
                                            <img :src="detailProduct.image_url" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!detailProduct.image_url">
                                            <div class="text-gray-300 flex flex-col items-center">
                                                <i class="fas fa-image text-4xl mb-2 opacity-50"></i>
                                                <span class="text-[10px] font-medium uppercase tracking-wide">No Image</span>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="flex-1 flex flex-col justify-center">
                                    <div class="mb-5">
                                        <h2 class="text-xl font-bold text-gray-800 leading-tight mb-1.5" x-text="detailProduct.nama_product"></h2>
                                        
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-500 border border-gray-200">
                                                <i class="fas fa-tag mr-1.5 text-gray-400"></i>
                                                <span x-text="detailProduct.category_name || 'Uncategorized'"></span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="space-y-3">
                                        
                                        <div class="flex justify-between items-center text-xs border-b border-dashed border-gray-200 pb-2">
                                            <span class="text-gray-400">Harga Modal</span>
                                            <span class="font-medium text-gray-500" x-text="formatRupiah(detailProduct.harga_beli_supplier)"></span>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">
                                            <div class="bg-blue-50/50 rounded-lg p-2.5 border border-blue-100/50">
                                                <div class="text-[10px] font-bold text-blue-800/60 uppercase tracking-wide mb-1">Reguler</div>
                                                <div class="text-sm font-bold text-gray-700" x-text="formatRupiah(detailProduct.price_regular)"></div>
                                            </div>

                                            <div class="bg-purple-50/50 rounded-lg p-2.5 border border-purple-100/50">
                                                <div class="text-[10px] font-bold text-purple-800/60 uppercase tracking-wide mb-1">Event</div>
                                                <div class="text-sm font-bold text-gray-700" x-text="formatRupiah(detailProduct.price_event)"></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2 flex items-center gap-1">
                                    <i class="fas fa-align-left"></i> Deskripsi
                                </h4>
                                <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-600 border border-gray-100 leading-relaxed">
                                    <p x-text="detailProduct.deskripsi || 'Tidak ada deskripsi tambahan.'"></p>
                                </div>
                            </div>

                        </div>
                        
                        <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                             <button @click="openDetailModal = false" class="px-6 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-xs font-bold shadow-sm hover:bg-gray-50 transition-colors">
                                Tutup
                            </button>
                        </div>

                    </div>
                </div>
            </div>
            <div x-show="openFilterModal" 
                style="display: none;" 
                class="fixed inset-0 z-[99999] overflow-y-auto"
                aria-labelledby="modal-filter-title" role="dialog" aria-modal="true">

                <div x-show="openFilterModal"
                    x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
                    @click="openFilterModal = false"></div>

                <div class="fixed inset-0 z-[99999] w-screen overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        
                        <div x-show="openFilterModal"
                            x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                            class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all">

                            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                                <h3 class="text-base font-bold text-gray-800">Filter Produk</h3>
                                <button @click="openFilterModal = false" class="text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-times text-lg"></i>
                                </button>
                            </div>

                            <div class="px-5 py-5 space-y-6">
                                
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-3">Kategori</label>
                                    <div class="flex flex-wrap gap-2">
                                        
                                        <button @click="tempFilter.category = ''" type="button"
                                                class="px-4 py-1.5 rounded-full text-xs font-semibold border transition-all"
                                                :class="tempFilter.category === '' 
                                                    ? 'bg-primary text-white border-primary shadow-md' 
                                                    : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300'">
                                            Semua
                                        </button>

                                        <template x-for="c in categories" :key="c.id">
                                            <button @click="tempFilter.category = c.id" type="button"
                                                    class="px-4 py-1.5 rounded-full text-xs font-semibold border transition-all"
                                                    :class="tempFilter.category == c.id 
                                                        ? 'bg-primary text-white border-primary shadow-md' 
                                                        : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300'"
                                                    x-text="c.category_name">
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-3">Urutkan Berdasarkan</label>
                                    <div class="grid grid-cols-2 gap-3">
                                        
                                        <div @click="tempFilter.sortBy = 'newest'" 
                                            class="cursor-pointer border rounded-lg p-3 flex items-center gap-3 transition-all hover:bg-gray-50"
                                            :class="tempFilter.sortBy === 'newest' ? 'border-primary bg-purple-50 ring-1 ring-primary' : 'border-gray-200'">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                                :class="tempFilter.sortBy === 'newest' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                                <i class="fas fa-clock text-xs"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-xs font-bold text-gray-800">Terbaru</p>
                                                <p class="text-[10px] text-gray-500">Default</p>
                                            </div>
                                            <i x-show="tempFilter.sortBy === 'newest'" class="fas fa-check-circle text-primary text-sm"></i>
                                        </div>

                                        <div @click="tempFilter.sortBy = 'name_asc'" 
                                            class="cursor-pointer border rounded-lg p-3 flex items-center gap-3 transition-all hover:bg-gray-50"
                                            :class="tempFilter.sortBy === 'name_asc' ? 'border-primary bg-purple-50 ring-1 ring-primary' : 'border-gray-200'">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                                :class="tempFilter.sortBy === 'name_asc' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                                <i class="fas fa-font text-xs"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-xs font-bold text-gray-800">Nama</p>
                                                <p class="text-[10px] text-gray-500">Abjad A - Z</p>
                                            </div>
                                            <i x-show="tempFilter.sortBy === 'name_asc'" class="fas fa-check-circle text-primary text-sm"></i>
                                        </div>

                                        <div @click="tempFilter.sortBy = 'price_low'" 
                                            class="cursor-pointer border rounded-lg p-3 flex items-center gap-3 transition-all hover:bg-gray-50"
                                            :class="tempFilter.sortBy === 'price_low' ? 'border-primary bg-purple-50 ring-1 ring-primary' : 'border-gray-200'">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                                :class="tempFilter.sortBy === 'price_low' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                                <i class="fas fa-sort-numeric-down text-xs"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-xs font-bold text-gray-800">Termurah</p>
                                                <p class="text-[10px] text-gray-500">Harga Rendah</p>
                                            </div>
                                            <i x-show="tempFilter.sortBy === 'price_low'" class="fas fa-check-circle text-primary text-sm"></i>
                                        </div>

                                        <div @click="tempFilter.sortBy = 'price_high'" 
                                            class="cursor-pointer border rounded-lg p-3 flex items-center gap-3 transition-all hover:bg-gray-50"
                                            :class="tempFilter.sortBy === 'price_high' ? 'border-primary bg-purple-50 ring-1 ring-primary' : 'border-gray-200'">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                                :class="tempFilter.sortBy === 'price_high' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                                <i class="fas fa-sort-numeric-up-alt text-xs"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-xs font-bold text-gray-800">Termahal</p>
                                                <p class="text-[10px] text-gray-500">Harga Tinggi</p>
                                            </div>
                                            <i x-show="tempFilter.sortBy === 'price_high'" class="fas fa-check-circle text-primary text-sm"></i>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3 bg-gray-50/80 backdrop-blur-sm rounded-b-xl">
                    
                            <button @click="resetFilter()" 
                                    class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm font-bold shadow-sm hover:bg-gray-100 hover:text-gray-900 transition-all flex items-center gap-2 active:scale-95">
                                <span>Reset</span>
                            </button>
                            
                            <button @click="applyFilter()" 
                                    class="px-6 py-2.5 bg-primary text-white rounded-lg text-sm font-bold shadow-md hover:bg-primary/90 hover:shadow-lg transition-all flex items-center gap-2 active:scale-95">
                                <span>Terapkan Filter</span>
                            </button>

                        </div>

                        </div>
                    </div>
                </div>
            </div>
            <div x-show="showDeleteModal" 
                style="display: none;" 
                class="fixed inset-0 z-[99999] overflow-y-auto"
                aria-labelledby="modal-title" 
                role="dialog" 
                aria-modal="true">

                <div x-show="showDeleteModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"></div>

                <div class="fixed inset-0 z-[99999] w-screen overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4 text-center">
                        
                        <div x-show="showDeleteModal"
                            @click.outside="showDeleteModal = false"
                            x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="ease-in duration-200"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all">
                            
                            <div class="flex items-center justify-between bg-primary px-5 py-3 text-white">
                                <h3 class="text-lg font-bold" 
                                    x-text="deleteTarget.action === 'restore' ? 'Pulihkan Data' : (deleteTarget.action === 'force_delete' ? 'Hapus Permanen' : 'Hapus Data')">
                                </h3>
                                <button @click="showDeleteModal = false" class="text-white/80 hover:text-white transition-colors">
                                    <i class="fas fa-times text-lg"></i>
                                </button>
                            </div>

                            <div class="px-6 py-8 text-center">
                                
                                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full transition-colors duration-200"
                                    :class="{
                                        'bg-red-50 text-red-500': deleteTarget.action !== 'restore',
                                        'bg-green-50 text-green-500': deleteTarget.action === 'restore'
                                    }">
                                    
                                    <i x-show="deleteTarget.action === 'restore'" class="fas fa-undo text-4xl"></i>

                                    <i x-show="deleteTarget.action !== 'restore'" class="fas fa-trash-alt text-4xl"></i>

                                </div>

                                <p class="text-gray-700 text-lg font-medium">
                                    Apakah Anda yakin ingin 
                                    <span x-text="deleteTarget.action === 'restore' ? 'memulihkan' : 'menghapus'"></span>
                                    <br>
                                    <span class="font-bold text-gray-900" x-text="deleteTarget.name"></span>?
                                </p>

                                <div class="mt-3 text-sm min-h-[20px]">
                                    <template x-if="deleteTarget.action === 'force_delete'">
                                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 border border-red-200 text-red-700 font-semibold text-xs">
                                            <i class="fas fa-exclamation-triangle mr-1.5"></i> Permanen (Tidak bisa dibatalkan)
                                        </div>
                                    </template>
                                    <template x-if="deleteTarget.action !== 'force_delete'">
                                        <span class="text-gray-400 text-xs">Anda dapat membatalkan tindakan ini nanti.</span>
                                    </template>
                                </div>
                            </div>

                            <div class="flex justify-center gap-3 bg-gray-50 px-6 py-4">
                                <button @click="showDeleteModal = false" type="button" 
                                        class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                                    Batal
                                </button>

                                <button @click="confirmDelete()" type="button" 
                                        :class="deleteTarget.action === 'restore' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'"
                                        class="rounded-lg px-5 py-2.5 text-sm font-semibold text-white shadow-md transition-all hover:shadow-lg focus:ring-2 focus:ring-offset-1"
                                        x-text="deleteTarget.action === 'restore' ? 'Pulihkan' : (deleteTarget.action === 'force_delete' ? 'Hapus Permanen' : 'Hapus')">
                                </button>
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
<script src="<?= base_url('js/main/admin/master-data/product.js') ?>"></script>
<?= $this->endSection() ?>