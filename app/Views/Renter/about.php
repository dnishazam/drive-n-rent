<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Drive N Rent</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* --- GLOBAL STYLE --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #1a1a1a; color: white; line-height: 1.6; }

        /* --- NAVBAR (SAMA MACAM HOME) --- */
        .navbar {
            background-color: #0f1012; padding: 15px 40px; 
            display: flex; justify-content: space-between; align-items: center; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.3); position: sticky; top: 0; z-index: 1000;
        }
        .logo { font-size: 1.5rem; font-weight: 800; text-decoration: none; color: white; letter-spacing: 1px; }
        .logo span { color: #e11d48; }

        .nav-links { list-style: none; display: flex; gap: 30px; }
        .nav-links a { text-decoration: none; color: #d1d5db; font-weight: 500; transition: 0.3s; font-size: 0.95rem; }
        .nav-links a:hover { color: white; }
        .nav-links a.active { color: #e11d48; font-weight: 700; }

        /* --- HERO HEADER --- */
        .about-header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?= base_url("images/renterpage.jpg"); ?>');
            background-size: cover; background-position: center;
            height: 350px; display: flex; align-items: center; justify-content: center; text-align: center;
        }
        .about-header h1 { font-size: 3rem; font-weight: 800; text-transform: uppercase; color: white; }
        .about-header p { font-size: 1.1rem; color: #d1d5db; max-width: 600px; margin: 10px auto 0; }
        .highlight { color: #e11d48; }

        /* --- CONTENT CONTAINER --- */
        .container { max-width: 1100px; margin: 60px auto; padding: 0 20px; }

        /* --- STORY SECTION --- */
        .story-section { display: flex; gap: 50px; align-items: center; margin-bottom: 80px; }
        .story-img { flex: 1; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .story-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        
        .story-text { flex: 1; }
        .story-text h2 { font-size: 2rem; margin-bottom: 20px; color: #fff; }
        .story-text p { color: #9ca3af; margin-bottom: 15px; text-align: justify; }

        /* --- STATS GRID --- */
        .stats-grid { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 30px; margin-bottom: 80px; text-align: center;
        }
        .stat-card { background: #262626; padding: 30px; border-radius: 15px; border: 1px solid #333; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-10px); border-color: #e11d48; }
        .stat-card i { font-size: 2.5rem; color: #e11d48; margin-bottom: 15px; }
        .stat-card h3 { font-size: 2rem; margin-bottom: 5px; }
        .stat-card p { color: #9ca3af; font-size: 0.9rem; }

        /* --- CTA SECTION --- */
        .cta-box {
            background: #e11d48; padding: 50px; border-radius: 20px; text-align: center; color: white;
            box-shadow: 0 10px 30px rgba(225, 29, 72, 0.3);
        }
        .cta-box h2 { font-size: 2rem; margin-bottom: 10px; }
        .cta-btn { 
            display: inline-block; background: #fff; color: #e11d48; 
            padding: 12px 30px; border-radius: 50px; font-weight: 700; 
            text-decoration: none; margin-top: 20px; transition: 0.3s;
        }
        .cta-btn:hover { background: #111; color: white; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .story-section { flex-direction: column; }
            .about-header h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="<?= base_url('renter/dashboard'); ?>" class="logo">Drive<span>N</span>Rent</a>
        <ul class="nav-links">
            <li><a href="<?= base_url('renter/dashboard'); ?>">Home</a></li>
            <li><a href="<?= base_url('renter/available-cars'); ?>">Cars</a></li>
            <li><a href="<?= base_url('about'); ?>" class="active">About</a></li> <li><a href="<?= base_url('renter/contact'); ?>">Contact</a></li>
        </ul>
    </nav>

    <div class="about-header">
        <div>
            <h1>Who We <span class="highlight">Are</span></h1>
            <p>Memandu perjalanan anda dengan keselesaan dan gaya.</p>
        </div>
    </div>

    <div class="container">
        
        <div class="story-section">
            <div class="story-img">
                <img src="<?= base_url('images/renterpage.jpg'); ?>" alt="About Us Image">
            </div>
            <div class="story-text">
                <h2>Our Mission</h2>
                <p>
                    DriveNRent ditubuhkan dengan satu matlamat mudah: menjadikan sewaan kereta lebih mudah, telus, dan berpatutan untuk semua orang.
                </p>
                <p>
                    Kami faham betapa susahnya mencari kereta sewa yang boleh dipercayai pada saat-saat akhir. Sebab itu sistem kami direka untuk memberikan anda akses pantas kepada pelbagai jenis kenderaan, dari kereta kompak jimat minyak hingga MPV keluarga yang selesa.
                </p>
                <p>
                    Dengan sokongan pelanggan 24/7 dan kenderaan yang diselenggara rapi, keselamatan dan kepuasan anda adalah keutamaan kami.
                </p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-car"></i>
                <h3>50+</h3>
                <p>Kenderaan Tersedia</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>1000+</h3>
                <p>Pelanggan Gembira</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>15</h3>
                <p>Lokasi Pickup</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-star"></i>
                <h3>4.9</h3>
                <p>Rating Purata</p>
            </div>
        </div>

        <div class="cta-box">
            <h2>Ready to start your journey?</h2>
            <p>Tempah kereta idaman anda hari ini dengan harga terbaik.</p>
            <a href="<?= base_url('renter/available-cars'); ?>" class="cta-btn">View Cars</a>
        </div>

    </div>

    <div style="text-align:center; padding: 20px; color: #666; font-size: 0.9rem; border-top: 1px solid #333; margin-top: 50px;">
        &copy; 2025 DriveNRent System. All rights reserved.
    </div>

</body>
</html>