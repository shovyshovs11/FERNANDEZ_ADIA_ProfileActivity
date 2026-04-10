<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    // updated with new profile columns
    protected $allowedFields = [
        'name', 
        'email', 
        'password',
        'student_id', 
        'course', 
        'year_level',
        'section', 
        'phone', 
        'address', 
        'profile_image',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function updateProfile(int $userId, array $data): bool
    {
        return $this->update($userId, $data);
    }
}