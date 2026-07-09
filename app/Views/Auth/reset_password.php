<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Drive N Rent</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --bg-dark: #0b0c10;
            --card-dark: #1f2833;
            --neon-cyan: #66fcf1;
            --muted-teal: #45a29e;
            --text-light: #c5c6c7;
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-dark);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: var(--card-dark);
            padding: 50px 40px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            text-align: center;
            width: 100%;
            max-width: 450px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-sizing: border-box;
        }

        h2 {
            margin-bottom: 5px;
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        p.instruction {
            color: var(--muted-teal);
            font-size: 13px;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .alert {
            padding: 12px;
            margin-bottom: 25px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            background-color: #ff4d4d;
            color: #fff;
            box-shadow: 0 4px 10px rgba(255, 77, 77, 0.2);
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 11px;
            text-transform: uppercase;
            color: var(--neon-cyan);
            font-weight: 600;
            letter-spacing: 1px;
            text-align: left;
        }

        /* Container for Eye Icon Toggle */
        .password-container {
            position: relative;
            width: 100%;
            margin-bottom: 25px;
        }

        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 14px;
            background: var(--bg-dark);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.2s ease-in-out, opacity 0.15s ease-in-out;
        }

        .password-container input {
            padding-right: 45px;
        }

        input:focus {
            outline: none;
            border-color: var(--neon-cyan);
            box-shadow: 0 0 10px rgba(102, 252, 241, 0.2);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--muted-teal);
            font-size: 16px;
            z-index: 10;
            transition: color 0.2s ease;
        }
        
        .toggle-password:hover {
            color: var(--neon-cyan);
        }

        button[type="submit"] {
            width: 100%;
            background-color: var(--neon-cyan);
            color: var(--bg-dark);
            padding: 16px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 252, 241, 0.2);
            transition: all 0.2s ease-in-out;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: var(--muted-teal);
            color: #fff;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 40px 25px;
            }
            h2 { font-size: 22px; }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Reset Password</h2>
        <p class="instruction">Set your new account access credentials below.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('reset-password') ?>">
            <?= csrf_field() ?>
            
            <input type="hidden" name="token" value="<?= esc($token) ?>">
            
            <label for="password">New Password</label>
            <div class="password-container">
                <input type="password" name="password" id="password" placeholder="At least 6 characters" required>
                <i class="fa-solid fa-eye toggle-password" id="eyeIcon1" onclick="toggleField('password', 'eyeIcon1')"></i>
            </div>
            
            <label for="pass_confirm">Confirm New Password</label>
            <div class="password-container">
                <input type="password" name="pass_confirm" id="pass_confirm" placeholder="Repeat new password" required>
                <i class="fa-solid fa-eye toggle-password" id="eyeIcon2" onclick="toggleField('pass_confirm', 'eyeIcon2')"></i>
            </div>
            
            <button type="submit">Update Password</button>
        </form>
    </div>

<script>
    /**
     * Seamless show/hide text visibility script engine with opacity transitions
     */
    function toggleField(fieldId, iconId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(iconId);
        
        field.style.opacity = "0";
        
        setTimeout(() => {
            if (field.type === "password") {
                field.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                field.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
            field.style.opacity = "1";
        }, 150);
    }
</script>

</body>
</html>