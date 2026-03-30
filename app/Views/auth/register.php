<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-96">
            <h2 class="text-2xl font-bold text-center mb-6">Daftar Task Manager</h2>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('register') ?>" method="post">
                <?= csrf_field() ?>
                
                <!-- Name field -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                        Nama
                    </label>
                    <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           type="text" 
                           id="name" 
                           name="name" 
                           value="<?= old('name') ?>"
                           required>
                    <?php if(isset($validation) && $validation->hasError('name')): ?>
                        <p class="text-red-500 text-xs mt-1"><?= $validation->getError('name') ?></p>
                    <?php endif; ?>
                </div>

                <!-- Email field -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                        Email
                    </label>
                    <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           type="email" 
                           id="email" 
                           name="email" 
                           value="<?= old('email') ?>"
                           required>
                    <?php if(isset($validation) && $validation->hasError('email')): ?>
                        <p class="text-red-500 text-xs mt-1"><?= $validation->getError('email') ?></p>
                    <?php endif; ?>
                </div>

                <!-- Password field -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                        Password
                    </label>
                    <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           type="password" 
                           id="password" 
                           name="password" 
                           required>
                    <?php if(isset($validation) && $validation->hasError('password')): ?>
                        <p class="text-red-500 text-xs mt-1"><?= $validation->getError('password') ?></p>
                    <?php endif; ?>
                </div>

                <!-- Confirm Password field -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="confirm_password">
                        Konfirmasi Password
                    </label>
                    <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           type="password" 
                           id="confirm_password" 
                           name="confirm_password" 
                           required>
                    <?php if(isset($validation) && $validation->hasError('confirm_password')): ?>
                        <p class="text-red-500 text-xs mt-1"><?= $validation->getError('confirm_password') ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600 transition duration-200">
                    Daftar
                </button>
            </form>

            <p class="text-center mt-4 text-gray-600">
                Sudah punya akun? 
                <a href="<?= base_url('login') ?>" class="text-blue-500 hover:text-blue-600">
                    Login di sini
                </a>
            </p>
        </div>
    </div>
</body>
</html> 