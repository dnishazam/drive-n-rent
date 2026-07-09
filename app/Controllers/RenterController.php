<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelBooking;
use App\Models\ModelCarOwners;
use App\Models\ModelSchedule;
use App\Models\ModelReport;

class RenterController extends BaseController
{
    protected $carOwnerModel;
    protected $bookingModel;
    protected $scheduleModel;
    protected $reportModel;

   public function __construct()
{
    $this->carOwnerModel = new ModelCarOwners();
    $this->bookingModel  = new ModelBooking();
    $this->scheduleModel = new ModelSchedule();
    $this->reportModel   = new ModelReport();
    $this->db = \Config\Database::connect();
}

    // =====================================================
    // DASHBOARD RENTER (Landing Page)
    // =====================================================
    public function dashboard()
    {
        $userId = session()->get('user_id');

        $myTotalBookings = $this->bookingModel->where('renter_id', $userId)->countAllResults();
        
        $myPendingBookings = $this->bookingModel
            ->where('renter_id', $userId)
            ->where('status', 'pending')
            ->countAllResults();

        $myActiveTrips = $this->bookingModel
            ->where('renter_id', $userId)
            ->where('status', 'approved')
            ->where('completed_date', null)
            ->countAllResults();

        $recentActivity = $this->bookingModel
            ->select('booking.id, booking.booking_date, booking.status, booking.created_at, car_owners.fullname AS car_owner_name')
            ->join('car_owners', 'car_owners.id = booking.car_owners_id')
            ->where('booking.renter_id', $userId)
            ->orderBy('booking.created_at', 'DESC')
            ->findAll(5);

        $data = [
            'myTotalBookings'   => $myTotalBookings,
            'myPendingBookings' => $myPendingBookings,
            'myActiveTrips'     => $myActiveTrips,
            'availableCars'     => $this->carOwnerModel->countAllResults(),
            'recentActivity'    => $recentActivity,
        ];

        return view('Renter/dashboard', $data);
    }

    // =====================================================
    // AVAILABLE CARS (SEARCH RESULTS)
    // =====================================================
 public function availableCars()
    {
        $carModel = new \App\Models\ModelCars();
        $request = service('request');

        // 1. Ambil keyword dari search bar
        $search = $request->getGet('search'); 
        
        // 2. Mula Query Builder
        $builder = $carModel->table('cars');
        $builder->select('cars.*, car_owners.fullname as owner_name');
        $builder->join('car_owners', 'car_owners.id = cars.car_owner_id');
        
        // 3. Logic Filter (Kalau ada user search sesuatu)
        if (!empty($search)) {
            $builder->groupStart(); // Kurungan start (PENTING)
                $builder->like('cars.car_name', $search);
                $builder->orLike('cars.brand', $search);
                $builder->orLike('cars.location', $search); 
            $builder->groupEnd();   // Kurungan tutup
        }

        // Filter status mesti 'available'
        $builder->where('cars.status', 'available');
        
        // Dapatkan data
        $cars = $builder->findAll();

        // Hantar data ke View
        $data = [
            'cars' => $cars,
            'search' => $search // Hantar balik keyword supaya search bar tak hilang tulisan
        ];

        return view('Renter/available_cars', $data);
    }

    // =====================================================
    // MY BOOKINGS (Booking History)
    // =====================================================
public function mybookings()
    {
        $userId = session()->get('user_id');

        $mybookings = $this->bookingModel
            ->select('booking.*, cars.car_name, cars.brand, cars.car_image, cars.plate_number, payments.status as payment_status') 
            ->join('cars', 'cars.id = booking.car_id')
            ->join('payments', 'payments.booking_id = booking.id', 'left') // Join table payment
            ->where('booking.renter_id', $userId)
            ->orderBy('booking.created_at', 'DESC')
            ->findAll();

        return view('Renter/my_bookings', ['bookings' => $mybookings]);
    }

