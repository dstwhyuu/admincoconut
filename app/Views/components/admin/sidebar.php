<div class="hidden lg:flex lg:w-75 bg-white shadow-md h-screen sticky top-0 flex-shrink-0">
    <div class="w-full flex flex-col justify-between p-4">
        <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center justify-center space-x-2 py-4">
            <img src="<?= base_url('images/logo/tapkasir.png') ?>" alt="Bali Art Coconut" class="w-14 h-14 object-contain"> 
            <span class="font-primary font-extrabold text-gray-700 text-xl text-center leading-tight">Bali Art<br>Coconut</span>
        </a>

        <div class="flex flex-col w-full space-y-2 font-secondary overflow-y-auto flex-1 mt-4">
            
            <a href="<?= base_url('admin/dashboard') ?>" 
               class="py-4 px-6 flex items-center space-x-3 hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= uri_string() == 'admin/dashboard' ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                <i class="fas fa-home text-primary text-xl w-6 text-center"></i>
                <span>Dashboard</span>
            </a>

            <div class="px-6 pt-4 pb-2 text-xs font-bold text-gray-400 uppercase tracking-wider">
                Bisnis Utama
            </div>

            <a href="<?= base_url('admin/client') ?>" 
               class="py-4 px-6 flex items-center space-x-3 hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= strpos(uri_string(), 'admin/client') !== false ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                <i class="fas fa-users text-primary text-xl w-6 text-center"></i>
                <span>My Client</span>
            </a>

            <a href="<?= base_url('admin/product') ?>" 
               class="py-4 px-6 flex items-center space-x-3 hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= strpos(uri_string(), 'admin/product') !== false ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                <i class="fas fa-box text-primary text-xl w-6 text-center"></i>
                <span>My Product</span>
            </a>

            <a href="<?= base_url('admin/order') ?>" 
               class="py-4 px-6 flex items-center space-x-3 hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= strpos(uri_string(), 'admin/order') !== false ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                <i class="fas fa-file-invoice-dollar text-primary text-xl w-6 text-center"></i>
                <span>Order / Booking</span>
            </a>

            <a href="<?= base_url('admin/laporan') ?>" 
               class="py-4 px-6 flex items-center space-x-3 hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= strpos(uri_string(), 'admin/laporan') !== false ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                <i class="fas fa-chart-line text-primary text-xl w-6 text-center"></i>
                <span>Laporan</span>
            </a>

            <div class="px-6 pt-4 pb-2 text-xs font-bold text-gray-400 uppercase tracking-wider">
                Pengaturan
            </div>

            <a href="<?= base_url('admin/users') ?>" 
               class="py-4 px-6 flex items-center space-x-3 hover:bg-secondary hover:font-semibold rounded-md transition-all duration-300 ease-in-out <?= uri_string() == 'admin/users' ? 'bg-secondary text-gray-800 font-semibold' : 'text-gray-500' ?>">
                <i class="fas fa-users-cog text-primary text-xl w-6 text-center"></i>
                <span>Manajemen User</span>
            </a>

        </div>

        <div class="flex items-center justify-between p-4 gap-2 border-t border-gray-100">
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
                    class="absolute bottom-12 lg:bottom-14 right-0 w-40 lg:w-48 bg-white shadow-md rounded-md z-50">
                    <a href="<?= base_url('logout') ?>"
                        class="flex items-center px-3 lg:px-4 py-2 lg:py-3 hover:bg-gray-100 rounded-md transition-colors duration-300 ease-in-out">
                        <i class="fas fa-sign-out-alt text-red-500 mr-2 text-xs lg:text-sm"></i>
                        <span class="text-gray-500 text-xs lg:text-sm">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>