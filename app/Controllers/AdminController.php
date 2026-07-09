<?php

namespace App\Controllers;

use App\Models\ModelBooking;
use App\Models\ModelPengguna; // Users table
use App\Models\ModelCarOwners;
use App\Models\ModelSchedule;
use App\Models\PaymentsModel;
use App\Models\ModelRefunds;


class AdminController extends BaseController
{
    protected $penggunaModel;
    protected $carOwnerModel;
    protected $scheduleModel;
    protected $bookingModel;
    protected $paymentsModel;
    protected $refundModel;



    public function __construct()
    {
        // Load helpers safely
        helper(['form', 'url', 'session']);

        // Initialize models
        $this->penggunaModel = new ModelPengguna();
        $this->carOwnerModel = new ModelCarOwners();
        $this->scheduleModel = new ModelSchedule();
        $this->bookingModel  = new ModelBooking();
        $this->paymentsModel = new PaymentsModel();
        $this->refundModel = new ModelRefunds();


    }

    // =========================================================================
    // DASHBOARD
    // =========================================================================
    public function dashboard()
    {
        $db = \Config\Database::connect();

        $totalRevenue = $db->table('booking')
            ->where('status', 'approved')
            ->selectSum('total_price')
            ->get()
            ->getRow()->total_price ?? 0;

        $monthlyRevenue = $db->table('booking')
            ->where('status', 'approved')
            ->where('MONTH(created_at)', date('m'))
            ->where('YEAR(created_at)', date('Y'))
            ->selectSum('total_price')
            ->get()
            ->getRow()->total_price ?? 0;

        $data = [
            'totalRevenue'   => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'weeklyRevenue'  => 5000, // Placeholder
            'totalOwners'    => $this->carOwnerModel->countAllResults(),
            'totalRenters'   => $this->penggunaModel->where('userlevel', 'renter')->countAllResults(),
            'recentBookings' => $this->bookingModel
                ->select('booking.*, users.fullname as customer_name')
                ->join('users', 'users.id = booking.renter_id')
                ->orderBy('booking.created_at', 'DESC')
                ->limit(3)
                ->findAll(),
            'title'          => 'Dashboard'
        ];

        return view('admin/dashboard', $data);
    }

    // =========================================================================
    // BOOKING RECORD
    // =========================================================================
public function bookings()
{
    $type = $this->request->getGet('type') ?? 'upcoming';

    $builder = $this->bookingModel
        ->select('booking.*, users.fullname AS customer_name, cars.car_name, cars.plate_number')
        ->join('users', 'users.id = booking.renter_id')
        ->join('cars', 'cars.id = booking.car_id');

    // 🔁 STATUS-BASED TABS
    if ($type === 'upcoming') {
        // ONLY pending
        $builder->where('booking.status', 'pending');
    } 
    elseif ($type === 'on going') {
        // ALL approved (instant move after approve)
        $builder->where('booking.status', 'approved');
    } 
    elseif ($type === 'canceled') {
        $builder->whereIn('booking.status', ['rejected', 'cancelled']);
    }

    $data = [
        'bookings'     => $builder->orderBy('booking.created_at', 'DESC')->findAll(),
        'current_type' => $type,
        'title'        => 'Booking Record'
    ];

    return view('admin/bookings', $data);
}

public function updateBookingStatus($id, $status)
{
    $validStatuses = ['approved', 'pending', 'rejected', 'cancelled', 'completed'];

    if (!in_array($status, $validStatuses)) {
        return redirect()->back()->with('error', 'Invalid booking status');
    }

    $this->bookingModel->update($id, [
        'status' => $status
    ]);

    // 🔁 AUTO MOVE TO TAB
    if ($status === 'approved') {
        return redirect()->to('admin/bookings?type=on going')
            ->with('success', 'Booking approved and moved to On Going');
    }

    if ($status === 'rejected' || $status === 'cancelled') {
        return redirect()->to('admin/bookings?type=canceled')
            ->with('success', 'Booking rejected and moved to Canceled');
    }

    return redirect()->back()->with('success', 'Booking status updated');
}

