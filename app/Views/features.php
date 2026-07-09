<!DOCTYPE html>
<html lang="en">
  <head>
    <title>DriveNRent - System Features</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap" rel="stylesheet">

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

      /* --- System Ecosystem Core Modules --- */
      .section-features { padding: 100px 0; background-color: #0b0c10; }
      .section-heading { text-align: center; margin-bottom: 60px; }
      .section-heading .subheading { color: #66fcf1; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; display: block; margin-bottom: 8px; }
      .section-heading h2 { font-size: 40px; font-weight: 800; text-transform: uppercase; color: #fff; letter-spacing: 1px; }
      
      .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 35px; }
      .feature-card { background: #1f2833; border-radius: 6px; overflow: hidden; border: 1px solid rgba(255,255,255,0.03); display: flex; flex-direction: column; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
      .feature-card:hover { transform: translateY(-8px); border-color: #66fcf1; box-shadow: 0 15px 35px rgba(0,0,0,0.5); }
      .feature-banner { height: 220px; background-size: cover; background-position: center; border-bottom: 1px solid rgba(255,255,255,0.05); }
      .feature-body { padding: 30px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
      .feature-meta { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #66fcf1; margin-bottom: 12px; letter-spacing: 2px; }
      .feature-body h3 { font-size: 15px; font-weight: 500; color: #fff; margin-bottom: 25px; line-height: 1.6; }
      .btn-feature-more { background-color: transparent; border: 2px solid #66fcf1; color: #66fcf1; display: inline-block; text-align: center; padding: 10px 24px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; align-self: flex-start; cursor: pointer; }
      .btn-feature-more:hover { background-color: #66fcf1; color: #0b0c10; }

      /* --- Monolithic Enterprise Footer --- */
      .ftco-footer { background-color: #0b0c10; color: #a9a9a9; padding: 100px 0 40px 0; font-size: 14px; border-top: 1px solid rgba(255, 255, 255, 0.05); }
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

      @media (max-width: 992px) { .features-grid { grid-template-columns: repeat(2, 1fr); } .footer-grid { grid-template-columns: repeat(2, 1fr); } }
      @media (max-width: 768px) { .features-grid { grid-template-columns: 1fr; } }
      @media (max-width: 576px) { .footer-grid { grid-template-columns: 1fr; } .navbar-nav { display: none; } }
    </style>
  </head>
  <body>

    <nav class="navbar" id="ftco-navbar">
      <div class="container">
        <a class="navbar-brand" href="#">Drive <span>NRent</span></a>
        <ul class="navbar-nav">
          <li class="nav-item"><a href="<?= base_url('/') ?>" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="<?= base_url('/dashboard') ?>" class="nav-link">Dashboard</a></li>
          <li class="nav-item"><a href="<?= base_url('/about') ?>" class="nav-link">About</a></li>
          <li class="nav-item active"><a href="<?= base_url('/features') ?>" class="nav-link">Features</a></li>
          <li class="nav-item"><a href="<?= base_url('/solution') ?>" class="nav-link">Solution</a></li>
          <li class="nav-item"><a href="<?= base_url('/login') ?>" class="nav-link">Login</a></li>
        </ul>
      </div>
    </nav>

    <div class="hero-wrap-inner">
      <div class="container">
        <div class="inner-title">
          <h1>System Capabilities</h1>
          <p><a href="<?= base_url('/') ?>">Home</a> &gt; Features</p>
        </div>
      </div>
    </div>

    <section class="section-features">
      <div class="container">
        <div class="section-heading">
          <span class="subheading">System Control Panels</span>
          <h2>Ecosystem Architecture Dashboards</h2>
        </div>
        
        <div class="features-grid">
          
          <div class="feature-card">
            <div class="feature-banner" style="background-image: url('<?= base_url('images/dashadministrator.jpg') ?>'), url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=400&q=80');"></div>
            <div class="feature-body">
              <div>
                <div class="feature-meta">Administrative Console</div>
                <h3>The admin manages and monitors the entire DriveNRent system, controls user accounts, and ensures the system operates efficiently and securely.</h3>
              </div>
               <a href="<?= base_url('launch-panel') ?>" class="btn-feature-more">Launch Panel</a>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-banner" style="background-image: url('<?= base_url('images/dashcarowner.jpg') ?>'), url('https://images.unsplash.com/photo-1560179707-f14e90ef3623?auto=format&fit=crop&w=400&q=80');"></div>
            <div class="feature-body">
              <div>
                <div class="feature-meta">Host Workspace</div>
                <h3>The car owner registers and manages vehicles in the DriveNRent system, handles rental requests from renters, updates vehicle availability, and receives rental payments.</h3>
              </div>
              <a href="<?= base_url('launch-panel') ?>" class="btn-feature-more">Launch Panel</a>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-banner" style="background-image: url('<?= base_url('images/dashrenter.jpg') ?>'), url('https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=400&q=80');"></div>
            <div class="feature-body">
              <div>
                <div class="feature-meta">Renter Interface</div>
                <h3>The renter uses the DriveNRent system to search and select available vehicles, make rental bookings, complete payments, and return the vehicle within the agreed rental period.</h3>
              </div>
              <a href="<?= base_url('launch-panel') ?>" class="btn-feature-more">Launch Panel</a>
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

  </body>
</html>