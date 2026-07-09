<!DOCTYPE html>
<html lang="en">
  <head>
    <title>DriveNRent - Elite Vehicle Rentals</title>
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
      .w-100 { width: 100%; }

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

      /* --- Cinematic Hero Section --- */
      .hero-wrap { 
        position: relative; 
        height: 650px; 
        background: linear-gradient(rgba(11, 12, 16, 0.4), rgba(11, 12, 16, 0.85)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        text-align: center; 
      }
      .hero-content { max-width: 850px; padding: 0 20px; animation: fadeIn 1s ease-in-out; }
      .hero-content h1 { font-size: 4.5rem; margin-bottom: 15px; font-weight: 800; text-transform: uppercase; letter-spacing: 3px; color: #fff; line-height: 1.1; }
      .hero-content p { font-size: 1.4rem; margin-bottom: 35px; color: #66fcf1; font-weight: 400; letter-spacing: 1px; text-transform: uppercase; }
      .btn-hero { background-color: #66fcf1; color: #0b0c10; padding: 16px 40px; border-radius: 4px; font-weight: 700; text-transform: uppercase; font-size: 13px; letter-spacing: 2px; display: inline-block; box-shadow: 0 4px 20px rgba(102,252,241,0.3); border: 2px solid transparent; }
      .btn-hero:hover { background-color: transparent; color: #66fcf1; border-color: #66fcf1; transform: translateY(-3px); box-shadow: 0 6px 25px rgba(102,252,241,0.5); }

      /* --- Unified Section Framework --- */
      .split-section { padding: 90px 0; background-color: #1f2833; }
      .split-grid { display: grid; grid-template-columns: 1fr 1.6fr; gap: 40px; }
      
      /* Sleek Glassmorphic Form Card */
      .request-form { background-color: #0b0c10; color: white; padding: 40px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
      .request-form h2 { font-size: 26px; margin-bottom: 30px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #fff; text-align: center; }
      .form-group { margin-bottom: 25px; }
      .form-group label { display: block; font-size: 11px; text-transform: uppercase; margin-bottom: 10px; color: #66fcf1; font-weight: 600; letter-spacing: 1px; }
      .form-control { width: 100%; padding: 14px; background: #1f2833; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: white; font-family: inherit; font-size: 14px; }
      .form-control::placeholder { color: #45a29e; }
      .form-control:focus { outline: none; border-color: #66fcf1; background: #1f2833; box-shadow: 0 0 10px rgba(102, 252, 241, 0.2); }
      .form-row { display: flex; gap: 20px; }
      .btn-form-submit { display: block; width: 100%; background-color: #66fcf1; color: #0b0c10; text-align: center; padding: 16px; border-radius: 4px; font-weight: 700; text-transform: uppercase; font-size: 13px; letter-spacing: 1px; border: none; cursor: pointer; margin-top: 15px; }
      .btn-form-submit:hover { background-color: #45a29e; color: #fff; transform: translateY(-2px); }

      /* Process Overview Block */
      .services-wrap { background-color: #0b0c10; padding: 45px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 10px 30px rgba(0,0,0,0.4); display: flex; flex-direction: column; justify-content: space-between; }
      .services-wrap h3.heading-section { font-size: 30px; font-weight: 800; margin-bottom: 35px; color: #fff; text-transform: uppercase; letter-spacing: 1px; text-align: center; }
      .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-bottom: 35px; }
      .service-item { text-align: center; padding: 25px 15px; border: 1px solid rgba(255,255,255,0.03); background-color: #1f2833; border-radius: 6px; }
      .service-item:hover { transform: translateY(-8px); border-color: #66fcf1; box-shadow: 0 8px 25px rgba(102,252,241,0.15); }
      .service-icon-box { width: 75px; height: 75px; background-color: rgba(102,252,241,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; border: 1px solid rgba(102,252,241,0.2); }
      .service-icon-box img { width: 35px; height: 35px; object-fit: contain; filter: drop-shadow(0px 0px 5px rgba(102,252,241,0.5)); }
      .service-item h4 { font-size: 14px; font-weight: 600; color: #fff; letter-spacing: 0.5px; }
      .btn-secondary-action { display: block; text-align: center; background-color: transparent; color: #66fcf1; border: 2px solid #66fcf1; padding: 15px; border-radius: 4px; font-weight: 700; text-transform: uppercase; font-size: 13px; letter-spacing: 1px; }
      .btn-secondary-action:hover { background-color: #66fcf1; color: #0b0c10; transform: translateY(-2px); }

      /* --- High-End Fleet Showroom Grid --- */
      .section-fleets { padding: 100px 0; background-color: #0b0c10; }
      .section-heading { text-align: center; margin-bottom: 60px; }
      .section-heading .subheading { color: #66fcf1; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; display: block; margin-bottom: 8px; }
      .section-heading h2 { font-size: 40px; font-weight: 800; text-transform: uppercase; color: #fff; letter-spacing: 1px; }
      .cars-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }
      .car-card { background: #1f2833; border-radius: 6px; overflow: hidden; border: 1px solid rgba(255,255,255,0.03); box-shadow: 0 5px 20px rgba(0,0,0,0.3); }
      .car-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.6); border-color: rgba(102,252,241,0.3); }
      .car-img { height: 200px; background-size: cover; background-position: center; background-color: #111; border-bottom: 2px solid rgba(255,255,255,0.05); }
      .car-details { padding: 25px; }
      .car-details h3 { font-size: 19px; font-weight: 700; margin-bottom: 12px; color: #fff; }
      .car-details h3 a:hover { color: #66fcf1; }
      .car-meta { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 12px; margin-bottom: 15px; }
      .car-type { font-size: 11px; color: #45a29e; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }
      .car-price { font-weight: 800; color: #66fcf1; font-size: 18px; }
      .car-price span { font-size: 12px; color: #c5c6c7; font-weight: 400; }
      .car-hourly { font-size: 13px; color: #fff; font-weight: 500; margin-bottom: 20px; text-align: right; opacity: 0.8; }
      .car-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
      .btn-car-primary { background-color: #66fcf1; color: #0b0c10; text-align: center; padding: 12px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
      .btn-car-primary:hover { background-color: #45a29e; color: white; }
      .btn-car-secondary { background-color: transparent; border: 1px solid rgba(255,255,255,0.2); color: white; text-align: center; padding: 12px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
      .btn-car-secondary:hover { border-color: white; background-color: rgba(255,255,255,0.05); }

      /* --- Platform Corporate Overview --- */
      .section-overview { 
        padding: 120px 0; 
        background: linear-gradient(rgba(11,12,16,0.85), rgba(11,12,16,0.85)), url('https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover; 
      }
      .overview-card { background-color: #1f2833; color: #c5c6c7; padding: 60px; border-radius: 8px; max-width: 1050px; margin: 0 auto; text-align: center; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
      .overview-card .subheading { color: #66fcf1; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 12px; display: block; }
      .overview-card h2 { font-size: 36px; font-weight: 800; margin-bottom: 25px; color: #fff; text-transform: uppercase; letter-spacing: 1px; }
      .overview-text { font-size: 15px; color: #c5c6c7; margin-bottom: 35px; max-width: 900px; margin-left: auto; margin-right: auto; line-height: 1.9; text-align: justify; }
      .tagline { font-size: 20px; font-weight: 700; color: #66fcf1; text-transform: uppercase; letter-spacing: 2px; }

      /* --- Elegant Information Block --- */
      .section-about { padding: 100px 0; background-color: #0b0c10; }
      .about-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 60px; align-items: center; }
      .about-img { height: 480px; background-size: cover; background-position: center; border-radius: 6px; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 15px 40px rgba(0,0,0,0.5); }
      .about-content h3 { color: #66fcf1; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 8px; }
      .about-content h2 { font-size: 40px; font-weight: 800; text-transform: uppercase; margin-bottom: 25px; color: #fff; letter-spacing: 1px; }
      .about-content p { color: #c5c6c7; font-size: 15px; margin-bottom: 25px; line-height: 1.8; text-align: justify; }

      /* --- Architectural Solutions Framework --- */
      .section-solutions { padding: 100px 0; background-color: #1f2833; }
      .solutions-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; }
      .solution-item { background: #0b0c10; padding: 35px 25px; border-radius: 6px; text-align: center; border: 1px solid rgba(255,255,255,0.03); box-shadow: 0 5px 25px rgba(0,0,0,0.3); }
      .solution-item:hover { border-color: #66fcf1; transform: translateY(-5px); }
      .solution-icon-box { width: 70px; height: 70px; background-color: #1f2833; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px auto; border: 1px solid rgba(255,255,255,0.05); }
      .solution-icon-box img { width: 32px; height: 32px; object-fit: contain; }
      .solution-item h3 { font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 15px; min-height: 48px; display: flex; align-items: center; justify-content: center; text-transform: uppercase; letter-spacing: 0.5px; }
      .solution-item h3 span { font-size: 12px; font-weight: 400; color: #45a29e; display: block; margin-top: 5px; text-transform: none; }
      .solution-item p { font-size: 13px; color: #c5c6c7; line-height: 1.7; }
      .solution-item p div { font-weight: 700; color: #ff4a4a; text-transform: uppercase; font-size: 11px; margin-bottom: 5px; letter-spacing: 1px; }

      /* --- System Ecosystem Core Modules --- */
      .section-features { padding: 100px 0; background-color: #0b0c10; }
      .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 35px; }
      .feature-card { background: #1f2833; border-radius: 6px; overflow: hidden; border: 1px solid rgba(255,255,255,0.03); display: flex; flex-direction: column; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
      .feature-card:hover { transform: translateY(-8px); border-color: #66fcf1; }
      .feature-banner { height: 220px; background-size: cover; background-position: center; border-bottom: 1px solid rgba(255,255,255,0.05); }
      .feature-body { padding: 30px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
      .feature-meta { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #66fcf1; margin-bottom: 12px; letter-spacing: 2px; }
      .feature-body h3 { font-size: 16px; font-weight: 600; color: #fff; margin-bottom: 25px; line-height: 1.6; font-family: inherit; }
      .btn-feature-more { background-color: transparent; border: 2px solid #66fcf1; color: #66fcf1; display: inline-block; text-align: center; padding: 10px 24px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; align-self: flex-start; }
      .btn-feature-more:hover { background-color: #66fcf1; color: #0b0c10; }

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

      /* --- Animation Archetypes --- */
      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
      }

      /* --- Dynamic Viewport Overrides --- */
      @media (max-width: 992px) {
        .split-grid, .about-grid { grid-template-columns: 1fr; }
        .cars-grid, .solutions-grid { grid-template-columns: repeat(2, 1fr); }
        .features-grid { grid-template-columns: 1fr; }
        .footer-grid { grid-template-columns: repeat(2, 1fr); }
        .hero-content h1 { font-size: 3.2rem; }
      }
      @media (max-width: 576px) {
        .cars-grid, .solutions-grid, .footer-grid { grid-template-columns: 1fr; }
        .hero-content h1 { font-size: 2.5rem; }
        .overview-card { padding: 40px 20px; }
        .navbar-nav { display: none; } /* Mobile optimization fallback */
      }
    </style>
  </head>
  <body>

    <nav class="navbar" id="ftco-navbar">
      <div class="container">
        <a class="navbar-brand" href="#">Drive <span>NRent</span></a>
        <ul class="navbar-nav">
          <li class="nav-item active"><a href="<?= base_url('/') ?>" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="<?= base_url('/dashboard') ?>" class="nav-link">Dashboard</a></li>
          <li class="nav-item"><a href="<?= base_url('/about') ?>" class="nav-link">About</a></li>
          <li class="nav-item"><a href="<?= base_url('/features') ?>" class="nav-link">Features</a></li>
          <li class="nav-item"><a href="<?= base_url('/solution') ?>" class="nav-link">Solution</a></li>
          <li class="nav-item"><a href="<?= base_url('/login') ?>" class="nav-link">Login</a></li>
        </ul>
      </div>
    </nav>
    
    <div class="hero-wrap">
      <div class="hero-content">
        <h1>Welcome to DriveNRent</h1>
        <p>Rent in seconds. Drive with freedom.</p>
        <a href="#showroom" class="btn-hero">Explore Prestige Fleet</a>
      </div>
    </div>

    <section class="section-fleets" id="showroom">
      <div class="container">
        <div class="section-heading">
          <span class="subheading">Luxury Collection</span>
          <h2>Prestige Fleet Showroom</h2>
        </div>
        <div class="cars-grid">
          
          <div class="car-card">
            <div class="car-img" style="background-image: url('<?= base_url('images/bezza.jpg') ?>'), url('https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?auto=format&fit=crop&w=500&q=80');"></div>
            <div class="car-details">
              <h3><a href="<?= base_url('pricing') ?>">Perodua Bezza</a></h3>
              <div class="car-meta">
                <span class="car-type">Economy Segment</span>
                <span class="car-price">RM215<span>/day</span></span>
              </div>
              <div class="car-hourly">RM15 / Hour</div>
              <div class="car-actions">
                <a href="<?= base_url('login') ?>" class="btn-car-primary">Book Now</a>
                <a href="<?= base_url('pricing') ?>" class="btn-car-secondary">Details</a>
              </div>
            </div>
          </div>

          <div class="car-card">
            <div class="car-img" style="background-image: url('<?= base_url('images/honda.jpg') ?>'), url('https://images.unsplash.com/photo-1606016159991-dfe4f2746ad5?auto=format&fit=crop&w=500&q=80');"></div>
            <div class="car-details">
              <h3><a href="<?= base_url('pricing') ?>">Honda Civic Type R</a></h3>
              <div class="car-meta">
                <span class="car-type">Sport Performance</span>
                <span class="car-price">RM230<span>/day</span></span>
              </div>
              <div class="car-hourly">RM15 / Hour</div>
              <div class="car-actions">
               <a href="<?= base_url('login') ?>" class="btn-car-primary">Book Now</a>
                <a href="<?= base_url('pricing') ?>" class="btn-car-secondary">Details</a>
              </div>
            </div>
          </div>

          <div class="car-card">
            <div class="car-img" style="background-image: url('<?= base_url('images/ferrari.jpg') ?>'), url('https://images.unsplash.com/photo-1583121274602-3e2820c69888?auto=format&fit=crop&w=500&q=80');"></div>
            <div class="car-details">
              <h3><a href="<?= base_url('pricing') ?>">Ferrari SF90 Stradale</a></h3>
              <div class="car-meta">
                <span class="car-type">Exotic Hypercar</span>
                <span class="car-price">RM1500<span>/day</span></span>
              </div>
              <div class="car-hourly">RM340 / Hour</div>
              <div class="car-actions">
                <a href="<?= base_url('login') ?>" class="btn-car-primary">Book Now</a>
                <a href="<?= base_url('pricing') ?>" class="btn-car-secondary">Details</a>
              </div>
            </div>
          </div>

          <div class="car-card">
            <div class="car-img" style="background-image: url('<?= base_url('images/axia2.jpg') ?>'), url('https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=500&q=80');"></div>
            <div class="car-details">
              <h3><a href="<?= base_url('pricing') ?>">Perodua Axia</a></h3>
              <div class="car-meta">
                <span class="car-type">Urban Hatchback</span>
                <span class="car-price">RM200<span>/day</span></span>
              </div>
              <div class="car-hourly">RM15 / Hour</div>
              <div class="car-actions">
                <a href="<?= base_url('login') ?>" class="btn-car-primary">Book Now</a>
                <a href="<?= base_url('pricing') ?>" class="btn-car-secondary">Details</a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <section class="split-section">
      <div class="container">
        <div class="split-grid">
          
          <form action="#" class="request-form">
            <h2>Make your trip</h2>
            <div class="form-group">
              <label>Pick-up location</label>
              <input type="text" class="form-control" placeholder="City, Station or Terminal...">
            </div>
            <div class="form-group">
              <label>Drop-off location</label>
              <input type="text" class="form-control" placeholder="City, Station or Terminal...">
            </div>
            <div class="form-row">
              <div class="form-group w-100">
                <label>Pick-up date</label>
                <input type="date" class="form-control">
              </div>
              <div class="form-group w-100">
                <label>Drop-off date</label>
                <input type="date" class="form-control">
              </div>
            </div>
            <div class="form-group">
              <label>Pick-up time</label>
              <input type="time" class="form-control">
            </div>
            <button type="button" onclick="window.open('<?= base_url('login') ?>','_blank')" class="btn-form-submit">
              Access Rental Schedules First
            </button>
          </form>

          <div class="services-wrap">
            <h3 class="heading-section">Better Way to Rent Car</h3>
            <div class="services-grid">
              
              <div class="service-item">
                <div class="service-icon-box">
                  <img src="<?= base_url('images/tracking.png') ?>" alt="Location Icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/854/854878.png'">
                </div>
                <h4>Select Pickup Coordinates</h4>
              </div>

              <div class="service-item">
                <div class="service-icon-box">
                  <img src="<?= base_url('images/rental.png') ?>" alt="Car Icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3063/3063822.png'">
                </div>
                <h4>Verify Fleet Availability</h4>
              </div>

              <div class="service-item">
                <div class="service-icon-box">
                  <img src="<?= base_url('images/ctc.png') ?>" alt="Chat Icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/589/589708.png'">
                </div>
                <h4>Direct Host Connection</h4>
              </div>

            </div>
            <a href="<?= base_url('login') ?>" class="btn-secondary-action">Authenticate to Initiate Chat Engine</a>
          </div>

        </div>
      </div>
    </section>

    <section class="section-features">
      <div class="container">
        <div class="section-heading">
          <span class="subheading">Explore Our Platform</span>
          <h2>Ecosystem Architecture Dashboards</h2>
        </div>
        <div class="features-grid">
          
          <div class="feature-card">
            <div class="feature-banner" style="background-image: url('<?= base_url('images/dashadministrator.jpg') ?>'), url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=400&q=80');"></div>
            <div class="feature-body">
              <div>
                <div class="feature-meta">Administrative Console</div>
                <h3>User management layer, validation audits, ledger tracking, secure payouts, system configuration maintenance</h3>
              </div>
              <a href="<?= base_url('features') ?>" class="btn-feature-more">Launch Panel</a>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-banner" style="background-image: url('<?= base_url('images/dashcarowner.jpg') ?>'), url('https://images.unsplash.com/photo-1560179707-f14e90ef3623?auto=format&fit=crop&w=400&q=80');"></div>
            <div class="feature-body">
              <div>
                <div class="feature-meta">Host Workspace</div>
                <h3>Inventory provisioning, booking schedules orchestration, ledger tracking, metric evaluation engines</h3>
              </div>
              <a href="<?= base_url('features') ?>" class="btn-feature-more">Launch Panel</a>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-banner" style="background-image: url('<?= base_url('images/dashrenter.jpg') ?>'), url('https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=400&q=80');"></div>
            <div class="feature-body">
              <div>
                <div class="feature-meta">Renter Interface</div>
                <h3>Search vehicle fleets, book rentals, complete secure payments, track rental history, drop ratings</h3>
              </div>
              <a href="<?= base_url('features') ?>" class="btn-feature-more">Launch Panel</a>
            </div>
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

    <section class="section-about">
      <div class="container">
        <div class="about-grid">
          <div class="about-img" style="background-image: url('<?= base_url('images/hondaintro.jpg') ?>'), url('https://images.unsplash.com/photo-1525609004556-c46c7d6cf0a3?auto=format&fit=crop&w=700&q=80');"></div>
          <div class="about-content">
            <h3>Enterprise Matrix</h3>
            <h2>DriveNRent Infrastructure</h2>
            <p>DriveNRent is an innovative car rental platform that bridges the gap between car owners and renters, offering a seamless, user-friendly experience for both parties. Unlike traditional rental services, DriveNRent empowers individuals to share vehicles conveniently, creating a flexible and cost-effective alternative to car ownership.</p>
            <p>Owners can list their cars, set availability, and earn extra income, while renters enjoy quick access to reliable vehicles for daily commutes, weekend getaways, or special occasions. With secure payment systems, real-time booking, and integrated communication tools, DriveNRent ensures trust, transparency, and convenience at every step.</p>
          </div>
        </div>
      </div>
    </section>
    
    <section class="section-solutions">
      <div class="container">
        <div class="section-heading">
          <span class="subheading">Resolution Map</span>
          <h2>Architectural Matrix &amp; Resolution</h2>
        </div>
        <div class="solutions-grid">
          
          <div class="solution-item">
            <div class="solution-icon-box">
              <img src="<?= base_url('images/web.png') ?>" alt="Web Icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2210/2210153.png'">
            </div>
            <h3>Unified Hub <span>(Access Optimization)</span></h3>
            <p><div>Bottleneck</div>Absence of centralized structured network records.</p>
          </div>

          <div class="solution-item">
            <div class="solution-icon-box">
              <img src="<?= base_url('images/map.png') ?>" alt="Map Icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/854/854878.png'">
            </div>
            <h3>Live Booking Matrix</h3>
            <p><div>Bottleneck</div>Inability to audit real-time inventory schedules online.</p>
          </div>

          <div class="solution-item">
            <div class="solution-icon-box">
              <img src="<?= base_url('images/contact.png') ?>" alt="Contact Icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/1250/1250592.png'">
            </div>
            <h3>Distributed Interface</h3>
            <p><div>Bottleneck</div>High transaction cost via physical branch booking constraints.</p>
          </div>

          <div class="solution-item">
            <div class="solution-icon-box">
              <img src="<?= base_url('images/sch.png') ?>" alt="Analytics Icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3300/3300059.png'">
            </div>
            <h3>Analytics Dashboard</h3>
            <p><div>Bottleneck</div>Management visibility gaps regarding metrics and revenue audit logs.</p>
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