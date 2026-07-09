<!DOCTYPE html>
<html lang="en">
  <head>
    <title>DriveNRent - Solution Map</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Local CSS Files -->
    <link rel="stylesheet" href="<?= base_url('css/open-iconic-bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/animate.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/owl.carousel.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/owl.theme.default.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/magnific-popup.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/aos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/ionicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/bootstrap-datepicker.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/jquery.timepicker.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/flaticon.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/icomoon.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>?v=<?= time(); ?>">

    <!-- Embedded Theme Synced Styles -->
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

      /* --- Architectural Solutions Framework --- */
      .section-solutions { padding: 100px 0; background-color: #0b0c10; }
      .section-heading { text-align: center; margin-bottom: 60px; }
      .section-heading .subheading { color: #66fcf1; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; display: block; margin-bottom: 8px; }
      .section-heading h2 { font-size: 40px; font-weight: 800; text-transform: uppercase; color: #fff; letter-spacing: 1px; }

      /* --- RE-ARCHITECTED NEAT GRID SOLUTION --- */
      .solutions-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; }
      .solution-item { background: #1f2833; padding: 40px 25px; border-radius: 8px; text-align: center; border: 1px solid rgba(255,255,255,0.03); box-shadow: 0 5px 25px rgba(0,0,0,0.3); display: flex; flex-direction: column; align-items: center; justify-content: start; }
      .solution-item:hover { border-color: #66fcf1; transform: translateY(-5px); box-shadow: 0 12px 35px rgba(0,0,0,0.5); }
      
      /* Fixed blending icon circles */
      .solution-icon-box { width: 80px; height: 80px; background-color: #0b0c10; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 25px; border: 1px solid rgba(102, 252, 241, 0.2); box-shadow: 0 0 15px rgba(0,0,0,0.2); }
      .solution-icon-box span { width: 40px; height: 40px; display: block; background-size: contain; background-repeat: no-repeat; background-position: center; filter: drop-shadow(0px 0px 4px rgba(102,252,241,0.2)); }
      
      /* Clean Heading Overlap Alignment Fixes */
      .solution-item h3 { font-size: 16px; font-weight: 800; color: #fff; margin-bottom: 20px; display: flex; flex-direction: column; align-items: center; gap: 6px; text-transform: uppercase; letter-spacing: 0.5px; width: 100%; min-height: 55px; justify-content: center; }
      .solution-item h3 span { font-size: 11px; font-weight: 600; color: #45a29e; display: block; text-transform: uppercase; letter-spacing: 1px; }
      
      /* Red Bottleneck Tag Separation */
      .bottleneck-tag { font-weight: 700; color: #ff4a4a; text-transform: uppercase; font-size: 11px; margin-bottom: 12px; letter-spacing: 1.5px; display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%; }
      .solution-item p { font-size: 13.5px; color: #c5c6c7; line-height: 1.7; text-align: center; width: 100%; margin-top: 0; }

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

      @media (max-width: 992px) { .solutions-grid { grid-template-columns: repeat(2, 1fr); } .footer-grid { grid-template-columns: repeat(2, 1fr); } }
      @media (max-width: 768px) { .solutions-grid { grid-template-columns: 1fr; } }
      @media (max-width: 576px) { .footer-grid { grid-template-columns: 1fr; .navbar-nav { display: none; } }
    </style>
  </head>
  <body>

    <!-- PREMIUM NAVIGATION -->
    <nav class="navbar" id="ftco-navbar">
      <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">Drive <span>NRent</span></a>
        <ul class="navbar-nav">
          <li class="nav-item"><a href="<?= base_url('/') ?>" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="<?= base_url('/dashboard') ?>" class="nav-link">Dashboard</a></li>
          <li class="nav-item"><a href="<?= base_url('/about') ?>" class="nav-link">About</a></li>
          <li class="nav-item"><a href="<?= base_url('/features') ?>" class="nav-link">Features</a></li>
          <li class="nav-item active"><a href="<?= base_url('/solution') ?>" class="nav-link">Solution</a></li>
          <li class="nav-item"><a href="<?= base_url('/login') ?>" class="nav-link">Login</a></li>
        </ul>
      </div>
    </nav>
    
    <!-- CINEMATIC HERO DISPLAY -->
    <div class="hero-wrap-inner">
      <div class="container">
        <div class="inner-title">
          <h1>Resolution Map</h1>
          <p><a href="<?= base_url('/') ?>">Home</a> &gt; Solution</p>
        </div>
      </div>
    </div>

    <!-- RESOLUTION GRID MATRIX -->
    <section class="section-solutions">
      <div class="container">
        <div class="section-heading">
          <span class="subheading">Resolution Map</span>
          <h2>Architectural Matrix &amp; Resolution</h2>
        </div>
        
        <div class="solutions-grid">
          
          <!-- Card 1 -->
          <div class="solution-item">
            <div class="solution-icon-box">
              <span style="background-image: url('<?= base_url('images/web.png') ?>');"></span>
            </div>
            <h3>Unified Hub <span>Access Optimization</span></h3>
            <div class="bottleneck-tag"><i class="fas fa-exclamation-triangle"></i> Bottleneck</div>
            <p>Absence of centralized structured network records or digital access terminals.</p>
          </div>

          <!-- Card 2 -->
          <div class="solution-item">
            <div class="solution-icon-box">
              <span style="background-image: url('<?= base_url('images/map.png') ?>');"></span>
            </div>
            <h3>Live Booking Matrix <span>Inventory Scheduling</span></h3>
            <div class="bottleneck-tag"><i class="fas fa-exclamation-triangle"></i> Bottleneck</div>
            <p>Inability to audit real-time inventory schedules or confirm physical arrival structures online.</p>
          </div>

          <!-- Card 3 -->
          <div class="solution-item">
            <div class="solution-icon-box">
              <span style="background-image: url('<?= base_url('images/contact.png') ?>');"></span>
            </div>
            <h3>Distributed Interface <span>Host Communication</span></h3>
            <div class="bottleneck-tag"><i class="fas fa-exclamation-triangle"></i> Bottleneck</div>
            <p>High operational latency and coordination gaps during delayed trip constraints.</p>
          </div>

          <!-- Card 4 -->
          <div class="solution-item">
            <div class="solution-icon-box">
              <span style="background-image: url('<?= base_url('images/sch.png') ?>');"></span>
            </div>
            <h3>Integrated Dashboard <span>Analytics &amp; Events</span></h3>
            <div class="bottleneck-tag"><i class="fas fa-exclamation-triangle"></i> Bottleneck</div>
            <p>Management visibility gaps regarding rental metrics, logistics dispatch timelines, and group provisioning.</p>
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

    <!-- LOADER ASSET -->
    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>

    <!-- CORE JS SCRIPTS -->
    <script src="<?= base_url('js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('js/jquery-migrate-3.0.1.min.js') ?>"></script>
    <script src="<?= base_url('js/popper.min.js') ?>"></script>
    <script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('js/jquery.easing.1.3.js') ?>"></script>
    <script src="<?= base_url('js/jquery.waypoints.min.js') ?>"></script>
    <script src="<?= base_url('js/jquery.stellar.min.js') ?>"></script>
    <script src="<?= base_url('js/owl.carousel.min.js') ?>"></script>
    <script src="<?= base_url('js/jquery.magnific-popup.min.js') ?>"></script>
    <script src="<?= base_url('js/aos.js') ?>"></script>
    <script src="<?= base_url('js/jquery.animateNumber.min.js') ?>"></script>
    <script src="<?= base_url('js/bootstrap-datepicker.js') ?>"></script>
    <script src="<?= base_url('js/jquery.timepicker.min.js') ?>"></script>
    <script src="<?= base_url('js/scrollax.min.js') ?>"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
    <script src="<?= base_url('js/google-map.js') ?>"></script>
    <script src="<?= base_url('js/main.js') ?>"></script>

  </body>
</html>