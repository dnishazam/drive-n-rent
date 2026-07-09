<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Drive N Rent</title>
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

        #login-wrapper {
            display: flex;
            width: 900px;
            height: 550px;
            background: var(--card-dark);
            border-radius: 12px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .left-side {
            flex: 1;
            background-color: #0b0c10;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .left-side img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
            opacity: 0.85;
        }

        .right-side {
            flex: 1;
            background-color: var(--card-dark);
            color: var(--text-light);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h1 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            margin-bottom: 35px;
            color: var(--muted-teal);
        }

        .subtitle a {
            color: var(--neon-cyan);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .subtitle a:hover {
            text-decoration: underline;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 11px;
            text-transform: uppercase;
            color: var(--neon-cyan);
            font-weight: 600;
            letter-spacing: 1px;
        }

        input[type="text"],
        input[type="password"] {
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

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: rgba(69, 162, 158, 0.6);
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: var(--neon-cyan);
            box-shadow: 0 0 10px rgba(102, 252, 241, 0.2);
        }

        .password-container {
            position: relative;
            width: 100%;
            margin-bottom: 15px;
        }

        .password-container input {
            padding-right: 45px;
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

        .remember-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            margin-bottom: 30px;
        }

        .remember-line div { display: flex; align-items: center; }
        .remember-line input[type="checkbox"] { margin-right: 8px; accent-color: var(--neon-cyan); cursor: pointer; }
        .remember-line label { margin:0; text-transform:none; color:var(--text-light); font-weight:400; font-size:12px; letter-spacing:0; cursor: pointer; }
        .remember-line a { color: var(--text-light); text-decoration: none; transition: color 0.2s ease; }
        .remember-line a:hover { color: var(--neon-cyan); }

        input[type="submit"] {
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

        input[type="submit"]:hover {
            background-color: var(--muted-teal);
            color: #fff;
            transform: translateY(-2px);
        }

        .alert {
            background: #ff4d4d;
            color: white;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 13px;
            text-align: center;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(255, 77, 77, 0.2);
        }

        @media (max-width: 768px) {
            #login-wrapper { width: 95%; height: auto; flex-direction: column; }
            .left-side { display: none; }
            .right-side { padding: 40px 25px; }
        }
    </style>
</head>
<body>

<div id="login-wrapper">
    <div class="left-side">
        <img src="<?= base_url('images/imglogin.jpg') ?>" alt="Login Illustration">
    </div>

    <div class="right-side">
        <h1>Welcome Back!</h1>
        <p class="subtitle">Don't have an account yet? <a href="<?= base_url('register') ?>">Sign Up</a></p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('login') ?>" onsubmit="return rememberUser();" autocomplete="on">
            <?= csrf_field() ?>

            <label for="user">Username or Email</label>
            <input type="text" id="user" name="user" placeholder="Enter your username or email" required style="margin-bottom:20px;">

            <label for="p">Password</label>
            <div class="password-container">
                <input type="password" id="p" name="p" placeholder="Enter your password" required>
                <i class="fa-solid fa-eye toggle-password" id="eyeIcon" onclick="togglePassword()"></i>
            </div>

            <div class="remember-line">
                <div>
                    <input type="checkbox" id="rm" name="rm">
                    <label for="rm">Keep me logged in</label>
                </div>
                <a href="<?= base_url('forgot-password') ?>">Forgot Password?</a>
            </div>

            <input type="submit" value="Login">
        </form>
    </div>
</div>

<script>
    const loginError = <?= session()->getFlashdata('error') ? 'true' : 'false' ?>;

    window.onload = function () {
        if (!loginError && localStorage.getItem("remember") === "1") {
            document.getElementById("user").value = localStorage.getItem("user") || "";
            document.getElementById("rm").checked = true;
        }
    };

    function rememberUser() {
        const remember = document.getElementById("rm").checked;
        if (remember) {
            localStorage.setItem("user", document.getElementById("user").value);
            localStorage.setItem("remember", "1");
        } else {
            localStorage.removeItem("user");
            localStorage.removeItem("remember");
        }
        return true;
    }

    function togglePassword() {
        const pwdField = document.getElementById("p");
        const icon = document.getElementById("eyeIcon");
        
        pwdField.style.opacity = "0";
        
        setTimeout(() => {
            if (pwdField.type === "password") {
                pwdField.type = "text"; 
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                pwdField.type = "password"; 
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
            pwdField.style.opacity = "1";
        }, 150);
    }
</script>

</body>
</html>