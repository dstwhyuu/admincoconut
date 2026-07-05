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
             
             <div class="flex flex-row justify-between items-center pt-18 px-4 pb-4 md:pt-24 md:px-6 md:pb-6 lg:p-8 gap-3">
                <div class="min-w-0 flex-1">
                    <h1 class="text-xl md:text-2xl text-primary font-primary font-bold truncate">Manajemen Pelanggan</h1>
                    <p class="text-gray-600 text-[13px] md:text-base mt-0.5 md:mt-0 truncate">Kelola data klien dan tipe pelanggan.</p>
                </div>
                <div class="shrink-0 hidden md:block border border-gray-200 rounded-md px-3 py-2 bg-white text-sm shadow-sm">
                    <?= date('l, d M Y'); ?>
                </div>
            </div>
            <div class="mt-4 md:mt-6 lg:mt-8 px-4 md:px-6 lg:px-8 pb-20 flex flex-col gap-5">
                
                <div class="flex flex-col w-full min-w-0">
        
                    <div class="flex justify-between items-center mb-3">
                        <h1 class="font-bold text-base md:text-lg text-gray-700 flex items-center">
                            <i class="fas fa-users text-base md:text-lg text-primary mr-1.5 md:mr-2"></i> 
                            <span x-text="showClientTrash ? 'Sampah Pelanggan' : 'Daftar Pelanggan'"></span>
                        </h1>
                        
                        <div class="flex items-center gap-2">
                            <button @click="toggleTrashClients()" 
                                :class="showClientTrash ? 'bg-red-50 text-red-600 border-red-100' : 'bg-white border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-primary'"
                                class="w-9 h-9 flex items-center justify-center rounded-md transition-colors shadow-sm border" 
                                title="Sampah Pelanggan">
                                <i class="fas fa-trash-alt text-sm md:text-base"></i>
                            </button>

                            <button @click="openAddClient()" class="h-9 px-3 flex items-center justify-center bg-white border border-gray-200 text-primary hover:bg-primary/5 hover:border-primary/30 rounded-md transition-colors shadow-sm text-xs font-bold gap-1.5" title="Tambah Pelanggan">
                                <i class="fas fa-plus text-[11px]"></i>
                                <span>Pelanggan</span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 mb-4 border-b border-gray-100 pb-2" x-show="!showClientTrash">
                        
                        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 flex-1">
                            <button @click="selectedFilterType = 'all'"
                                    class="px-5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border shrink-0"
                                    :class="selectedFilterType === 'all' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'">
                                Semua
                            </button>
                            <template x-for="t in types" :key="t.id">
                                <button @click="selectedFilterType = t.id"
                                        class="px-5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border shrink-0"
                                        :class="selectedFilterType === t.id ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'"
                                        x-text="t.type_name">
                                </button>
                            </template>

                            <button @click="openAddType()" 
                                    class="w-8 h-8 bg-white border border-gray-200 text-gray-500 hover:text-primary hover:bg-primary/5 rounded-full text-xs font-bold flex items-center justify-center shrink-0 shadow-sm" 
                                    title="Tambah Tipe Baru">
                                <i class="fas fa-plus text-[10px]"></i>
                            </button>
                        </div>

                        <div class="flex items-center shrink-0 pl-2 border-l border-gray-200">
                            <button @click="openManageTypeModal = true" class="w-9 h-9 flex items-center justify-center bg-white border border-gray-200 text-gray-500 hover:text-primary hover:bg-gray-50 rounded-md transition-colors shadow-sm" title="Pengaturan Tipe Pelanggan">
                                <i class="fas fa-cog text-sm md:text-base"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="relative group">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                            <input type="text" x-model="searchQuery" placeholder="Cari nama orang atau usaha..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 text-sm outline-none transition-all">
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md overflow-hidden mt-4 border border-gray-100 relative">
                
            <div x-show="!showClientTrash">
                    
                    <div class="hidden md:block overflow-x-auto w-full">
                        <table class="w-full min-w-max text-sm font-sans">
                            <thead class="bg-primary text-white sticky top-0 z-10">
                                <tr>
                                    <th class="px-4 py-3 text-center w-16 font-bold tracking-wide">No</th>
                                    <th class="px-4 py-3 text-left font-bold tracking-wide">Nama Usaha</th>
                                    <th class="px-4 py-3 text-left font-bold tracking-wide">Nama PIC</th>
                                    <th class="px-4 py-3 text-left font-bold tracking-wide w-48">Kontak</th>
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
                                            <div class="flex items-center text-sm font-bold text-gray-900">
                                                <i class="fas fa-building mr-2 text-gray-400"></i>
                                                <span x-text="c.business_name || '-'"></span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm" :class="c.name ? 'font-medium text-gray-600' : 'font-medium text-gray-400'" x-text="c.name || '(-)'"></span>                                        
                                    </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <template x-if="c.phone">
                                                <a :href="'https://wa.me/' + c.phone.replace(/[^0-9]/g, '')" target="_blank" 
                                                class="text-sm font-bold text-emerald-700 hover:text-emerald-700 hover:underline transition-all" 
                                                x-text="c.phone" title="Chat WhatsApp"></a>
                                            </template>
                                            <template x-if="!c.phone">
                                                <span class="text-sm font-medium text-gray-400">(-)</span>
                                            </template>
                                        </td>

                                        <td class="px-4 py-3 text-center text-gray-600 font-medium text-sm" x-text="c.type_name || '-'"></td>

                                        <td class="px-4 py-3 text-center">
                                            <div class="flex justify-center gap-2">
                                                <button @click="openDetail(c.id_client)" class="w-9 h-9 flex items-center justify-center bg-primary hover:brightness-75 text-white rounded-md shadow-sm transition-all" title="Detail Pelanggan"><i class="fas fa-eye"></i></button>
                                                <button @click="openEditClient(c)" class="w-9 h-9 flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white rounded-md shadow-sm transition-colors" title="Edit"><i class="fas fa-pen"></i></button>
                                                <button @click="askDeleteClient(c)" class="w-9 h-9 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-md shadow-sm transition-colors" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                        
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="block md:hidden w-full bg-gray-50/30">
                        
                        <div x-show="isLoadingClient" class="p-4 space-y-4">
                            <template x-for="i in 3">
                                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 animate-pulse">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <div class="h-4 bg-gray-200 rounded w-32 mb-2"></div>
                                            <div class="h-3 bg-gray-200 rounded w-24"></div>
                                        </div>
                                        <div class="h-5 bg-gray-200 rounded w-16"></div>
                                    </div>
                                    <div class="h-10 bg-gray-200 rounded-lg w-full mt-4"></div>
                                </div>
                            </template>
                        </div>

                        <div x-show="!isLoadingClient" class="p-4 space-y-4">
                            <template x-if="filteredClients.length === 0">
                                <div class="text-center py-10 bg-white rounded-xl border border-gray-100 shadow-sm">
                                    <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Data Kosong" class="w-32 h-auto mx-auto mb-3 opacity-90">
                                    <h4 class="text-gray-700 font-bold text-base mb-1">Data Pelanggan Kosong!</h4>
                                    <p class="text-gray-500 font-medium text-xs">Belum ada data pelanggan.</p>
                                </div>
                            </template>

                            <template x-for="(c, index) in paginatedClients" :key="c.id_client">
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 relative overflow-hidden transition-all active:scale-[0.98]">
                                    
                                    <div class="absolute top-0 left-0 bg-primary/10 text-primary text-[10px] font-bold px-2 py-1 rounded-br-lg" x-text="'#' + (index + 1 + (currentPage - 1) * itemsPerPage)"></div>
                                    
                                    <div class="flex justify-between items-start mt-1.5 mb-2.5">
                                    <div class="flex flex-col pr-2 min-w-0 flex-1">
                                        <div class="text-[13px] sm:text-sm font-bold text-gray-900 leading-tight">
                                            <span class="truncate" x-text="c.business_name || '-'"></span>
                                        </div>
                                        
                                        <div class="flex items-center text-[11px] mt-1 leading-none">
                                            <i class="fas fa-user mr-1.5 text-gray-400 text-[9px] shrink-0"></i>
                                            <span class="truncate font-medium" 
                                                :class="c.name ? 'text-gray-600' : 'text-gray-400'" 
                                                x-text="c.name || '(-)'"></span>
                                        </div>
                                    </div>
                                        <span class="inline-flex px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-50 text-blue-600 whitespace-nowrap" x-text="c.type_name || 'Umum'"></span>
                                    </div>

                                    <div class="flex justify-between items-center pt-2.5 border-t border-gray-50 mt-1">
                                        
                                    <template x-if="c.phone">
                                        <a :href="'https://wa.me/' + c.phone.replace(/[^0-9]/g, '')" target="_blank" 
                                        class="text-xs font-bold text-emerald-600 hover:underline transition-all" 
                                        x-text="c.phone" title="Chat WhatsApp"></a>
                                    </template>
                                    <template x-if="!c.phone">
                                        <span class="text-xs font-medium text-gray-600">(-)</span>
                                    </template>
                                        
                                        <div class="flex gap-2">
                                            <button @click="openDetail(c.id_client)" class="w-7 h-7 flex items-center justify-center bg-primary text-white rounded-md shadow-sm active:bg-primary/80"><i class="fas fa-eye text-[10px]"></i></button>
                                            <button @click="openEditClient(c)" class="w-7 h-7 flex items-center justify-center bg-yellow-500 text-white rounded-md shadow-sm active:bg-yellow-600"><i class="fas fa-pen text-[10px]"></i></button>
                                            <button @click="askDeleteClient(c)" class="w-7 h-7 flex items-center justify-center bg-red-500 text-white rounded-md shadow-sm active:bg-red-600"><i class="fas fa-trash text-[10px]"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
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

                    <div class="hidden md:block overflow-x-auto w-full">
                        <table class="w-full min-w-max text-sm font-sans">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 w-12 border-b border-gray-200"></th> 
                                    <th class="px-4 py-3 text-left font-bold border-b border-gray-200">Info Pelanggan</th>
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

                    <div class="block md:hidden w-full bg-gray-50/30 p-4 space-y-3">
                        
                        <div x-show="isLoadingClient" class="text-center py-6 text-gray-400 text-xs">Memuat data sampah...</div>

                        <div x-show="!isLoadingClient">
                            <template x-if="filteredClients.length === 0">
                                <div class="text-center py-10 bg-white rounded-xl border border-gray-100 shadow-sm">
                                    <i class="fas fa-trash-restore text-3xl text-gray-300 mb-2"></i>
                                    <p class="text-gray-500 font-medium text-xs">Tempat sampah kosong.</p>
                                </div>
                            </template>

                            <div class="space-y-3">
                                <template x-for="c in paginatedClients" :key="c.id_client">
                                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 relative opacity-80 grayscale hover:grayscale-0 hover:opacity-100 transition-all">
                                        
                                        <div class="flex items-start gap-3">
                                            <div class="pt-1">
                                                <input type="checkbox" :value="c.id_client" x-model="selectedClientIds" class="rounded border-gray-300 text-red-500 focus:ring-red-400 h-5 w-5 cursor-pointer">
                                            </div>
                                            
                                            <div class="flex-1 min-w-0">
                                                <div class="flex justify-between items-start">
                                                    <div class="flex flex-col pr-2">
                                                        <span class="text-sm font-bold text-gray-900 truncate" x-text="c.name"></span>
                                                        <div class="flex items-center text-[11px] text-gray-500 mt-0.5">
                                                            <i class="fas fa-building mr-1.5 text-gray-400"></i>
                                                            <span class="truncate max-w-[120px]" x-text="c.business_name || '-'"></span>
                                                        </div>
                                                    </div>
                                                    <span class="inline-flex px-1.5 py-0.5 rounded text-[9px] font-bold bg-gray-100 text-gray-600 whitespace-nowrap" x-text="c.type_name || 'Umum'"></span>
                                                </div>
                                                
                                                <div class="mt-2 text-[10px] text-gray-400 flex items-center">
                                                    <i class="fas fa-clock mr-1"></i> Dihapus: <span class="ml-1" x-text="c.deleted_at ? new Date(c.deleted_at).toLocaleString('id-ID', {day:'numeric', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit'}).replace(/\./g, ':') : '-'"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex justify-end gap-2 pt-3 border-t border-gray-50 mt-3">
                                            <button @click="askRestoreClient(c)" class="px-3 py-1.5 bg-green-50 text-green-700 rounded-lg text-xs font-bold flex items-center gap-1.5 active:bg-green-100">
                                                <i class="fas fa-undo"></i> Pulihkan
                                            </button>
                                            <button @click="askForceDeleteClient(c)" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-bold flex items-center gap-1.5 active:bg-red-100">
                                                <i class="fas fa-trash-alt"></i> Musnahkan
                                            </button>
                                        </div>

                                    </div>
                                </template>
                            </div>
                        </div>
                </div> <div class="px-5 py-4 border-t border-gray-100 bg-white flex items-center justify-between sticky bottom-0 z-20">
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

        <div x-show="openManageTypeModal" style="display: none; z-index: 9995;" class="fixed inset-0 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="openManageTypeModal = false"></div>
        
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="openManageTypeModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                 class="relative w-full max-w-2xl transform overflow-hidden rounded-xl bg-gray-50 text-left shadow-2xl transition-all border border-gray-100 flex flex-col max-h-[85vh]">
                
                 <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 bg-white shrink-0">
                    <h3 class="font-bold text-lg text-gray-800 flex items-center">
                        <i class="fas fa-tags text-primary mr-2"></i> 
                        <span x-text="showTypeTrash ? 'Sampah Tipe' : 'Daftar Tipe'"></span>
                    </h3>
                    <div class="flex items-center gap-2">
                        <button @click="toggleTrashTypes()" :class="showTypeTrash ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-white border border-gray-200 text-gray-500 hover:text-primary hover:bg-gray-50'" class="w-8 h-8 flex items-center justify-center rounded-md transition-colors shadow-sm" title="Sampah Tipe">
                            <i class="fas fa-trash-alt text-sm"></i>
                        </button>
                        <div class="w-px h-6 bg-gray-200 mx-1"></div>
                        <button @click="openManageTypeModal = false" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-all">
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>
                </div>

                <div class="p-5 overflow-y-auto w-full no-scrollbar">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 relative overflow-hidden w-full">
                        
                        <div x-show="!showTypeTrash">
                            <div class="overflow-x-auto w-full">
                                <table class="w-full min-w-max font-sans">
                                    <thead class="bg-gray-50 text-gray-700 text-xs uppercase border-b border-gray-200">
                                        <tr>
                                            <th class="px-4 py-3 text-left font-bold tracking-wide">Nama Tipe</th>
                                            <th class="px-4 py-3 text-center w-24 font-bold tracking-wide">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody x-show="!isLoadingType" class="divide-y divide-gray-100 bg-white text-sm">
                                        <template x-if="types.length === 0">
                                            <tr>
                                                <td colspan="2" class="text-center py-8">
                                                    <div class="flex flex-col items-center justify-center">
                                                        <h4 class="text-gray-500 font-bold text-sm mb-1">Belum ada tipe ditambahkan</h4>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                        <template x-for="t in types" :key="t.id">
                                            <tr class="hover:bg-gray-50 transition duration-150">
                                                <td class="px-4 py-3 font-semibold text-gray-700" x-text="t.type_name"></td>
                                                <td class="px-4 py-3 text-center">
                                                    <div class="flex justify-center gap-2">
                                                        <button @click="openEditType(t)" class="w-8 h-8 flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white rounded-md shadow-sm"><i class="fas fa-pen text-xs"></i></button>
                                                        <button @click="askDeleteType(t)" class="w-8 h-8 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-md shadow-sm"><i class="fas fa-trash text-xs"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div x-show="showTypeTrash" style="display: none;" class="w-full">
                            <div class="px-4 py-3 flex items-center justify-between border-b bg-rose-50/30 border-rose-50">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-gray-700">Pilih Data Sampah</span>
                                </div>
                            </div>
                            <div class="overflow-x-auto w-full">
                                <table class="w-full min-w-max font-sans">
                                    <thead class="bg-gray-50 text-gray-700 text-xs uppercase border-b border-gray-200">
                                        <tr>
                                            <th class="px-4 py-3 text-left font-bold">Tipe Pelanggan</th>
                                            <th class="px-4 py-3 text-center font-bold w-20">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody x-show="!isLoadingType" class="divide-y divide-gray-100 bg-white text-sm">
                                        <template x-if="types.length === 0">
                                            <tr>
                                                <td colspan="2" class="text-center py-8">
                                                    <p class="text-gray-500 font-medium text-xs">Sampah tipe kosong.</p>
                                                </td>
                                            </tr>
                                        </template>
                                        <template x-for="t in types" :key="t.id">
                                            <tr class="hover:bg-gray-50 transition duration-150 group">
                                                <td class="px-4 py-3 font-semibold text-gray-800" x-text="t.type_name"></td>
                                                <td class="px-4 py-3 text-center">
                                                    <div class="flex justify-center gap-2">
                                                        <button @click="askRestoreType(t)" class="w-7 h-7 flex items-center justify-center bg-green-50 text-green-600 rounded shadow-sm"><i class="fas fa-undo text-xs"></i></button>
                                                        <button @click="askForceDeleteType(t)" class="w-7 h-7 flex items-center justify-center bg-red-50 text-red-500 rounded shadow-sm"><i class="fas fa-trash-alt text-xs"></i></button>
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

    <div x-show="openClientModal" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            
            <div x-show="openClientModal" x-transition.opacity.duration.300ms class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" @click="openClientModal = false"></div>

            <div x-show="openClientModal" x-transition.duration.300ms
                 class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                
                <div class="flex items-center justify-between bg-primary px-5 py-3 text-white border-b border-primary/10">
                    <h3 class="text-base font-bold tracking-wide" x-text="isEditMode ? 'Edit Pelanggan' : 'Tambah Pelanggan'"></h3>
                    <button @click="openClientModal = false" class="text-white/70 hover:text-white transition-colors"><i class="fas fa-times"></i></button>
                </div>

                <div class="px-5 py-4">
                    <div class="grid grid-cols-1 gap-3">
                        <input type="hidden" x-model="formClient.id_client">
                        
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Nama Usaha <span class="text-red-500 font-bold">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 text-gray-400">
                                    <i class="fas fa-building text-xs"></i>
                                </span>
                                <input type="text" x-model="formClient.business_name" 
                                       class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm py-1.5 pl-8 border transition-colors" 
                                       placeholder="Contoh: Villa Angker / Hotel Merdeka" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Nama PIC <span class="text-gray-400 font-normal text-[11px]">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 text-gray-400">
                                    <i class="fas fa-user text-xs"></i>
                                </span>
                                <input type="text" x-model="formClient.name" 
                                       class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm py-1.5 pl-8 border transition-colors" 
                                       placeholder="Nama orang yang bisa dihubungi">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    WhatsApp <span class="text-gray-400 font-normal text-[11px]">(Opsional)</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 text-gray-400">
                                        <i class="fab fa-whatsapp text-xs"></i>
                                    </span>
                                    <input type="text" x-model="formClient.phone" 
                                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm py-1.5 pl-8 border transition-colors" 
                                           placeholder="081xxxxx">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Tipe <span class="text-red-500 font-bold">*</span>
                                </label>
                                <div class="relative" x-data="{ openDropdown: false }" @click.outside="openDropdown = false">
                                    <button type="button" @click="openDropdown = !openDropdown" 
                                            class="w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-2.5 pr-7 py-1.5 text-left cursor-pointer focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary text-sm transition-colors h-[34px]"
                                            :class="openDropdown ? 'ring-1 ring-primary border-primary' : ''">
                                        <span class="block truncate text-xs sm:text-sm mt-0.5" 
                                              x-text="formClient.client_type_id ? (types.find(t => t.id == formClient.client_type_id)?.type_name || '- Pilih Tipe -') : '- Pilih Tipe -'"
                                              :class="!formClient.client_type_id ? 'text-gray-400' : 'text-gray-900 font-bold'">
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
                                         class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-sm ring-1 ring-black ring-opacity-5 overflow-auto border border-gray-100"
                                         style="display: none;">
                                        
                                        <template x-for="t in types" :key="t.id">
                                            <div @click="formClient.client_type_id = t.id; openDropdown = false"
                                                 class="cursor-pointer select-none relative py-2 pl-3 pr-8 hover:bg-primary/5 transition-colors group"
                                                 :class="formClient.client_type_id == t.id ? 'bg-primary/5 text-primary' : 'text-gray-700'">
                                                <span class="block truncate text-xs group-hover:translate-x-1 transition-transform" 
                                                      :class="formClient.client_type_id == t.id ? 'font-bold' : 'font-medium'"
                                                      x-text="t.type_name"></span>
                                                <span x-show="formClient.client_type_id == t.id" class="absolute inset-y-0 right-0 flex items-center pr-3 text-primary">
                                                    <i class="fas fa-check text-xs"></i>
                                                </span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Alamat Lengkap <span class="text-gray-400 font-normal text-[11px]">(Opsional)</span>
                            </label>
                            <textarea x-model="formClient.address" rows="2" 
                                      class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm border py-1.5 px-2.5 transition-colors" 
                                      placeholder="Jl. Raya Kuta No. XX..."></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Catatan <span class="text-gray-400 font-normal text-[11px]">(Opsional)</span>
                            </label>
                            <textarea x-model="formClient.notes" rows="2" 
                                      class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm border py-1.5 px-2.5 bg-yellow-50/30 transition-colors" 
                                      placeholder="Catatan tambahan mengenai klien ini..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-5 py-3 sm:flex sm:flex-row-reverse gap-2 border-t border-gray-100">
                    <button type="button" @click="saveClient()" :disabled="isSaving" class="inline-flex w-full justify-center rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white shadow-md hover:brightness-90 transition-all focus:ring-2 sm:w-auto disabled:opacity-70">
                        <span x-show="!isSaving"><i class="fas fa-save mr-1.5"></i> Simpan</span>
                        <span x-show="isSaving"><i class="fas fa-circle-notch fa-spin mr-1.5"></i> Proses...</span>
                    </button>
                    <button type="button" @click="openClientModal = false" class="mt-2 inline-flex w-full justify-center rounded-lg bg-white border border-gray-300 px-4 py-2 text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 transition-colors sm:mt-0 sm:w-auto">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="openTypeModal" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
        <div x-show="openTypeModal" x-transition.opacity.duration.300ms class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="openTypeModal = false"></div>
        
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="openTypeModal" x-transition.duration.300ms
                 class="relative bg-white rounded-lg shadow-xl w-full max-w-md overflow-hidden transform transition-all z-10">
                
                <div class="bg-primary px-6 py-4 flex justify-between items-center text-white">
                    <h3 class="text-lg font-bold" x-text="isEditMode ? 'Edit Tipe' : 'Tambah Tipe'"></h3>                            
                    <button @click="openTypeModal = false" class="text-white hover:text-gray-200 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="p-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Tipe <span class="text-red-500">*</span></label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-tags text-gray-400"></i>
                        </div>
                        <input type="text" x-model="formType.type_name" 
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary sm:text-sm transition-colors" 
                            placeholder="Contoh: Reseller">
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" @click="openTypeModal = false" 
                        class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm transition-colors">
                        Batal
                    </button>
                    <button type="button" @click="saveType()" :disabled="isSaving"
                            class="px-4 py-2 bg-primary text-white rounded-md text-sm font-bold shadow hover:bg-primary/90 transition-colors disabled:opacity-70 disabled:cursor-not-allowed">
                        <span x-show="!isSaving">Simpan</span>
                        <span x-show="isSaving"><i class="fas fa-circle-notch fa-spin mr-1"></i> Menyimpan...</span>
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
    <div x-show="bulkModal.show" style="display: none;" class="fixed inset-0 z-[100000] overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" x-show="bulkModal.show" x-transition.opacity @click="bulkModal.show = false"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="bulkModal.show" x-transition.duration.300ms
                 class="relative w-full max-w-sm transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all">

                <div class="flex items-center justify-between bg-primary px-5 py-3 text-white">
                    <h3 class="text-base font-bold tracking-wide" x-text="bulkModal.action === 'delete' ? 'Hapus Massal' : 'Pulihkan Massal'"></h3>
                    <button @click="bulkModal.show = false" class="text-white/70 hover:text-white"><i class="fas fa-times"></i></button>
                </div>

                <div class="px-5 py-6 flex flex-col items-center text-center">
                    <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full"
                         :class="bulkModal.action === 'delete' ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-500'">
                        <i class="text-3xl" :class="bulkModal.action === 'delete' ? 'fas fa-trash-alt' : 'fas fa-undo'"></i>
                    </div>

                    <p class="text-gray-700 text-base font-medium">
                        Yakin ingin <span x-text="bulkModal.action === 'delete' ? 'memusnahkan' : 'memulihkan'"></span> <br>
                        <span class="text-lg font-bold text-gray-900" x-text="bulkModal.count + ' data terpilih'"></span>?
                    </p>

                    <div class="mt-3 min-h-[24px]">
                        <div x-show="bulkModal.action === 'delete'" class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-600 border border-red-200">
                            <i class="fas fa-exclamation-triangle"></i> Permanen (Tidak bisa dibatalkan)
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-center gap-2 pb-6 px-5">
                    <button type="button" @click="bulkModal.show = false" class="flex-1 rounded-lg border border-gray-300 bg-white py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="button" @click="executeBulkAction()" class="flex-1 rounded-lg py-2 text-sm font-semibold text-white shadow-md transition-all hover:brightness-90"
                            :class="bulkModal.action === 'delete' ? 'bg-red-600' : 'bg-green-600'">
                        <span x-text="bulkModal.action === 'delete' ? 'Ya, Hapus' : 'Ya, Pulihkan'"></span>
                    </button>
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
            class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"
            @click="showDeleteModal = false"></div>

        <div class="fixed inset-0 z-[99999] w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center">
                
                <div x-show="showDeleteModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                    class="relative w-full max-w-xs sm:max-w-sm transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all">
                    
                    <div class="flex items-center justify-between bg-primary px-4 py-2.5 text-white">
                        <h3 class="text-sm sm:text-base font-bold tracking-wide" 
                            x-text="deleteTarget.action === 'restore' ? 'Pulihkan Data' : (deleteTarget.action === 'force_delete' ? 'Hapus Permanen' : 'Hapus Data')">
                        </h3>
                        <button @click="showDeleteModal = false" class="text-white/80 hover:text-white transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="px-4 py-5 text-center flex flex-col items-center">
                        
                        <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-full transition-colors duration-200"
                            :class="{
                                'bg-red-50 text-red-500': deleteTarget.action !== 'restore',
                                'bg-green-50 text-green-500': deleteTarget.action === 'restore'
                            }">
                            <i x-show="deleteTarget.action === 'restore'" class="fas fa-undo text-2xl"></i>
                            <i x-show="deleteTarget.action !== 'restore'" class="fas fa-trash-alt text-2xl"></i>
                        </div>

                        <p class="text-gray-700 text-sm sm:text-base font-medium leading-snug">
                            Yakin ingin <span x-text="deleteTarget.action === 'restore' ? 'memulihkan' : 'menghapus'"></span>
                            <br>
                            <span class="font-bold text-gray-900" x-text="deleteTarget.name"></span>?
                        </p>

                        <div class="mt-2 text-[11px] sm:text-xs min-h-[20px]">
                            <template x-if="deleteTarget.action === 'force_delete'">
                                <div class="inline-flex items-center px-2 py-1 rounded-md bg-red-100 border border-red-200 text-red-700 font-bold text-[10px] sm:text-xs">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Permanen
                                </div>
                            </template>
                            <template x-if="deleteTarget.action !== 'force_delete'">
                                <span class="text-gray-400 text-xs">Bisa dibatalkan nanti.</span>
                            </template>
                        </div>
                    </div>

                    <div class="flex justify-center gap-2 bg-gray-50 px-4 py-3 border-t border-gray-100">
                        <button @click="showDeleteModal = false" type="button" 
                                class="flex-1 rounded-lg border border-gray-300 bg-white py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                            Batal
                        </button>

                        <button @click="confirmDelete()" type="button" 
                                :class="deleteTarget.action === 'restore' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'"
                                class="flex-1 rounded-lg py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-white shadow-md transition-all hover:shadow-lg focus:ring-2 focus:ring-offset-1"
                                x-text="deleteTarget.action === 'restore' ? 'Pulihkan' : (deleteTarget.action === 'force_delete' ? 'Musnahkan' : 'Hapus')">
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