<?php
$menu = [
    ['type' => 'link', 'uri' => 'admin/dashboard', 'icon' => 'fas fa-home', 'label' => 'Dashboard'],
    ['type' => 'link', 'uri' => 'admin/client', 'icon' => 'fas fa-users', 'label' => 'My Client'],
    ['type' => 'link', 'uri' => 'admin/product', 'icon' => 'fas fa-box', 'label' => 'My Product'],
    ['type' => 'link', 'uri' => 'admin/order', 'icon' => 'fas fa-file-invoice-dollar', 'label' => 'Order / Booking'],
    ['type' => 'link', 'uri' => 'admin/laporan', 'icon' => 'fas fa-chart-line', 'label' => 'Laporan'],
];

$current_uri = uri_string();

if (!function_exists('is_active')) {
    function is_active($current_uri, $uri)
    {
        return strpos($current_uri, $uri) !== false;
    }
}
?>

<div x-cloak x-show="slideOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="lg:hidden fixed inset-0 z-40 bg-gray-900/40 backdrop-blur-sm"
    @click="slideOpen = false">
</div>

<div x-cloak x-show="slideOpen"
    x-transition:enter="transition ease-out duration-300 transform"
    x-transition:enter-start="translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300 transform"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full"
    class="fixed top-0 right-0 w-64 md:w-80 h-full bg-white shadow-lg z-50 flex flex-col justify-between">

    <div class="flex flex-col p-4 overflow-y-auto">
    <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2.5">
                <img src="<?= base_url('images/logo/logo.png') ?>" alt="Bali Coconut Art" class="w-11 h-11 object-contain shrink-0">
                
                <span class="font-primary font-extrabold text-gray-800 text-[15px] md:text-lg leading-tight">
                    Bali Coconut Art
                </span>
            </div>

            <button @click="slideOpen = false" class="p-2 hover:bg-gray-200 rounded-md transition-colors duration-300 ease-in-out shrink-0 text-gray-500">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <ul class="space-y-1 font-secondary">
            <?php foreach ($menu as $item): ?>
                <?php if ((($item['type'] ?? 'link') === 'dropdown') && !empty($item['children'])): ?>
                    <?php
                    $childUris = is_array($item['children']) ? array_column($item['children'], 'uri') : [];
                    $is_open = in_array($current_uri, $childUris) ? '1' : 'null';
                    ?>
                    <li x-data="{ dropDown: <?= $is_open ?> }" x-init="dropDown = <?= $is_open ?>" class="flex flex-col space-y-1">
                        <button @click="dropDown === 1 ? dropDown = null : dropDown = 1" type="button"
                            class="py-4 px-6 flex justify-between items-center hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= $is_open === '1' ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                            <div class="flex items-center space-x-3">
                                <i class="<?= $item['icon'] ?> text-primary text-xl w-6 text-center"></i>
                                <span><?= esc($item['label']) ?></span>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300" :style="dropDown === 1 ? 'transform: rotate(180deg);' : ''"></i>
                        </button>
                        <ul x-cloak x-show="dropDown === 1" x-transition class="pl-12 space-y-1">
                            <?php foreach ($item['children'] as $c): ?>
                                <li>
                                    <a href="<?= base_url($c['uri']) ?>"
                                        class="p-3 flex items-center rounded-md hover:bg-secondary <?= is_active($current_uri, $c['uri']) ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500 hover:text-gray-800' ?>">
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
                           class="py-4 px-6 flex items-center space-x-3 hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= is_active($current_uri, $item['uri']) ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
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
                class="absolute bottom-12 lg:bottom-14 right-0 md:-right-5 w-48 bg-white shadow-lg rounded-md z-50 overflow-hidden border border-gray-100" style="display: none;">
                
                <button @click.stop="openModal(); isAccMenuOpen = false"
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
                    @click="closeModal()"
                    class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black/40 backdrop-blur-sm"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0">
                    
                    <div class="relative w-full max-w-2xl p-4 md:p-6" @click.stop>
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

                                     <div x-show="!loading && pendingUsers.length > 0" style="display: none;" class="w-full">
                                                <div class="hidden md:block overflow-x-auto rounded-xl border border-gray-200">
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

                                                <div class="md:hidden flex flex-col space-y-3">
                                                    <template x-for="user in pendingUsers" :key="user.id">
                                                        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex flex-col gap-3 relative overflow-hidden">
                                                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
                                                            <div class="flex flex-col pl-1">
                                                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Nama Pendaftar</span>
                                                                <span class="font-bold text-gray-900 text-sm" x-text="user.name || 'Tanpa Nama'"></span>
                                                            </div>
                                                            <div class="flex flex-col pl-1">
                                                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Email</span>
                                                                <span class="text-gray-600 text-sm break-all" x-text="user.email"></span>
                                                            </div>
                                                            <div class="flex gap-2 pt-3 border-t border-gray-100 mt-1">
                                                                <button type="button" @click="actionUser(user.id, 'approve')" class="flex-1 py-2.5 flex items-center justify-center gap-2 text-xs font-bold text-white bg-green-500 rounded-lg hover:bg-green-600 active:scale-95 transition-all shadow-sm">
                                                                    <i class="fas fa-check"></i> Setujui
                                                                </button>
                                                                <button type="button" @click="actionUser(user.id, 'reject')" class="flex-1 py-2.5 flex items-center justify-center gap-2 text-xs font-bold text-white bg-red-500 rounded-lg hover:bg-red-600 active:scale-95 transition-all shadow-sm">
                                                                    <i class="fas fa-times"></i> Tolak
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>                       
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