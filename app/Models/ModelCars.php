<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelCars extends Model
{
    protected $table      = 'cars';
    protected $primaryKey = 'id';

    // Disable automatic timestamps
    protected $useTimestamps = false; 

    // Allowed fields including the new 'location'
    protected $allowedFields = [
        'car_owner_id',
        'car_name',
        'brand',
        'plate_number',
        'price_per_day',
        'car_image',
        'status',
        'location'
    ];
    
    // Hook to set default status before inserting
    protected $beforeInsert = ['setDefaultStatus'];

    /**
     * Set default status to 'available' if not provided
     */
    protected function setDefaultStatus(array $data)
    {
        if (empty($data['data']['status'])) {
            $data['data']['status'] = 'available';
        }
        return $data;
    }
}