    // =====================================================
    // MAKE A BOOKING (Proses Submit)
    // =====================================================
    public function bookCar($id)
    {
        $carModel = new \App\Models\ModelCars();
        $selectedCar = $carModel->find($id);

        if (!$selectedCar) {
            return redirect()->to('renter/available-cars')->with('error', 'Kereta tidak dijumpai!');
        }

        if ($this->request->getPost()) {
            $bookingModel = new \App\Models\ModelBooking();
            
            $start = strtotime($this->request->getPost('start_date'));
            $end   = strtotime($this->request->getPost('end_date'));
            $days  = ceil(abs($end - $start) / 86400); 
            $days  = ($days == 0) ? 1 : $days; 

            $totalPrice = $days * $selectedCar['price_per_day'];

            $bookingData = [
                'renter_id'      => session()->get('user_id'),
                'car_id'         => $id,
                'car_owners_id'  => $selectedCar['car_owner_id'], 
                'booking_date'   => date('Y-m-d'),
                'start_date'     => $this->request->getPost('start_date'),
                'end_date'       => $this->request->getPost('end_date'),
                'total_price'    => $totalPrice,
                'status'         => 'pending',
                'payment_status' => 'Pending'
            ];

            if (!$bookingModel->save($bookingData)) {
                 dd($bookingModel->errors());
            }
            
            return redirect()->to(base_url('renter/bookings'))
                ->with('success', 'Tempahan berjaya! Menunggu kelulusan owner.');
        }

        return view('Renter/book_car', ['car' => $selectedCar]);
    }

    // =====================================================
    // PROFILE PAGE 
    // =====================================================
public function profile()
{
    $renterModel = new \App\Models\ModelRenters();
    $userId = session()->get('user_id');

    // Get renter data from database
    $renterData = $renterModel->where('user_id', $userId)->first();

    // If no renter record, use placeholders
    $renterData = $renterData ?? [
        'fullname'    => session()->get('username') ?? '-',
        'phone'       => '-',
        'address'     => 'Belum dikemaskini',
        'license_id'  => '-',
        'profile_pic' => 'default_avatar.png',
        'header_pic'  => 'profile_header.jpg',
        'license_pic' => 'license_placeholder.jpg',
        'age'         => null,
    ];

    // Merge with session data for username & email
    $fullData = [
        'username'    => session()->get('username') ?? '-',
        'email'       => session()->get('email') ?? '-',
        'status'      => 'Active',
        'fullname'    => $renterData['fullname'] ?? '-',
        'phone'       => $renterData['phone'] ?? '-',
        'address'     => $renterData['address'] ?? '-',
        'license_id'  => $renterData['license_id'] ?? '-',
        'age'         => $renterData['age'], // keep null if DB is null
        'profile_pic' => $renterData['profile_pic'] ?? 'default_avatar.png',
        'header_pic'  => $renterData['header_pic'] ?? 'profile_header.jpg',
        'license_pic' => $renterData['license_pic'] ?? 'license_placeholder.jpg',
        'renter_id'   => $renterData['renter_id'] ?? 'N/A',
    ];

    return view('Renter/profile', ['user' => $fullData]);
}



    // =====================================================
    // SHOW EDIT FORM
    // =====================================================
    public function editProfile()
    {
        $renterModel = new \App\Models\ModelRenters();
        $userId = session()->get('user_id');
        $renterData = $renterModel->where('user_id', $userId)->first();

        if (!$renterData) {
            $renterData = [
                'fullname' => '', 'phone' => '', 'address' => '', 
                'license_id' => '', 'email' => session()->get('email')
            ];
        } else {
            $renterData['email'] = session()->get('email');
        }

        return view('Renter/edit_profile', ['user' => $renterData]);
    }

    // =====================================================
    // PROCESS UPDATE (Bila tekan Save)
    // =====================================================
public function updateProfile()
{
    $renterModel = new \App\Models\ModelRenters();
    $userModel   = new \App\Models\UserModel();
    $userId      = session()->get('user_id');

    // ---------------------------
    // 1. Collect form data
    // ---------------------------
    $dataToSave = [
        'user_id'    => $userId,
        'fullname'   => $this->request->getPost('fullname'),
        'phone'      => $this->request->getPost('phone'),
        'address'    => $this->request->getPost('address'),
        'license_id' => $this->request->getPost('license_id'),
    ];

    $newEmail = $this->request->getPost('email'); // NEW: email from form

    // ---------------------------
    // 2. Handle file uploads
    // ---------------------------
    $files = ['profile_pic', 'header_pic', 'license_pic'];
    foreach ($files as $fileField) {
        $file = $this->request->getFile($fileField);
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'images', $newName);
            $dataToSave[$fileField] = $newName;
        }
    }

    // ---------------------------
    // 3. Check if renter exists
    // ---------------------------
    $existingUser = $renterModel->where('user_id', $userId)->first();

    if (!$existingUser) {
        // Generate renter_id
        $db = \Config\Database::connect();
        $lastRenter = $db->table('renters')
            ->select('renter_id')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRow();

        $lastNumber = $lastRenter ? intval(substr($lastRenter->renter_id, 3)) : 0;
        $dataToSave['renter_id'] = 'REN' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        $renterModel->save($dataToSave);
    } else {
        $renterModel->update($existingUser['id'], $dataToSave);
    }

    // ---------------------------
    // 4. Update email in users table & session
    // ---------------------------
    if ($newEmail) {
        $userModel->update($userId, ['email' => $newEmail]);
        session()->set('email', $newEmail);
    }

    // ---------------------------
    // 5. Redirect back
    // ---------------------------
    return redirect()->to(base_url('renter/profile'))
        ->with('success', 'Profile berjaya dikemaskini!');
}

 // ===============================
    // REPORT / COMPLAINT SYSTEM
    // ===============================
    public function reportSystem()
    {
        $userId = session()->get('user_id');

        // 1. Tarik Booking List (Approved/Completed)
        // Supaya user boleh pilih: "Saya nak report pasal booking Myvi semalam"
        $bookings = $this->bookingModel
            ->select('booking.id, booking.start_date, cars.car_name, cars.plate_number')
            ->join('cars', 'cars.id = booking.car_id')
            ->where('booking.renter_id', $userId)
            ->whereIn('booking.status', ['approved', 'completed', 'cancelled']) // Boleh report walaupun cancel
            ->orderBy('booking.created_at', 'DESC')
            ->findAll();

        return view('Renter/report_system', ['bookings' => $bookings]);
    }

