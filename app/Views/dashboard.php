<!DOCTYPE html>
<html lang="en">
  <head>
    <title>DriveNRent - Dashboard Console</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
      /* --- Elite Global Resets --- */
      * { box-sizing: border-box; margin: 0; padding: 0; transition: all 0.3s ease; }
      body { font-family: 'Poppins', sans-serif; background-color: #0b0c10; color: #c5c6c7; line-height: 1.6; }
      a { text-decoration: none; color: inherit; }
      ul { list-style: none; }
      .container { max-width: 1200px; margin: 0 auto; padding: 0 25px; }

      /* --- Luxury Sticky Navigation --- */
      .navbar { background-color: rgba(11, 12, 16, 0.95); backdrop-filter: blur(10px); padding: 20px 0; position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
      .navbar .container { display: flex; justify-content: space-between; align-items: center; }
      .navbar-brand { font-size: 26px; font-weight: 800; color: #fff; text-transform: uppercase; letter-spacing: 2px; }
      .navbar-brand span { color: #66fcf1; text-shadow: 0 0 10px rgba(102, 252, 241, 0.3); }
      .navbar-nav { display: flex; gap: 30px; }
      .nav-link { color: #a9a9a9; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; padding: 8px 0; position: relative; }
      .nav-link:hover, .nav-item.active .nav-link { color: #66fcf1; }
      .nav-link::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background-color: #66fcf1; transition: width 0.3s ease; }
      .nav-link:hover::after, .nav-item.active .nav-link::after { width: 100%; }

      /* --- Inner Page Header Banner --- */
      .hero-wrap-inner { 
        position: relative; 
        height: 250px; 
        background: linear-gradient(rgba(11, 12, 16, 0.5), rgba(11, 12, 16, 0.9)), url('https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover; 
        display: flex; 
        align-items: center; 
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      }
      .inner-title h1 { font-size: 2.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: #fff; margin-bottom: 5px; }
      .inner-title p { color: #66fcf1; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; }
      .inner-title p a:hover { color: #fff; }

      /* --- Dashboard Grid Framework --- */
      .dashboard-section { padding: 80px 0; background-color: #0b0c10; }
      .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 50px; }
      
      /* Glassmorphic Cards */
      .stat-card { background: #1f2833; padding: 25px 20px; border-radius: 6px; text-align: center; border: 1px solid rgba(255, 255, 255, 0.03); box-shadow: 0 5px 20px rgba(0,0,0,0.3); }
      .stat-card:hover { transform: translateY(-5px); border-color: rgba(102, 252, 241, 0.3); box-shadow: 0 12px 30px rgba(0,0,0,0.5); }
      .stat-icon { width: 60px; height: 60px; background-color: #0b0c10; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; border: 1px solid rgba(255,255,255,0.05); font-size: 20px; color: #66fcf1; }
      .stat-card h3 { font-size: 11px; font-weight: 700; color: #45a29e; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
      .stat-value { font-size: 1.8rem; font-weight: 800; color: #fff; }

      /* Neon Hover Highlights */
      .stat-card:hover .stat-icon { background: #66fcf1; color: #0b0c10; box-shadow: 0 0 15px rgba(102,252,241,0.4); }

      /* Two Column Operational Panel */
      .panel-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; }
      .panel-box { background-color: #1f2833; padding: 35px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.03); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
      .panel-box h2 { font-size: 20px; font-weight: 800; margin-bottom: 25px; color: #fff; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 12px; }

      /* Activity Feed System */
      .activity-stack { display: flex; flex-direction: column; gap: 15px; }
      .activity-item { display: flex; align-items: center; gap: 15px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); }
      .activity-item:last-child { border-bottom: none; padding-bottom: 0; }
      .badge-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
      .bg-approved { background-color: #1abc9c; box-shadow: 0 0 8px #1abc9c; }
      .bg-pending { background-color: #f39c12; box-shadow: 0 0 8px #f39c12; }
      .bg-system { background-color: #7f8c8d; }
      .activity-info p { font-size: 14px; color: #fff; font-weight: 500; }
      .activity-info p span { color: #66fcf1; }
      .activity-time { font-size: 11px; color: #45a29e; margin-top: 2px; }

      /* --- Monolithic Enterprise Footer --- */
      .ftco-footer { background-color: #0b0c10; color: #a9a9a9; padding: 100px 0 40px 0; font-size: 14px; border-top: 1px solid rgba(255, 255, 255, 0.05); margin-top: auto; }
      .footer-grid { display: grid; grid-template-columns: 1.2fr 0.9fr 0.9fr 1fr; gap: 40px; margin-bottom: 60px; }
      .footer-widget h2 { color: white; font-size: 18px; font-weight: 800; margin-bottom: 30px; text-transform: uppercase; letter-spacing: 1px; }
      .footer-widget h2.logo-title span { color: #66fcf1; }
      .footer-widget p { line-height: 1.8; margin-bottom: 25px; }
      .footer-social { display: flex; gap: 15px; }
      .footer-social li a { display: flex; width: 40px; height: 40px; background: #1f2833; border: 1px solid rgba(255,255,255,0.05); border-radius: 50%; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 12px; }
      .footer-social li a:hover { background: #66fcf1; color: #0b0c10; box-shadow: 0 0 15px rgba(102,252,241,0.4); }
      .footer-links li { margin-bottom: 15px; }
      .footer-links li a { transition: all 0.3s; display: block; color: #a9a9a9; }
      .footer-links li a:hover { color: #66fcf1; padding-left: 8px; }
      .footer-contact li { display: flex; gap: 15px; margin-bottom: 20px; align-items: flex-start; line-height: 1.5; }
      .footer-contact li span { color: #66fcf1; font-size: 16px; }
      .footer-copyright { text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.05); padding-top: 40px; font-size: 12px; color: #555; letter-spacing: 0.5px; }

      @media (max-width: 992px) { .panel-grid { grid-template-columns: 1fr; } .footer-grid { grid-template-columns: repeat(2, 1fr); } }
      @media (max-width: 576px) { .footer-grid { grid-template-columns: 1fr; } .navbar-nav { display: none; } }
    </style>
  </head>
  <body>

    <nav class="navbar" id="ftco-navbar">
      <div class="container">
        <a class="navbar-brand" href="#">Drive <span>NRent</span></a>
        <ul class="navbar-nav">
          <li class="nav-item"><a href="<?= base_url('/') ?>" class="nav-link">Home</a></li>
          <li class="nav-item active"><a href="<?= base_url('/dashboard') ?>" class="nav-link">Dashboard</a></li>
          <li class="nav-item"><a href="<?= base_url('/about') ?>" class="nav-link">About</a></li>
          <li class="nav-item"><a href="<?= base_url('/features') ?>" class="nav-link">Features</a></li>
          <li class="nav-item"><a href="<?= base_url('/solution') ?>" class="nav-link">Solution</a></li>
          <li class="nav-item"><a href="<?= base_url('/login') ?>" class="nav-link">Login</a></li>
        </ul>
      </div>
    </nav>

    <div class="hero-wrap-inner">
      <div class="container">
        <div class="inner-title">
          <h1>System Console</h1>
          <p><a href="<?= base_url('/') ?>">Home</a> &gt; Dashboard</p>
        </div>
      </div>
    </div>

    <section class="dashboard-section">
      <div class="container">
        
        <!-- Metric Grid Layer -->
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-user-shield"></i></div>
            <h3>Total Admin</h3>
            <div class="stat-value"><?= $totalAdmin ?? 0; ?></div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
            <h3>Total Renter</h3>
            <div class="stat-value"><?= $totalDriver ?? 0; ?></div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-key"></i></div>
            <h3>Total Car Owner</h3>
            <div class="stat-value"><?= $totalStudent ?? 0; ?></div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
            <h3>Total Bookings</h3>
            <div class="stat-value"><?= $totalBookings ?? 0; ?></div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <h3>Total Approved</h3>
            <div class="stat-value"><?= $approvedBookings ?? 0; ?></div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            <h3>Total Pending</h3>
            <div class="stat-value"><?= $pendingBookings ?? 0; ?></div>
          </div>
        </div>

        <!-- Analytical Panel Layer -->
        <div class="panel-grid">
          <div class="panel-box">
            <h2>Monthly Transaction Matrix</h2>
            <canvas id="monthlyActivityChart" style="max-height: 320px;"></canvas>
          </div>

          <div class="panel-box">
            <h2>Recent Operations</h2>
            <div class="activity-stack">
              <?php if(!empty($recentActivity)): foreach ($recentActivity as $activity): ?>
                <div class="activity-item">
                  <div class="badge-dot <?= $activity['status'] == 'approved' ? 'bg-approved' : ($activity['status'] == 'pending' ? 'bg-pending' : 'bg-system'); ?>"></div>
                  <div class="activity-info">
                    <p><?= ucfirst($activity['status']) ?> booking instance for instance ID: <span><?= $activity['id'] ?></span></p>
                    <div class="activity-time"><?= date('d M Y, h:i A', strtotime($activity['created_at'])) ?></div>
                  </div>
                </div>
              <?php endforeach; else: ?>
                <p style="font-size: 13px; color: #45a29e;">No runtime activities recorded.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

      </div>
    </section>

    <footer class="ftco-footer">
      <div class="container">
        <div class="footer-grid">
          <div class="footer-widget">
            <h2 class="logo-title">Drive<span>NRent</span></h2>
            <p>“Rent in seconds. Drive with absolute freedom.”</p>
            <ul class="footer-social">
              <li><a href="#">TW</a></li>
              <li><a href="#">FB</a></li>
              <li><a href="#">IG</a></li>
            </ul>
          </div>
          <div class="footer-widget">
            <h2>Our Fleet Options</h2>
            <ul class="footer-links">
              <li><a href="#">About</a></li>
              <li><a href="#">Services</a></li>
              <li><a href="#">Terms &amp; Conditions</a></li>
              <li><a href="#">Best Price Guarantee</a></li>
              <li><a href="#">Privacy &amp; Cookies Policy</a></li>
            </ul>
          </div>
          <div class="footer-widget">
            <h2>Quick Help</h2>
            <ul class="footer-links">
              <li><a href="#">FAQ System</a></li>
              <li><a href="#">Payment Protocols</a></li>
              <li><a href="#">Booking Tips</a></li>
              <li><a href="#">How it works</a></li>
              <li><a href="#">Contact Support</a></li>
            </ul>
          </div>
          <div class="footer-widget">
            <h2>Ecosystem Terminals</h2>
            <ul class="footer-contact">
              <li><span>📍</span> Rawang, Selangor, Malaysia</li>
              <li><span>📞</span> 011-23278236</li>
              <li><span>✉️</span> DriveNRent@gmail.com</li>
            </ul>
          </div>
        </div>
        <div class="footer-copyright">
          <p>Copyright &copy; <script>document.write(new Date().getFullYear());</script> All rights reserved | This template architecture was optimized by <a href="#">DriveNRent</a></p>
        </div>
      </div>
    </footer>

    <script>
        const ctx = document.getElementById('monthlyActivityChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($monthlyStats['labels'] ?? []) ?>,
                datasets: [
                    {
                        label: 'Bookings',
                        data: <?= json_encode($monthlyStats['bookings'] ?? []) ?>,
                        backgroundColor: '#45a29e',
                        borderWidth: 0
                    },
                    {
                        label: 'Approved',
                        data: <?= json_encode($monthlyStats['approved'] ?? []) ?>,
                        backgroundColor: '#66fcf1',
                        borderWidth: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#c5c6c7', font: { family: 'Poppins', size: 11 } } } },
                scales: { 
                    y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#c5c6c7', font: { size: 10 } } },
                    x: { grid: { display: false }, ticks: { color: '#c5c6c7', font: { size: 10 } } }
                }
            }
        });
    </script>
  </body>
</html>