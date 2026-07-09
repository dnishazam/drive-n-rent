<?php
namespace App\Models;
use CodeIgniter\Model;

class PaymentsModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'payment_id';
    protected $allowedFields = ['booking_id','renter_id','car_id','start_date','end_date','total_price','status'];
    protected $useTimestamps = true;
}
