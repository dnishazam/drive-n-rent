<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Issue | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f3f4f6; margin: 0; padding-bottom: 50px; }
        
        /* NAVBAR */
        .navbar {
            background-color: #0f1012; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; color: white; margin-bottom: 40px;
        }
        .logo { font-size: 1.5rem; font-weight: 800; text-decoration: none; color: white; }
        .logo span { color: #e11d48; }
        .nav-links { list-style: none; display: flex; gap: 30px; margin: 0; padding: 0; }
        .nav-links a { text-decoration: none; color: #d1d5db; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: white; }

        /* CONTAINER */
        .container { max-width: 800px; margin: 0 auto; padding: 0 20px; }

        .report-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }

        .header-section { text-align: center; margin-bottom: 30px; }
        .header-section h2 { color: #1f2937; margin-bottom: 10px; font-size: 1.8rem; }
        .header-section p { color: #6b7280; }

        /* FORM STYLES */
        .form-group { margin-bottom: 25px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 8px; color: #374151; }
        
        .form-select, .form-input, .form-textarea {
            width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 10px;
            font-family: inherit; font-size: 0.95rem; box-sizing: border-box; transition: 0.3s;
        }
        .form-select:focus, .form-input:focus, .form-textarea:focus {
            border-color: #e11d48; outline: none; box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.1);
        }

        .file-upload-box {
            border: 2px dashed #d1d5db; padding: 20px; text-align: center; border-radius: 10px; cursor: pointer; background: #f9fafb;
        }
        .file-upload-box:hover { border-color: #e11d48; background: #fff1f2; }

        .btn-submit {
            background: #e11d48; color: white; width: 100%; padding: 15px; border: none; border-radius: 10px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: 0.3s;
        }
        .btn-submit:hover { background: #be123c; transform: translateY(-2px); }

        /* Alert */
        .alert-success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; }

    </style>
</head>
<body>

    <nav class="navbar">
        <a href="<?= base_url('renter/dashboard'); ?>" class="logo">Drive<span>N</span>Rent</a>
        <ul class="nav-links">
            <li><a href="<?= base_url('renter/dashboard'); ?>">Home</a></li>
            <li><a href="<?= base_url('renter/available-cars'); ?>">Cars</a></li>
            <li><a href="<?= base_url('renter/bookings'); ?>">My Bookings</a></li>
            <li><a href="<?= base_url('renter/profile'); ?>">Profile</a></li>
        </ul>
    </nav>

    <div class="container">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="report-card">
            <div class="header-section">
                <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #e11d48; margin-bottom: 15px;"></i>
                <h2>Laporan Insiden & Masalah</h2>
                <p>Sila laporkan sebarang masalah berkaitan kenderaan, pemilik, atau sistem.</p>
            </div>

            <form action="<?= base_url('renter/report-system/submit'); ?>" method="post" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label class="form-label">Tempahan Berkaitan (Pilih jika ada)</label>
                    <select name="booking_id" class="form-select" required>
                        <option value="">-- Sila Pilih Trip / Kenderaan --</option>
                        <?php foreach($bookings as $book): ?>
                            <option value="<?= $book['id']; ?>">
                                <?= date('d M', strtotime($book['start_date'])); ?> - <?= esc($book['car_name']); ?> (<?= esc($book['plate_number']); ?>)
                            </option>
                        <?php endforeach; ?>
                        <option value="0">Lain-lain (Masalah Sistem / Umum)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Masalah</label>
                    <select name="problem_type" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Kerosakan Kenderaan">Kerosakan Kenderaan (Breakdown)</option>
                        <option value="Kebersihan">Kereta Kotor / Tidak Bersih</option>
                        <option value="Kemalangan">Kemalangan (Accident)</option>
                        <option value="Owner">Masalah dengan Pemilik (Owner)</option>
                        <option value="Sistem">Masalah Website / Sistem</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Keterangan Lanjut</label>
                    <textarea name="description" class="form-textarea" rows="5" placeholder="Sila terangkan apa yang berlaku dengan terperinci..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Bukti Gambar (Resit / Gambar Kereta)</label>
                    <div class="file-upload-box" onclick="document.getElementById('evidenceFile').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 1.5rem; color: #6b7280;"></i>
                        <p style="margin: 5px 0 0; font-size: 0.9rem; color: #4b5563;">Klik untuk upload gambar bukti</p>
                        <input type="file" name="evidence_file" id="evidenceFile" style="display: none;" accept="image/*">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    HANTAR LAPORAN
                </button>

            </form>
        </div>
    </div>

</body>
</html>