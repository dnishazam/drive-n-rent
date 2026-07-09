<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Drive N Rent</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f9fafb; color: #1f2937; padding-bottom: 50px; }

        /* --- NAVBAR STYLE (Unified) --- */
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

        /* --- USER NAV DROP UTILITIES --- */
        .user-profile-nav { display: flex; align-items: center; gap: 20px; }
        .dropdown { position: relative; display: inline-block; cursor: pointer; }
        .dropdown-trigger { display: flex; align-items: center; gap: 10px; color: #d1d5db; transition: 0.3s; text-decoration: none; }
        .dropdown-trigger:hover { color: white; }
        .nav-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #333; }
        
        .dropdown-content {
            display: none; position: absolute; right: 0; top: 40px;
            background-color: #1f2937; min-width: 180px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); z-index: 10;
            border-radius: 8px; overflow: hidden;
        }
        .dropdown-content a {
            color: white; padding: 12px 16px; text-decoration: none; display: block; font-size: 0.9rem; transition: 0.2s;
        }
        .dropdown-content a:hover { background-color: #374151; }
        .dropdown:hover .dropdown-content { display: block; }

        .btn-logout { color: #ef4444; text-decoration: none; font-size: 1.1rem; transition: 0.3s; display: flex; align-items: center; }
        .btn-logout:hover { color: #dc2626; transform: scale(1.05); }

        /* --- MODAL (POPUP) --- */
        .modal-overlay {
            display: none;
            position: fixed; z-index: 1000; left: 0; top: 0;
            width: 100%; height: 100%; overflow: auto;
            background-color: rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
        }
        .modal-box {
            background-color: #0f1012; margin: 10% auto; padding: 30px;
            border: 1px solid #333; width: 400px; border-radius: 15px;
            color: white; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .modal-box h2 { margin-bottom: 20px; font-size: 1.2rem; text-transform: uppercase; letter-spacing: 1px; color: white;}
        .modal-input {
            width: 100%; padding: 12px; margin: 10px 0;
            border: 1px solid #333; border-radius: 8px; outline: none;
            background: #1f2937; color: white; font-family: 'Poppins';
        }
        .btn-update-pass {
            background: #e11d48; color: white; padding: 12px 20px; width: 100%;
            border: none; font-weight: 700; margin-top: 10px; cursor: pointer; border-radius: 8px;
            transition: 0.2s;
        }
        .btn-update-pass:hover { background: #be123c; }
        .close-modal { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; line-height: 20px;}
        .close-modal:hover { color: white; }

        /* --- PROFILE PAGE STYLES --- */
        .profile-container { max-width: 1100px; margin: 0 auto; padding: 0 20px 50px 20px; }
        
        .header-banner {
            width: 100%; height: 250px;
            background-image: url('<?= base_url('images/' . ($user['header_pic'] ?? 'default_header.jpg')); ?>');
            background-size: cover; background-position: center;
            position: relative;
        }

        .btn-back-circle {
            position: absolute; top: 20px; left: 20px;
            width: 40px; height: 40px; background: rgba(0,0,0,0.7); color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            text-decoration: none; transition: 0.3s; z-index: 5;
        }
        .btn-back-circle:hover { background: #e11d48; }

        .profile-card {
            background: white; border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            margin: -80px 0 0 0;
            padding: 40px; position: relative;
            border: 1px solid #e5e7eb;
        }

        /* Profile Layout Top */
        .profile-header-grid { display: flex; gap: 30px; align-items: center; border-bottom: 1px solid #f3f4f6; padding-bottom: 35px; margin-bottom: 35px; }
        .avatar-container { flex-shrink: 0; }
        .big-avatar {
            width: 140px; height: 140px; border-radius: 50%; object-fit: cover;
            border: 5px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .user-main-info { flex-grow: 1; }
        .user-name-row { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 12px; }
        .user-name-row h2 { font-size: 1.8rem; font-weight: 800; color: #111827; }
        .status-badge { background: #d1fae5; color: #059669; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .renter-id { margin-left: auto; font-weight: 700; color: #1f2937; background: #f3f4f6; padding: 4px 12px; border-radius: 6px; font-size: 0.85rem; }
        
        .address-row { display: flex; gap: 8px; color: #4b5563; margin-bottom: 8px; align-items: center; font-size: 0.95rem; }
        .address-row i { color: #e11d48; }
        
        .meta-row { display: flex; gap: 20px; color: #6b7280; font-size: 0.85rem; font-weight: 500; margin-top: 5px; }
        .meta-item i { color: #9ca3af; margin-right: 4px; }

        /* Data Alignment Grid */
        .info-section { margin-bottom: 35px; }
        .info-section h3 { font-size: 1.1rem; margin-bottom: 20px; color: #111827; font-weight: 700; border-left: 4px solid #e11d48; padding-left: 10px; }
        
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
        .info-box { background: #f9fafb; padding: 15px 20px; border-radius: 10px; border: 1px solid #f3f4f6; }
        .info-box label { font-size: 0.75rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; display: block; margin-bottom: 4px; }
        .info-box p { font-size: 0.95rem; font-weight: 600; color: #374151; margin: 0; }

        .license-wrapper { display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap; }
        .license-img { width: 100%; max-width: 340px; border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        
        .edit-btn-container { text-align: right; margin-top: 20px; border-top: 1px solid #f3f4f6; padding-top: 25px; }
        .btn-edit-gradient {
            display: inline-block; text-decoration: none; color: white; font-weight: 700;
            padding: 12px 35px; border-radius: 8px; font-size: 0.9rem;
            background: #e11d48; transition: 0.2s;
            box-shadow: 0 4px 15px rgba(225, 29, 72, 0.3);
        }
        .btn-edit-gradient:hover { background: #be123c; transform: translateY(-2px); }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 15px; }
            .nav-links { flex-wrap: wrap; justify-content: center; gap: 15px; }
            .profile-header-grid { flex-direction: column; text-align: center; }
            .renter-id { margin: 10px auto 0 auto; }
            .edit-btn-container { text-align: center; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="<?= base_url('renter/dashboard'); ?>" class="logo">
        Drive<span>N</span>Rent
    </a>
    <ul class="nav-links">
        <li><a href="<?= base_url('renter/dashboard'); ?>">Home</a></li>
        <li><a href="<?= base_url('renter/available-cars'); ?>">Cars</a></li>
        <li><a href="<?= base_url('renter/bookings'); ?>">My Bookings</a></li>
        <li><a href="<?= base_url('renter/my-refunds'); ?>">Refunds</a></li>
        <li><a href="<?= base_url('renter/profile'); ?>" class="active">Profile</a></li>
    </ul>
    <div class="user-profile-nav">
        <div class="dropdown">
            <a href="javascript:void(0);" class="dropdown-trigger">
                <img src="<?= base_url('images/' . ($user['profile_pic'] ?? 'default_avatar.png')); ?>" class="nav-avatar" alt="User" onerror="this.src='<?= base_url('images/default_avatar.png'); ?>'">
                <span><?= esc($user['fullname']); ?></span>
                <i class="fas fa-chevron-down" style="font-size: 0.75rem;"></i>
            </a>
            <div class="dropdown-content">
                <a href="#" onclick="event.preventDefault(); openModal();">
                    <i class="fas fa-key" style="margin-right: 8px;"></i> Change Password
                </a>
                <a href="<?= base_url('logout'); ?>" style="color: #ef4444;">
                    <i class="fas fa-sign-out-alt" style="margin-right: 8px;"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="header-banner">
    <a href="<?= base_url('renter/dashboard'); ?>" class="btn-back-circle">
        <i class="fas fa-chevron-left"></i>
    </a>
</div>

<div class="profile-container">
    <?php if (session()->getFlashdata('success')): ?>
        <div style="background-color:#d1fae5; color:#059669; padding:15px; border-radius:8px; margin-bottom:20px; font-weight:600; border:1px solid #a7f3d0;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div style="background-color:#fee2e2; color:#dc2626; padding:15px; border-radius:8px; margin-bottom:20px; font-weight:600; border:1px solid #fca5a5;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="profile-card">
        <div class="profile-header-grid">
            <div class="avatar-container">
                <img src="<?= base_url('images/' . ($user['profile_pic'] ?? 'default_avatar.png')); ?>" class="big-avatar" alt="Profile" onerror="this.src='<?= base_url('images/default_avatar.png'); ?>'">
            </div>
            <div class="user-main-info">
                <div class="user-name-row">
                    <h2><?= esc($user['fullname']); ?></h2>
                    <?php if (!empty($user['status'])): ?>
                        <span class="status-badge"><?= esc($user['status']); ?></span>
                    <?php endif; ?>
                    <span class="renter-id">Renter ID: <?= esc($user['renter_id'] ?? 'N/A'); ?></span>
                </div>
                <div class="address-row">
                    <i class="fas fa-map-marker-alt"></i>
                    <p><?= esc($user['address'] ?? 'No Address Provided'); ?></p>
                </div>
                <div class="meta-row">
                    <span class="meta-item"><i class="fas fa-user-clock"></i> <?= esc($user['age'] ?? '-'); ?> years old</span>
                    <span class="meta-item"><i class="fas fa-fingerprint"></i> System ID: #<?= esc($user['id'] ?? '-'); ?></span>
                </div>
            </div>
        </div>

        <div class="info-section">
            <h3>Account & Identity</h3>
            <div class="info-grid">
                <div class="info-box">
                    <label>Username</label>
                    <p><?= esc($user['username'] ?? 'N/A'); ?></p>
                </div>
                <div class="info-box">
                    <label>User Level Role</label>
                    <p style="text-transform: capitalize;"><?= esc($user['userlevel'] ?? 'Renter'); ?></p>
                </div>
            </div>
        </div>

        <div class="info-section">
            <h3>Contact Information</h3>
            <div class="info-grid">
                <div class="info-box">
                    <label>Email Address</label>
                    <p><?= esc($user['email']); ?></p>
                </div>
                <div class="info-box">
                    <label>Contact Number</label>
                    <p><?= esc($user['phone'] ?? $user['contact'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <div class="info-section">
            <h3>License Documentation</h3>
            <div class="license-wrapper">
                <div class="info-box" style="flex: 1; min-width: 200px;">
                    <label>License Registration ID</label>
                    <p style="font-size: 1.2rem; letter-spacing: 0.5px;"><?= esc($user['license_id'] ?? 'N/A'); ?></p>
                </div>
                <div style="flex: 2;">
                    <img src="<?= base_url('images/' . ($user['license_pic'] ?? 'default_license.png')); ?>" class="license-img" alt="Driving License" onerror="this.src='<?= base_url('images/default_license.png'); ?>'">
                </div>
            </div>
        </div>

        <div class="edit-btn-container">
            <a href="<?= base_url('renter/profile/edit'); ?>" class="btn-edit-gradient">
                EDIT PROFILE
            </a>
        </div>
    </div>
</div>

<div id="passwordModal" class="modal-overlay">
    <div class="modal-box">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h2>Change Password</h2>
        <form action="<?= base_url('renter/change-password'); ?>" method="POST">
            <label style="display:block; text-align:left; font-size:0.75rem; margin-bottom:5px; color:#9ca3af; text-transform:uppercase; font-weight:700;">Current Password</label>
            <input type="password" name="current_password" class="modal-input" required>
            
            <label style="display:block; text-align:left; font-size:0.75rem; margin-bottom:5px; margin-top:15px; color:#9ca3af; text-transform:uppercase; font-weight:700;">New Password</label>
            <input type="password" name="new_password" class="modal-input" required>
            
            <button type="submit" class="btn-update-pass">UPDATE PASSWORD</button>
        </form>
    </div>
</div>

<script>
    function openModal() { document.getElementById("passwordModal").style.display = "block"; }
    function closeModal() { document.getElementById("passwordModal").style.display = "none"; }
    window.onclick = function(event) {
        var modal = document.getElementById("passwordModal");
        if (event.target == modal) { modal.style.display = "none"; }
    }
</script>

</body>
</html>