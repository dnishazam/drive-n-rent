<?php

namespace App\Controllers;

use App\Models\ModelPengguna;
use App\Models\ModelBooking;

class Home extends BaseController
{
    public function index()
    {
        return view('index');
    }

public function dashboard()
    {
        // Models
        $userModel    = new ModelPengguna();
        $bookingModel = new ModelBooking();
        $db           = \Config\Database::connect();

        // 1. User Metrics (Aligned with SQL dump 'userlevel' values)
        // Your SQL uses 'renter', 'admin', and 'car owner'
        $data['totalDriver']  = $userModel->where('userlevel', 'renter')->countAllResults();
        $data['totalAdmin']   = $userModel->where('userlevel', 'admin')->countAllResults();
        $data['totalStudent'] = $userModel->where('userlevel', 'car owner')->countAllResults();

        // 2. Booking Metrics
        $data['totalBookings']    = $bookingModel->countAllResults();
        $data['approvedBookings'] = $bookingModel->where('status', 'approved')->countAllResults();
        $data['pendingBookings']  = $bookingModel->where('status', 'pending')->countAllResults();

        // 3. Recent Activity (Latest 5 records)
        $data['recentActivity'] = $bookingModel->select('id, status, created_at')
                                               ->orderBy('created_at', 'DESC')
                                               ->findAll(5);

        // 4. Monthly Chart Data (ONLY_FULL_GROUP_BY Safe)
        $query = $db->query("
            SELECT 
                month_label,
                COUNT(*) AS total,
                SUM(status = 'approved') AS approved
            FROM (
                SELECT 
                    DATE_FORMAT(created_at, '%b %Y') AS month_label,
                    DATE_FORMAT(created_at, '%Y-%m') AS ym,
                    status
                FROM booking
            ) AS sub
            GROUP BY ym, month_label
            ORDER BY ym ASC
        ");

        $monthlyData = $query->getResultArray();

        // Format data specifically for Chart.js in your view
        $monthlyStats = [
            'labels'   => [],
            'bookings' => [],
            'approved' => [],
        ];

        foreach ($monthlyData as $row) {
            $monthlyStats['labels'][]   = $row['month_label'];
            $monthlyStats['bookings'][] = (int) $row['total'];
            $monthlyStats['approved'][] = (int) $row['approved'];
        }

        $data['monthlyStats'] = $monthlyStats;

        // Return view
        return view('dashboard', $data);
    }

  public function launchPanel()
{
    $session = session();

    // 1. Check if user is logged in
    if (!$session->has('isLoggedIn')) {
        return redirect()->to('/login')->with('error', 'Please login to access your panel.');
    }

    // 2. Identify the role and redirect accordingly
    $userLevel = $session->get('userlevel');

    switch ($userLevel) {
        case 'admin':
            return redirect()->to('/admin/dashboard');
        case 'car owner':
            return redirect()->to('/car-owner/dashboard');
        case 'renter':
            return redirect()->to('/renter/dashboard');
        default:
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
    }
}
}
