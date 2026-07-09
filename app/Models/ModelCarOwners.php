<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelCarOwners extends Model
{
    protected $table      = 'car_owners';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'ownid',
        'fullname',
        'username',
        'contact',
        'email',
        'password',
        'userlevel',
        'address',
        'age',
        'profile_picture'
    ];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'fullname' => 'required|min_length[3]|max_length[100]',
        'contact'  => 'required|min_length[8]|max_length[20]',
        'email'    => 'required|valid_email',
    ];

    protected $skipValidation = false;
}
