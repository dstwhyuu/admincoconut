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
             
             <div class="flex flex-row justify-between items-center pt-18 px-4 pb-4 md:pt-24 md:px-6 md:pb-6 lg:p-8 gap-3">
                <div class="min-w-0 flex-1">
                    <h1 class="text-xl md:text-2xl text-primary font-primary font-bold truncate">Manajemen Produk</h1>
                    <p class="text-gray-600 text-[13px] md:text-base mt-0.5 md:mt-0 truncate">Kelola katalog dan harga produk.</p>
                </div>
                <div class="shrink-0 hidden md:block border border-gray-200 rounded-md px-3 py-2 bg-white text-sm shadow-sm">
                    <?= date('l, d M Y'); ?>
                </div>
            </div>

            <div class="mt-4 md:mt-6 lg:mt-8 px-4 md:px-6 lg:px-8 pb-20 flex flex-col gap-5">
                
            <div class="flex flex-col w-full min-w-0">
    
            <div class="flex justify-between items-center mb-3">
                    <h1 class="font-bold text-base md:text-lg text-gray-700 flex items-center">
                        <i class="fas fa-box text-base md:text-lg text-primary mr-1.5 md:mr-2"></i> 
                        <span x-text="showProductTrash ? 'Sampah Produk' : 'Daftar Produk'"></span>
                    </h1>
                    
                    <div class="flex items-center gap-2">
                        <button @click="toggleTrashProducts()" 
                            :class="showProductTrash ? 'bg-red-50 text-red-600 border-red-100' : 'bg-white border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-primary'"
                            class="w-9 h-9 flex items-center justify-center rounded-md transition-colors shadow-sm border" 
                            title="Sampah Produk">
                            <i class="fas fa-trash-alt text-sm md:text-base"></i>
                        </button>

                        <button @click="openAddProduct()" class="h-9 px-3 flex items-center justify-center bg-white border border-gray-200 text-primary hover:bg-primary/5 hover:border-primary/30 rounded-md transition-colors shadow-sm text-xs font-bold gap-1.5" title="Tambah Produk">
                            <i class="fas fa-plus text-[11px]"></i>
                            <span>Produk</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 mb-4 border-b border-gray-100 pb-2">
                    
                    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 flex-1">
                        <button @click="setCategoryFilter('')" 
                                class="px-5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border shrink-0"
                                :class="filter.category === '' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-primary/50 hover:text-primary hover:bg-primary/5'">
                            Semua
                        </button>
                        
                        <template x-for="c in categories" :key="c.id">
                            <button @click="setCategoryFilter(c.id)" 
                                    class="px-5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border shrink-0"
                                    :class="filter.category == c.id ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-primary/50 hover:text-primary hover:bg-primary/5'"
                                    x-text="c.category_name">
                            </button>
                        </template>

                        <button @click="openAddCategory()" 
                                class="w-8 h-8 bg-white border border-gray-200 text-gray-500 hover:text-primary hover:bg-primary/5 rounded-full text-xs font-bold flex items-center justify-center shrink-0 shadow-sm" 
                                title="Tambah Kategori Baru">
                            <i class="fas fa-plus text-[10px]"></i>
                        </button>
                    </div>

                    <div class="flex items-center shrink-0 pl-2 border-l border-gray-200">
                        <button @click="showCategoryManageModal = true" class="w-9 h-9 flex items-center justify-center bg-white border border-gray-200 text-gray-500 hover:text-primary hover:bg-gray-50 rounded-md transition-colors shadow-sm" title="Pengaturan Kategori">
                            <i class="fas fa-cog text-sm md:text-base"></i>
                        </button>
                    </div>

                </div>

                <div class="flex gap-3 mb-2">
            <div class="relative flex-1 group">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                <input type="text" x-model="searchQuery" placeholder="Cari nama produk..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 text-sm outline-none transition-all">
            </div>
            <button @click="openFilter()" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 text-sm font-medium transition-colors shadow-sm whitespace-nowrap">
                <i class="fas fa-sliders-h text-primary"></i>
                <span>Filter<span class="hidden md:inline"> & Urutkan</span></span>                
                <div x-show="filter.category !== '' || filter.sortBy !== 'newest'" class="w-2 h-2 bg-red-500 rounded-full ml-1"></div>
            </button>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden mt-4 border border-gray-100 relative">
            
            <div x-show="!showProductTrash">
                <div class="hidden md:block overflow-x-auto w-full">
                    <table class="w-full min-w-max text-sm font-sans">
                        <thead class="bg-primary text-white sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-3 text-center w-16 font-bold tracking-wide">No</th>
                                <th class="px-4 py-3 text-center w-20 font-bold tracking-wide">Foto</th>
                                <th class="px-4 py-3 text-left font-bold tracking-wide">Nama Produk</th>
                                <th class="px-4 py-3 text-left font-bold tracking-wide">Harga Jual</th>
                                <th class="px-4 py-3 text-center font-bold tracking-wide">Kategori</th>
                                <th class="px-4 py-3 text-center font-bold tracking-wide">Aksi</th>
                            </tr>
                        </thead>

                        <tbody x-show="isLoadingProduct" class="divide-y divide-gray-100 bg-white">
                            <template x-for="i in 3">
                                <tr class="animate-pulse">
                                    <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-8 mx-auto"></div></td>
                                    <td class="px-4 py-4"><div class="h-10 w-10 bg-gray-200 rounded mx-auto"></div></td>
                                    <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-32"></div></td>
                                    <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-20"></div></td>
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
                                    <td class="px-4 py-3 text-left font-bold text-gray-800 text-[15px]" x-text="p.nama_product"></td>
                                    <td class="px-4 py-3 text-left text-gray-600 font-bold text-[14px]" x-text="formatRupiah(p.price_regular)"></td>
                                    <td class="px-4 py-3 text-center"><span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-semibold" x-text="p.category_name || '-'"></span></td>
                                    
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

                <div class="block md:hidden w-full bg-gray-50/30">
                    <div x-show="isLoadingProduct" class="p-4 space-y-4">
                        <template x-for="i in 3">
                            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 animate-pulse flex gap-4">
                                <div class="w-16 h-16 bg-gray-200 rounded-lg shrink-0"></div>
                                <div class="flex-1 space-y-2">
                                    <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                                    <div class="h-3 bg-gray-200 rounded w-1/2"></div>
                                    <div class="h-4 bg-gray-200 rounded w-1/3 mt-2"></div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="!isLoadingProduct" class="p-4 space-y-4">
                        <template x-if="filteredProducts.length === 0">
                            <div class="text-center py-10 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-32 h-auto mx-auto mb-3 opacity-90">
                                <h4 class="text-gray-700 font-bold text-base mb-1">Data Produk Kosong!</h4>
                            </div>
                        </template>

                        <template x-for="(p, index) in paginatedProducts" :key="p.id_product">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 relative overflow-hidden transition-all active:scale-[0.98]">
                                <div class="absolute top-0 left-0 bg-gray-100 text-gray-500 text-[9px] font-bold px-1.5 py-0.5 rounded-br-lg" x-text="'#' + (index + 1 + (currentPage - 1) * itemsPerPage)"></div>

                                <div class="flex gap-3 mt-3">
                                    <div class="w-20 h-20 bg-gray-50 rounded-lg border border-gray-200 flex items-center justify-center shrink-0 overflow-hidden">
                                        <template x-if="p.image_url"><img :src="p.image_url" class="w-full h-full object-cover"></template>
                                        <template x-if="!p.image_url"><i class="fas fa-image text-gray-400 text-2xl"></i></template>
                                    </div>
                                    
                                    <div class="flex-1 min-w-0 flex flex-col justify-between py-0.5">
                                        
                                        <div>
                                            <h4 class="text-sm font-bold text-gray-800 leading-tight line-clamp-2" x-text="p.nama_product"></h4>
                                            <div class="mt-1">
                                                <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-600" x-text="p.category_name || 'Uncategorized'"></span>
                                            </div>
                                        </div>

                                        <div class="flex items-end justify-between mt-2 gap-2">
                                            
                                            <span class="text-[11px] font-extrabold text-gray-700 mb-0.5 tracking-tighter whitespace-nowrap shrink" x-text="formatRupiah(p.price_regular)"></span>
                                            
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <button @click="openDetailProduct(p)" class="w-7 h-7 flex items-center justify-center bg-primary text-white rounded-md shadow-sm active:bg-primary/80"><i class="fas fa-eye text-[10px]"></i></button>
                                                <button @click="openEditProduct(p)" class="w-7 h-7 flex items-center justify-center bg-yellow-500 text-white rounded-md shadow-sm active:bg-yellow-600"><i class="fas fa-pen text-[10px]"></i></button>
                                                <button @click="askDeleteProduct(p)" class="w-7 h-7 flex items-center justify-center bg-red-500 text-white rounded-md shadow-sm active:bg-red-600"><i class="fas fa-trash text-[10px]"></i></button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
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

                <div class="hidden md:block overflow-x-auto w-full">
                    <table class="w-full min-w-max text-sm font-sans">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 w-12 border-b border-gray-200"></th> 
                                <th class="px-4 py-3 text-center font-bold border-b border-gray-200 w-20">Foto</th>
                                <th class="px-4 py-3 text-left font-bold border-b border-gray-200">Nama Produk</th>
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
                                        <div class="w-10 h-10 bg-gray-100 rounded border border-gray-200 flex items-center justify-center mx-auto overflow-hidden opacity-70 grayscale group-hover:grayscale-0 transition-all">
                                            <template x-if="p.image_url"><img :src="p.image_url" class="w-full h-full object-cover"></template>
                                            <template x-if="!p.image_url"><i class="fas fa-image text-gray-400"></i></template>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-left font-bold text-gray-800" x-text="p.nama_product"></td>
                                    <td class="px-4 py-3 text-center"><span class="bg-gray-100 text-gray-500 px-2 py-1 rounded text-xs" x-text="p.category_name || '-'"></span></td>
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

                <div class="block md:hidden w-full bg-gray-50/30 p-4 space-y-3">
                    <div x-show="isLoadingProduct" class="text-center py-6 text-gray-400 text-xs">Memuat data sampah...</div>
                    
                    <div x-show="!isLoadingProduct">
                        <template x-if="filteredProducts.length === 0">
                            <div class="text-center py-10 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <i class="fas fa-trash-restore text-3xl text-gray-300 mb-2"></i>
                                <p class="text-gray-500 font-medium text-xs">Tempat sampah kosong.</p>
                            </div>
                        </template>

                        <div class="space-y-3">
                            <template x-for="p in paginatedProducts" :key="p.id_product">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 relative opacity-80 grayscale hover:grayscale-0 hover:opacity-100 transition-all">
                                    <div class="flex items-start gap-3">
                                        
                                        <div class="pt-1.5 shrink-0">
                                            <input type="checkbox" :value="p.id_product" x-model="selectedProductIds" class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer">
                                        </div>
                                        
                                        <div class="w-16 h-16 bg-gray-50 rounded-lg border border-gray-200 flex items-center justify-center shrink-0 overflow-hidden">
                                            <template x-if="p.image_url"><img :src="p.image_url" class="w-full h-full object-cover"></template>
                                            <template x-if="!p.image_url"><i class="fas fa-image text-gray-400 text-xl"></i></template>
                                        </div>

                                        <div class="flex-1 min-w-0 flex flex-col justify-between h-16">
                                            <div>
                                                <h4 class="text-sm font-bold text-gray-800 truncate" x-text="p.nama_product"></h4>
                                                <div class="mt-0.5">
                                                    <span class="inline-flex px-1.5 py-0.5 rounded text-[9px] font-medium bg-gray-100 text-gray-600" x-text="p.category_name || '-'"></span>
                                                </div>
                                            </div>

                                            <div class="flex items-end justify-between mt-1 gap-2">
                                                <span class="text-[9px] text-gray-400 font-medium mb-1 truncate">
                                                    <i class="fas fa-clock mr-0.5"></i> <span x-text="p.deleted_at ? new Date(p.deleted_at).toLocaleString('id-ID', {day:'numeric', month:'short'}).replace(/\./g, ':') : '-'"></span>
                                                </span>

                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <button @click="askRestoreProduct(p)" class="w-7 h-7 flex items-center justify-center bg-green-50 text-green-600 rounded-md shadow-sm active:bg-green-100" title="Pulihkan">
                                                        <i class="fas fa-undo text-[10px]"></i>
                                                    </button>
                                                    <button @click="askForceDeleteProduct(p)" class="w-7 h-7 flex items-center justify-center bg-red-50 text-red-600 rounded-md shadow-sm active:bg-red-100" title="Hapus Permanen">
                                                        <i class="fas fa-trash-alt text-[10px]"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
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
                                <button @click="openProductModal = false" class="text-white/70 hover:text-white transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <form @submit.prevent="saveProduct" class="px-5 py-4 space-y-4">
                                
                                <div class="flex gap-3 sm:gap-4">
                                    <div class="w-20 sm:w-24 flex-shrink-0">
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
                                                        <i class="fas fa-camera text-xl sm:text-2xl mb-1"></i>
                                                        <p class="text-[8px] sm:text-[9px] font-bold uppercase">Upload</p>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex-1 space-y-2.5">
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Nama Produk <span class="text-red-500">*</span></label>
                                            <input type="text" x-model="formProduct.nama_product" required
                                                class="block w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary focus:border-primary text-xs font-semibold placeholder-gray-400 transition-all" 
                                                placeholder="Contoh: Kelapa Muda">
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Kategori <span class="text-red-500">*</span></label>
                                            
                                            <div class="relative" x-data="{ openDropdown: false }" @click.outside="openDropdown = false">
                                                <button type="button" @click="openDropdown = !openDropdown" 
                                                        class="w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-2.5 pr-7 py-1.5 text-left cursor-pointer focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary text-xs font-semibold transition-colors h-[32px] sm:h-[34px]"
                                                        :class="openDropdown ? 'ring-1 ring-primary border-primary' : ''">
                                                    
                                                    <span class="block truncate mt-0.5" 
                                                          x-text="formProduct.category_id ? (categories.find(c => c.id == formProduct.category_id)?.category_name || 'Pilih Kategori') : 'Pilih Kategori'"
                                                          :class="!formProduct.category_id ? 'text-gray-400' : 'text-gray-700'">
                                                    </span>
                                                    
                                                    <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-gray-400">
                                                        <i class="fas fa-chevron-down text-[10px] transition-transform duration-200" :class="openDropdown ? 'rotate-180 text-primary' : ''"></i>
                                                    </span>
                                                </button>

                                                <div x-show="openDropdown" 
                                                     x-transition:enter="transition ease-out duration-100"
                                                     x-transition:enter-start="transform opacity-0 scale-95"
                                                     x-transition:enter-end="transform opacity-100 scale-100"
                                                     x-transition:leave="transition ease-in duration-75"
                                                     x-transition:leave-start="transform opacity-100 scale-100"
                                                     x-transition:leave-end="transform opacity-0 scale-95"
                                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-48 rounded-lg py-1 text-xs ring-1 ring-black ring-opacity-5 overflow-auto border border-gray-100"
                                                     style="display: none;">
                                                    
                                                    <div @click="formProduct.category_id = ''; openDropdown = false"
                                                         class="cursor-pointer select-none relative py-2 pl-3 pr-8 hover:bg-primary/5 hover:text-primary transition-colors text-gray-500 group">
                                                        <span class="block truncate font-medium group-hover:translate-x-1 transition-transform">-- Pilih Kategori --</span>
                                                    </div>

                                                    <template x-for="c in categories" :key="c.id">
                                                        <div @click="formProduct.category_id = c.id; openDropdown = false"
                                                             class="cursor-pointer select-none relative py-2 pl-3 pr-8 hover:bg-primary/5 transition-colors group"
                                                             :class="formProduct.category_id == c.id ? 'bg-primary/5 text-primary' : 'text-gray-700'">
                                                            
                                                            <span class="block truncate group-hover:translate-x-1 transition-transform" 
                                                                  :class="formProduct.category_id == c.id ? 'font-bold' : 'font-medium'"
                                                                  x-text="c.category_name"></span>
                                                            
                                                            <span x-show="formProduct.category_id == c.id" class="absolute inset-y-0 right-0 flex items-center pr-3 text-primary">
                                                                <i class="fas fa-check text-[10px]"></i>
                                                            </span>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Deskripsi</label>
                                    <textarea x-model="formProduct.deskripsi" rows="2"
                                            class="block w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary focus:border-primary text-xs resize-none placeholder-gray-400 transition-all"
                                            placeholder="Info singkat produk..."></textarea>
                                </div>

                                <div class="border-t border-gray-100"></div>

                                <div>
                                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 flex items-center gap-1">
                                        <i class="fas fa-tag"></i> Harga
                                    </h4>

                                    <div class="space-y-2.5">
                                    <div>
                                            <div class="flex justify-between mb-1">
                                                <label class="text-[9px] font-bold text-gray-600 uppercase">Modal (Supplier)</label>
                                                <span class="text-[8px] text-gray-400 italic">Opsional</span>
                                            </div>
                                            <div class="relative">
                                                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-gray-400 text-[10px] font-bold">Rp</span>
                                                <input type="number" x-model="formProduct.harga_beli_supplier"
                                                    class="block w-full pl-7 pr-2.5 py-1.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-300 focus:border-gray-400 text-xs font-semibold text-gray-600 transition-all placeholder-gray-300 h-[32px] sm:h-[34px]" 
                                                    placeholder="0">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <div class="flex justify-between mb-1">
                                                    <label class="text-[9px] font-bold text-blue-600 uppercase">Reguler <span class="text-red-500">*</span></label>
                                                </div>
                                                <div class="relative">
                                                    <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-blue-300 text-[10px] font-bold">Rp</span>
                                                    <input type="number" x-model="formProduct.price_regular" required
                                                        class="block w-full pl-7 pr-2.5 py-1.5 bg-blue-50/20 border border-blue-200 rounded-lg focus:ring-1 focus:ring-blue-300 focus:border-blue-400 text-xs font-bold text-gray-700 transition-all placeholder-gray-300 h-[32px] sm:h-[34px]" 
                                                        placeholder="0">
                                                </div>
                                            </div>

                                            <div>
                                                <div class="flex justify-between mb-1">
                                                    <label class="text-[9px] font-bold text-purple-600 uppercase">Event</label>
                                                    <span class="text-[8px] text-gray-400 italic">Opsional</span>
                                                </div>
                                                <div class="relative">
                                                    <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-purple-300 text-[10px] font-bold">Rp</span>
                                                    <input type="number" x-model="formProduct.price_event"
                                                        class="block w-full pl-7 pr-2.5 py-1.5 bg-purple-50/20 border border-purple-200 rounded-lg focus:ring-1 focus:ring-purple-300 focus:border-purple-400 text-xs font-bold text-gray-700 transition-all placeholder-purple-300 h-[32px] sm:h-[34px]" 
                                                        placeholder="Ikut harga Reguler">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-1.5">
                                    <button type="button" @click="openProductModal = false"
                                            class="rounded-lg border border-gray-300 bg-white px-4 py-1.5 sm:py-2 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-colors">
                                        Batal
                                    </button>
                                    <button type="submit" :disabled="isSaving"
                                            class="rounded-lg bg-primary px-5 py-1.5 sm:py-2 text-xs font-bold text-white shadow-md hover:bg-primary/90 hover:shadow-lg transition-all transform active:scale-95 disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none">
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
            <div x-show="openDetailModal" style="display: none;" class="fixed inset-0 z-[100000] overflow-y-auto" role="dialog" aria-modal="true">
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
                         class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-md"> 
                        
                         <div class="flex items-center justify-between bg-primary px-5 py-4">
                            <h3 class="text-base font-bold text-white flex items-center gap-2 tracking-wide">
                                <i class="fas fa-box text-white/80"></i> Detail Produk
                            </h3>
                            <button @click="openDetailModal = false" class="text-white/70 hover:text-white transition-colors">
                                <i class="fas fa-times text-lg"></i>
                            </button>
                        </div>

                        <div class="px-5 py-5">
                            
                            <div class="flex flex-row gap-4 mb-5">
                                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl bg-gray-50 border border-gray-200 shrink-0 overflow-hidden flex items-center justify-center shadow-sm">
                                    <template x-if="detailProduct && detailProduct.image_url">
                                        <img :src="detailProduct.image_url" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!detailProduct || !detailProduct.image_url">
                                        <div class="text-gray-300 flex flex-col items-center">
                                            <i class="fas fa-image text-2xl sm:text-3xl mb-1 opacity-50"></i>
                                        </div>
                                    </template>
                                </div>

                                <div class="flex-1 flex flex-col justify-center min-w-0">
                                    <h2 class="text-lg font-bold text-gray-800 leading-tight mb-2 line-clamp-2" x-text="detailProduct?.nama_product || 'Memuat...'"></h2>
                                    <div>
                                        <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                            <i class="fas fa-tag mr-1.5 text-gray-400"></i>
                                            <span x-text="detailProduct?.category_name || 'Uncategorized'"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-3 mb-5">
                                <div class="flex justify-between items-center text-xs border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500 font-bold">Harga Modal (Supplier)</span>
                                    <span class="font-bold text-gray-800" x-text="detailProduct?.harga_beli_supplier ? formatRupiah(detailProduct.harga_beli_supplier) : 'Rp 0'"></span>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bg-blue-50/50 rounded-lg p-3 border border-blue-100/50">
                                        <div class="text-[10px] font-bold text-blue-800/60 uppercase tracking-wide mb-1">Reguler</div>
                                        <div class="text-sm font-bold text-gray-800" x-text="detailProduct?.price_regular ? formatRupiah(detailProduct.price_regular) : 'Rp 0'"></div>
                                    </div>

                                    <div class="bg-purple-50/50 rounded-lg p-3 border border-purple-100/50">
                                        <div class="text-[10px] font-bold text-purple-800/60 uppercase tracking-wide mb-1">Event</div>
                                        <div class="text-sm font-bold text-gray-800" x-text="detailProduct?.price_event ? formatRupiah(detailProduct.price_event) : 'Rp 0'"></div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                                    <i class="fas fa-align-left"></i> Deskripsi
                                </h4>
                                <div class="bg-gray-50 rounded-lg p-3.5 text-xs text-gray-600 border border-gray-100 leading-relaxed min-h-[60px]">
                                    <p x-text="detailProduct?.deskripsi || 'Tidak ada deskripsi tambahan.'"></p>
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
                                            class="cursor-pointer border rounded-lg p-3 flex items-center gap-2 transition-all hover:bg-gray-50"
                                            :class="tempFilter.sortBy === 'newest' ? 'border-primary bg-purple-50 ring-1 ring-primary' : 'border-gray-200'">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0"
                                                :class="tempFilter.sortBy === 'newest' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                                <i class="fas fa-clock text-xs"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-800 truncate">Terbaru</p>
                                                <p class="text-[10px] text-gray-500 truncate">Default</p>
                                            </div>
                                            <div class="w-4 flex justify-end shrink-0">
                                                <i x-show="tempFilter.sortBy === 'newest'" class="fas fa-check-circle text-primary text-sm"></i>
                                            </div>
                                        </div>

                                        <div @click="tempFilter.sortBy = 'name_asc'" 
                                            class="cursor-pointer border rounded-lg p-3 flex items-center gap-2 transition-all hover:bg-gray-50"
                                            :class="tempFilter.sortBy === 'name_asc' ? 'border-primary bg-purple-50 ring-1 ring-primary' : 'border-gray-200'">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0"
                                                :class="tempFilter.sortBy === 'name_asc' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                                <i class="fas fa-font text-xs"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-800 truncate">Nama</p>
                                                <p class="text-[10px] text-gray-500 truncate">Abjad A - Z</p>
                                            </div>
                                            <div class="w-4 flex justify-end shrink-0">
                                                <i x-show="tempFilter.sortBy === 'name_asc'" class="fas fa-check-circle text-primary text-sm"></i>
                                            </div>
                                        </div>

                                        <div @click="tempFilter.sortBy = 'price_low'" 
                                            class="cursor-pointer border rounded-lg p-3 flex items-center gap-2 transition-all hover:bg-gray-50"
                                            :class="tempFilter.sortBy === 'price_low' ? 'border-primary bg-purple-50 ring-1 ring-primary' : 'border-gray-200'">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0"
                                                :class="tempFilter.sortBy === 'price_low' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                                <i class="fas fa-sort-numeric-down text-xs"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-800 truncate">Termurah</p>
                                                <p class="text-[10px] text-gray-500 truncate">Harga Rendah</p>
                                            </div>
                                            <div class="w-4 flex justify-end shrink-0">
                                                <i x-show="tempFilter.sortBy === 'price_low'" class="fas fa-check-circle text-primary text-sm"></i>
                                            </div>
                                        </div>

                                        <div @click="tempFilter.sortBy = 'price_high'" 
                                            class="cursor-pointer border rounded-lg p-3 flex items-center gap-2 transition-all hover:bg-gray-50"
                                            :class="tempFilter.sortBy === 'price_high' ? 'border-primary bg-purple-50 ring-1 ring-primary' : 'border-gray-200'">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0"
                                                :class="tempFilter.sortBy === 'price_high' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400'">
                                                <i class="fas fa-sort-numeric-up-alt text-xs"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-800 truncate">Termahal</p>
                                                <p class="text-[10px] text-gray-500 truncate">Harga Tinggi</p>
                                            </div>
                                            <div class="w-4 flex justify-end shrink-0">
                                                <i x-show="tempFilter.sortBy === 'price_high'" class="fas fa-check-circle text-primary text-sm"></i>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div> <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3 bg-gray-50/80 backdrop-blur-sm rounded-b-xl">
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

            <div x-show="showCategoryManageModal" style="display: none; z-index: 9995;" class="fixed inset-0 overflow-y-auto" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showCategoryManageModal = false"></div>
                
                <div class="flex min-h-full items-center justify-center p-4">
                    <div x-show="showCategoryManageModal"
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                         class="relative w-full max-w-2xl transform overflow-hidden rounded-xl bg-gray-50 text-left shadow-2xl transition-all border border-gray-100 flex flex-col max-h-[85vh]">
                        
                         <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 bg-white shrink-0">
                            <h3 class="font-bold text-lg text-gray-800 flex items-center">
                                <i class="fas fa-tags text-primary mr-2"></i> 
                                <span x-text="showCategoryTrash ? 'Sampah Kategori' : 'Daftar Kategori'"></span>
                            </h3>
                            <div class="flex items-center gap-2">
                                <button @click="toggleTrashCategories()" :class="showCategoryTrash ? 'bg-red-50 text-red-600' : 'bg-white border border-gray-200 text-gray-500 hover:text-primary hover:bg-gray-50'" class="w-8 h-8 flex items-center justify-center rounded-md transition-colors shadow-sm" title="Sampah Kategori">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                                <div class="w-px h-6 bg-gray-200 mx-1"></div>
                                <button @click="showCategoryManageModal = false" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-all">
                                    <i class="fas fa-times text-lg"></i>
                                </button>
                            </div>
                        </div>

                        <div class="p-5 overflow-y-auto w-full no-scrollbar">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-100 relative overflow-hidden w-full">
                                
                                <div x-show="!showCategoryTrash">
                                    <div class="overflow-x-auto w-full">
                                        <table class="w-full min-w-max font-sans">
                                            <thead class="bg-gray-50 text-gray-700 text-xs uppercase border-b border-gray-200">
                                                <tr>
                                                    <th class="px-4 py-3 text-left font-bold tracking-wide">Nama Kategori</th>
                                                    <th class="px-4 py-3 text-center w-24 font-bold tracking-wide">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody x-show="!isLoadingCategory" class="divide-y divide-gray-100 bg-white text-sm">
                                                <template x-if="categories.length === 0">
                                                    <tr>
                                                        <td colspan="2" class="text-center py-8">
                                                            <div class="flex flex-col items-center justify-center">
                                                                <h4 class="text-gray-500 font-bold text-sm mb-1">Data Kosong</h4>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template x-for="c in categories" :key="c.id">
                                                    <tr class="hover:bg-gray-50 transition duration-150">
                                                        <td class="px-4 py-3 font-semibold text-gray-700" x-text="c.category_name"></td>
                                                        <td class="px-4 py-3 text-center">
                                                            <div class="flex justify-center gap-2">
                                                                <button @click="openEditCategory(c)" class="w-8 h-8 flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white rounded-md shadow-sm"><i class="fas fa-pen text-xs"></i></button>
                                                                <button @click="askDeleteCategory(c)" class="w-8 h-8 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-md shadow-sm"><i class="fas fa-trash text-xs"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div x-show="showCategoryTrash" style="display: none;" class="w-full">
                                    <div class="px-4 py-3 flex items-center justify-between border-b bg-rose-50/30 border-rose-50">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-gray-700">Pilih Data Sampah</span>
                                        </div>
                                    </div>
                                    <div class="overflow-x-auto w-full">
                                        <table class="w-full min-w-max font-sans">
                                            <thead class="bg-gray-50 text-gray-700 text-xs uppercase border-b border-gray-200">
                                                <tr>
                                                    <th class="px-4 py-3 text-left font-bold">Kategori</th>
                                                    <th class="px-4 py-3 text-center font-bold w-20">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody x-show="!isLoadingCategory" class="divide-y divide-gray-100 bg-white text-sm">
                                                <template x-if="categories.length === 0">
                                                    <tr>
                                                        <td colspan="2" class="text-center py-8">
                                                            <p class="text-gray-500 font-medium text-xs">Sampah kategori kosong.</p>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template x-for="c in categories" :key="c.id">
                                                    <tr class="hover:bg-gray-50 transition duration-150 group">
                                                        <td class="px-4 py-3 font-semibold text-gray-800" x-text="c.category_name"></td>
                                                        <td class="px-4 py-3 text-center">
                                                            <div class="flex justify-center gap-2">
                                                                <button @click="askRestoreCategory(c)" class="w-7 h-7 flex items-center justify-center bg-green-50 text-green-600 rounded shadow-sm"><i class="fas fa-undo text-xs"></i></button>
                                                                <button @click="askForceDeleteCategory(c)" class="w-7 h-7 flex items-center justify-center bg-red-50 text-red-500 rounded shadow-sm"><i class="fas fa-trash-alt text-xs"></i></button>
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

        </div> </div> </main>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/main/admin/master-data/product.js') ?>"></script>
<?= $this->endSection() ?>