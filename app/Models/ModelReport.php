<?php namespace App\Models;

use CodeIgniter\Model;

class ModelReport extends Model
{
    protected $table = 'reports'; // 🔥 PENTING: Ada huruf 's'
    protected $primaryKey = 'id';
    
    // Ikut sebiji column dalam screenshot awak
    protected $allowedFields = [
        'booking_id',
        'car_id',
        'car_owner_id',
        'renter_id',    // Tadi kita guna user_id, sini tukar renter_id
        'problem_type', // Tadi title, sini problem_type
        'description',
        'evidence_file',
        'status'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; 
}