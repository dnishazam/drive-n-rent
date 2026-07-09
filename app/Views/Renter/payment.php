<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make Payment | Drive N Rent</title>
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
        
        /* --- CONTAINER --- */
        .container { max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 30px; padding: 0 20px; }
        
        /* Left Column: Summary */
        .summary-card { background: #1f2937; color: white; border-radius: 20px; padding: 30px; height: fit-content; }
        .summary-card h2 { margin-top: 0; border-bottom: 1px solid #374151; padding-bottom: 15px; font-size: 1.5rem; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.95rem; }
        .info-label { color: #9ca3af; }
        .info-value { font-weight: 600; text-align: right; }
        .total-row { margin-top: 30px; padding-top: 20px; border-top: 1px dashed #374151; font-size: 1.5rem; display: flex; justify-content: space-between; align-items: center; color: #10b981; font-weight: 700; }

        /* Right Column: Payment Action */
        .payment-card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; }
        
        .qr-box { 
            background: #fff; padding: 15px; border: 2px dashed #e5e7eb; 
            border-radius: 15px; display: inline-block; margin-bottom: 20px;
        }
        .qr-box img { width: 180px; height: 180px; object-fit: contain; }

        .bank-details { background: #f9fafb; padding: 15px; border-radius: 10px; margin-bottom: 25px; }
        .bank-name { font-weight: 700; color: #facc15; font-size: 1.1rem; text-transform: uppercase; }
        .acc-number { font-size: 1.4rem; font-weight: 800; color: #1f2937; margin: 5px 0; letter-spacing: 1px; }
        
        .upload-area { text-align: left; margin-bottom: 20px; }
        .file-input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; margin-top: 5px; box-sizing: border-box; }
        
        /* Buttons */
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        
        .btn-submit { 
            background: #111827; color: white; flex: 2; padding: 15px; 
            border: none; border-radius: 10px; font-weight: 600; font-size: 1rem; 
            cursor: pointer; transition: 0.3s;
        }
        .btn-submit:hover { background: #e11d48; }

        .btn-cancel {
            background: #e5e7eb; color: #374151; flex: 1; padding: 15px;
            text-decoration: none; border-radius: 10px; font-weight: 600; font-size: 1rem;
            text-align: center; transition: 0.3s;
            display: flex; align-items: center; justify-content: center;
        }
        .btn-cancel:hover { background: #d1d5db; color: #111827; }

        /* Mobile Responsive */
        @media (max-width: 768px) { 
            .navbar { padding: 15px 20px; }
            .nav-links { gap: 15px; font-size: 0.9rem; }
            .container { grid-template-columns: 1fr; } 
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
            <li><a href="<?= base_url('renter/bookings'); ?>" style="color:#e11d48; font-weight:700;">My Bookings</a></li>
            <li><a href="<?= base_url('renter/profile'); ?>">Profile</a></li>
        </ul>
    </nav>

    <div class="container">
        
        <div class="summary-card">
            <h2><i class="fas fa-file-invoice"></i> Booking Summary</h2>
            
            <div class="info-row">
                <span class="info-label">Booking ID</span>
                <span class="info-value">#<?= esc($booking['id']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Car Model</span>
                <span class="info-value"><?= esc($booking['car_name']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Plate Number</span>
                <span class="info-value"><?= esc($booking['plate_number']); ?></span>
            </div>
            
            <hr style="border-color:#374151; margin: 20px 0;">

            <div class="info-row">
                <span class="info-label">Start Date</span>
                <span class="info-value"><?= date('d M Y', strtotime($booking['start_date'])); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">End Date</span>
                <span class="info-value"><?= date('d M Y', strtotime($booking['end_date'])); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Duration</span>
                <span class="info-value"><?= $days; ?> Days</span>
            </div>

            <div class="total-row">
                <span>Total Due</span>
                <span>RM <?= number_format($booking['total_price'], 2); ?></span>
            </div>
        </div>

        <div class="payment-card">
            <h3 style="margin-top:0;">Scan to Pay</h3>
            
            <div class="qr-box">
                <img src="<?= base_url('images/qr_code.jpg'); ?>" 
                     alt="DuitNow QR"
                     onerror="this.src='https://via.placeholder.com/150?text=NO+QR+IMAGE'">
            </div>

            <div class="bank-details">
                <div class="bank-name">Maybank</div>
                <div class="acc-number">1640 1234 5678</div>
                <div style="font-size:0.8rem; color:#6b7280;">Drive N Rent Sdn Bhd</div>
            </div>

            <form action="<?= base_url('renter/submit-payment'); ?>" method="post" enctype="multipart/form-data">
                
                <input type="hidden" name="booking_id" value="<?= $booking['id']; ?>">
                <input type="hidden" name="car_id" value="<?= $booking['car_id']; ?>">
                <input type="hidden" name="start_date" value="<?= $booking['start_date']; ?>">
                <input type="hidden" name="end_date" value="<?= $booking['end_date']; ?>">
                <input type="hidden" name="amount" value="<?= $booking['total_price']; ?>">

                <div class="upload-area">
                    <label style="font-weight:600; font-size:0.9rem;">Upload Receipt Proof:</label>
                    <input type="file" name="payment_proof" class="file-input" accept="image/*" required>
                    <small style="color:#ef4444; display:block; margin-top:5px;">* Jpg, Png only.</small>
                </div>

                <div class="btn-group">
                    <a href="<?= base_url('renter/bookings'); ?>" class="btn-cancel">Cancel</a>
                    
                    <button type="submit" class="btn-submit">
                        Submit Proof <i class="fas fa-paper-plane" style="margin-left:5px;"></i>
                    </button>
                </div>

            </form>
        </div>

    </div>

</body>
</html>