public function submitReportSystem()
{
    $renterId     = session()->get('user_id');
    $bookingId    = $this->request->getPost('booking_id');
    $problemType  = $this->request->getPost('problem_type');
    $description  = $this->request->getPost('description');

    // -----------------------------
    // FILE UPLOAD
    // -----------------------------
    $fileName = null;
    $file = $this->request->getFile('evidence_file');

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $fileName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/reports', $fileName);
    }

    // -----------------------------
    // BOOKING INFO (OPTIONAL)
    // -----------------------------
    $carId = null;
    $ownerId = null;

    if (!empty($bookingId) && $bookingId != 0) {
        $booking = $this->bookingModel
            ->select('car_id, car_owners_id')
            ->find($bookingId);

        if ($booking) {
            $carId   = $booking['car_id'];
            $ownerId = $booking['car_owners_id'];
        }
    }

    // -----------------------------
    // SAVE REPORT
    // -----------------------------
    $this->reportModel->insert([
        'renter_id'     => $renterId,
        'booking_id'    => $bookingId != 0 ? $bookingId : null,
        'car_id'        => $carId,
        'owner_id'      => $ownerId,
        'problem_type'  => $problemType,
        'description'   => $description,
        'evidence_file' => $fileName,
        'status'        => 'Pending',
        'created_at'    => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('renter/report-system')
                     ->with('success', 'Laporan berjaya dihantar. Pihak admin akan menyemak laporan anda.');
}

    // =====================================================
    // CHANGE PASSWORD LOGIC
    // =====================================================
    public function changePassword()
    {
        $session = session();
        $userModel = new \App\Models\UserModel(); 
        $userId = $session->get('user_id');

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');

        $user = $userModel->find($userId);

        if ($user && password_verify($currentPassword, $user['password'])) {
            
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            $userModel->update($userId, [
                'password' => $hashedPassword
            ]);

            return redirect()->to(base_url('renter/profile'))
                ->with('success', 'Kata laluan berjaya ditukar!');
        } else {
            return redirect()->to(base_url('renter/profile'))
                ->with('error', 'Kata laluan lama salah!');
        }
    }

    // =====================================================
    // CONTACT PAGE
    // =====================================================
    public function contact()
    {
        return view('Renter/contact');
    }

// ===============================
    // PAYMENT PAGE (View)
    // ===============================
    public function payment($bookingId)
    {
        $userId = session()->get('user_id');
        
        // FIX: Tukar 'payments.id' kepada 'payments.payment_id'
        $bookingDetails = $this->bookingModel
            ->select('booking.*, cars.car_name, cars.plate_number, cars.price_per_day, payments.payment_id, payments.status as payment_status, payments.payment_proof')
            ->join('cars', 'cars.id = booking.car_id')
            ->join('payments', 'payments.booking_id = booking.id', 'left') 
            ->where('booking.id', $bookingId)
            ->where('booking.renter_id', $userId)
            ->first();

        if (!$bookingDetails) {
            return redirect()->back()->with('error', 'Booking not found');
        }

        $start = strtotime($bookingDetails['start_date']);
        $end   = strtotime($bookingDetails['end_date']);
        $days  = ceil(abs($end - $start) / 86400);
        $days  = ($days == 0) ? 1 : $days;

        return view('Renter/payment', [
            'booking' => $bookingDetails,
            'days'    => $days
        ]);
    }
// ===============================
    // SUBMIT RECEIPT (Process)
    // ===============================
    public function submitPayment()
    {
        $bookingId = $this->request->getPost('booking_id');
        $amount    = $this->request->getPost('amount');
        
        $file = $this->request->getFile('payment_proof');
        $fileName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/payments', $fileName);
        } else {
            return redirect()->back()->with('error', 'Sila upload gambar resit yang sah.');
        }

        // 🔥 FIX: Panggil database connection manual kat sini
        $db = \Config\Database::connect();

        // Check record lama (Guna $db biasa, bukan $this->db)
        $existingPayment = $db->table('payments')->where('booking_id', $bookingId)->get()->getRow();

        
                    $data = [
                              'booking_id'    => $bookingId,
                              'renter_id'     => session()->get('user_id'),
                              'car_id'        => $this->request->getPost('car_id'),
                              'start_date'    => $this->request->getPost('start_date'),
                              'end_date'      => $this->request->getPost('end_date'),
                              'total_price'   => $amount,
                              'payment_proof' => $fileName,
                              'status'        => 'pending',
                              'updated_at'    => date('Y-m-d H:i:s')
                           ];


        if ($existingPayment) {
            // Update (Guna $db->table)
            $db->table('payments')->where('payment_id', $existingPayment->payment_id)->update($data);
        } else {
            // Insert (Guna $db->table)
            $data['created_at'] = date('Y-m-d H:i:s');
            $db->table('payments')->insert($data);
        }

        return redirect()->to('/renter/bookings')->with('success', 'Resit berjaya dihantar! Sila tunggu pengesahan.');
    }
