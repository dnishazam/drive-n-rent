<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Car Owner Dashboard') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Unified Global Theme */
        body { font-family: 'Poppins', sans-serif; background-color: #f1f5f9; color: #334155; }
        
        /* Navbar - Navy */
        .navbar { background-color: #0f172a; padding: 18px 0; border-bottom: 3px solid #1e40af; }
        .navbar-brand { font-size: 24px; font-weight: 800; color: #f8fafc; text-transform: uppercase; letter-spacing: 1px; }
        .navbar-brand span { color: #38bdf8; }
        .nav-links a { color: #cbd5e1; font-size: 13px; font-weight: 500; text-transform: uppercase; margin-left: 25px; text-decoration: none; }
        .nav-links a:hover, .nav-links a.active { color: #38bdf8; }
        
        /* Components */
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); background: #ffffff; }
        .btn-primary-navy { background-color: #1e40af; color: #ffffff; border-radius: 50px; padding: 10px 30px; font-weight: 600; }
        .btn-primary-navy:hover { background-color: #1e3a8a; color: #ffffff; }
        
        .main-content { padding: 40px 25px; max-width: 1200px; margin: 0 auto; }
        .vehicle-row { background: #ffffff; border-radius: 12px; padding: 20px 30px; margin-bottom: 15px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="<?= base_url('car-owner/dashboard') ?>">Drive <span>NRent</span></a>
        <div class="nav-links d-flex">
            <a href="<?= base_url('car-owner/manageCars') ?>" class="<?= uri_string()=='car-owner/manageCars'?'active':'' ?>">Manage Cars</a>
            <a href="<?= base_url('car-owner/rentals') ?>" class="<?= uri_string()=='car-owner/rentals'?'active':'' ?>">Rentals</a>
            <a href="<?= base_url('car-owner/report') ?>" class="<?= uri_string()=='car-owner/report'?'active':'' ?>">Report</a>
            <a href="<?= base_url('car-owner/feedback') ?>" class="<?= uri_string()=='car-owner/feedback'?'active':'' ?>">Feedback</a>
        </div>
        <button class="btn btn-sm text-white" onclick="window.location.href='<?= base_url('logout') ?>'">Logout</button>
    </div>
</nav>

<main class="main-content">