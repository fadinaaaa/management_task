<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'user_id',
        'title',
        'description',
        'deadline',
        'priority',
        'status'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'user_id' => 'required|numeric',
        'title' => 'required|min_length[3]',
        'deadline' => 'required|valid_date',
        'priority' => 'required|in_list[low,medium,high]',
        'status' => 'required|in_list[pending,completed]'
    ];
} 