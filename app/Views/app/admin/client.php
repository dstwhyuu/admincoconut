<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Manajemen Pelanggan
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main>
    <div class="fixed top-0 w-full z-40">
        <?= $this->include('components/header'); ?>
    </div>

    <div class="flex">
        <?= $this->include('components/sidebar'); ?>

        <div class="flex flex-col flex-1 font-secondary overflow-y-auto overflow-x-hidden min-h-screen" 
             x-data="clientManagement()"
             x-init="init()">
             
            <div class="flex justify-between items-center pt-22 px-4 pb-4 md:pt-24 md:px-6 md:pb-6 lg:p-8">
                <div>
                    <h1 class="text-xl text-primary font-primary font-bold">Manajemen Pelanggan</h1>
                    <p class="text-gray-600">Kelola data klien dan tipe pelanggan.</p>
                </div>
                <div class="hidden md:block border border-gray-200 rounded-md px-3 py-2 bg-white text-sm shadow-sm">
                    <?= date('l, d M Y'); ?>
                </div>
            </div>
            <div class="px-4 md:px-6 lg:px-8 pb-10">

    <div class="flex flex-col lg:flex-row gap-6 mt-6">

        <div class="flex flex-col space-y-2 w-full lg:flex-1 min-w-0">
            
            <div class="flex justify-between items-center">
                <h1 class="font-bold text-lg text-gray-700 flex items-center">
                    <i class="fas fa-users text-lg text-primary mr-2"></i> 
                    <span x-text="showClientTrash ? 'Sampah Pelanggan' : 'Daftar Pelanggan'"></span>
                </h1>
                <div class="flex items-center gap-2">
                    <button @click="toggleTrashClients()" :class="showClientTrash ? 'bg-red-50 text-red-600' : 'text-primary hover:bg-gray-100'" class="w-9 h-9 flex items-center justify-center rounded-md transition-colors" title="Sampah">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                    <button @click="openAddClient()" class="w-9 h-9 flex items-center justify-center text-primary hover:bg-gray-100 rounded-md transition-colors" title="Tambah Pelanggan">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>

            <div class="mt-4 mb-2">
                <div class="relative group">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama orang, usaha, atau no HP..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 text-sm outline-none transition-all">
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden mt-4 border border-gray-100 relative">
                
                <div x-show="!showClientTrash">
                    <div class="overflow-x-auto w-full">
                        <table class="w-full min-w-max text-sm font-sans">
                            <thead class="bg-primary text-white sticky top-0 z-10">
                                <tr>
                                    <th class="px-4 py-3 text-center w-16 font-bold tracking-wide">No</th>
                                    <th class="px-4 py-3 text-left font-bold tracking-wide">Info Pelanggan</th>
                                    <th class="px-4 py-3 text-center w-32 font-bold tracking-wide">Kontak</th>
                                    <th class="px-4 py-3 text-center font-bold tracking-wide">Tipe</th>
                                    <th class="px-4 py-3 text-center font-bold tracking-wide">Aksi</th>
                                </tr>
                            </thead>

                            <tbody x-show="isLoadingClient" class="divide-y divide-gray-100 bg-white">
                                <template x-for="i in 3">
                                    <tr class="animate-pulse">
                                        <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-8 mx-auto"></div></td>
                                        <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-48"></div><div class="h-3 bg-gray-200 rounded w-32 mt-2"></div></td>
                                        <td class="px-4 py-4"><div class="h-8 bg-gray-200 rounded w-8 mx-auto"></div></td>
                                        <td class="px-4 py-4"><div class="h-4 bg-gray-200 rounded w-20 mx-auto"></div></td>
                                        <td class="px-4 py-4"><div class="h-8 bg-gray-200 rounded w-24 mx-auto"></div></td>
                                    </tr>
                                </template>
                            </tbody>

                            <tbody x-show="!isLoadingClient" class="divide-y divide-gray-100 bg-white">
                                <template x-if="filteredClients.length === 0">
                                    <tr>
                                        <td colspan="5" class="text-center py-16">
                                            <div class="flex flex-col items-center justify-center">
                                                <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-40 md:w-48 h-auto mb-4 opacity-90 hover:scale-105 transition-transform duration-300">
                                                <h4 class="text-gray-700 font-bold text-lg mb-1">Data Pelanggan Kosong!</h4>
                                                <p class="text-gray-500 font-medium text-sm text-center">Belum ada data pelanggan yang ditemukan di daftar ini.</p>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <template x-for="(c, index) in paginatedClients" :key="c.id_client">
                                    <tr class="hover:bg-gray-50 transition duration-150">
                                        <td class="px-4 py-3 text-center text-gray-600 font-semibold" x-text="index + 1 + (currentPage - 1) * itemsPerPage"></td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-gray-900" x-text="c.name"></span>
                                                <div class="flex items-center mt-1">
                                                    <div class="flex items-center text-xs text-gray-500 mr-2">
                                                        <i class="fas fa-building mr-1.5 text-gray-400"></i>
                                                        <span x-text="c.business_name || '-'"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <a :href="'https://wa.me/' + c.phone.replace(/[^0-9]/g, '')" target="_blank" 
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-100 text-green-600 hover:bg-green-200 hover:text-green-700 transition-colors" title="Chat WhatsApp">
                                                <i class="fab fa-whatsapp text-lg"></i>
                                            </a>
                                        </td>

                                        <td class="px-4 py-3 text-center text-gray-600 font-medium text-sm" x-text="c.type_name || '-'"></td>

                                        <td class="px-4 py-3 text-center">
                                            <div class="flex justify-center gap-2">
                                                <button @click="openDetail(c.id_client)" class="w-9 h-9 flex items-center justify-center bg-primary hover:brightness-75 text-white rounded-md shadow-sm transition-all" title="Detail & Harga"><i class="fas fa-eye"></i></button>
                                                <button @click="openEditClient(c)" class="w-9 h-9 flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white rounded-md shadow-sm transition-colors" title="Edit"><i class="fas fa-pen"></i></button>
                                                <button @click="askDeleteClient(c)" class="w-9 h-9 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-md shadow-sm transition-colors" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="showClientTrash" style="display: none;" class="w-full">
                    
                    <div class="px-4 py-3 flex items-center justify-between border-b"
                        :class="selectedClientIds.length > 0 ? 'bg-red-50/70 border-red-100' : 'bg-rose-50/30 border-rose-50'">
                        
                        <div class="flex items-center gap-3">
                            <input type="checkbox" @click="toggleAllClients()" :checked="isAllClientsSelected" 
                                class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer accent-white bg-white">
                            <span class="text-sm font-medium text-gray-700">
                                <span x-text="selectedClientIds.length"></span> dipilih
                            </span>
                        </div>

                        <div x-show="selectedClientIds.length > 0" class="flex items-center gap-3" x-transition>
                            <button @click="bulkAction('client', 'restore')" class="text-green-600 hover:text-green-800 text-sm font-bold flex items-center gap-1 transition-colors">
                                <i class="fas fa-undo"></i> <span class="hidden sm:inline">Pulihkan</span>
                            </button>
                            <button @click="bulkAction('client', 'delete')" class="text-red-600 hover:text-red-800 text-sm font-bold flex items-center gap-1 transition-colors">
                                <i class="fas fa-trash-alt"></i> <span class="hidden sm:inline">Hapus Permanen</span>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto w-full">
                        <table class="w-full min-w-max text-sm font-sans">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 w-12 border-b border-gray-200"></th> <th class="px-4 py-3 text-left font-bold border-b border-gray-200">Info Pelanggan</th>
                                    <th class="px-4 py-3 text-center font-bold border-b border-gray-200">Tipe</th>
                                    <th class="px-4 py-3 text-center font-bold border-b border-gray-200">Dihapus Pada</th>
                                    <th class="px-4 py-3 text-center font-bold border-b border-gray-200">Aksi</th>
                                </tr>
                            </thead>

                            <tbody x-show="isLoadingClient" class="divide-y divide-gray-100 bg-white">
                                <tr><td colspan="5" class="text-center py-6 text-gray-400">Memuat data sampah...</td></tr>
                            </tbody>

                            <tbody x-show="!isLoadingClient" class="divide-y divide-gray-100 bg-white">
                                <template x-if="filteredClients.length === 0">
                                    <tr>
                                        <td colspan="5" class="text-center py-12">
                                            <div class="flex flex-col items-center justify-center">
                                                <i class="fas fa-trash-restore text-4xl text-gray-300 mb-3"></i>
                                                <p class="text-gray-500 font-medium text-sm">Tempat sampah kosong.</p>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <template x-for="c in paginatedClients" :key="c.id_client">
                                    <tr class="hover:bg-gray-50 transition duration-150 group">
                                        
                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox" :value="c.id_client" x-model="selectedClientIds" 
                                                class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer">
                                        </td>
                                        
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex flex-col grayscale opacity-70">
                                                <span class="text-sm font-bold text-gray-900" x-text="c.name"></span>
                                                <div class="flex items-center mt-1">
                                                    <div class="flex items-center text-xs text-gray-500 mr-2">
                                                        <i class="fas fa-building mr-1.5 text-gray-400"></i>
                                                        <span x-text="c.business_name || '-'"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-center text-gray-600 font-medium text-sm" x-text="c.type_name || '-'"></td>
                                        
                                        <td class="px-4 py-3 text-center text-gray-500 text-sm">
                                            <span x-text="c.deleted_at ? new Date(c.deleted_at).toLocaleString('id-ID', {day:'numeric', month:'numeric', year:'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit'}).replace(/\./g, ':') : 'Tanpa Tanggal'"></span>
                                        </td>
                                        
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex justify-center gap-3">
                                                <button @click="askRestoreClient(c)" class="text-green-600 hover:text-green-800 transition-colors text-lg" title="Pulihkan">
                                                    <i class="fas fa-undo"></i> 
                                                </button>
                                                <button @click="askForceDeleteClient(c)" class="text-red-500 hover:text-red-700 transition-colors text-lg" title="Hapus Permanen">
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

                <div class="px-5 py-4 border-t border-gray-100 bg-white flex items-center justify-between sticky bottom-0 z-20">
                    <span class="text-xs text-gray-500 font-medium">Menampilkan <span class="font-bold text-gray-700" x-text="showingText"></span> data</span>
                    <div class="flex items-center gap-1" x-show="totalPages > 1">
                        <button @click="prevPage()" :disabled="currentPage === 1" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-primary transition-colors disabled:opacity-50"><i class="fas fa-chevron-left text-xs"></i></button>
                        <template x-for="page in totalPages">
                            <button x-show="page === 1 || page === totalPages || (page >= currentPage - 1 && page <= currentPage + 1)" @click="changePage(page)" class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold transition-all border" :class="currentPage === page ? 'bg-primary border-primary text-white shadow-sm' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50'"><span x-text="page"></span></button>
                        </template>
                        <button @click="nextPage()" :disabled="currentPage === totalPages" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-primary transition-colors disabled:opacity-50"><i class="fas fa-chevron-right text-xs"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/3 flex flex-col space-y-2 min-w-0">
            <div class="flex justify-between items-center h-[36px]">
                <h1 class="font-bold text-lg text-gray-700 flex items-center">
                    <i class="fas fa-tags text-lg text-primary mr-2"></i> 
                    <span x-text="showTypeTrash ? 'Sampah Tipe' : 'Daftar Tipe Client'"></span>
                </h1>
                <div class="flex items-center gap-2">
                    <button @click="toggleTrashTypes()" :class="showTypeTrash ? 'bg-red-50 text-red-600' : 'text-primary hover:bg-gray-100'" class="w-9 h-9 flex items-center justify-center rounded-md transition-colors" title="Sampah Tipe">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                    <button @click="openAddType()" class="w-9 h-9 flex items-center justify-center text-primary hover:bg-gray-100 rounded-md transition-colors" title="Tambah Tipe">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden mt-4 border border-gray-100 relative">
                
                <div x-show="!showTypeTrash">
                    <table class="w-full min-w-max text-sm font-sans">
                        <thead class="bg-primary text-white sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold tracking-wide">Nama Tipe</th>
                                <th class="px-4 py-3 text-center w-20 font-bold tracking-wide">Aksi</th>
                            </tr>
                        </thead>
                        <tbody x-show="isLoadingType" class="bg-white divide-y divide-gray-100">
                            <template x-for="i in 3"><tr class="animate-pulse"><td class="px-4 py-4" colspan="2"><div class="h-4 bg-gray-200 rounded w-full"></div></td></tr></template>
                        </tbody>
                        <tbody x-show="!isLoadingType" class="divide-y divide-gray-100 bg-white">
                            <template x-if="types.length === 0">
                                <tr>
                                    <td colspan="2" class="text-center py-10">
                                        <div class="flex flex-col items-center justify-center">
                                            <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-28 md:w-32 h-auto mb-3 opacity-90 hover:scale-105 transition-transform duration-300">
                                            <h4 class="text-gray-700 font-bold text-base mb-1">Tipe Kosong!</h4>
                                            <p class="text-gray-500 font-medium text-xs text-center">Belum ada tipe yang ditambahkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template x-for="t in types" :key="t.id">
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-3 font-semibold text-gray-700" x-text="t.type_name"></td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex justify-center gap-2">
                                            <button @click="openEditType(t)" class="w-9 h-9 flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white rounded-md shadow-sm transition-colors"><i class="fas fa-pen"></i></button>
                                            <button @click="askDeleteType(t)" class="w-9 h-9 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-md shadow-sm transition-colors"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div x-show="showTypeTrash" style="display: none;" class="w-full">
                    
                    <div class="px-4 py-3 flex items-center justify-between border-b"
                        :class="selectedTypeIds.length > 0 ? 'bg-red-50/70 border-red-100' : 'bg-rose-50/30 border-rose-50'">
                        
                        <div class="flex items-center gap-2">
                            <input type="checkbox" @click="toggleAllTypes()" :checked="types.length > 0 && selectedTypeIds.length === types.length" 
                                class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer accent-white bg-white">
                            <span class="text-xs font-bold text-gray-700">
                                <span x-text="selectedTypeIds.length"></span> dipilih
                            </span>
                        </div>
                        
                        <div x-show="selectedTypeIds.length > 0" class="flex items-center gap-3" x-transition>
                            <button @click="bulkAction('type', 'restore')" class="text-green-600 hover:text-green-800 text-xs font-bold flex items-center gap-1 transition-colors" title="Pulihkan">
                                <i class="fas fa-undo"></i>
                            </button>
                            <button @click="bulkAction('type', 'delete')" class="text-red-600 hover:text-red-800 text-xs font-bold flex items-center gap-1 transition-colors" title="Hapus Permanen">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto w-full">
                        <table class="w-full min-w-max text-sm font-sans">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-3 py-3 w-10 border-b border-gray-200"></th>
                                    <th class="px-3 py-3 text-left font-bold border-b border-gray-200">Nama Tipe</th>
                                    <th class="px-3 py-3 text-center font-bold border-b border-gray-200">Dihapus</th>
                                    <th class="px-3 py-3 text-center font-bold border-b border-gray-200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody x-show="isLoadingType" class="bg-white divide-y divide-gray-100">
                                <tr><td colspan="4" class="text-center py-6 text-gray-400 text-xs">Memuat data sampah...</td></tr>
                            </tbody>
                            <tbody x-show="!isLoadingType" class="divide-y divide-gray-100 bg-white">
                                <template x-if="types.length === 0">
                                    <tr>
                                        <td colspan="4" class="text-center py-10">
                                            <div class="flex flex-col items-center justify-center">
                                                <i class="fas fa-trash-restore text-3xl text-gray-300 mb-2"></i>
                                                <p class="text-gray-500 font-medium text-xs">Sampah tipe kosong.</p>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <template x-for="t in types" :key="t.id">
                                    <tr class="hover:bg-gray-50 transition duration-150 group">
                                        <td class="px-3 py-3 text-center">
                                            <input type="checkbox" :value="t.id" x-model="selectedTypeIds" class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-4 w-4 cursor-pointer">
                                        </td>
                                        <td class="px-3 py-3 font-semibold text-gray-800" x-text="t.type_name"></td>
                                        
                                        <td class="px-3 py-3 text-center text-gray-500 text-[11px]">
                                            <span x-text="t.deleted_at ? new Date(t.deleted_at).toLocaleString('id-ID', {day:'numeric', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit'}).replace(/\./g, ':') : '-'"></span>
                                        </td>
                                        
                                        <td class="px-3 py-3 text-center">
                                            <div class="flex justify-center gap-2">
                                                <button @click="askRestoreType(t)" class="text-green-600 hover:text-green-800 transition-colors text-base" title="Pulihkan"><i class="fas fa-undo"></i></button>
                                                <button @click="askForceDeleteType(t)" class="text-red-500 hover:text-red-700 transition-colors text-base" title="Hapus Permanen"><i class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

    <div x-show="openClientModal" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            
            <div x-show="openClientModal" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" 
                 @click="openClientModal = false"></div>

            <div x-show="openClientModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="flex items-center justify-between bg-primary px-6 py-4 text-white border-b border-primary/10">
                    <h3 class="text-lg font-bold tracking-wide" x-text="isEditMode ? 'Edit Pelanggan' : 'Tambah Pelanggan Baru'"></h3>
                    <button @click="openClientModal = false" class="text-white/70 hover:text-white transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="px-6 py-6">
                    <div class="grid grid-cols-1 gap-5">
                    <input type="hidden" x-model="formClient.id_client">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama PIC <span class="text-red-500">*</span></label>
                            <input type="text" x-model="formClient.name" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm py-2.5 px-3 border transition-colors" placeholder="Nama orang yang dihubungi">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Usaha (Opsional)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fas fa-building"></i></span>
                                <input type="text" x-model="formClient.business_name" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm py-2.5 pl-10 border transition-colors" placeholder="Contoh: Villa Angker">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No. WhatsApp</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fab fa-whatsapp"></i></span>
                                    <input type="text" x-model="formClient.phone" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm py-2.5 pl-10 border transition-colors" placeholder="081xxxxx">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tipe Pelanggan</label>
                                <select x-model="formClient.client_type_id" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm py-2.5 px-3 border transition-colors cursor-pointer bg-white">
                                    <option value="">-- Pilih Tipe --</option>
                                    <template x-for="t in types" :key="t.id">
                                        <option :value="t.id" x-text="t.type_name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea x-model="formClient.address" rows="2" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm border p-3 transition-colors" placeholder="Jl. Raya Kampus Unud..."></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan (Internal)</label>
                            <textarea x-model="formClient.notes" rows="2" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm border p-3 bg-yellow-50/50 transition-colors" placeholder="Preferensi khusus pelanggan ini..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse gap-2 border-t border-gray-100">
                <button type="button" @click="saveClient()" :disabled="isSaving" 
                        class="inline-flex w-full justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white shadow-md hover:brightness-90 transition-all focus:ring-2 focus:ring-offset-1 sm:w-auto disabled:opacity-70 disabled:cursor-not-allowed">
                    <span x-show="!isSaving"><i class="fas fa-save mr-2 mt-0.5"></i> Simpan Data</span>
                    <span x-show="isSaving"><i class="fas fa-circle-notch fa-spin mr-2 mt-0.5"></i> Menyimpan...</span>
                </button>
                    <button type="button" @click="openClientModal = false" class="mt-2 inline-flex w-full justify-center rounded-lg bg-white border border-gray-300 px-5 py-2.5 text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 transition-colors sm:mt-0 sm:w-auto">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="openTypeModal" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            
            <div x-show="openTypeModal" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" 
                 @click="openTypeModal = false"></div>

            <div x-show="openTypeModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm">
                
                <div class="flex items-center justify-between bg-primary px-6 py-4 text-white border-b border-primary/10">
                    <h3 class="text-lg font-bold tracking-wide" x-text="isEditMode ? 'Edit Tipe' : 'Tambah Tipe Baru'"></h3>
                    <button @click="openTypeModal = false" class="text-white/70 hover:text-white transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="px-6 py-8">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Tipe <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fas fa-tag"></i>
                            </span>
                            <input type="text" x-model="formType.type_name" placeholder="Contoh: Hotel, Villa, Reseller" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm py-3 pl-10 border transition-colors">
                        </div>
                        <p class="mt-2 text-xs text-gray-400">Tipe ini akan muncul di pilihan saat menambah pelanggan.</p>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse gap-2 border-t border-gray-100">
                <button type="button" @click="saveType()" :disabled="isSaving" 
                        class="inline-flex w-full justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white shadow-md hover:brightness-90 transition-all focus:ring-2 focus:ring-offset-1 sm:w-auto disabled:opacity-70 disabled:cursor-not-allowed">
                    <span x-show="!isSaving">Simpan</span>
                    <span x-show="isSaving"><i class="fas fa-circle-notch fa-spin mr-2 mt-0.5"></i> Proses...</span>
                </button>
                    <button type="button" @click="openTypeModal = false" class="mt-2 inline-flex w-full justify-center rounded-lg bg-white border border-gray-300 px-5 py-2.5 text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 transition-colors sm:mt-0 sm:w-auto">
                        Batal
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
                 class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="flex items-center justify-between bg-primary px-4 py-3 text-white">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-store text-sm opacity-80"></i>
                        <h3 class="text-sm font-bold tracking-wide">Detail Pelanggan</h3>
                    </div>
                    <button @click="openDetailModal = false" class="text-white/70 hover:text-white transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-4 bg-gray-50/30">
                    
                    <div class="bg-blue-50/50 rounded p-3 border border-blue-100 mb-3 text-sm shadow-sm">
                        <div class="grid grid-cols-2 gap-x-4 gap-y-2">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Nama PIC</label>
                                <p class="font-bold text-gray-800 truncate" x-text="detailClient.name"></p>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Kontak</label>
                                <div class="flex items-center gap-1">
                                    <i class="fab fa-whatsapp text-green-500 text-xs"></i>
                                    <a :href="'https://wa.me/' + (detailClient.phone ? detailClient.phone.replace(/^0/, '62') : '')" target="_blank" class="text-blue-600 hover:underline font-medium truncate" x-text="detailClient.phone || '-'"></a>
                                </div>
                            </div>
                            
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Usaha</label>
                                <p class="text-gray-800 truncate" x-text="detailClient.business_name || '-'"></p>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Tipe</label>
                                <div><span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800" x-text="detailClient.type_name || 'Umum'"></span></div>
                            </div>

                            <div class="col-span-2 border-t border-blue-100/50 pt-2 mt-1">
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Alamat Pengiriman</label>
                                <p class="text-xs text-gray-600" x-text="detailClient.address || '-'"></p>
                            </div>

                            <div class="col-span-2 mt-1">
                                <div class="bg-yellow-50 border border-yellow-100 rounded p-2 flex gap-2 items-start">
                                    <i class="fas fa-sticky-note text-yellow-500 text-xs mt-0.5"></i>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase leading-none mb-1">Catatan</label>
                                        <p class="text-xs text-gray-700 italic leading-tight" x-text="detailClient.notes || 'Tidak ada catatan khusus'"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3 text-right">
                        <button @click="openDetailModal = false" class="text-xs text-gray-500 hover:text-gray-800 underline">Tutup</button>
                    </div>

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
                        <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-full transition-colors duration-200"
                            :class="bulkModal.action === 'delete' ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-500'">
                            <i x-show="bulkModal.action === 'delete'" class="fas fa-trash-alt text-4xl"></i>
                            <i x-show="bulkModal.action === 'restore'" class="fas fa-undo text-4xl"></i>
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
                                :class="bulkModal.action === 'delete' ? 'bg-red-600 focus:ring-red-600' : 'bg-green-600 focus:ring-green-600'">
                            <span x-text="bulkModal.action === 'delete' ? 'Hapus Permanen' : 'Pulihkan'"></span>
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
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                    class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all">
                    
                    <div class="flex items-center justify-between bg-primary px-5 py-3 text-white">
                        <h3 class="text-lg font-bold tracking-wide" 
                            x-text="deleteTarget.action === 'restore' ? 'Pulihkan Data' : (deleteTarget.action === 'force_delete' ? 'Hapus Permanen' : 'Hapus Data')">
                        </h3>
                        <button @click="showDeleteModal = false" class="text-white/80 hover:text-white transition-colors">
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>

                    <div class="px-6 py-8 text-center flex flex-col items-center">
                        
                        <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full transition-colors duration-200"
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
    <div x-show="toast.show" style="display: none;" class="fixed top-5 right-5 z-[100000] w-full max-w-sm overflow-hidden rounded-lg bg-white shadow-lg border-l-4" :class="toast.type === 'success' ? 'border-green-500' : 'border-red-500'">
        <div class="p-4 flex items-start">
            <div class="flex-shrink-0">
                <i x-show="toast.type === 'success'" class="fas fa-check-circle text-green-500 text-xl"></i>
                <i x-show="toast.type === 'error'" class="fas fa-times-circle text-red-500 text-xl"></i>
            </div>
            <div class="ml-3 w-0 flex-1 pt-0.5">
                <p class="text-sm font-bold text-gray-900" x-text="toast.title"></p>
                <p class="mt-1 text-sm text-gray-500" x-text="toast.message"></p>
            </div>
            <div class="ml-4 flex flex-shrink-0">
                <button @click="toast.show = false" class="inline-flex rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none"><span class="sr-only">Close</span><i class="fas fa-times"></i></button>
            </div>
        </div>
    </div>

</div>

<script src="<?= base_url('js/main/admin/master-data/client.js') ?>"></script>

<?= $this->endSection(); ?>