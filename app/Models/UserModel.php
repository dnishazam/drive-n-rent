<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Nama table dalam database (pastikan sama dengan database awak)
    protected $table            = 'users';
    
    protected $primaryKey       = 'id';
    
    // Senarai column yang boleh kita kacau (Insert/Update)
    // Saya letak field standard, kalau table awak ada lain, boleh tambah
    protected $allowedFields    = [
        'username', 
        'email', 
        'password', 
        'role',     // Renter / Car Owner
        'created_at'
    ];

    // Kalau awak set table ada created_at/updated_at, set ni TRUE
    protected $useTimestamps = true;
}