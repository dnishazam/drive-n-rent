<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Refunds | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f3f4f6; margin: 0; padding-bottom: 50px; }
        
        /* NAVBAR */
        .navbar {
            background-color: #0f1012; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; color: white; margin-bottom: 40px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .nav-links { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; }
        .nav-links a { text-decoration: none; color: #d1d5db; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: white; }

        /* CONTAINER */
        .container { max-width: 900px; margin: 0 auto; padding: 0 20px; }
        
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-header h2 { margin: 0; color: #1f2937; display: flex; align-items: center; gap: 10px; }

        /* REFUND CARD */
        .refund-card { 
            background: white; border-radius: 16px; margin-bottom: 25px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e5e7eb;
        }

        /* HEADER: ID & Status */
        .card-header {
            background: #f9fafb; padding: 15px 25px; border-bottom: 1px solid #e5e7eb;
            display: flex; justify-content: space-between; align-items: center;
        }
        .ref-id { font-size: 0.85rem; color: #6b7280; font-weight: 700; letter-spacing: 0.5px; }

        /* Status Badge Colors */
        .badge { padding: 5px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-pending { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
        .status-approved { background: #ecfccb; color: #4d7c0f; border: 1px solid #d9f99d; } /* Hijau Muda */
        .status-processed { background: #d1fae5; color: #047857; border: 1px solid #a7f3d0; } /* Hijau Pekat (Duit masuk) */
        .status-rejected { background: #fef2f2; color: #b91c1c; border: 1px solid #fee2e2; }

        /* BODY: Content */
        .card-body { padding: 25px; display: flex; flex-wrap: wrap; gap: 30px; }

        /* Left: Car Info */
        .car-section { flex: 1.5; display: flex; gap: 20px; align-items: flex-start; }
        .car-thumb { 
            width: 90px; height: 90px; border-radius: 12px; object-fit: cover; border: 1px solid #eee; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .car-details h4 { margin: 0 0 5px; color: #111827; font-size: 1.1rem; }
        .car-details p { margin: 0; color: #6b7280; font-size: 0.9rem; }
        .trip-date { 
            font-size: 0.8rem; color: #4b5563; margin-top: 10px; 
            background: #f3f4f6; padding: 5px 10px; border-radius: 5px; display: inline-block;
        }

        /* Right: Money Breakdown */
        .money-section { flex: 1; min-width: 200px; border-left: 1px dashed #d1d5db; padding-left: 30px; }
        .money-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem; color: #4b5563; }
        .money-row.total { 
            border-top: 2px dashed #e5e7eb; padding-top: 10px; margin-top: 10px; 
            font-weight: 700; color: #047857; font-size: 1.2rem;
        }
        .text-red { color: #dc2626; }

        /* FOOTER: Reason & Admin Note */
        .card-footer { 
            padding: 15px 25px; background: #fff; border-top: 1px solid #f3f4f6;
            display: flex; flex-direction: column; gap: 10px;
        }
        .note-box { font-size: 0.85rem; padding: 10px 15px; border-radius: 8px; }
        .reason-box { background: #fff1f2; color: #9f1239; border: 1px solid #ffe4e6; }
        .admin-box { background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe; }

        /* Responsive */
        @media (max-width: 768px) {
            .card-body { flex-direction: column; }
            .money-section { border-left: none; border-top: 1px dashed #d1d5db; padding-left: 0; padding-top: 20px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="<?= base_url('renter/dashboard'); ?>" style="color:white; font-weight:800; text-decoration:none; font-size:1.5rem;">Drive<span>N</span>Rent</a>
        <ul class="nav-links">
            <li><a href="<?= base_url('renter/bookings'); ?>">Back to Bookings</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2><i class="fas fa-file-invoice-dollar" style="color:#e11d48;"></i> Status Pemulangan Wang</h2>
        </div>

        <?php if (!empty($refunds)): ?>
            <?php foreach ($refunds as $ref): ?>
                
                <?php 
                    $status = strtolower($ref['status']); 
                    $badgeClass = 'status-pending'; // Default
                    if($status == 'approved') $badgeClass = 'status-approved';
                    if($status == 'processed') $badgeClass = 'status-processed'; // Duit dah masuk
                    if($status == 'rejected') $badgeClass = 'status-rejected';
                ?>

                <div class="refund-card">
                    
                    <div class="card-header">
                        <span class="ref-id">REF ID: #<?= esc($ref['refund_id_custom']); ?></span>
                        <span class="badge <?= $badgeClass; ?>">
                            <?= strtoupper($ref['status']); ?>
                        </span>
                    </div>

                    <div class="card-body">
                        
                        <div class="car-section">
                            <?php $img = !empty($ref['car_image']) ? $ref['car_image'] : 'default_car.jpg'; ?>
                            <img src="<?= base_url('images/' . $img); ?>" class="car-thumb" onerror="this.src='<?= base_url('images/default_car.jpg'); ?>'">
                            
                            <div class="car-details">
                                <h4><?= esc($ref['car_name']); ?></h4>
                                <p><?= esc($ref['brand']); ?> • <?= esc($ref['plate_number']); ?></p>
                                
                                <div class="trip-date">
                                    <i class="far fa-calendar-alt"></i> Trip: 
                                    <?= date('d M', strtotime($ref['start_date'])); ?> - <?= date('d M Y', strtotime($ref['end_date'])); ?>
                                </div>

                                <?php if(!empty($ref['processed_at'])): ?>
                                    <div style="font-size:0.75rem; color:#059669; margin-top:5px;">
                                        <i class="fas fa-check-circle"></i> Selesai pada: <?= date('d M Y, h:i A', strtotime($ref['processed_at'])); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="money-section">
                            <div class="money-row">
                                <span>Bayaran Asal</span>
                                <span>RM <?= number_format($ref['original_paid'], 2); ?></span>
                            </div>
                            <div class="money-row text-red">
                                <span>Caj Proses</span>
                                <span>- RM <?= number_format($ref['refund_amount'], 2); ?></span>
                            </div>
                            <div class="money-row total">
                                <span>Jumlah Refund</span>
                                <span>RM <?= number_format($ref['refundable_amount'], 2); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="note-box reason-box">
                            <strong><i class="fas fa-user"></i> Sebab Anda:</strong> <?= esc($ref['reason']); ?>
                        </div>

                        <?php if(!empty($ref['admin_note'])): ?>
                            <div class="note-box admin-box">
                                <strong><i class="fas fa-user-shield"></i> Maklum Balas Admin:</strong><br>
                                <?= esc($ref['admin_note']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align:center; padding:50px; color:#6b7280; background:white; border-radius:15px;">
                <i class="fas fa-search-dollar" style="font-size:3rem; margin-bottom:15px; color:#d1d5db;"></i>
                <p>Tiada rekod refund dijumpai.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>