    // =========================================================================
    // REPORTS
    // =========================================================================
public function manageReports($userlevel = null)
{
    $db = \Config\Database::connect();

    $builder = $db->table('reports r')
        ->select([
            'r.*',
            'c.car_name',
            'c.plate_number',
            'co.fullname as owner_name',
            'co.contact as owner_contact',
            'u.fullname as renter_name',
            'u.contact as renter_contact',
            "CASE WHEN r.renter_id IS NOT NULL THEN 'renter' ELSE 'owner' END AS reporter_type",
            "CASE WHEN r.renter_id IS NOT NULL THEN u.fullname ELSE co.fullname END AS reporter_name",
            "CASE WHEN r.renter_id IS NOT NULL THEN u.contact ELSE co.contact END AS reporter_contact"
        ], false) // disable escaping for raw SQL
        ->join('users u', 'u.id = r.renter_id', 'left')          // reporter (renter)
        ->join('car_owners co', 'co.id = r.car_owner_id', 'left') // owner
        ->join('cars c', 'c.id = r.car_id', 'left')
        ->orderBy('r.created_at', 'DESC');

    // Optional: filter by reporter type
    if ($userlevel) {
        $builder->where('u.userlevel', $userlevel);
    }

    $data = [
        'reports' => $builder->get()->getResultArray(),
        'title'   => 'Manage Reports'
    ];

    return view('admin/reports/index', $data);
}

// =========================================================================
// VIEW SINGLE REPORT
// =========================================================================
public function viewReport($id)
{
    $db = \Config\Database::connect();
    
    $builder = $db->table('reports r')
        ->select([
            'r.*',
            'c.car_name',
            'c.brand',
            'c.plate_number',
            'co.fullname AS owner_name',
            'co.contact AS owner_contact',
            'u.fullname AS renter_name',
            'u.contact AS renter_contact',
            "CASE WHEN r.renter_id IS NOT NULL THEN 'renter' ELSE 'owner' END AS reporter_type",
            "CASE WHEN r.renter_id IS NOT NULL THEN u.fullname ELSE co.fullname END AS reporter_name",
            "CASE WHEN r.renter_id IS NOT NULL THEN u.contact ELSE co.contact END AS reporter_contact"
        ], false) // disable escaping for raw SQL
        ->join('cars c', 'c.id = r.car_id', 'LEFT')
        ->join('car_owners co', 'co.id = r.car_owner_id', 'LEFT')
        ->join('users u', 'u.id = r.renter_id', 'LEFT')
        ->where('r.id', $id);

    $report = $builder->get()->getRowArray();

    if (!$report) {
        return redirect()->to('admin/reports')->with('error', 'Report not found.');
    }

    return view('/admin/reports/view_reports', [
        'report' => $report,
        'title'  => 'Report Details'
    ]);
}


public function resolveReport($id)
{
    // Load ModelReport
    $reportModel = new \App\Models\ModelReport();

    // Find the report
    $report = $reportModel->find($id);
    if (!$report) {
        return redirect()->to('admin/reports')->with('error', 'Report not found.');
    }

    // Update status to resolved
    $updated = $reportModel->update($id, [
        'status' => 'resolved',
        // 'updated_at' will be auto-handled because $useTimestamps = true
    ]);

    if ($updated) {
        return redirect()->to('admin/reports/view/' . $id)
                         ->with('success', 'Report has been marked as resolved.');
    } else {
        return redirect()->to('admin/reports/view/' . $id)
                         ->with('error', 'Failed to update status.');
    }
}