// =====================================================
    // 1. PAGE UTAMA: LIST FEEDBACK (Logic Tanpa Booking ID)
    // =====================================================
    public function feedbackList()
    {
        $bookingModel = new \App\Models\ModelBooking();
        $userId = session()->get('user_id');

        $completedRides = $bookingModel
            ->select('booking.*, cars.car_name, cars.brand, cars.car_image, cars.plate_number')
            ->join('cars', 'cars.id = booking.car_id')
            
            // 🔥 UPDATE: Join table 'feedback' (tanpa s) guna Car ID & User ID
            ->join('feedback', 'feedback.car_id = booking.car_id AND feedback.user_id = booking.renter_id', 'left')
            
            ->where('booking.renter_id', $userId)
            ->where('booking.status', 'completed')
            
            // Filter: Hanya ambil kalau belum ada rekod dalam table feedback
            ->where('feedback.id IS NULL') 
            
            ->orderBy('booking.id', 'DESC')
            ->findAll();

        // Optional: Filter manual untuk elak duplicate kalau user sewa kereta sama byk kali
        $uniqueRides = [];
        $seenCars = [];
        foreach($completedRides as $ride){
            if(!in_array($ride['car_id'], $seenCars)){
                $uniqueRides[] = $ride;
                $seenCars[] = $ride['car_id'];
            }
        }

        return view('Renter/feedback_list', ['rides' => $uniqueRides]);
    }

    // =====================================================
    // 2. PAGE BORANG RATING
    // =====================================================
    public function feedbackForm($bookingId)
    {
        $bookingModel = new \App\Models\ModelBooking();
        $userId = session()->get('user_id');
        
        $booking = $bookingModel
            ->select('booking.*, cars.car_name, cars.brand, cars.car_image, cars.id as car_real_id')
            ->join('cars', 'cars.id = booking.car_id')
            ->where('booking.renter_id', $userId)
            ->find($bookingId);

        if (!$booking) {
            return redirect()->to('renter/feedback-list')->with('error', 'Tempahan tidak dijumpai.');
        }

        return view('Renter/rate_car', ['b' => $booking]);
    }

    // =====================================================
    // 3. PROSES SUBMIT FEEDBACK
    // =====================================================
    public function submitFeedback()
    {
        $feedbackModel = new \App\Models\ModelFeedback(); 

        $data = [
            // Tak perlu booking_id
            'user_id'     => session()->get('user_id'),
            'car_id'      => $this->request->getPost('car_id'),
            'rating'      => $this->request->getPost('rating'),
            'comment'     => $this->request->getPost('comment'),
            'created_at'  => date('Y-m-d H:i:s')
        ];

        $feedbackModel->save($data);

        return redirect()->to(base_url('renter/feedback-list'))
            ->with('success', 'Terima kasih! Feedback anda telah disimpan.');
    }
 
    // =====================================================
    // CANCEL BOOKING
    // =====================================================
    public function cancelBooking($id)
    {
        $bookingModel = new \App\Models\ModelBooking();
        $userId = session()->get('user_id');

        $booking = $bookingModel->find($id);

        if (!$booking || $booking['renter_id'] != $userId) {
            return redirect()->to('renter/bookings')->with('error', 'Tempahan tidak sah!');
        }

        if ($booking['status'] != 'pending') {
            return redirect()->to('renter/bookings')->with('error', 'Tempahan ini tidak boleh dibatalkan.');
        }

        $bookingModel->update($id, [
            'status' => 'cancelled',
            'cancel_reason' => 'Dibatalkan oleh Renter' 
        ]);

        return redirect()->to(base_url('renter/bookings'))
            ->with('success', 'Tempahan berjaya dibatalkan.');
    }

 
