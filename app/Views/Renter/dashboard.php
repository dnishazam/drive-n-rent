<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drive N Rent | Renter Home</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body { background-color: #1a1a1a; color: white; }

        /* --- NAVBAR STYLE (Aligned with Bookings) --- */
        .navbar {
            background-color: #0f1012;
            padding: 15px 40px;
            display: flex; justify-content: space-between; align-items: center;
            color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            position: relative;
            z-index: 10;
        }
        .logo { font-size: 1.5rem; font-weight: 800; text-decoration: none; color: white; }
        .logo span { color: #e11d48; }
        .nav-links { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; align-items: center; }
        .nav-links a { text-decoration: none; color: #d1d5db; font-weight: 500; transition: 0.3s; font-size: 0.95rem; }
        .nav-links a:hover { color: white; }
        .nav-links a.active { color: #e11d48; font-weight: 700; }

        /* --- USER PROFILE UTILITIES --- */
        .user-profile { display: flex; align-items: center; gap: 20px; }
        .notification-icon { position: relative; cursor: pointer; color: #d1d5db; transition: 0.3s; }
        .notification-icon:hover { color: white; }
        .notification-badge { 
            position: absolute; top: -7px; right: -8px; 
            background: #e11d48; color: white; font-size: 10px; padding: 2px 6px; border-radius: 50%; font-weight: 700;
        }
        
        .profile-info { display: flex; align-items: center; gap: 10px; cursor: pointer; text-decoration: none; color: #d1d5db; transition: 0.3s; }
        .profile-info:hover { color: white; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background-color: #333; object-fit: cover; border: 1px solid #333; }
        
        .btn-logout { color: #ef4444; text-decoration: none; font-size: 1.1rem; transition: 0.3s; display: flex; align-items: center; }
        .btn-logout:hover { color: #dc2626; transform: scale(1.05); }
        
        /* --- HERO SECTION --- */
        .hero-section {
            position: relative; width: 100%; height: calc(100vh - 72px);
            display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;
            background-image: url('<?= base_url('images/renterpage.jpg'); ?>');
            background-size: cover; background-position: center; background-repeat: no-repeat;
        }

        .hero-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6); z-index: 1;
        }

        .hero-content { position: relative; z-index: 2; width: 90%; max-width: 800px; }

        .hero-title {
            font-size: 4rem; font-weight: 800; text-transform: uppercase;
            color: #60a5fa; 
            text-shadow: 3px 3px 0px #e11d48; 
            margin-bottom: 30px; line-height: 1.1;
            letter-spacing: 1px;
        }

        /* --- SEARCH FORM SECTION --- */
        .search-container {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            padding: 30px; border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.15);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        /* Input Search */
        .search-box { position: relative; margin-bottom: 15px; }
        .search-box input {
            width: 100%; padding: 15px 45px; border-radius: 10px; border: none; outline: none;
            background: rgba(255,255,255,0.95); font-size: 1rem; color: #333; font-weight: 500;
        }
        .search-box .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666; }
        .search-box .close-icon { 
            position: absolute; right: 15px; top: 50%; transform: translateY(-50%); 
            color: #999; cursor: pointer; transition: 0.2s;
        }
        .search-box .close-icon:hover { color: #e11d48; }

        /* Input Date */
        .date-row { display: flex; gap: 15px; margin-bottom: 20px; }
        
        .input-group {
            display: flex; flex-direction: column; align-items: start;
            background: rgba(255,255,255,0.95); padding: 10px 15px; 
            border-radius: 10px; flex: 1;
        }
        .input-group label { font-size: 0.75rem; font-weight: 700; color: #e11d48; margin-bottom: 2px; text-transform: uppercase; }
        .input-group input { border: none; background: transparent; outline: none; width: 100%; color: #333; font-family: 'Poppins'; font-weight: 500; }

        /* Button Search */
        .btn-search {
            width: 100%; padding: 15px; background: #e11d48; color: white; border: none;
            border-radius: 10px; cursor: pointer; font-weight: 700; letter-spacing: 1px;
            font-size: 1rem; transition: 0.3s;
            box-shadow: 0 4px 15px rgba(225, 29, 72, 0.4);
        }
        .btn-search:hover { background: #be123c; transform: translateY(-2px); }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 15px; text-align: center; }
            .nav-links { flex-wrap: wrap; justify-content: center; gap: 15px; }
            .hero-title { font-size: 2.5rem; }
            .date-row { flex-direction: column; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="<?= base_url('renter/dashboard'); ?>" class="logo">
            Drive<span>N</span>Rent
        </a>
        
        <ul class="nav-links">
            <li><a href="<?= base_url('renter/dashboard'); ?>" class="active">Home</a></li>
            <li><a href="<?= base_url('renter/available-cars'); ?>">Cars</a></li>
            <li><a href="<?= base_url('renter/bookings'); ?>">My Bookings</a></li>
            <li><a href="<?= base_url('renter/my-refunds'); ?>">Refunds</a></li>
            <li><a href="<?= base_url('renter/feedback-list'); ?>">Feedback</a></li>            
            <li><a href="<?= base_url('renter/report-system'); ?>">Report</a></li>
        </ul>

        <div class="user-profile">
            <div class="notification-icon" title="Notifications">
                <i class="fas fa-bell"></i>
                <span class="notification-badge">1</span>
            </div>

            <a href="<?= base_url('renter/profile'); ?>" class="profile-info">
                <img src="<?= base_url('uploads/images/default_avatar.png'); ?>" class="avatar" alt="User" onerror="this.src='<?= base_url('images/default_avatar.png'); ?>'">
                <span><?= session()->get('username'); ?></span>
                <i class="fas fa-chevron-down" style="font-size: 0.75rem; opacity: 0.8;"></i>
            </a>
            
            <a href="<?= base_url('logout'); ?>" class="btn-logout" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-overlay"></div> 
        
        <div class="hero-content">
            <h1 class="hero-title">DRIVE N RENT <br> SERVICES</h1>

            <form action="<?= base_url('renter/available-cars'); ?>" method="GET">
                <div class="search-container">
                    
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="searchInput" name="search" 
                               placeholder="Search for car model or location (e.g. Besut)..." 
                               value="<?= isset($_GET['search']) ? esc($_GET['search']) : '' ?>" 
                               autocomplete="off">
                        
                        <i class="fas fa-times close-icon" onclick="document.getElementById('searchInput').value = ''"></i>
                    </div>

                    <div class="date-row">
                        <div class="input-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date">
                        </div>
                        
                        <div class="input-group">
                            <label>End Date</label>
                            <input type="date" name="end_date">
                        </div>
                    </div>

                    <button type="submit" class="btn-search">SEARCH CAR</button>
                </div>
            </form>
        </div>
    </section>

</body>
</html>