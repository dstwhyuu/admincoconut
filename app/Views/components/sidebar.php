<?php
$menu = [
    ['uri' => 'admin/dashboard', 'icon' => 'fas fa-home', 'label' => 'Dashboard'],
    ['uri' => 'admin/client', 'icon' => 'fas fa-users', 'label' => 'My Client'],
    ['uri' => 'admin/product', 'icon' => 'fas fa-box', 'label' => 'My Product'],
    ['uri' => 'admin/order', 'icon' => 'fas fa-file-invoice-dollar', 'label' => 'Order / Booking'],
    ['uri' => 'admin/laporan', 'icon' => 'fas fa-chart-line', 'label' => 'Laporan'],
];

$current_uri = uri_string();

if (!function_exists('is_active')) {
    function is_active($current_uri, $uri)
    {
        return strpos($current_uri, $uri) !== false;
    }
}
?>

<div class="hidden lg:flex lg:w-75 bg-white shadow-md h-screen sticky top-0 flex-shrink-0">
    <div class="w-full flex flex-col justify-between p-4">
        
        <div>
            <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center justify-center space-x-2 py-4">
                <img src="<?= base_url('images/logo/logo.png') ?>" alt="Bali Coconut Art" class="w-15 h-15 object-contain">
                <span class="font-primary font-extrabold text-gray-700 text-lg leading-tight text-center">Bali Coconut Art</span>
            </a>

            <ul class="flex flex-col w-full space-y-1 font-secondary overflow-y-auto mt-4">
                <?php foreach ($menu as $item): ?>
                    <?php if ((($item['type'] ?? 'link') === 'dropdown') && !empty($item['children'])): ?>
                        <?php
                        $childUris = is_array($item['children']) ? array_column($item['children'], 'uri') : [];
                        $is_open = in_array($current_uri, $childUris) ? '1' : 'null';
                        ?>
                        <li x-data="{ dropDown: <?= $is_open ?> }" x-init="dropDown = <?= $is_open ?>">
                            <button @click="dropDown === 1 ? dropDown = null : dropDown = 1"
                                type="button"
                                class="w-full py-4 px-6 flex justify-between items-center hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= $is_open === '1' ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                                <div class="flex items-center space-x-3">
                                    <i class="<?= $item['icon'] ?> text-primary text-xl w-6 text-center"></i>
                                    <span><?= esc($item['label']) ?></span>
                                </div>
                                <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300" :style="dropDown === 1 ? 'transform: rotate(180deg);' : ''"></i>
                            </button>
                            <ul x-cloak x-show="dropDown === 1" x-transition class="pl-12 space-y-1 mt-1">
                                <?php foreach ($item['children'] as $c): ?>
                                    <li>
                                        <a href="<?= base_url($c['uri']) ?>"
                                            class="w-full p-3 flex items-center rounded-md hover:bg-secondary <?= is_active($current_uri, $c['uri']) ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500 hover:text-gray-800' ?>">
                                            <i class="<?= $c['icon'] ?> mr-2 text-primary w-5 text-center"></i>
                                            <span class="text-sm"><?= esc($c['label']) ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?= base_url($item['uri']) ?>"
                                class="w-full py-4 px-6 flex items-center space-x-3 hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= is_active($current_uri, $item['uri']) ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                                <i class="<?= $item['icon'] ?> text-primary text-xl w-6 text-center"></i>
                                <span><?= esc($item['label']) ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>

        <div x-data="approvalApp()" x-init="initApproval()" class="flex items-center justify-between p-4 gap-2 border-t border-gray-100">   
            
            <div class="flex space-x-2 lg:space-x-3 items-center min-w-0 flex-1">
                <div class="flex items-center justify-center aspect-square p-2 lg:p-3 bg-gray-200 rounded-full flex-shrink-0">
                    <i class="fas fa-user text-gray-600 text-xs lg:text-sm"></i>
                </div>
                <div class="flex flex-col justify-center min-w-0 flex-1">
                    <?php $nama = session()->get('nama_lengkap') ?? session()->get('nama') ?? 'Admin'; ?>
                    <span title="<?= esc($nama) ?>" class="font-secondary font-semibold text-xs lg:text-sm text-gray-700 truncate">
                        <?= esc($nama) ?>
                    </span>
                    <span class="text-gray-400 text-[10px] lg:text-xs capitalize truncate">
                        Administrator
                    </span>
                </div>
            </div>

            <div x-data="{ isAccMenuOpen: false }" class="relative flex-shrink-0">
                <button @click="isAccMenuOpen = !isAccMenuOpen" type="button"
                    class="flex items-center justify-center w-7 h-7 lg:w-8 lg:h-8 hover:bg-gray-200 rounded-md cursor-pointer transition-colors duration-300 ease-in-out">
                    <i class="fas fa-ellipsis text-gray-600 text-xs lg:text-sm"></i>
                </button>

                <div x-show="isAccMenuOpen" @click.away="isAccMenuOpen = false" x-transition
                    class="absolute bottom-12 lg:bottom-14 right-0 w-48 lg:w-56 bg-white shadow-lg rounded-md z-50 overflow-hidden border border-gray-100" style="display: none;">
                    
                    <button @click="openModal(); isAccMenuOpen = false" 
                        class="flex items-center justify-between w-full px-4 py-3 hover:bg-blue-50 transition-colors duration-200">
                        <div class="flex items-center">
                            <i class="fas fa-user-shield text-blue-500 mr-3 text-sm"></i>
                            <span class="text-gray-700 font-medium text-sm">Persetujuan Akun</span>
                        </div>
                        <span x-show="pendingCount > 0" x-text="pendingCount" style="display: none;" 
                            class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full animate-pulse">
                        </span>
                    </button>

                    <div class="h-px bg-gray-100 w-full"></div>

                    <a href="<?= base_url('logout') ?>"
                        class="flex items-center px-4 py-3 hover:bg-red-50 transition-colors duration-200">
                        <i class="fas fa-sign-out-alt text-red-500 mr-3 text-sm"></i>
                        <span class="text-gray-700 font-medium text-sm">Logout</span>
                    </a>
                </div>
            </div>

            <template x-teleport="body">
                <div x-show="showToast" style="display: none;"
                    class="fixed top-5 right-5 z-[10000] flex items-start w-full max-w-sm p-4 bg-white rounded-md shadow-xl border-l-[6px]"
                    :class="toastType === 'success' ? 'border-green-500' : 'border-red-500'"
                    x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 translate-x-10"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    x-transition:leave="transition ease-in duration-200 transform"
                    x-transition:leave-start="opacity-100 translate-x-0"
                    x-transition:leave-end="opacity-0 translate-x-10">

                    <div class="inline-flex items-center justify-center flex-shrink-0 w-6 h-6 mt-0.5 rounded-full"
                        :class="toastType === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'">
                        <i class="fas text-xs" :class="toastType === 'success' ? 'fa-check' : 'fa-times'"></i>
                    </div>
                    
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-[15px] font-bold text-gray-800 leading-tight" 
                           x-text="toastType === 'success' ? 'Success' : 'Error'"></p>
                        <p class="mt-0.5 text-[13px] text-gray-500 leading-snug" 
                           x-text="toastMessage"></p>
                    </div>
                    
                    <div class="ml-4 flex-shrink-0 flex">
                        <button @click="showToast = false" class="inline-flex text-gray-400 hover:text-gray-600 focus:outline-none transition-colors">
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>
                </div>
            </template>
            
            <template x-teleport="body">
                <div x-show="isModalOpen" style="display: none;" 
                    class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black/40 backdrop-blur-sm"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0">
                    
                    <div class="relative w-full max-w-2xl p-4 md:p-6" @click.away="closeModal()">
                        <div class="relative bg-white rounded-2xl shadow-2xl overflow-hidden">
                            
                            <div class="flex items-center justify-between p-5 bg-primary">
                                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                    <i class="fas fa-users-cog"></i>
                                    Persetujuan Akun Baru
                                </h3>
                                <button @click="closeModal()" type="button" class="text-white/80 bg-transparent hover:bg-white/20 hover:text-white rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center transition-colors">
                                    <i class="fas fa-times text-lg"></i>
                                </button>
                            </div>

                            <div class="p-6">
                                <div x-show="loading" class="flex justify-center items-center py-12">
                                    <i class="fas fa-circle-notch fa-spin text-4xl text-primary"></i>
                                </div>

                                <div x-show="!loading && pendingUsers.length === 0" style="display: none;" class="flex flex-col items-center justify-center py-8">
                                    <img src="<?= base_url('images/illustration/nodata.png') ?>" alt="Tidak ada data" class="w-48 md:w-56 h-auto mb-4 opacity-90 hover:scale-105 transition-transform duration-300">
                                    <h4 class="text-gray-700 font-bold text-lg mb-1">Semua Beres!</h4>
                                    <p class="text-gray-500 font-medium text-sm text-center">Tidak ada pendaftaran akun yang tertunda saat ini.</p>
                                </div>

                                <div x-show="!loading && pendingUsers.length > 0" style="display: none;" class="overflow-x-auto rounded-xl border border-gray-200">
                                    <table class="w-full text-sm text-left text-gray-500">
                                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                                            <tr>
                                                <th scope="col" class="px-6 py-3">Nama Pendaftar</th>
                                                <th scope="col" class="px-6 py-3">Email</th>
                                                <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <template x-for="user in pendingUsers" :key="user.id">
                                        <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                                            
                                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap" x-text="user.name || 'Tanpa Nama'"></td>
                                            <td class="px-6 py-4" x-text="user.email"></td>
                                            
                                            <td class="px-6 py-4 flex flex-row justify-center gap-2">
                                                <button type="button" @click="actionUser(user.id, 'approve')" title="Setujui Akun" 
                                                    class="w-8 h-8 flex items-center justify-center text-sm text-white bg-green-500 rounded-lg hover:bg-green-600 hover:shadow-md transition-all active:scale-90">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                
                                                <button type="button" @click="actionUser(user.id, 'reject')" title="Tolak & Hapus Akun" 
                                                    class="w-8 h-8 flex items-center justify-center text-sm text-white bg-red-500 rounded-lg hover:bg-red-600 hover:shadow-md transition-all active:scale-90">
                                                    <i class="fas fa-times"></i>
                                                </button>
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
            </template>

        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('approvalApp', () => ({
        isModalOpen: false,
        loading: false,
        pendingUsers: [],
        pendingCount: 0,
        csrfToken: '<?= csrf_hash() ?>', 

        toastMessage: '',
        toastType: 'success', 
        showToast: false,

        showNotification(message, type = 'success') {
            this.toastMessage = message;
            this.toastType = type;
            this.showToast = true;
            setTimeout(() => { this.showToast = false; }, 3000);
        },

        initApproval() {
            this.fetchPending();
        },

        openModal() {
            this.isModalOpen = true;
            this.fetchPending(); 
        },

        closeModal() {
            this.isModalOpen = false;
        },

        async fetchPending() {
            this.loading = true;
            try {
                const res = await fetch('/admin/users/pending');
                const result = await res.json();
                if (result.success) {
                    this.pendingUsers = result.data;
                    this.pendingCount = this.pendingUsers.length;
                }
            } catch (e) {
                console.error("Gagal memuat data pendaftar:", e);
            } finally {
                this.loading = false;
            }
        },

        async actionUser(id, actionType) {
            // Confirm popup dihilangkan sesuai request
            this.loading = true; 
            
            try {
                let form = new FormData();
                let csrfInput = document.querySelector('input[name="csrf_test_name"]');
                form.append('csrf_test_name', csrfInput ? csrfInput.value : this.csrfToken);

                const res = await fetch(`/admin/users/${actionType}/${id}`, {
                    method: 'POST',
                    body: form,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                
                const result = await res.json();
                
                if (result.csrf_token) {
                    this.csrfToken = result.csrf_token;
                    document.querySelectorAll('input[name="csrf_test_name"]').forEach(e => e.value = result.csrf_token);
                }

                if (result.success) {
                    // Panggil Toast berhasil
                    this.showNotification(result.message, 'success');
                    this.fetchPending(); 
                } else {
                    // Panggil Toast error
                    this.showNotification(result.message, 'error');
                    this.loading = false;
                }
            } catch (e) {
                console.error(`Gagal melakukan aksi ${actionType}:`, e);
                this.showNotification("Terjadi kesalahan sistem.", 'error');
                this.loading = false;
            }
        }
    }));
});
</script>