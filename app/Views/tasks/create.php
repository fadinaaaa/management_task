<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Tambah Tugas Baru</h2>
            <div class="flex space-x-2">
                <a href="<?= base_url('tasks') ?>" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Batal
                </a>
                <button form="createTaskForm" type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Simpan
                </button>
            </div>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form id="createTaskForm" action="<?= base_url('tasks/create') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 gap-6">
                <!-- Judul Tugas -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="title">
                        Judul Tugas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="<?= old('title') ?>"
                           required>
                    <?php if(isset($validation) && $validation->hasError('title')): ?>
                        <p class="text-red-500 text-xs mt-1"><?= $validation->getError('title') ?></p>
                    <?php endif; ?>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="description">
                        Deskripsi
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?= old('description') ?></textarea>
                </div>

                <!-- Deadline -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="deadline">
                        Deadline <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           id="deadline" 
                           name="deadline" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="<?= old('deadline') ?>"
                           required>
                    <?php if(isset($validation) && $validation->hasError('deadline')): ?>
                        <p class="text-red-500 text-xs mt-1"><?= $validation->getError('deadline') ?></p>
                    <?php endif; ?>
                </div>

                <!-- Prioritas -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="priority">
                        Prioritas <span class="text-red-500">*</span>
                    </label>
                    <select id="priority" 
                            name="priority" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="low" <?= old('priority') == 'low' ? 'selected' : '' ?>>Rendah</option>
                        <option value="medium" <?= old('priority') == 'medium' ? 'selected' : '' ?>>Sedang</option>
                        <option value="high" <?= old('priority') == 'high' ? 'selected' : '' ?>>Tinggi</option>
                    </select>
                    <?php if(isset($validation) && $validation->hasError('priority')): ?>
                        <p class="text-red-500 text-xs mt-1"><?= $validation->getError('priority') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?> 