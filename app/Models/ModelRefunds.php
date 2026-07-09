<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelRefunds extends Model
{
    protected $table      = 'refunds';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'booking_id',
        'refund_id_custom',
        'renter_id',
        'refund_amount',
        'refundable_amount',
        'reason',
        'status',
        'admin_note',
        'requested_at',
        'processed_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ===============================
    // GET ALL REFUNDS FOR ADMIN
    // ===============================
    public function getAllRefunds()
    {
        return $this->select('
                refunds.id,
                refunds.refund_id_custom,
                refunds.status,
                refunds.refund_amount,
                refunds.refundable_amount,
                refunds.requested_at,
                users.fullname AS renter_name
            ')
            ->join('users', 'users.id = refunds.renter_id', 'left')
            ->orderBy('refunds.requested_at', 'DESC')
            ->findAll();
    }

    // ===============================
    // VIEW SINGLE REFUND
    // ===============================
    public function getRefundById($id)
    {
        return $this->select('
                refunds.*,
                users.fullname AS renter_name,
                users.email AS renter_email
            ')
            ->join('users', 'users.id = refunds.renter_id', 'left')
            ->where('refunds.id', $id)
            ->first();
    }

    // ===============================
    // UPDATE REFUND STATUS
    // ===============================
    public function updateRefundStatus($id, $data)
    {
        if (isset($data['status']) && $data['status'] === 'processed') {
            $data['processed_at'] = date('Y-m-d H:i:s');
        }

        return $this->update($id, $data);
    }
}
