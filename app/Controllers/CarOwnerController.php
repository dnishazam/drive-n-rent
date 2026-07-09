<?php

namespace App\Controllers;

use App\Models\ModelCars;
use App\Models\ModelCarOwners;
use App\Models\ModelBooking;
use App\Models\ModelPengguna;

class CarOwnerController extends BaseController
{
    protected $carModel;
    protected $carOwnerModel;
    protected $bookingModel;
    protected $penggunaModel;

    public function __construct()
    {
        $this->carModel      = new ModelCars();
        $this->carOwnerModel = new ModelCarOwners();
        $this->bookingModel  = new ModelBooking();
        $this->penggunaModel = new ModelPengguna();

        helper(['url', 'form', 'session', 'text']);
    }

    /* =====================================================
       DASHBOARD & ANALYTICS
    ===================================================== */
    public function dashboard()
    {
        $carOwnerId = session()->get('car_owner_id');
        if (!$carOwnerId) return redirect()->to('/login')->with('error', 'Please login first');

        $pendingBookings = $this->bookingModel
            ->where('car_owners_id', $carOwnerId)
            ->where('status', 'pending')
            ->countAllResults();

        $activeRentals = $this->bookingModel
            ->where('car_owners_id', $carOwnerId)
            ->whereIn('status', ['approved', 'completed'])
            ->countAllResults();

        $totalCarList = $this->carModel
            ->where('car_owner_id', $carOwnerId)
            ->countAllResults();

        $totalEarningsRow = $this->bookingModel
            ->selectSum('total_price')
            ->where('car_owners_id', $carOwnerId)
            ->whereIn('status', ['approved', 'completed'])
            ->first();
        $totalEarnings = $totalEarningsRow['total_price'] ?? 0;

        $currentMonthEarnings = $this->bookingModel
            ->selectSum('total_price')
            ->where('car_owners_id', $carOwnerId)
            ->whereIn('status', ['approved', 'completed'])
            ->where('MONTH(created_at)', date('m'))
            ->where('YEAR(created_at)', date('Y'))
            ->first()['total_price'] ?? 0;

        $recentBookings = $this->bookingModel
            ->select('booking.*, cars.car_name')
            ->join('cars', 'cars.id = booking.car_id')
            ->where('booking.car_owners_id', $carOwnerId)
            ->orderBy('booking.created_at', 'DESC')
            ->findAll(5);

        $db = \Config\Database::connect();
        $chartResults = $db->query("
            SELECT DATE_FORMAT(created_at, '%b') AS month, SUM(total_price) AS total
            FROM booking
            WHERE car_owners_id = ? AND status IN ('approved', 'completed')
            GROUP BY MONTH(created_at), month
            ORDER BY MONTH(created_at) ASC
        ", [$carOwnerId])->getResultArray();

        return view('CarOwner/dashboard', [
            'pendingBookings'      => $pendingBookings,
            'activeRentals'        => $activeRentals,
            'totalCarList'         => $totalCarList,
            'totalEarnings'        => $totalEarnings,
            'currentMonthEarnings' => $currentMonthEarnings,
            'recentBookings'       => $recentBookings,
            'chartLabels'          => array_column($chartResults, 'month'),
            'chartData'            => array_column($chartResults, 'total')
        ]);
    }

    /* =====================================================
       CAR MANAGEMENT (CRUD)
    ===================================================== */
    public function manageCars()
    {
        $carOwnerId = session()->get('car_owner_id');
        $cars = $this->carModel->where('car_owner_id', $carOwnerId)->orderBy('created_at', 'DESC')->findAll();
        return view('CarOwner/ManageCar/manage_cars', ['cars' => $cars]);
    }

    public function createCar()
    {
        if ($this->request->is('post')) {
            $img = $this->request->getFile('car_image');
            $fileName = 'default_car.jpg';
            if ($img && $img->isValid() && !$img->hasMoved()) {
                $fileName = $img->getRandomName();
                $img->move(FCPATH . 'images', $fileName);
            }

            $this->carModel->insert([
                'car_owner_id'  => session()->get('car_owner_id'),
                'car_name'      => $this->request->getPost('car_name'),
                'brand'         => $this->request->getPost('brand'),
                'plate_number'  => $this->request->getPost('plate_number'),
                'price_per_day' => $this->request->getPost('price_per_day'),
                'location'      => $this->request->getPost('location'),
                'car_image'     => $fileName,
                'status'        => 'available'
            ]);
            return redirect()->to('/car-owner/manageCars')->with('success', 'Car added!');
        }
        return view('CarOwner/ManageCar/create_car');
    }

    /* =====================================================
       RENTALS / BOOKINGS (RE-ADDED METHOD)
    ===================================================== */
    public function rentals($status = 'upcoming', $view_type = 'booking')
    {
        $carOwnerId = session()->get('car_owner_id');
        if (!$carOwnerId) return redirect()->to('/login');

        $builder = $this->bookingModel
            ->select('booking.id AS booking_id, booking.*, cars.car_name, cars.plate_number, users.fullname AS renter_name')
            ->join('cars', 'cars.id = booking.car_id')
            ->join('users', 'users.id = booking.renter_id')
            ->where('booking.car_owners_id', $carOwnerId);

        if ($view_type === 'confirmation') {
            $builder->where('booking.status', 'pending');
        } else {
            if ($status === 'upcoming') {
                $builder->where('booking.status', 'approved');
            } elseif ($status === 'ongoing') {
                $builder->where('booking.status', 'ongoing');
            } elseif ($status === 'cancel') {
                $builder->whereIn('booking.status', ['cancelled', 'rejected']); 
            }
        }

        return view('CarOwner/rentals/rental', [
            'rentals' => $builder->findAll(),
            'active_tab' => $status,
            'view_type' => $view_type
        ]);
    }

    public function updateStatus($id, $status)
    {
        $booking = $this->bookingModel->find($id);
        if (!$booking) return redirect()->back();

        if ($status === 'approved') {
            $this->carModel->update($booking['car_id'], ['status' => 'unavailable']);
        } elseif (in_array($status, ['completed', 'rejected', 'cancelled'])) {
            $this->carModel->update($booking['car_id'], ['status' => 'available']);
        }

        $this->bookingModel->update($id, ['status' => $status]);
        
        $msg = "Booking " . ucfirst($status) . " successfully!";
        return redirect()->back()->with('success', $msg);
    }

    /* =====================================================
       REPORTS
    ===================================================== */
    public function report()
    {
        $carOwnerId = session()->get('car_owner_id');
        $db = \Config\Database::connect();
        
        $data['cars'] = $this->carModel->where('car_owner_id', $carOwnerId)->findAll();
        $data['bookings'] = $this->bookingModel
            ->select('booking.id, users.fullname as renter_name, cars.car_name')
            ->join('users', 'users.id = booking.renter_id')
            ->join('cars', 'cars.id = booking.car_id')
            ->where('booking.car_owners_id', $carOwnerId)
            ->findAll();
        
        $data['my_reports'] = $db->table('reports')
            ->select('reports.*, cars.car_name')
            ->join('cars', 'cars.id = reports.car_id')
            ->where('reports.car_owner_id', $carOwnerId)
            ->orderBy('submitted_at', 'DESC')
            ->get()->getResultArray();

        return view('CarOwner/report', $data);
    }

    public function submitReport()
    {
        $carOwnerId = session()->get('car_owner_id');
        $img = $this->request->getFile('evidence_file'); // Matched your HTML
        $fileName = null;
        
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $fileName = $img->getRandomName();
            $img->move(FCPATH . 'uploads/reports', $fileName);
        }

        $db = \Config\Database::connect();
        $db->table('reports')->insert([
            'car_owner_id'  => $carOwnerId,
            'car_id'        => $this->request->getPost('car_id'),
            'booking_id'    => $this->request->getPost('booking_id'),
            'problem_type'  => $this->request->getPost('problem_type'),
            'description'   => $this->request->getPost('description'),
            'evidence_file' => $fileName,
            'title'         => 'Incident Report - ' . $this->request->getPost('problem_type'),
            'status'        => 'pending',
            'submitted_at'  => date('Y-m-d H:i:s'),
            'created_at'    => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('car-owner/report'))->with('success', 'Report submitted successfully!');
    }

    /* =====================================================
       FEEDBACK & PROFILE
    ===================================================== */
    public function feedback()
    {
        $carOwnerId = session()->get('car_owner_id');
        $db = \Config\Database::connect();
        $feedbacks = $db->table('feedback')
            ->select('feedback.*, users.fullname as renter_name, cars.car_name')
            ->join('users', 'users.id = feedback.user_id')
            ->join('cars', 'cars.id = feedback.car_id')
            ->where('cars.car_owner_id', $carOwnerId)
            ->get()->getResultArray();

        return view('CarOwner/feedback', ['feedbacks' => $feedbacks]);
    }

    public function updateProfile()
    {
        $carOwnerId = session()->get('car_owner_id');
        $data = [
            'fullname' => $this->request->getPost('fullname'),
            'contact'  => $this->request->getPost('contact'),
            'address'  => $this->request->getPost('address'),
        ];

        $img = $this->request->getFile('profile_picture');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move(FCPATH . 'uploads/profiles', $newName);
            $data['profile_picture'] = $newName;
        }

        $this->carOwnerModel->update($carOwnerId, $data);
        return redirect()->back()->with('success', 'Profile updated!');
    }
    public function editCar($id)
    {
        // 1. Check if the car belongs to the logged-in owner
        $carOwnerId = session()->get('car_owner_id');
        $car = $this->carModel->where('id', $id)->where('car_owner_id', $carOwnerId)->first();

        if (!$car) {
            return redirect()->to('/car-owner/manageCars')->with('error', 'Car not found or unauthorized.');
        }

        // 2. Handle POST update
        if ($this->request->is('post')) {
            $data = [
                'car_name'      => $this->request->getPost('car_name'),
                'brand'         => $this->request->getPost('brand'),
                'plate_number'  => $this->request->getPost('plate_number'),
                'price_per_day' => $this->request->getPost('price_per_day'),
                'status'        => $this->request->getPost('status'),
            ];

            // Handle file upload if provided
            $img = $this->request->getFile('car_image');
            if ($img && $img->isValid() && !$img->hasMoved()) {
                $fileName = $img->getRandomName();
                $img->move(FCPATH . 'images', $fileName);
                $data['car_image'] = $fileName;
            }

            $this->carModel->update($id, $data);
            return redirect()->to('/car-owner/manageCars')->with('success', 'Car updated successfully!');
        }

        // 3. Handle GET (show the form)
        return view('CarOwner/ManageCar/edit_car', ['car' => $car]);
    }
}