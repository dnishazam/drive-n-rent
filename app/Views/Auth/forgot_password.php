<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Drive N Rent</title>
    <!-- Aligned to match your main system style assets -->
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
            text-align: center;
            margin-bottom: 5px;
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Themed system alerts */
        .alert {
            padding: 12px;
            margin-bottom: 25px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .alert-success {
            background-color: #28a745;
            color: #fff;
        }

        .alert-danger {
            background-color: #ff4d4d;
            color: #fff;
        }

        p.instruction {
            color: var(--muted-teal);
            font-size: 13px;
            margin-bottom: 35px;
            line-height: 1.6;
            text-align: center;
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

        input[type="text"] {
            width: 100%;
            padding: 14px;
            margin-bottom: 25px;
            background: var(--bg-dark);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.2s ease-in-out;
        }

        input[type="text"]::placeholder {
            color: rgba(69, 162, 158, 0.6);
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--neon-cyan);
            box-shadow: 0 0 10px rgba(102, 252, 241, 0.2);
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
        }

        button[type="submit"]:hover {
            background-color: var(--muted-teal);
            color: #fff;
            transform: translateY(-2px);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        .back-to-login {
            display: inline-block;
            margin-top: 25px;
            color: var(--text-light);
            text-decoration: none;
            font-size: 13px;
            transition: color 0.2s ease;
        }

        .back-to-login i {
            margin-right: 5px;
        }

        .back-to-login:hover {
            color: var(--neon-cyan);
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 40px 25px;
            }
            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Forgot Password</h2>
        <p class="instruction">Please enter your username or email address below to reset your password.</p>

        <!-- Dynamic alerts handling framework errors or request validation states -->
        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('message') ?>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Synchronized with your defined routes structure -->
        <form method="POST" action="<?= base_url('forgot-password') ?>">
            <?= csrf_field() ?>
            
            <label for="user_identifier">Username or Email</label>
            <input type="text" name="user_identifier" id="user_identifier" placeholder="Enter your username or email" required>
            
            <button type="submit">Reset Password</button>
        </form>

        <a href="<?= base_url('login') ?>" class="back-to-login">
            <i class="fa-solid fa-arrow-left-long"></i> Back to Login
        </a>
    </div>

</body>
</html>