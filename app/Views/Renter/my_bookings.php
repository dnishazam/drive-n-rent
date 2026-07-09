<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background: #f9fafb; margin: 0; padding-bottom: 50px; }
        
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
        .nav-links a.active { color: #e11d48; font-weight: 700; }

        /* --- CONTAINER --- */
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        
        .page-title { display: flex; align-items: center; gap: 10px; margin-bottom: 25px; }
        .page-title h2 { margin: 0; font-size: 1.8rem; color: #1f2937; }

        /* --- BOOKING CARD DESIGN --- */
        .booking-card {
            background: white; border-radius: 15px; padding: 20px;
            margin-bottom: 20px; border: 1px solid #e5e7eb;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02); transition: all 0.3s;
        }
        .booking-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); border-color: #d1d5db; }

        .car-info { display: flex; align-items: center; gap: 20px; flex: 2; }
        .car-thumb { 
            width: 100px; height: 70px; border-radius: 10px; object-fit: cover; 
            border: 1px solid #f3f4f6; background: #eee; 
        }
        .car-text h4 { margin: 0; font-size: 1.1rem; color: #111827; font-weight: 700; }
        .car-text p { margin: 3px 0 0; font-size: 0.85rem; color: #6b7280; }
        .plate-badge { 
            background: #1f2937; color: white; padding: 2px 8px; border-radius: 4px; 
            font-size: 0.75rem; letter-spacing: 1px; margin-top: 5px; display: inline-block;
        }

        .date-info { flex: 1.5; font-size: 0.9rem; color: #374151; border-left: 1px solid #f3f4f6; padding-left: 20px; }
        .date-row { display: flex; align-items: center; gap: 8px; margin-bottom: 5px; }
        .date-row i { color: #e11d48; width: 15px; }

        .status-info { flex: 1; text-align: center; border-left: 1px solid #f3f4f6; padding: 0 20px; }
        .total-price { display: block; font-size: 1.1rem; font-weight: 700; color: #e11d48; margin-bottom: 5px; }
        
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .bg-pending { background: #fef3c7; color: #d97706; }
        .bg-approved { background: #d1fae5; color: #059669; }
        .bg-rejected { background: #fee2e2; color: #dc2626; }
        .bg-completed { background: #e0f2fe; color: #0284c7; }
        .bg-cancelled { background: #f3f4f6; color: #6b7280; }

        .action-group { display: flex; flex-direction: column; gap: 8px; flex: 0.8; }
        
        .btn { 
            text-decoration: none; padding: 8px 15px; border-radius: 8px; font-size: 0.85rem; 
            font-weight: 600; text-align: center; display: inline-block; transition: 0.2s; border: none; cursor: pointer;
        }
        .btn-pay { background: #2563eb; color: white; }
        .btn-pay:hover { background: #1d4ed8; }
        
        .btn-cancel { background: #ef4444; color: white; }
        .btn-cancel:hover { background: #dc2626; }

        .btn-delete { 
            background: white; border: 1px solid #d1d5db; color: #ef4444; 
        }
        .btn-delete:hover { background: #fee2e2; border-color: #ef4444; }

        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 20px; color: #9ca3af; }

        @media (max-width: 900px) {
            .booking-card { flex-direction: column; align-items: flex-start; gap: 20px; }
            .car-info, .date-info, .status-info, .action-group { width: 100%; border: none; padding: 0; }
            .status-info { text-align: left; display: flex; justify-content: space-between; align-items: center; }
            .action-group { flex-direction: row; }
            .btn { flex: 1; }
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
            <li><a href="<?= base_url('renter/bookings'); ?>" class="active">My Bookings</a></li>
            <li><a href="<?= base_url('renter/my-refunds'); ?>">Refunds</a></li>
            <li><a href="<?= base_url('renter/profile'); ?>">Profile</a></li>
        </ul>
    </nav>

    <div class="container">
        
        <div class="page-title">
            <i class="fas fa-history" style="font-size: 1.5rem; color: #e11d48;"></i>
            <h2>Booking History</h2>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div style="background:#d1fae5; color:#065f46; padding:15px; border-radius:10px; margin-bottom:20px;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:10px; margin-bottom:20px;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($bookings) && is_array($bookings)): ?>
            <?php foreach ($bookings as $book): ?>
                <div class="booking-card">
                    
                    <div class="car-info">
                        <?php 
                            $imgName = !empty($book['car_image']) ? $book['car_image'] : 'default_car.jpg'; 
                        ?>
                        <img src="<?= base_url('images/' . $imgName); ?>" 
                             alt="Car" class="car-thumb"
                             onerror="this.src='<?= base_url('images/default_car.jpg'); ?>';">
                        
                        <div class="car-text">
                            <h4><?= esc($book['car_name']); ?></h4>
                            <p><?= esc($book['brand']); ?></p>
                            <div class="plate-badge"><?= esc($book['plate_number']); ?></div>
                            <span style="font-size:0.75rem; color:#9ca3af; margin-left:5px;">ID: #<?= esc($book['id']); ?></span>
                        </div>
                    </div>

                    <div class="date-info">
                        <div class="date-row">
                            <i class="far fa-calendar-alt"></i> 
                            <span>From: <strong><?= date('d M Y', strtotime($book['start_date'])); ?></strong></span>
                        </div>
                        <div class="date-row">
                            <i class="far fa-calendar-check"></i> 
                            <span>To: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><?= date('d M Y', strtotime($book['end_date'])); ?></strong></span>
                        </div>
                    </div>

                    <div class="status-info">
                        <span class="total-price">RM <?= number_format($book['total_price'], 2); ?></span>
                        <?php 
                            $statusClass = 'bg-pending';
                            if($book['status'] == 'approved') $statusClass = 'bg-approved';
                            if($book['status'] == 'rejected') $statusClass = 'bg-rejected';
                            if($book['status'] == 'cancelled') $statusClass = 'bg-cancelled';
                            if($book['status'] == 'completed') $statusClass = 'bg-completed';
                        ?>
                        <span class="badge <?= $statusClass; ?>"><?= esc($book['status']); ?></span>
                    </div>

                    <div class="action-group">
                        
                        <?php 
                            // 🔍 CHECK: User dah bayar ke belum?
                            $hasPaid = !empty($book['payment_status']) && ($book['payment_status'] == 'approved' || $book['payment_status'] == 'pending');
                        ?>

                        <?php if($book['status'] == 'pending' || $book['status'] == 'approved'): ?>
                            
                            <?php if(!$hasPaid): ?>
                                <a href="<?= base_url('renter/payment/' . $book['id']); ?>" class="btn btn-pay">
                                    <i class="fas fa-credit-card"></i> Pay
                                </a>
                            <?php endif; ?>

                            <?php if ($hasPaid): ?>
                                <a href="<?= base_url('renter/request-refund/' . $book['id']); ?>" 
                                   class="btn" 
                                   style="background:#f59e0b; color:white;"> 
                                   <i class="fas fa-undo"></i> Request Refund
                                </a>
                            <?php else: ?>
                                <a href="javascript:void(0);" 
                                   class="btn btn-cancel"
                                   onclick="confirmCancel('<?= $book['id']; ?>');">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            <?php endif; ?>

                        <?php endif; ?>

                        <?php if($book['status'] == 'cancelled' || $book['status'] == 'rejected' || $book['status'] == 'completed'): ?>
                            
                            <a href="javascript:void(0);" 
                               class="btn btn-delete"
                               onclick="confirmDeleteHistory('<?= $book['id']; ?>');">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>

                        <?php endif; ?>

                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-folder-open" style="font-size:3rem; margin-bottom:15px;"></i>
                <h3>No bookings found.</h3>
                <p>You haven't booked any cars yet.</p>
                <a href="<?= base_url('renter/available-cars'); ?>" style="color:#e11d48; font-weight:600;">Browse Cars</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // ============================================
        // 1. POPUP CANCEL ORDER (Belum Bayar)
        // ============================================
        function confirmCancel(bookingId) {
            Swal.fire({
                title: 'Batalkan Pesanan?',
                text: "Adakah anda pasti? Tindakan ini tidak boleh dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                
                // 🔥 Button "Tidak, Jangan Batal" (Safe)
                cancelButtonColor: '#10b981', // HIJAU TERANG
                cancelButtonText: '<b>Tidak, Jangan Batal</b>', // BOLD

                // ⚠️ Button "Ya, Batalkan" (Danger)
                confirmButtonColor: '#6b7280', // KELABU
                confirmButtonText: 'Ya, Batalkan',
                
                focusCancel: true,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= base_url('renter/cancel-booking/'); ?>' + bookingId;
                }
            })
        }

        // ============================================
        // 2. POPUP DELETE HISTORY (Dah Selesai)
        // ============================================
        function confirmDeleteHistory(bookingId) {
            Swal.fire({
                title: 'Padam Sejarah?',
                text: "Rekod ini akan hilang dari senarai anda selamanya.",
                icon: 'warning',
                showCancelButton: true,

                // 🔥 Button "Batal" (Safe)
                cancelButtonColor: '#10b981', // HIJAU TERANG
                cancelButtonText: '<b>Batal</b>', // BOLD

                // ⚠️ Button "Ya, Padam" (Danger)
                confirmButtonColor: '#6b7280', // KELABU
                confirmButtonText: 'Ya, Padam',
                
                focusCancel: true,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= base_url('renter/delete-booking/'); ?>' + bookingId;
                }
            })
        }
    </script>

</body>
</html>