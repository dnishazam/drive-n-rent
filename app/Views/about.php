<!DOCTYPE html>
<html lang="en">
  <head>
    <title>DriveNRent - Corporate Narrative</title>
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

      /* --- Elegant Information Block --- */
      .section-about { padding: 100px 0; background-color: #0b0c10; }
      .about-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 60px; align-items: center; }
      .about-img { height: 480px; background: url('https://images.unsplash.com/photo-1525609004556-c46c7d6cf0a3?auto=format&fit=crop&w=700&q=80') no-repeat center center/cover; border-radius: 6px; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 15px 40px rgba(0,0,0,0.5); }
      .about-content h3 { color: #66fcf1; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 8px; }
      .about-content h2 { font-size: 40px; font-weight: 800; text-transform: uppercase; margin-bottom: 25px; color: #fff; letter-spacing: 1px; line-height: 1.2; }
      .about-content p { color: #c5c6c7; font-size: 15px; margin-bottom: 25px; line-height: 1.8; text-align: justify; }

      /* --- Platform Corporate Overview --- */
      .section-overview { 
        padding: 100px 0; 
        background: linear-gradient(rgba(11,12,16,0.85), rgba(11,12,16,0.85)), url('https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover; 
      }
      .overview-card { background-color: #1f2833; color: #c5c6c7; padding: 60px; border-radius: 8px; max-width: 1050px; margin: 0 auto; text-align: center; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
      .overview-card .subheading { color: #66fcf1; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 12px; display: block; }
      .overview-card h2 { font-size: 36px; font-weight: 800; margin-bottom: 25px; color: #fff; text-transform: uppercase; letter-spacing: 1px; }
      .overview-text { font-size: 15px; color: #c5c6c7; margin-bottom: 35px; max-width: 900px; margin-left: auto; margin-right: auto; line-height: 1.9; text-align: justify; }
      .tagline { font-size: 20px; font-weight: 700; color: #66fcf1; text-transform: uppercase; letter-spacing: 2px; }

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

      @media (max-width: 992px) { .about-grid { grid-template-columns: 1fr; gap: 40px; } .footer-grid { grid-template-columns: repeat(2, 1fr); } }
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
          <li class="nav-item active"><a href="<?= base_url('/about') ?>" class="nav-link">About</a></li>
          <li class="nav-item"><a href="<?= base_url('/features') ?>" class="nav-link">Features</a></li>
          <li class="nav-item"><a href="<?= base_url('/solution') ?>" class="nav-link">Solution</a></li>
          <li class="nav-item"><a href="<?= base_url('/login') ?>" class="nav-link">Login</a></li>
        </ul>
      </div>
    </nav>

    <div class="hero-wrap-inner">
      <div class="container">
        <div class="inner-title">
          <h1>Corporate Matrix</h1>
          <p><a href="<?= base_url('/') ?>">Home</a> &gt; About Us</p>
        </div>
      </div>
    </div>

    <section class="section-about">
      <div class="container">
        <div class="about-grid">
          <div class="about-img"></div>
          <div class="about-content">
            <h3>Enterprise Infrastructure</h3>
            <h2>DriveNRent Infrastructure</h2>
            <p>DriveNRent is an innovative car rental platform that bridges the gap between car owners and renters, offering a seamless, user-friendly experience for both parties. Unlike traditional rental services, DriveNRent empowers individuals to share vehicles conveniently, creating a flexible and cost-effective alternative to car ownership.</p>
            <p>Owners can list their cars, set availability, and earn extra income, while renters enjoy quick access to reliable vehicles for daily commutes, weekend getaways, or special occasions. With secure payment systems, real-time booking, and integrated communication tools, DriveNRent ensures trust, transparency, and convenience at every step.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section-overview">
      <div class="container">
        <div class="overview-card">
          <span class="subheading">Platform Narrative</span>
          <h2>Corporate Overview</h2>
          <p class="overview-text">
            DriveNRent is a modern car rental platform that makes vehicle sharing simple and hassle-free. Designed for car owners and renters, it eliminates the complexity often associated with traditional rental services. Instead of dealing with long paperwork or rigid rental agencies, users can connect directly through an intuitive system. Car owners can easily list their vehicles, set availability, and earn extra income, while renters enjoy quick access to affordable cars for daily commutes, weekend trips, or special occasions. With secure payments, real-time booking, and built-in communication features, DriveNRent ensures a smooth experience for both parties. Built with a clean, user-friendly interface, DriveNRent keeps car rental smart, flexible, and stress-free for everyone.
          </p>
          <p class="tagline">"Rent Easy, Drive Happy."</p>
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