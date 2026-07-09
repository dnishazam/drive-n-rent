<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | Drive N Rent</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f3f4f6; color: #1f2937; }

        /* Navbar */
        .navbar { background-color: #111; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .logo { font-size: 1.5rem; font-weight: bold; }
        .logo span { color: #e11d48; }
        .nav-links a { color: #d1d5db; text-decoration: none; margin-left: 20px; font-size: 0.9rem; }
        .nav-links a:hover { color: white; }
        .nav-links a.active { color: #e11d48; font-weight: bold; }

        /* Header */
        .page-header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1950&q=80');
            background-size: cover; background-position: center;
            height: 300px; display: flex; align-items: center; justify-content: center;
            color: white; text-align: center;
        }
        .page-header h1 { font-size: 3rem; margin-bottom: 10px; }
        .page-header p { font-size: 1.2rem; color: #d1d5db; }

        /* Container & Layout */
        .container { max-width: 900px; margin: -80px auto 50px; position: relative; z-index: 10; padding: 0 20px; }
        
        /* Contact Box (Updated: Center & Single Column) */
        .contact-box {
            background: #1f2937; /* Dark Theme */
            color: white;
            border-radius: 15px; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            padding: 50px;
            text-align: center; /* Center semua text */
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 Column sebelah-menyebelah */
            gap: 30px;
            margin-top: 40px;
        }

        .info-item {
            background: #374151;
            padding: 30px 20px;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .info-item:hover { transform: translateY(-5px); background: #4b5563; }
        
        .info-item i { color: #e11d48; font-size: 2rem; margin-bottom: 15px; display: block; }
        .info-item h4 { margin-bottom: 10px; font-size: 1.1rem; font-weight: bold; }
        .info-item p { color: #d1d5db; font-size: 0.9rem; line-height: 1.6; }

        .social-links { margin-top: 40px; }
        .social-links a { display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; border-radius: 50%; background: #374151; color: white; text-decoration: none; margin: 0 10px; transition: 0.3s; font-size: 1.2rem; }
        .social-links a:hover { background: #e11d48; transform: scale(1.1); }

        /* Responsive */
        @media (max-width: 768px) {
            .contact-grid { grid-template-columns: 1fr; } /* Jadi 1 column kat phone */
            .page-header h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">Drive<span>N</span>Rent</div>
        <div class="nav-links">
            <a href="<?= base_url('renter/dashboard'); ?>">Home</a>
            <a href="<?= base_url('renter/available-cars'); ?>">Cars</a>
            <a href="<?= base_url('renter/feedback'); ?>">Feedback</a>
            <a href="<?= base_url('renter/contact'); ?>" class="active">Contact</a>
            </div>
    </nav>

    <div class="page-header">
        <div>
            <h1>Get in Touch</h1>
            <p>Hubungi kami untuk sebarang pertanyaan atau bantuan.</p>
        </div>
    </div>

    <div class="container">
        
        <div class="contact-box">
            <h2>Contact Information</h2>
            <p style="color:#9ca3af; margin-top:10px;">Ready to serve and help.</p>

            <div class="contact-grid">
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <h4>Our Location</h4>
                    <p>Universiti Sultan Zainal Abidin (UniSZA),<br>Kampus Besut,<br>22200 Besut, Terengganu.</p>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <h4>Email Us</h4>
                    <p>support@drivenrent.com<br>admin@unisza.work</p>
                </div>

                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <h4>Call Us</h4>
                    <p>+60 9-668 8888<br>+60 11-1234 5678</p>
                </div>
            </div>

            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/601112345678" target="_blank"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <div style="margin-top: 50px; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3969.7011977881225!2d102.62652007349901!3d5.7560777316084195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31b6faab905b2ca7%3A0xa81ba1f9f9407ce8!2sUniSZA%20Kampus%20Besut!5e0!3m2!1sen!2smy!4v1766293339865!5m2!1sen!2smy" 
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>

    </div>

</body>
</html>