<?php namespace App\Models;

use CodeIgniter\Model;

class ModelFeedback extends Model
{
    protected $table = 'feedback'; // Ikut nama table awak
    protected $primaryKey = 'id';
    
    // Ikut column dalam screenshot:
    protected $allowedFields = [
        'user_id', 
        'car_id', 
        'rating', 
        'comment', 
        'admin_reply' // Standby kalau admin nak reply nanti
    ];
    
    protected $useTimestamps = true; // Sebab ada created_at
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // Table awak takde updated_at, so biarkan kosong
}