    // =========================================================================
    // PAYMENTS & REFUNDS
    // =========================================================================
// Display all refunds
public function refunds()
{
    $refunds = $this->refundModel
        ->select('
            refunds.*,
            users.fullname AS renter_name,
            payments.payment_proof,
            payments.total_price
        ')
        ->join('users', 'users.id = refunds.renter_id', 'left')
        ->join('payments', 'payments.booking_id = refunds.booking_id', 'left')
        ->orderBy('refunds.created_at', 'DESC')
        ->findAll();

    return view('admin/refunds/index', [
        'title'   => 'Manage Refunds',
        'refunds' => $refunds
    ]);
}


// View single refund
public function viewRefund($id)
{
    $refund = $this->refundModel
        ->select('
            refunds.*,
            users.fullname AS renter_name,
            users.email AS renter_email,
            payments.payment_proof,
            payments.total_price
        ')
        ->join('users', 'users.id = refunds.renter_id')
        ->join('payments', 'payments.booking_id = refunds.booking_id', 'left')
        ->where('refunds.id', $id)
        ->first();

    if (!$refund) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Refund not found');
    }

    return view('admin/refunds/view', [
        'title'  => 'Refund Details',
        'refund' => $refund
    ]);
}

// Update refund status
public function updateRefund($id)
{
    $refund = $this->refundModel->find($id);

    if (!$refund) {
        return redirect()->back()->with('error', 'Refund not found');
    }

    $status      = $this->request->getPost('status');
    $adminNote  = $this->request->getPost('admin_note');
    $amount     = $this->request->getPost('refund_amount');

    // ✅ Allowed statuses
    $allowedStatuses = ['pending', 'approved', 'rejected', 'processed'];

    if (!in_array($status, $allowedStatuses)) {
        return redirect()->back()->with('error', 'Invalid refund status');
    }

    // ✅ Prevent invalid transitions
    if ($refund['status'] === 'processed') {
        return redirect()->back()->with('error', 'Refund already processed');
    }

    $data = [
        'status'     => $status,
        'admin_note' => $adminNote,
    ];

    // ✅ Only allow amount change before processing
    if ($status !== 'rejected') {
        $data['refund_amount'] = $amount ?? $refund['refundable_amount'];
    }

    // ✅ Set processed_at ONCE
    if ($status === 'processed' && empty($refund['processed_at'])) {
        $data['processed_at'] = date('Y-m-d H:i:s');

        // 🔁 Sync booking status
        $this->bookingModel->update($refund['booking_id'], [
            'status' => 'cancelled'
        ]);
    }

    $this->refundModel->update($id, $data);

    return redirect()->to('admin/refunds')
        ->with('success', 'Refund updated successfully');
}

public function payments()
{
    $payments = $this->paymentsModel
        ->select('payments.*, users.fullname as renter_name, users.contact as renter_contact, cars.car_name, cars.plate_number, car_owners.fullname as owner_name, car_owners.contact as owner_contact')
        ->join('users', 'users.id = payments.renter_id')
        ->join('cars', 'cars.id = payments.car_id')
        ->join('car_owners', 'car_owners.id = cars.car_owner_id') // corrected join
        ->orderBy('payments.payment_id', 'DESC')
        ->findAll();

    $data = [
        'title'    => 'Manage Payments',
        'payments' => $payments,
    ];

    return view('admin/payments/index', $data);
}


    // ================================
    // VIEW SINGLE PAYMENT
    // ================================
public function viewPayment($id)
{
    $payment = $this->paymentsModel
        ->select('
            payments.payment_id,
            payments.total_price,
            payments.status,
            payments.payment_proof,
            payments.created_at,

            booking.start_date,
            booking.end_date,

            users.fullname AS renter_name,
            users.email AS renter_email,
            users.contact AS renter_contact,

            cars.car_name,
            cars.brand AS car_brand,
            cars.plate_number,

            car_owners.fullname AS owner_name,
            car_owners.email AS owner_email,
            car_owners.contact AS owner_contact
        ')
        ->join('booking', 'booking.id = payments.booking_id')
        ->join('users', 'users.id = payments.renter_id')
        ->join('cars', 'cars.id = payments.car_id')
        ->join('car_owners', 'car_owners.id = cars.car_owner_id')
        ->where('payments.payment_id', $id)
        ->first();

    if (!$payment) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Payment not found');
    }

    return view('admin/payments/view', [
        'payment' => $payment,
        'title'   => 'Payment Details'
    ]);
}


public function approvePayment($id)
{
    $this->paymentsModel->update($id, [
        'status' => 'Approved'
    ]);

    return redirect()->to('/admin/payments')
        ->with('success', 'Payment approved successfully.');
}

public function rejectPayment($id)
{
    $this->paymentsModel->update($id, [
        'status' => 'Rejected'
    ]);

    return redirect()->to('/admin/payments')
        ->with('success', 'Payment rejected successfully.');
}


    // =========================================================================
    // RENTER PROFILE
    // =========================================================================
    public function manageRenters()
    {
        $data['renters'] = $this->penggunaModel->where('userlevel', 'renter')->findAll();
        $data['title'] = "Manage Renter Profile";
        return view('admin/renters/index', $data);
    }

    public function viewRenter($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('users u');
        $builder->select('u.fullname as fullname, u.username, u.contact, u.email, r.*');
        $builder->join('renters r', 'r.user_id = u.id', 'left'); 
        $builder->where('u.id', $id);
        
        $renter = $builder->get()->getRowArray();
        if (!$renter) return redirect()->to('admin/renters')->with('error', 'Renter profile not found');

        $history = $db->table('booking b')
            ->select('b.*, c.car_name')
            ->join('cars c', 'c.id = b.car_id')
            ->where('b.renter_id', $id)
            ->orderBy('b.start_date', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/renters/view', [
            'renter' => $renter,
            'history' => $history,
            'title' => 'Renter Detail'
        ]);
    }

