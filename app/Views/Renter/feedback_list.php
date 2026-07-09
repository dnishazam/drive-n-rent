<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback List | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background: #f9fafb; margin: 0; padding-bottom: 50px; }
        
        /* NAVBAR */
        .navbar {
            background-color: #0f1012; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; color: white; margin-bottom: 40px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .logo { font-size: 1.5rem; font-weight: 800; text-decoration: none; color: white; }
        .logo span { color: #e11d48; }
        .nav-links { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; }
        .nav-links a { text-decoration: none; color: #d1d5db; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: white; }
        .nav-links a.active { color: #e11d48; font-weight: 700; }

        /* CONTAINER */
        .container { max-width: 800px; margin: 0 auto; padding: 0 20px; }
        
        .page-header { text-align: center; margin-bottom: 40px; }
        .page-header h2 { margin: 0; font-size: 2rem; color: #1f2937; }
        .page-header p { color: #6b7280; margin-top: 10px; }

        /* CARD STYLE */
        .ride-card { 
            background: white; border-radius: 16px; padding: 20px; 
            display: flex; align-items: center; gap: 25px; margin-bottom: 20px;
            border: 1px solid #e5e7eb; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .ride-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); border-color: #d1d5db; }

        .car-thumb { 
            width: 140px; height: 90px; border-radius: 12px; object-fit: cover; 
            border: 1px solid #f3f4f6;
        }

        .ride-details { flex: 1; }
        .ride-details h3 { margin: 0 0 5px; color: #111827; font-size: 1.2rem; }
        .plate-badge { 
            background: #1f2937; color: white; padding: 2px 8px; border-radius: 4px; 
            font-size: 0.75rem; letter-spacing: 1px; display: inline-block; margin-bottom: 8px;
        }
        .date-info { color: #6b7280; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }
        
        .status-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: #d1fae5; color: #059669; padding: 5px 12px; 
            border-radius: 20px; font-size: 0.75rem; font-weight: 700; 
            text-transform: uppercase; letter-spacing: 0.5px; margin-top: 10px;
        }

        /* BUTTON */
        .btn-rate { 
            background: #e11d48; color: white; text-decoration: none; 
            padding: 12px 25px; border-radius: 10px; font-weight: 600; 
            transition: 0.3s; box-shadow: 0 4px 10px rgba(225, 29, 72, 0.2);
            white-space: nowrap;
        }
        .btn-rate:hover { background: #be123c; transform: scale(1.05); }

        /* EMPTY STATE */
        .empty-state { 
            text-align: center; padding: 60px 20px; background: white; 
            border-radius: 20px; border: 1px dashed #d1d5db; 
        }
        .empty-icon { font-size: 4rem; color: #10b981; margin-bottom: 20px; }
        
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="<?= base_url('renter/dashboard'); ?>" class="logo">Drive<span>N</span>Rent</a>
        <ul class="nav-links">
            <li><a href="<?= base_url('renter/dashboard'); ?>">Home</a></li>
            <li><a href="<?= base_url('renter/available-cars'); ?>">Cars</a></li>
            <li><a href="<?= base_url('renter/bookings'); ?>">My Bookings</a></li>
            <li><a href="<?= base_url('renter/feedback-list'); ?>" class="active">Feedback</a></li> <li><a href="<?= base_url('renter/profile'); ?>">Profile</a></li>
        </ul>
    </nav>

    <div class="container">
        
        <div class="page-header">
            <h2>Rate Your Experience</h2>
            <p>Pilih kenderaan yang telah anda sewa dan kongsikan pengalaman anda.</p>
        </div>

        <?php if (!empty($rides)): ?>
            
            <?php foreach ($rides as $ride): ?>
                <div class="ride-card">
                    <img src="<?= base_url('images/' . ($ride['car_image'] ?? 'default_car.jpg')); ?>" 
                         class="car-thumb" 
                         onerror="this.src='<?= base_url('images/default_car.jpg'); ?>';">
                    
                    <div class="ride-details">
                        <h3><?= esc($ride['brand']); ?> <?= esc($ride['car_name']); ?></h3>
                        
                        <?php if(!empty($ride['plate_number'])): ?>
                            <span class="plate-badge"><?= esc($ride['plate_number']); ?></span>
                        <?php endif; ?>

                        <div class="date-info">
                            <i class="far fa-calendar-check" style="color:#e11d48;"></i>
                            <span>Selesai pada: <strong><?= date('d M Y', strtotime($ride['end_date'])); ?></strong></span>
                        </div>

                        <div class="status-badge">
                            <i class="fas fa-check-circle"></i> Trip Finished
                        </div>
                    </div>

                    <a href="<?= base_url('renter/rate-car/' . $ride['id']); ?>" class="btn-rate">
                        <i class="fas fa-star"></i> Rate Now
                    </a>
                </div>
            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty-state">
                <i class="fas fa-clipboard-check empty-icon"></i>
                <h3 style="color:#1f2937; margin:0 0 10px;">Semua Selesai!</h3>
                <p style="color:#6b7280; margin:0;">Tiada tempahan yang menunggu penilaian buat masa ini.</p>
                <a href="<?= base_url('renter/dashboard'); ?>" 
                   style="display:inline-block; margin-top:20px; color:#e11d48; font-weight:600; text-decoration:none;">
                   Kembali ke Dashboard
                </a>
            </div>

        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Check kalau ada flashdata success dari Controller
        <?php if(session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Terima Kasih!',
                text: '<?= session()->getFlashdata('success'); ?>',
                confirmButtonColor: '#e11d48',
                timer: 3000
            });
        <?php endif; ?>
    </script>

</body>
</html>