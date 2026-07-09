<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =======================================================
// DEFAULT ROUTES
// =======================================================
$routes->get('/', 'Home::index');
$routes->get('dashboard', 'Home::dashboard');

// =======================================================
// AUTH ROUTES
// =======================================================
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');
$routes->get('logout', 'Auth::logout');

// =======================================================
// REGISTER ROUTES
// =======================================================
$routes->get('register', 'Auth::register');
$routes->post('register/store', 'Auth::store');

// =======================================================
// PASSWORD RESET
// =======================================================
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::sendResetLink');
$routes->get('reset-password', 'Auth::resetPassword');
$routes->post('reset-password', 'Auth::updatePassword');

// =======================================================
// ADMIN ROUTES (FILTERED)
// =======================================================
$routes->group('admin', ['filter' => 'AdminAuthFilter'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'AdminController::dashboard');

    // ====================
    // BOOKINGS
    // ====================
    $routes->get('bookings', 'AdminController::bookings');

    // Approve / Reject Booking
    $routes->get(
        'booking/update/(:num)/(:segment)',
        'AdminController::updateBookingStatus/$1/$2'
    );

    // ====================
    // PAYMENTS
    // ====================
    $routes->get('payments', 'AdminController::payments');
    $routes->get('payments/view/(:num)', 'AdminController::viewPayment/$1');
    $routes->get('payments/approve/(:num)', 'AdminController::approvePayment/$1');
    $routes->get('payments/reject/(:num)', 'AdminController::rejectPayment/$1');

    // ====================
    // REFUNDS
    // ====================
    $routes->get('refunds', 'AdminController::refunds');
    $routes->get('refunds/view/(:num)', 'AdminController::viewRefund/$1');
    $routes->post('refunds/update/(:num)', 'AdminController::updateRefund/$1');

    // ====================
    // REPORTS
    // ====================
    $routes->get('reports', 'AdminController::manageReports');
    $routes->get('reports/view/(:num)', 'AdminController::viewReport/$1');
    $routes->match(['get','post'], 'reports/resolve/(:num)', 'AdminController::resolveReport/$1');

    // ====================
    // RENTERS
    // ====================
    $routes->get('renters', 'AdminController::manageRenters');
    $routes->get('renters/view/(:num)', 'AdminController::viewRenter/$1');
    $routes->get('renters/delete/(:num)', 'AdminController::deleteRenter/$1');

    // ====================
    // CAR OWNERS
    // ====================
    $routes->get('owners', 'AdminController::manageOwners');
    $routes->get('owners/view/(:num)', 'AdminController::viewOwner/$1');
    $routes->get('owners/delete/(:num)', 'AdminController::deleteOwner/$1');
    $routes->post('owners/update/(:num)', 'AdminController::updateOwner/$1');
    
    // ====================
    // PROFILE
    // ====================
    $routes->get('profile', 'AdminController::profile');
    $routes->post('profile/update', 'AdminController::updateProfile');
    $routes->post('profile/change-password', 'AdminController::changePassword');
    
    // ====================
    // NOTIFICATIONS
    // ====================
    $routes->get('admin/notifications', 'AdminController::getNotifications');

});

// =======================================================
// CAR OWNER ROUTES
// =======================================================
$routes->group('car-owner', ['filter' => 'CarOwnerAuthFilter'], function ($routes) {

    // DASHBOARD
    $routes->get('dashboard', 'CarOwnerController::dashboard');

    // CAR MANAGEMENT (CRUD)
    $routes->get('manageCars', 'CarOwnerController::manageCars');
    $routes->match(['get','post'], 'createCar', 'CarOwnerController::createCar');
    $routes->match(['get','post'], 'editCar/(:num)', 'CarOwnerController::editCar/$1');
    $routes->get('deleteCar/(:num)', 'CarOwnerController::deleteCar/$1');

    // RENTALS / BOOKINGS
    $routes->get('rentals', 'CarOwnerController::rentals');
    $routes->get('rentals/(:segment)', 'CarOwnerController::rentals/$1');
    $routes->get('rentals/(:segment)/(:segment)', 'CarOwnerController::rentals/$1/$2');

    // STATUS UPDATES
    $routes->get('updateStatus/(:num)/(:segment)', 'CarOwnerController::updateStatus/$1/$2');

    // PROFILE & SETTINGS
    // Using individual routes to match the modals in your view
    $routes->get('profile', 'CarOwnerController::profile');
    $routes->post('profile/update', 'CarOwnerController::updateProfile');
    $routes->post('profile/change-password', 'CarOwnerController::changePassword');

    // INCIDENT REPORTS
    $routes->get('report', 'CarOwnerController::report');
    $routes->post('report/submit', 'CarOwnerController::submitReport'); // Fixed the 404 here

    // CUSTOMER FEEDBACK
    $routes->get('feedback', 'CarOwnerController::feedback');
    $routes->post('feedback/reply', 'CarOwnerController::replyFeedback');

});


// =======================================================
// RENTER ROUTES
// =======================================================
$routes->group('renter', ['filter' => 'RenterAuthFilter'], function ($routes) {

    $routes->get('dashboard', 'RenterController::dashboard');
    $routes->get('available-cars', 'RenterController::availableCars');

    // Booking
    $routes->match(['get','post'], 'book-car/(:num)', 'RenterController::bookCar/$1');
    $routes->get('bookings', 'RenterController::myBookings');
    $routes->get('delete-booking/(:num)', 'RenterController::deleteBooking/$1');
    $routes->get('cancel-booking/(:num)', 'RenterController::cancelBooking/$1');

    // Payment
    $routes->get('payment/(:num)', 'RenterController::payment/$1');
    $routes->post('submit-payment', 'RenterController::submitPayment');

    // Refund
    $routes->get('request-refund/(:num)', 'RenterController::requestRefund/$1');
    $routes->post('submit-refund', 'RenterController::submitRefund');
    $routes->get('my-refunds', 'RenterController::myRefunds');

    // Profile
    $routes->get('profile', 'RenterController::profile');
    $routes->get('profile/edit', 'RenterController::editProfile');
    $routes->post('profile/update', 'RenterController::updateProfile');
    $routes->post('change-password', 'RenterController::changePassword');

    // Reports & Feedback
    $routes->get('report-system', 'RenterController::reportSystem');          
    $routes->post('report-system/submit', 'RenterController::submitReportSystem');
    $routes->get('feedback-list', 'RenterController::feedbackList');
    $routes->get('rate-car/(:num)', 'RenterController::feedbackForm/$1');
    $routes->post('submit-feedback', 'RenterController::submitFeedback');
    $routes->post('feedback/submit', 'RenterController::submitFeedback');

//  Contact Page
    $routes->get('renter/contact', 'RenterController::contact');
});

// =======================================================
// STATIC PAGES
// =======================================================
$routes->view('about', 'about');
$routes->view('features', 'features');
$routes->view('pricing', 'pricing');
$routes->view('solution', 'solution');
$routes->get('launch-panel', 'Home::launchPanel');
// =======================================================
// IMAGE ACCESS
// =======================================================
$routes->get(
    'uploads/images/(:segment)',
    'CarOwnerController::showImage/$1'
);
