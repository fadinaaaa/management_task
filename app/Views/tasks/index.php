<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Daftar Tugas</h2>
            <a href="<?= base_url('tasks/create') ?>" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Tambah Tugas
            </a>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- Filter Status -->
        <div class="flex gap-2 mb-6">
            <a href="<?= base_url('tasks') ?>" 
               class="px-4 py-2 rounded <?= !isset($currentStatus) ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300' ?>">
                Semua
            </a>
            <a href="<?= base_url('tasks?status=pending') ?>" 
               class="px-4 py-2 rounded <?= $currentStatus === 'pending' ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300' ?>">
                Belum Selesai
            </a>
            <a href="<?= base_url('tasks?status=completed') ?>" 
               class="px-4 py-2 rounded <?= $currentStatus === 'completed' ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300' ?>">
                Selesai
            </a>
        </div>

        <!-- Task List -->
        <div class="space-y-4">
            <?php if(empty($tasks)): ?>
                <p class="text-center text-gray-500 py-4">Belum ada tugas</p>
            <?php else: ?>
                <?php foreach($tasks as $task): ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <input type="checkbox" 
                                   class="form-checkbox h-5 w-5 text-blue-500"
                                   <?= $task['status'] === 'completed' ? 'checked' : '' ?>
                                   onchange="toggleStatus(<?= $task['id'] ?>)">
                            <div class="<?= $task['status'] === 'completed' ? 'line-through text-gray-500' : '' ?>">
                                <h3 class="font-semibold"><?= esc($task['title']) ?></h3>
                                <p class="text-sm text-gray-600">
                                    Deadline: <?= date('d M Y', strtotime($task['deadline'])) ?>
                                </p>
                                <?php if($task['description']): ?>
                                    <p class="text-sm text-gray-500 mt-1"><?= esc($task['description']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 rounded text-sm <?= getPriorityClass($task['priority']) ?>">
                                <?= ucfirst($task['priority']) ?>
                            </span>
                            <a href="<?= base_url('tasks/edit/' . $task['id']) ?>" 
                               class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= base_url('tasks/delete/' . $task['id']) ?>" 
                               class="text-red-500 hover:text-red-700"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleStatus(taskId) {
    fetch(`<?= base_url('tasks/toggle/') ?>/${taskId}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>

<?php
function getPriorityClass($priority) {
    switch($priority) {
        case 'high':
            return 'bg-red-100 text-red-800';
        case 'medium':
            return 'bg-yellow-100 text-yellow-800';
        case 'low':
            return 'bg-green-100 text-green-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}
?>
<?= $this->endSection() ?> 