// ===============================
    // REFUND SYSTEM
    // ===============================
    
    // 1. Tunjuk Form Refund
    public function requestRefund($bookingId)
    {
        // Cari booking details
        $booking = $this->bookingModel->find($bookingId);
        
        if(!$booking) return redirect()->back()->with('error', 'Booking not found');

        return view('Renter/request_refund', ['booking' => $booking]);
    }

    // 2. Submit Refund
 public function submitRefund()
    {
        $refundModel = new \App\Models\ModelRefunds();
        
        $bookingId = $this->request->getPost('booking_id');
        $reason    = $this->request->getPost('reason');
        $amount    = $this->request->getPost('amount'); // Harga asal (Total Paid)

        // Logic Caj: Contoh RM 0. (Nanti admin boleh edit masa process)
        $charge = 0; 
        $finalRefund = $amount - $charge;

        $data = [
            'booking_id'        => $bookingId,
            'renter_id'         => session()->get('user_id'), // Pastikan simpan renter_id
            'refund_id_custom'  => 'REF-' . strtoupper(substr(md5(time()), 0, 6)),
            
            // 🔥 FIX: Simpan nombor sahaja (Decimal), jangan letak 'RM'
            'refund_amount'     => $charge,           // Ini Caj
            'refundable_amount' => $finalRefund,      // Ini Baki user dapat
            
            'reason'            => $reason,
            'status'            => 'pending',
            'created_at'        => date('Y-m-d H:i:s')
        ];

        $refundModel->insert($data);
        $this->bookingModel->update($bookingId, ['status' => 'cancelled']);

        return redirect()->to('/renter/my-refunds')->with('success', 'Permintaan refund berjaya dihantar!');
    }

    // 3. Page List Refund
    public function myRefunds()
    {
        $userId = session()->get('user_id');
        $refundModel = new \App\Models\ModelRefunds();

        // Join table booking & cars untuk dapat info lengkap
        $refunds = $refundModel
            ->select('refunds.*, booking.total_price as original_paid, booking.start_date, booking.end_date, cars.car_name, cars.plate_number, cars.brand, cars.car_image')
            ->join('booking', 'booking.id = refunds.booking_id')
            ->join('cars', 'cars.id = booking.car_id')
            ->where('refunds.renter_id', $userId) // Guna column renter_id dalam table refunds
            ->orderBy('refunds.created_at', 'DESC')
            ->findAll();

        return view('Renter/my_refunds', ['refunds' => $refunds]);
    }
// ===============================
    // DELETE BOOKING HISTORY
    // ===============================
    public function deleteBooking($id)
    {
        $userId = session()->get('user_id');
        
        // 1. Cari booking tu & pastikan ia milik user yang sedang login
        $booking = $this->bookingModel->where('id', $id)
                                      ->where('renter_id', $userId)
                                      ->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found or access denied.');
        }

        // 2. Check Status: Hanya boleh delete kalau dah "Basi" (Selesai/Batal)
        $allowedStatus = ['cancelled', 'rejected', 'completed'];

        if (in_array($booking['status'], $allowedStatus)) {
            
            // Delete record (Database awak ada CASCADE, so payment & refund akan auto-delete sekali)
            $this->bookingModel->delete($id);
            
            return redirect()->back()->with('success', 'Rekod tempahan berjaya dipadam.');
        } else {
            return redirect()->back()->with('error', 'Tidak boleh padam tempahan yang masih aktif.');
        }
    }

}