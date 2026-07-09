<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile | Drive N Rent</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f3f4f6; color: #1f2937; padding-bottom: 50px; }

        .navbar { background-color: #111; padding: 15px 50px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-weight: bold; font-size: 1.2rem; } .logo span { color: #e11d48; }

        .container { max-width: 800px; margin: 40px auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        
        h2 { border-bottom: 2px solid #f3f4f6; padding-bottom: 15px; margin-bottom: 30px; color: #111; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #374151; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; }
        
        .file-upload-box { border: 2px dashed #d1d5db; padding: 20px; text-align: center; border-radius: 8px; background: #f9fafb; cursor: pointer; }
        .file-upload-box:hover { border-color: #e11d48; background: #fff1f2; }
        
        .btn-save {
            background: #e11d48; color: white; padding: 15px 30px; border: none; border-radius: 8px; 
            font-weight: bold; cursor: pointer; width: 100%; font-size: 1rem; margin-top: 20px;
        }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #6b7280; text-decoration: none; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">Drive<span>N</span>Rent</div>
    </nav>

    <div class="container">
        <h2>Edit Profile Information</h2>

        <form action="/Main/renter/profile/update" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" value="<?= esc($user['fullname']) ?>" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?= esc($user['email']) ?>" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?= esc($user['phone']) ?>" required>
            </div>

            <div class="form-group">
                <label>Home Address</label>
                <textarea name="address" rows="3"><?= esc($user['address']) ?></textarea>
            </div>

            <div class="form-group">
                <label>License ID</label>
                <input type="text" name="license_id" value="<?= esc($user['license_id']) ?>">
            </div>

            <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

            <h3>Update Images</h3>
            <p style="margin-bottom: 20px; color: #666; font-size: 0.9rem;">Leave blank if you don't want to change the picture.</p>

            <div class="form-group">
                <label>Profile Picture (Avatar)</label>
                <input type="file" name="profile_pic" accept="image/*">
            </div>

            <div class="form-group">
                <label>Header Background (Cover Photo)</label>
                <input type="file" name="header_pic" accept="image/*">
            </div>

            <div class="form-group">
                <label>Driving License Image</label>
                <input type="file" name="license_pic" accept="image/*">
            </div>

            <button type="submit" class="btn-save">SAVE CHANGES</button>
            <a href="/Main/renter/profile" class="btn-cancel">Cancel</a>
        </form>
    </div>

</body>
</html>