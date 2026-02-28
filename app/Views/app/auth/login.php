<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Masuk
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main
    class="flex flex-col space-y-3 items-center justify-center min-h-screen font-secondary bg-gradient-to-br from-gray-50 to-gray-100 px-4 -mt-12 md:mt-0">
    <a href="<?= base_url('/') ?>" class="flex items-center justify-center space-x-2">
        <img src="<?= base_url('images/logo/logo.png') ?>" alt="logo tapkasir" class="w-15 md:w-15">
        <h1 class="text-lg md:text-xl font-bold text-gray-800 font-primary">Bali Coconut Art</h1>
    </a>

    <div
        class="bg-white shadow-2xl border border-gray-200 flex flex-col md:flex-row w-full md:max-w-2xl lg:max-w-4xl rounded-2xl overflow-hidden">

        <div class="hidden md:flex items-center justify-center md:w-1/2 bg-gradient-to-br from-primary to-accent-2">
            <img src="<?= base_url('images/illustration/ilustration-login.png') ?>" alt="register"
                class="w-full max-w-sm">
        </div>

        <div class="w-full md:w-1/2 p-6 lg:p-8 flex flex-col space-y-4">
            <h1 class="text-center font-primary text-lg md:text-xl text-primary font-bold">Masuk</h1>

            <div x-data="loginApp()" class="w-full">
                <?= $this->include('components/notifications') ?>

                <form @submit.prevent="submit">
                    <?= csrf_field() ?>
                    <div class="flex flex-col space-y-3">
                        <div class="flex flex-col space-y-1">
                            <label for="email" class="flex items-center space-x-1 font-semibold">
                                <i class="fas fa-envelope text-accent-2"></i>
                                <span class="text-gray-700">Email</span>
                            </label>
                            <input type="email" id="email" name="email" x-model="email" placeholder="Masukkan email"
                                class="border-2 border-gray-300 hover:ring-2 hover:ring-accent p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition-all duration-300"
                                :class="errors.email ? 'ring-2 ring-red-500 border-red-500' : ''"
                                required>
                            <p x-show="errors.email" x-text="errors.email" class="text-red-500 text-xs italic"></p>
                        </div>
                    </div>

                    <div class="flex flex-col space-y-1 mt-3">
                        <label for="password" class="flex items-center space-x-1 font-semibold">
                            <i class="fas fa-lock text-accent-2"></i>
                            <span class="text-gray-700">Password</span>
                        </label>
                        <div class="flex space-x-2">
                            <input x-bind:type="show ? 'text' : 'password'" id="password" name="password" x-model="password"
                                placeholder="Masukkan password"
                                class="w-full border-2 border-gray-300 hover:ring-2 hover:ring-accent p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition-all duration-300"
                                :class="errors.password ? 'ring-2 ring-red-500 border-red-500' : ''"
                                required>
                            <button type="button" @click="show = !show"
                                class="w-10 p-2 bg-primary text-white rounded-lg hover:brightness-90">
                                <span x-show="!show"><i class="fas fa-eye"></i></span>
                                <span x-show="show"><i class="fas fa-eye-slash"></i></span>
                            </button>
                        </div>
                        <p x-show="errors.password" x-text="errors.password" class="text-red-500 text-xs italic"></p>
                    </div>

                    <button type="submit" :disabled="loading || !email || !password"
                        :class="(loading || !email || !password) ? 'opacity-60 cursor-not-allowed' : ''"
                        class="mt-5 py-2.5 w-full flex items-center justify-center bg-gradient-to-r from-primary to-accent hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] text-white rounded-xl font-semibold transition-all duration-300 gap-2 disabled:hover:scale-100">
                        <i class="fas fa-circle-notch fa-spin" x-show="loading"></i>
                        <span x-text="loading ? 'Memproses…' : 'Masuk'"></span>
                    </button>
                </form>
            </div>

            <div class="mt-5 flex flex-col items-center justify-center w-full space-y-2">
                <p class="text-center text-sm text-gray-600">
                    Belum memiliki akun?
                    <a href="<?= base_url('daftar') ?>"
                        class="text-accent hover:text-primary font-semibold transition-colors duration-300">Daftar</a>
                </p>

                <div class="flex items-center w-full max-w-xs">
                    <div class="flex-1 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                    <span class="mx-3 text-gray-400 font-semibold text-xs">atau</span>
                    <div class="flex-1 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                </div>

                <p class="text-center text-sm text-gray-600">
                    Lupa password?
                    <a href="<?= base_url('lupa-password') ?>"
                        class="text-accent hover:text-primary font-semibold transition-colors duration-300">Reset
                        Password</a>
                </p>
            </div>

        </div>
    </div>
</main>
<script src="<?= base_url('js/main/auth/auth.js') ?>"></script>
<?= $this->endSection() ?>