    public function deleteRenter($id)
    {
        $renter = $this->penggunaModel->find($id);
        if (!$renter) return redirect()->to('admin/renters')->with('error', 'Renter not found');

        // Delete profile picture
        if (!empty($renter['profile_picture']) && !in_array($renter['profile_picture'], ['default-avatar.png'])) {
            $path = FCPATH . 'uploads/profiles/' . $renter['profile_picture'];
            if (file_exists($path)) unlink($path);
        }

        $db = \Config\Database::connect();
        $db->table('renters')->where('user_id', $id)->delete();
        $db->table('booking')->where('renter_id', $id)->delete();
        $this->penggunaModel->delete($id);

        return redirect()->to('admin/renters')->with('success', 'Renter deleted successfully');
    }

    // =========================================================================
    // CAR OWNER PROFILE
    // =========================================================================
    public function manageOwners()
    {
        $data = ['owners' => $this->carOwnerModel->findAll(), 'title' => 'Manage Car Owner Profile'];
        return view('admin/owners/owners', $data);
    }

    public function viewOwner($id)
    {
        $owner = $this->carOwnerModel->find($id);
        if (!$owner) return redirect()->to('admin/owners')->with('error', 'Owner not found');

        $db = \Config\Database::connect();
        $cars = $db->table('cars')->where('car_owner_id', $id)->get()->getResultArray();

        return view('admin/owners/owner_view', [
            'user' => $owner,
            'cars' => $cars,
            'title' => 'Owner Details'
        ]);
    }

public function updateOwner($id)
{
    $user = $this->carOwnerModel->find($id);
    if (!$user) return redirect()->to('admin/owners')->with('error', 'Owner not found');

    // REMOVED 'age' from this array to prevent the SQL #1054 column crash
    $data = [
        'fullname' => $this->request->getPost('fullname'),
        'contact'  => $this->request->getPost('contact'),
        'address'  => $this->request->getPost('address'),
    ];

    $profileImg = $this->request->getFile('profile_picture');
    if ($profileImg && $profileImg->isValid() && !$profileImg->hasMoved()) {
        $profileName = $profileImg->getRandomName();
        $profileImg->move(FCPATH . 'uploads/profiles', $profileName);
        $data['profile_picture'] = $profileName;

        if (!empty($user['profile_picture']) && !in_array($user['profile_picture'], ['default-avatar.png'])) {
            $oldPath = FCPATH . 'uploads/profiles/' . $user['profile_picture'];
            if (file_exists($oldPath)) unlink($oldPath);
        }
    }

    $this->carOwnerModel->update($id, $data);
    return redirect()->to('admin/owners/view/'.$id)->with('success', 'Owner profile updated successfully');
}

