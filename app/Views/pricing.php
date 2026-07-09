<!DOCTYPE html>
<html lang="en">
  <head>
    <title>DriveNRent - Luxury Fleet Rates</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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

      /* --- Cinematic Banner Header --- */
      .hero-wrap { 
        position: relative; 
        height: 380px; 
        background: linear-gradient(rgba(11, 12, 16, 0.5), rgba(11, 12, 16, 0.9)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover; 
        display: flex; 
        align-items: center; 
      }
      .hero-content { width: 100%; }
      .breadcrumbs { font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: #45a29e; margin-bottom: 10px; }
      .breadcrumbs a { color: #c5c6c7; margin-right: 5px; }
      .breadcrumbs span { color: #66fcf1; font-weight: 600; margin-left: 5px; }
      .hero-content h1 { font-size: 3.5rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: #fff; line-height: 1.1; }

      /* --- Unified Section System --- */
      .section-pricing { padding: 90px 0; background-color: #1f2833; }
      .section-heading { text-align: center; margin-bottom: 60px; }
      .section-heading .subheading { color: #66fcf1; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; display: block; margin-bottom: 8px; }
      .section-heading h2 { font-size: 40px; font-weight: 800; text-transform: uppercase; color: #fff; letter-spacing: 1px; }
      
      /* --- Fleet Pricing Matrix Table --- */
      .table-wrapper { background-color: #0b0c10; padding: 40px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 10px 30px rgba(0,0,0,0.5); overflow-x: auto; margin-bottom: 80px; }
      .table-wrapper p { text-align: center; font-size: 14px; color: #45a29e; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto; }
      .premium-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; min-width: 650px; }
      .premium-table th { color: #66fcf1; font-size: 11px; text-transform: uppercase; letter-spacing: 2px; border-bottom: 2px solid #1f2833; padding-bottom: 15px; font-weight: 700; }
      .premium-table td { padding: 18px 0; border-bottom: 1px solid rgba(255,255,255,0.05); color: #c5c6c7; vertical-align: middle; }
      .premium-table tbody tr:hover { background-color: rgba(255,255,255,0.02); }
      .source-title { font-weight: 700; color: #fff; font-size: 15px; }
      .segment-badge { font-size: 11px; text-transform: uppercase; color: #45a29e; font-weight: 700; background: rgba(69, 162, 158, 0.1); padding: 4px 10px; border-radius: 4px; border: 1px solid rgba(69, 162, 158, 0.2); }
      .rate-value { font-weight: 700; color: #66fcf1; font-family: monospace; font-size: 16px; }

      /* --- High-End Package Showroom Grid --- */
      .section-fleets { padding: 100px 0; background-color: #0b0c10; }
      .packages-stack { display: flex; flex-direction: column; gap: 35px; }
      .package-card { display: grid; grid-template-columns: 320px 1fr 240px; background-color: #1f2833; border-radius: 8px; overflow: hidden; border: 1px solid rgba(255,255,255,0.03); box-shadow: 0 5px 20px rgba(0,0,0,0.3); align-items: center; }
      .package-card:hover { transform: scale(1.01); border-color: rgba(102,252,241,0.3); box-shadow: 0 15px 35px rgba(0,0,0,0.6); }
      .package-img { height: 100%; min-height: 240px; background-size: cover; background-position: center; background-color: #111; position: relative; }
      .package-details { padding: 35px; border-right: 1px solid rgba(255,255,255,0.05); }
      .package-details h3 { font-size: 24px; font-weight: 800; color: #fff; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }
      .package-rating { color: #66fcf1; font-size: 12px; margin-bottom: 15px; }
      .package-rating span { font-weight: bold; }
      .package-desc { font-size: 13px; color: #a9a9a9; line-height: 1.7; text-align: justify; }
      
      .package-matrix { padding: 30px; text-align: center; display: flex; flex-direction: column; justify-content: center; gap: 15px; }
      .matrix-tier { border-bottom: 1px dashed rgba(255,255,255,0.05); padding-bottom: 10px; }
      .matrix-tier:last-child { border: none; padding: 0; }
      .matrix-label { font-size: 10px; text-transform: uppercase; color: #45a29e; font-weight: 700; letter-spacing: 1px; display: block; margin-bottom: 2px; }
      .matrix-price { font-size: 22px; font-weight: 800; color: #fff; font-family: monospace; }
      .matrix-price span { font-size: 11px; color: #c5c6c7; font-weight: 400; font-family: 'Poppins', sans-serif; }
      .btn-package-book { background-color: transparent; border: 2px solid #66fcf1; color: #66fcf1; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; padding: 12px; border-radius: 4px; display: block; width: 100%; margin-top: 5px; text-align: center; }
      .btn-package-book:hover { background-color: #66fcf1; color: #0b0c10; box-shadow: 0 4px 15px rgba(102,252,241,0.3); }

      /* --- Monolithic Enterprise Footer --- */
      .ftco-footer { background-color: #0b0c10; color: #a9a9a9; padding: 100px 0 40px 0; font-size: 14px; border-top: 1px solid rgba(255,255,255,0.05); }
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
      .footer-copyright { text-align: center; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 40px; font-size: 12px; color: #555; letter-spacing: 0.5px; }
      .footer-copyright a { color: #777; }
      .footer-copyright a:hover { color: white; }

      /* --- Dynamic Viewport Overrides --- */
      @media (max-width: 992px) {
        .package-card { grid-template-columns: 1fr; }
        .package-img { height: 200px; }
        .package-details { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .footer-grid { grid-template-columns: repeat(2, 1fr); }
      }
      @media (max-width: 576px) {
        .footer-grid { grid-template-columns: 1fr; }
        .hero-content h1 { font-size: 2.5rem; }
      }
    </style>
  </head>
  <body>

    <!-- TOP NAVIGATION MODULE -->
    <nav class="navbar" id="ftco-navbar">
      <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">Drive <span>NRent</span></a>
        <ul class="navbar-nav">
          <li class="nav-item"><a href="<?= base_url('/') ?>" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="<?= base_url('/dashboard') ?>" class="nav-link">Dashboard</a></li>
          <li class="nav-item"><a href="<?= base_url('/about') ?>" class="nav-link">About</a></li>
          <li class="nav-item"><a href="<?= base_url('/features') ?>" class="nav-link">Features</a></li>
          <li class="nav-item active"><a href="<?= base_url('/pricing') ?>" class="nav-link">Pricing</a></li>
          <li class="nav-item"><a href="<?= base_url('/solution') ?>" class="nav-link">Solution</a></li>
          <li class="nav-item"><a href="<?= base_url('/login') ?>" class="nav-link">Login</a></li>
        </ul>
      </div>
    </nav>
    
    <!-- SYSTEM SUB BANNER -->
    <div class="hero-wrap">
      <div class="container">
        <div class="hero-content">
          <div class="breadcrumbs"><a href="<?= base_url('/') ?>">Home Hub</a> / <span>Prestige Rates Matrix</span></div>
          <h1>Vehicle Pricing</h1>
        </div>
      </div>
    </div>

    <!-- PRESTIGE FLEET RATE LEDGER -->
    <section class="section-pricing">
      <div class="container">
        
        <div class="section-heading">
          <span class="subheading">Rate Ledger</span>
          <h2>Fleet Standardized Pricing Matrix</h2>
        </div>

        <div class="table-wrapper">
          <p>Transparent evaluation audit of fixed base rates mapped comprehensively across our premium automotive inventory categories.</p>
          
          <table class="premium-table">
            <thead>
              <tr>
                <th style="width: 30%;">Vehicle Model</th>
                <th style="width: 30%;">Category Segment</th>
                <th style="width: 20%; text-align: right;">Hourly Base Rate</th>
                <th style="width: 20%; text-align: right;">Daily Base Rate</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="source-title">Perodua Bezza</td>
                <td><span class="segment-badge">Economy Segment</span></td>
                <td style="text-align: right;" class="rate-value">RM 15.00</td>
                <td style="text-align: right;" class="rate-value">RM 215.00</td>
              </tr>
              <tr>
                <td class="source-title">Honda Civic Type R</td>
                <td><span class="segment-badge" style="color:#66fcf1; border-color:rgba(102,252,241,0.2); background:rgba(102,252,241,0.05)">Sport Performance</span></td>
                <td style="text-align: right;" class="rate-value">RM 15.00</td>
                <td style="text-align: right;" class="rate-value">RM 230.00</td>
              </tr>
              <tr>
                <td class="source-title">Ferrari SF90 Stradale</td>
                <td><span class="segment-badge" style="color:#ff4a4a; border-color:rgba(255,74,74,0.2); background:rgba(255,74,74,0.05)">Exotic Hypercar</span></td>
                <td style="text-align: right;" class="rate-value">RM 340.00</td>
                <td style="text-align: right;" class="rate-value">RM 1,500.00</td>
              </tr>
              <tr>
                <td class="source-title">Perodua Axia</td>
                <td><span class="segment-badge">Urban Hatchback</span></td>
                <td style="text-align: right;" class="rate-value">RM 15.00</td>
                <td style="text-align: right;" class="rate-value">RM 200.00</td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </section>

    <!-- ELITE RENTAL WORKFLOW PACKAGES -->
    <section class="section-fleets">
      <div class="container">
        
        <div class="section-heading">
          <span class="subheading">Fleet Showroom</span>
          <h2>Ecosystem Allocation Profiles</h2>
        </div>

        <div class="packages-stack">
          
          <!-- AUTOMOBILE BLOCK 1: PERODUA BEZZA -->
          <div class="package-card">
            <div class="package-img" style="background-image: url('<?= base_url('images/bezza.jpg') ?>'), url('https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?auto=format&fit=crop&w=600&q=80');"></div>
            <div class="package-details">
              <h3>Perodua Bezza</h3>
              <div class="package-rating">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                <span> &nbsp;4.8 Verified Economy Node</span>
              </div>
              <p class="package-desc">
                Highly optimized compact sedan engineered specifically for fuel-efficient short-range travel trajectories, urban commutes, and routine platform logistics. Includes complete inner spacing and dual luggage clearance parameters.
              </p>
            </div>
            <div class="package-matrix">
              <div class="matrix-tier">
                <span class="matrix-label">Hourly Window Rate</span>
                <span class="matrix-price">RM 15<span>/hr</span></span>
              </div>
              <div class="matrix-tier">
                <span class="matrix-label">Standard Day Tier</span>
                <span class="matrix-price" style="color: #66fcf1;">RM 215<span>/day</span></span>
              </div>
              <a href="<?= base_url('login') ?>" class="btn-package-book">Book Vehicle</a>
            </div>
          </div>

          <!-- AUTOMOBILE BLOCK 2: HONDA CIVIC TYPE R -->
          <div class="package-card">
            <div class="package-img" style="background-image: url('<?= base_url('images/honda.jpg') ?>'), url('https://images.unsplash.com/photo-1606016159991-dfe4f2746ad5?auto=format&fit=crop&w=600&q=80');"></div>
            <div class="package-details">
              <h3>Honda Civic Type R</h3>
              <div class="package-rating">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                <span> &nbsp;4.9 Sport Performance Node</span>
              </div>
              <p class="package-desc">
                Premium aerodynamic profile combining racing-derived control architecture with full daily driving compliance layer configurations. Calibrated carefully to ensure absolute control and crisp corner tracking metrics.
              </p>
            </div>
            <div class="package-matrix">
              <div class="matrix-tier">
                <span class="matrix-label">Hourly Window Rate</span>
                <span class="matrix-price">RM 15<span>/hr</span></span>
              </div>
              <div class="matrix-tier">
                <span class="matrix-label">Standard Day Tier</span>
                <span class="matrix-price" style="color: #66fcf1;">RM 230<span>/day</span></span>
              </div>
              <a href="<?= base_url('login') ?>" class="btn-package-book">Book Vehicle</a>
            </div>
          </div>

          <!-- AUTOMOBILE BLOCK 3: FERRARI SF90 STRADALE -->
          <div class="package-card">
            <div class="package-img" style="background-image: url('<?= base_url('images/ferrari.jpg') ?>'), url('https://images.unsplash.com/photo-1583121274602-3e2820c69888?auto=format&fit=crop&w=600&q=80');"></div>
            <div class="package-details">
              <h3>Ferrari SF90 Stradale</h3>
              <div class="package-rating">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                <span> &nbsp;5.0 Exotic Hypercar Elite</span>
              </div>
              <p class="package-desc">
                Uncompromising luxury flagship hypercar featuring plug-in hybrid architecture. Masterfully provisioned to handle high-profile corporate entry appearances, maximum executive transport statements, or extreme prestige weekend allocations.
              </p>
            </div>
            <div class="package-matrix">
              <div class="matrix-tier">
                <span class="matrix-label">Hourly Window Rate</span>
                <span class="matrix-price">RM 340<span>/hr</span></span>
              </div>
              <div class="matrix-tier">
                <span class="matrix-label">Standard Day Tier</span>
                <span class="matrix-price" style="color: #66fcf1;">RM 1,500<span>/day</span></span>
              </div>
              <a href="<?= base_url('login') ?>" class="btn-package-book">Book Vehicle</a>
            </div>
          </div>

          <!-- AUTOMOBILE BLOCK 4: PERODUA AXIA -->
          <div class="package-card">
            <div class="package-img" style="background-image: url('<?= base_url('images/axia2.jpg') ?>'), url('https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=600&q=80');"></div>
            <div class="package-details">
              <h3>Perodua Axia</h3>
              <div class="package-rating">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                <span> &nbsp;4.7 Urban Hatchback Node</span>
              </div>
              <p class="package-desc">
                Compact, lightweight hatchback optimized strictly for agile city coordination, high-frequency short distance travels, and tight parking spaces. Delivers absolute comfort loops with excellent efficiency scales.
              </p>
            </div>
            <div class="package-matrix">
              <div class="matrix-tier">
                <span class="matrix-label">Hourly Window Rate</span>
                <span class="matrix-price">RM 15<span>/hr</span></span>
              </div>
              <div class="matrix-tier">
                <span class="matrix-label">Standard Day Tier</span>
                <span class="matrix-price" style="color: #66fcf1;">RM 200<span>/day</span></span>
              </div>
              <a href="<?= base_url('login') ?>" class="btn-package-book">Book Vehicle</a>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- MONOLITHIC ENTERPRISE FOOTER -->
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

  </body>
</html>