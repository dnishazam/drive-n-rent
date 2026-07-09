<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rate Experience | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; width: 100%; max-width: 500px; border-radius: 15px; text-align: center; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .star-rating { direction: rtl; display: inline-flex; font-size: 2.5rem; margin: 20px 0; }
        .star-rating input { display: none; }
        .star-rating label { color: #ddd; cursor: pointer; transition: color 0.2s; }
        .star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: #fbbf24; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 20px; box-sizing: border-box; }
        .btn-submit { background: #e11d48; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; width: 100%; cursor: pointer; }
    </style>
</head>
<body>

    <div class="card">
        <h3>Rate Your Ride</h3>
        <p><?= esc($b['brand']); ?> <?= esc($b['car_name']); ?></p>

        <form action="<?= base_url('renter/feedback/submit'); ?>" method="POST">
            <input type="hidden" name="car_id" value="<?= $b['car_id']; ?>">

            <div class="star-rating">
                <input type="radio" id="s5" name="rating" value="5" required><label for="s5" class="fas fa-star"></label>
                <input type="radio" id="s4" name="rating" value="4"><label for="s4" class="fas fa-star"></label>
                <input type="radio" id="s3" name="rating" value="3"><label for="s3" class="fas fa-star"></label>
                <input type="radio" id="s2" name="rating" value="2"><label for="s2" class="fas fa-star"></label>
                <input type="radio" id="s1" name="rating" value="1"><label for="s1" class="fas fa-star"></label>
            </div>
            
            <textarea name="comment" rows="4" placeholder="Tulis pengalaman anda..."></textarea>
            
            <button type="submit" class="btn-submit">Hantar Feedback</button>
        </form>

        <a href="<?= base_url('renter/feedback-list'); ?>" style="display:block; margin-top:20px; color:#888; text-decoration:none;">Cancel</a>
    </div>

</body>
</html>