    public function deleteOwner($id)
    {
        $owner = $this->carOwnerModel->find($id);
        if (!$owner) return redirect()->to('admin/owners')->with('error', 'Owner not found');

        if (!empty($owner['profile_picture']) && !in_array($owner['profile_picture'], ['default-avatar.png'])) {
            $path = FCPATH . 'uploads/profiles/' . $owner['profile_picture'];
            if (file_exists($path)) unlink($path);
        }

        $db = \Config\Database::connect();
        $db->table('cars')->where('car_owner_id', $id)->delete();

        $this->carOwnerModel->delete($id);

        return redirect()->to('admin/owners')->with('success', 'Owner deleted successfully');
    }

    // =========================================================================
    // ADMIN PROFILE
    // =========================================================================
    public function profile()
    {
        $data = [
            'admin' => $this->penggunaModel->find(session()->get('id') ?? 1),
            'title' => 'Admin Profile'
        ];
        return view('admin/profile', $data);
    }

    public function updateProfile()
    {
        $id = session()->get('id') ?? 1;
        $admin = $this->penggunaModel->find($id);

        $data = [
            'fullname' => $this->request->getPost('fullname'),
            'contact'  => $this->request->getPost('contact'),
            'username' => $this->request->getPost('username'),
            'address'  => $this->request->getPost('address'),
            'age'      => $this->request->getPost('age'),
        ];

        $profileImg = $this->request->getFile('image');
        if ($profileImg && $profileImg->isValid() && !$profileImg->hasMoved()) {
            $profileName = $profileImg->getRandomName();
            $profileImg->move(FCPATH . 'uploads', $profileName);
            $data['image'] = $profileName;

            if (!empty($admin['image']) && !in_array($admin['image'], ['default.png', 'default.jpg'])) {
                if (file_exists(FCPATH . 'uploads/' . $admin['image'])) @unlink(FCPATH . 'uploads/' . $admin['image']);
            }
            session()->set('image', $profileName);
        }

        $coverImg = $this->request->getFile('cover_photo');
        if ($coverImg && $coverImg->isValid() && !$coverImg->hasMoved()) {
            $coverName = $coverImg->getRandomName();
            $coverImg->move(FCPATH . 'assets/img', $coverName);
            $data['cover_photo'] = $coverName;

            if (!empty($admin['cover_photo']) && !in_array($admin['cover_photo'], ['car2.jpg', 'car_bg.jpg'])) {
                if (file_exists(FCPATH . 'assets/img/' . $admin['cover_photo'])) @unlink(FCPATH . 'assets/img/' . $admin['cover_photo']);
            }
        }

        $this->penggunaModel->update($id, $data);
        return redirect()->to('admin/profile')->with('success', 'Changes saved successfully');
    }

    public function changePassword()
    {
        $id = session()->get('id') ?? 1;
        $admin = $this->penggunaModel->find($id);

        $currentPass = $this->request->getPost('current_password');
        $newPass = $this->request->getPost('new_password');
        $confirmPass = $this->request->getPost('confirm_password');

        if (!password_verify($currentPass, $admin['password'])) {
            return redirect()->to('admin/profile')->with('error', 'Wrong current password. Please try again.');
        }

        if ($newPass !== $confirmPass) {
            return redirect()->to('admin/profile')->with('error', 'New passwords do not match. Please re-type.');
        }

        $this->penggunaModel->update($id, [
            'password' => password_hash($newPass, PASSWORD_DEFAULT)
        ]);

        return redirect()->to('admin/profile')->with('success', 'Your password has been updated successfully!');
    }
    public function getNotifications()
{
    $bookingModel = new \App\Models\ModelBooking();

    // Get pending bookings
    $pending = $bookingModel
        ->select('booking.id, users.fullname AS customer_name, cars.car_name, booking.start_date')
        ->join('users', 'users.id = booking.renter_id')
        ->join('cars', 'cars.id = booking.car_id')
        ->where('booking.status', 'pending')
        ->orderBy('booking.created_at', 'DESC')
        ->findAll();

    return $this->response->setJSON($pending);
}

}
