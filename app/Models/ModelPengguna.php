<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPengguna extends Model
{
    // === BASIC CONFIGURATION ===
    protected $table      = 'users'; // Matches your database table name
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // === TIMESTAMPS ===
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // === ALLOWED FIELDS FOR INSERT/UPDATE ===
    protected $allowedFields = [
        'fullname',
        'username',
        'email',     
        'password',
        'userlevel',
        'contact',
        'image',
        'address',       
        'age', 
        'profile_photo',
        'cover_photo',
        'remember_token',
        'reset_token',
        'reset_expires_at',
        'created_at',
        'updated_at',
    ];

    // === CUSTOM VALIDATION MESSAGES ===
    protected $validationMessages = [
        'username' => [
            'is_unique' => 'Sorry, that username is already taken.',
        ],
        'email' => [    // Added helper message for email
            'is_unique' => 'This email is already registered.',
            'valid_email' => 'Please provide a valid email address.',
        ],
        'password' => [
            'min_length' => 'Password must be at least 8 characters.',
        ],
        'contact' => [
            'min_length' => 'Contact must be at least 9 characters (e.g., 011-1234567).',
        ],
    ];

    // === HELPER METHODS ===

    // Updated helper to match your "Register As" options
    public function getCarOwners()
    {
        return $this->where('userlevel', 'car owner')->findAll();
    }

    public function getRenters()
    {
        return $this->where('userlevel', 'renter')->findAll();
    }

    public function findByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    public function findByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
}