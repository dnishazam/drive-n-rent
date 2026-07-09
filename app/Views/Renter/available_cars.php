<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Find Your Perfect Drive | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f9fafb; margin: 0; padding-bottom: 50px; }
        
        /* --- NAVBAR STYLE --- */
        .navbar {
            background-color: #0f1012;
            padding: 15px 40px;
            display: flex; justify-content: space-between; align-items: center;
            color: white; position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .logo { font-size: 1.5rem; font-weight: 800; text-decoration: none; color: white; letter-spacing: 0.5px; }
        .logo span { color: #e11d48; }
        
        .nav-links { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; }
        .nav-links a { text-decoration: none; color: #d1d5db; font-weight: 500; font-size: 0.95rem; transition: all 0.3s; }
        .nav-links a:hover { color: white; }
        .nav-links a.active { color: #e11d48; font-weight: 700; }

        /* Header Section */
        .page-header { background: #1f2937; color: white; padding: 40px 20px; text-align: center; margin-bottom: 40px; }
        .page-header h1 { margin: 0; font-size: 2.2rem; }
        .page-header p { color: #9ca3af; margin-top: 10px; }

        /* Container Grid */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .car-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }

        /* Card Design */
        .car-card { 
            background: white; border-radius: 15px; overflow: hidden; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.2s;
            display: flex; flex-direction: column;
        }
        .car-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        .car-img-box { position: relative; height: 200px; background: #eee; }
        .car-img-box img { width: 100%; height: 100%; object-fit: cover; object-position: center center; }
        
        .badge { 
            position: absolute; top: 15px; right: 15px; 
            padding: 5px 12px; border-radius: 20px; 
            font-size: 0.75rem; font-weight: bold; text-transform: uppercase;
        }
        .badge-available { background: #10b981; color: white; }
        .badge-unavailable { background: #ef4444; color: white; }

        .card-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
        .car-brand { font-size: 0.85rem; color: #6b7280; font-weight: 600; text-transform: uppercase; }
        .car-name { font-size: 1.5rem; font-weight: 700; color: #1f2937; margin: 5px 0 15px 0; }
        
        .details-grid { 
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px; 
            margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #f3f4f6;
        }
        .detail-item { font-size: 0.9rem; color: #4b5563; display: flex; align-items: center; gap: 8px; }
        .detail-item i { color: #e11d48; width: 20px; text-align: center; }

        .card-footer { margin-top: auto; display: flex; justify-content: space-between; align-items: center; }
        .price-amount { font-size: 1.25rem; font-weight: 700; color: #e11d48; }
        .price-unit { font-size: 0.8rem; color: #9ca3af; }

        .btn-book { 
            background: #111827; color: white; text-decoration: none; 
            padding: 10px 20px; border-radius: 8px; font-weight: 600; 
            transition: background 0.2s; 
        }
        .btn-book:hover { background: #e11d48; }
        
        .empty-state { text-align: center; padding: 50px; color: #6b7280; grid-column: 1 / -1; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="<?= base_url('renter/dashboard'); ?>" class="logo">
            Drive<span>N</span>Rent
        </a>
        <ul class="nav-links">
            <li><a href="<?= base_url('renter/dashboard'); ?>">Home</a></li>
            <li><a href="<?= base_url('renter/available-cars'); ?>" class="active">Cars</a></li>
            <li><a href="<?= base_url('renter/bookings'); ?>">My Bookings</a></li>
            <li><a href="<?= base_url('renter/feedback-list'); ?>">Feedback</a></li>
            <li><a href="<?= base_url('renter/profile'); ?>">Profile</a></li>
        </ul>
    </nav>

    <div class="page-header">
        <h1>Available Cars</h1>
        <p>Pilih kereta idaman anda dan tempah sekarang.</p>
    </div>

    <div class="container">
        <?php if(session()->getFlashdata('error')): ?>
            <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:30px; text-align:center;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="car-grid">
            <?php if (!empty($cars) && is_array($cars)): ?>
                <?php foreach ($cars as $car): ?>
                    <div class="car-card">
                        
                        <div class="car-img-box">
                            <?php 
                                $isPersona = (stripos($car['car_name'], 'persona') !== false);
                                $defaultFallback = $isPersona ? 'persona.png' : 'default_car.jpg';
                                $imageName = !empty($car['car_image']) ? $car['car_image'] : $defaultFallback;
                                $imagePath = base_url('images/' . $imageName);
                            ?>
                            <img src="<?= $imagePath; ?>" 
                                 alt="<?= esc($car['car_name']); ?>"
                                 onerror="this.onerror=null;this.src='<?= base_url('images/' . $defaultFallback); ?>';">
                            
                            <span class="badge <?= ($car['status'] == 'available') ? 'badge-available' : 'badge-unavailable'; ?>">
                                <?= esc($car['status']); ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <span class="car-brand"><?= esc($car['brand']); ?></span>
                            <h3 class="car-name"><?= esc($car['car_name']); ?></h3>

                            <div class="details-grid">
                                <div class="detail-item">
                                    <i class="fas fa-car"></i> 
                                    <span><?= esc($car['plate_number']); ?></span>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i> 
                                    <span>
                                        <?= !empty($car['location']) ? esc($car['location']) : 'Lokasi Tidak Dinyatakan'; ?>
                                    </span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-user-tag"></i> 
                                    <span>Owner: #<?= esc($car['car_owner_id']); ?></span>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-gas-pump"></i> <span>Full Tank</span>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div>
                                    <span class="price-amount">RM <?= number_format($car['price_per_day'], 2); ?></span>
                                    <span class="price-unit">/ hari</span>
                                </div>
                                
                                <a href="<?= base_url('renter/book-car/' . $car['id']); ?>" class="btn-book">Book Now</a>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h3>Tiada kereta tersedia.</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>