<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelBooking extends Model
{
    protected $table      = 'booking';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'car_owners_id',
        'car_id',
        'renter_id',
        'total_price',
        'booking_date',
        'start_date',
        'end_date',
        'status',
        'rating',
        'message',
        'completed_date',
        'created_at',
        'updated_at',
        'payment_status',
        'cancel_reason'
    ];

    protected $useTimestamps = true; // Auto handle created_at and updated_at
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
