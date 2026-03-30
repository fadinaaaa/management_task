<?php

namespace App\Controllers;

use App\Models\TaskModel;

class TaskController extends BaseController
{
    protected $taskModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $status = $this->request->getGet('status');
        
        $query = $this->taskModel->where('user_id', $userId);
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $data = [
            'tasks' => $query->findAll(),
            'title' => 'Daftar Tugas',
            'currentStatus' => $status
        ];
        
        return view('tasks/index', $data);
    }

    public function create()
    {
        // Jika method GET, tampilkan form
        if ($this->request->getMethod() === 'get') {
            return view('tasks/create', [
                'title' => 'Tambah Tugas Baru',
                'validation' => \Config\Services::validation()
            ]);
        }

        // Validasi input
        $rules = [
            'title' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Judul tugas harus diisi',
                    'min_length' => 'Judul tugas minimal 3 karakter'
                ]
            ],
            'deadline' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Deadline harus diisi',
                    'valid_date' => 'Format tanggal tidak valid'
                ]
            ],
            'priority' => [
                'rules' => 'required|in_list[low,medium,high]',
                'errors' => [
                    'required' => 'Prioritas harus dipilih',
                    'in_list' => 'Prioritas tidak valid'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return view('tasks/create', [
                'title' => 'Tambah Tugas Baru',
                'validation' => $this->validator
            ]);
        }

        try {
            $data = [
                'user_id' => session()->get('user_id'),
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'deadline' => $this->request->getPost('deadline'),
                'priority' => $this->request->getPost('priority'),
                'status' => 'pending'
            ];

            if ($this->taskModel->insert($data)) {
                session()->setFlashdata('success', 'Tugas berhasil ditambahkan');
                return redirect()->to('tasks');
            }

            throw new \RuntimeException('Gagal menambahkan tugas');

        } catch (\Exception $e) {
            log_message('error', '[Create Task] Error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Terjadi kesalahan saat menambahkan tugas');
            return redirect()->back()->withInput();
        }
    }

    public function update($id = null)
    {
        if (!$id) {
            return redirect()->to('tasks');
        }

        $userId = session()->get('user_id');
        $task = $this->taskModel->where('user_id', $userId)->find($id);

        if (!$task) {
            session()->setFlashdata('error', 'Tugas tidak ditemukan');
            return redirect()->to('tasks');
        }

        // Jika method GET, tampilkan form edit
        if ($this->request->getMethod() === 'get') {
            return view('tasks/edit', [
                'title' => 'Edit Tugas',
                'task' => $task,
                'validation' => \Config\Services::validation()
            ]);
        }

        // Validasi input
        $rules = [
            'title' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Judul tugas harus diisi',
                    'min_length' => 'Judul tugas minimal 3 karakter'
                ]
            ],
            'deadline' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Deadline harus diisi',
                    'valid_date' => 'Format tanggal tidak valid'
                ]
            ],
            'priority' => [
                'rules' => 'required|in_list[low,medium,high]',
                'errors' => [
                    'required' => 'Prioritas harus dipilih',
                    'in_list' => 'Prioritas tidak valid'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return view('tasks/edit', [
                'title' => 'Edit Tugas',
                'task' => $task,
                'validation' => $this->validator
            ]);
        }

        try {
            $data = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'deadline' => $this->request->getPost('deadline'),
                'priority' => $this->request->getPost('priority')
            ];

            if ($this->taskModel->update($id, $data)) {
                session()->setFlashdata('success', 'Tugas berhasil diperbarui');
                return redirect()->to('tasks');
            }

            throw new \RuntimeException('Gagal memperbarui tugas');

        } catch (\Exception $e) {
            log_message('error', '[Update Task] Error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Terjadi kesalahan saat memperbarui tugas');
            return redirect()->back()->withInput();
        }
    }

    public function toggleStatus($id = null)
    {
        $userId = session()->get('user_id');
        $task = $this->taskModel->where('user_id', $userId)
                               ->find($id);

        if (!$task) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tugas tidak ditemukan']);
        }

        $newStatus = $task['status'] === 'pending' ? 'completed' : 'pending';
        
        if ($this->taskModel->update($id, ['status' => $newStatus])) {
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah status']);
    }

    public function delete($id = null)
    {
        $userId = session()->get('user_id');
        
        if ($this->taskModel->where('user_id', $userId)->delete($id)) {
            session()->setFlashdata('success', 'Tugas berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus tugas');
        }

        return redirect()->to('tasks');
    }
} 