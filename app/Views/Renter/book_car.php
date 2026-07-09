<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f3f4f6; margin: 0; padding-bottom: 50px; }
        
        /* --- NAVBAR STYLE --- */
        .navbar {
            background-color: #0f1012;
            padding: 15px 40px;
            display: flex; justify-content: space-between; align-items: center;
            color: white; margin-bottom: 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .logo { font-size: 1.5rem; font-weight: 800; text-decoration: none; color: white; }
        .logo span { color: #e11d48; }
        .nav-links { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; }
        .nav-links a { text-decoration: none; color: #d1d5db; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: white; }
        
        /* --- MAIN CONTENT --- */
        .container { max-width: 900px; margin: 0 auto; padding: 0 20px; }

        .booking-card { 
            background: white; border-radius: 20px; overflow: hidden; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
        }

        .card-header { 
            background: #111827; color: white; padding: 20px; text-align: center; 
            font-size: 1.2rem; font-weight: 600; letter-spacing: 0.5px;
        }

        .card-body { padding: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }

        /* Left Column: Car Details */
        .car-preview { text-align: center; border-right: 1px dashed #e5e7eb; padding-right: 40px; }
        .car-img-box { 
            width: 100%; height: 220px; background: #f9fafb; border-radius: 15px; 
            overflow: hidden; margin-bottom: 20px; border: 1px solid #eee;
        }
        .car-img-box img { width: 100%; height: 100%; object-fit: cover; }
        
        .car-title { font-size: 1.8rem; font-weight: 800; color: #1f2937; margin-bottom: 5px; }
        .car-brand { color: #e11d48; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; }
        
        .specs-grid { 
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 20px; text-align: left; 
            background: #f9fafb; padding: 15px; border-radius: 10px;
        }
        .spec-item { font-size: 0.85rem; color: #4b5563; display: flex; align-items: center; gap: 8px; }
        .spec-item i { color: #1f2937; width: 20px; text-align: center; }

        /* Right Column: Form */
        .booking-form h3 { margin-top: 0; font-size: 1.1rem; color: #374151; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; color: #374151; }
        .form-input { 
            width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; 
            font-family: inherit; box-sizing: border-box; transition: 0.3s;
        }
        .form-input:focus { border-color: #e11d48; outline: none; }

        .info-box { 
            background: #eff6ff; border-left: 4px solid #3b82f6; color: #1e40af; 
            padding: 15px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 25px;
            display: flex; gap: 10px; align-items: start;
        }

        .btn-confirm { 
            background: #e11d48; color: white; width: 100%; padding: 15px; 
            border: none; border-radius: 10px; font-weight: 700; font-size: 1rem; 
            cursor: pointer; transition: 0.3s;
        }
        .btn-confirm:hover { background: #be123c; transform: translateY(-2px); }

        .btn-cancel { 
            display: block; text-align: center; margin-top: 15px; color: #6b7280; 
            text-decoration: none; font-size: 0.9rem; font-weight: 500;
        }
        .btn-cancel:hover { color: #111827; text-decoration: underline; }

        /* Responsive */
        @media (max-width: 768px) {
            .card-body { grid-template-columns: 1fr; }
            .car-preview { border-right: none; border-bottom: 1px dashed #e5e7eb; padding-right: 0; padding-bottom: 30px; }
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
            <li><a href="<?= base_url('renter/profile'); ?>">Profile</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="booking-card">
            <div class="card-header">
                <i class="fas fa-calendar-check" style="margin-right:8px;"></i> Booking Confirmation
            </div>
            
            <div class="card-body">
                <div class="car-preview">
                    <div class="car-img-box">
                        <?php 
                            $imageName = !empty($car['car_image']) ? $car['car_image'] : 'default_car.jpg';
                        ?>
                        <img src="<?= base_url('images/' . $imageName); ?>" 
                             alt="<?= esc($car['car_name']); ?>"
                             onerror="this.src='<?= base_url('images/default_car.jpg'); ?>';">
                    </div>
                    
                    <div class="car-brand"><?= esc($car['brand']); ?></div>
                    <div class="car-title"><?= esc($car['car_name']); ?></div>
                    <div style="font-size: 1.2rem; color: #e11d48; font-weight: 700; margin-bottom: 20px;">
                        RM <?= number_format($car['price_per_day'], 2); ?> <span style="font-size:0.8rem; color:#6b7280; font-weight:400;">/ hari</span>
                    </div>

                    <div class="specs-grid">
                        <div class="spec-item">
                            <i class="fas fa-car"></i> 
                            <span><?= esc($car['plate_number']); ?></span>
                        </div>
                        <div class="spec-item">
                            <i class="fas fa-gas-pump"></i> 
                            <span>Full Tank</span> </div>
                        <div class="spec-item">
                            <i class="fas fa-road"></i> 
                            <span>Unlimited km</span> </div>
                        <div class="spec-item">
                            <i class="fas fa-user-check"></i> 
                            <span>Available</span>
                        </div>
                    </div>
                </div>

                <div class="booking-form">
                    <h3>Select Dates</h3>
                    
                    <form action="<?= base_url('renter/book-car/' . $car['id']); ?>" method="post">
                        
                        <div class="form-group">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-input" required min="<?= date('Y-m-d'); ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-input" required min="<?= date('Y-m-d'); ?>">
                        </div>

                        <div class="info-box">
                            <i class="fas fa-info-circle" style="margin-top:2px;"></i>
                            <div>
                                <strong>Nota Pembayaran:</strong><br>
                                Jumlah harga akan dikira secara automatik berdasarkan bilangan hari selepas anda menekan butang Confirm.
                            </div>
                        </div>

                        <button type="submit" class="btn-confirm">
                            CONFIRM BOOKING
                        </button>
                        
                        <a href="<?= base_url('renter/available-cars'); ?>" class="btn-cancel">
                            Cancel & Go Back
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>