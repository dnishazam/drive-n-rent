<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Refund | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f3f4f6; padding: 40px; display: flex; justify-content: center; }
        .card { background: white; padding: 40px; border-radius: 20px; width: 100%; max-width: 500px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #1f2937; }
        .info-box { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 10px; font-size: 0.9rem; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; }
        textarea { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; min-height: 100px; font-family: inherit; box-sizing: border-box; }
        .btn-submit { background: #e11d48; color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; margin-top: 20px; font-size: 1rem; }
        .btn-submit:hover { background: #be123c; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #6b7280; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="card">
        <h2>⚠️ Request Refund</h2>
        
        <div class="info-box">
            Anda akan membatalkan Booking <strong>#<?= $booking['id']; ?></strong>. <br>
            Memandangkan bayaran telah dibuat, sila isi borang ini untuk proses pemulangan wang.
        </div>

        <form action="<?= base_url('renter/submit-refund'); ?>" method="post">
            <input type="hidden" name="booking_id" value="<?= $booking['id']; ?>">
            <input type="hidden" name="amount" value="<?= $booking['total_price']; ?>">

            <div style="margin-bottom: 20px;">
                <label>Refundable Amount</label>
                <div style="font-size: 1.5rem; font-weight: 700; color: #111827;">
                    RM <?= number_format($booking['total_price'], 2); ?>
                </div>
                <small style="color: #6b7280;">(Tertakluk kepada caj pemprosesan admin)</small>
            </div>

            <label>Reason for Cancellation / Refund</label>
            <textarea name="reason" placeholder="Contoh: Tukar tarikh plan / Kereta salah tempah..." required></textarea>

            <button type="submit" class="btn-submit">Submit Request</button>
            <a href="<?= base_url('renter/bookings'); ?>" class="btn-back">Cancel</a>
        </form>
    </div>
</body>
</html>