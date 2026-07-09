<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelRenters extends Model
{
    protected $table            = 'renters';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'user_id', 
        'fullname', 
        'phone', 
        'address', 
        'license_id', 
        'profile_pic', 
        'header_pic', 
        'license_pic'
    ];
}