<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - DriveNRent</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap" rel="stylesheet">

    <style>
        :root { 
            --bg-dark: #0b0c10;
            --card-dark: #1f2833;
            --neon-cyan: #66fcf1;
            --muted-teal: #45a29e;
            --text-light: #c5c6c7;
            --error-red: #ff4a4a;
            --success-green: #1abc9c;
        }

        body, html {
            height: 100%; margin: 0; padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-dark);
            display: flex; justify-content: center; align-items: center;
        }

        #register-wrapper {
            display: flex; width: 1100px; height: 85vh;
            background: var(--card-dark); border-radius: 8px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.03);
        }

        /* Left Side: Modern Graphic Frame */
        .left-side { 
            flex: 1.2; 
            background: var(--bg-dark); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            padding: 40px; 
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .left-side img { 
            width: 95%; 
            height: auto; 
            object-fit: contain; 
            opacity: 0.85; 
            border-radius: 4px;
        }

        /* Right Side: Scrollable Input Fields Form */
        .right-side {
            flex: 1; background-color: var(--card-dark);
            color: var(--text-light); padding: 40px 45px;
            display: flex; flex-direction: column; overflow-y: auto;
        }

        /* Custom Scrollbar for Form Side */
        .right-side::-webkit-scrollbar { width: 6px; }
        .right-side::-webkit-scrollbar-track { background: var(--card-dark); }
        .right-side::-webkit-scrollbar-thumb { background: var(--bg-dark); border-radius: 3px; }

        h1 { 
            text-align: center; margin: 0 0 5px 0; 
            font-size: 26px; font-weight: 800; 
            color: #fff; text-transform: uppercase; 
            letter-spacing: 1px; 
        }
        
        .form-group { margin-bottom: 16px; }
        
        label { 
            display: block; margin-bottom: 6px; 
            font-size: 11px; font-weight: 600; 
            text-transform: uppercase; color: var(--neon-cyan); 
            letter-spacing: 1px; 
        }
        
        .input-container { position: relative; width: 100%; display: flex; align-items: center; }
        
        .form-control-custom {
            width: 100%; padding: 12px 15px; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 4px;
            font-size: 14px; box-sizing: border-box; 
            background: var(--bg-dark); color: #fff; 
            outline: none; font-family: inherit;
            transition: all 0.2s ease-in-out;
        }
        
        select.form-control-custom { color: var(--text-light); cursor: pointer; }
        select.form-control-custom option { background: var(--card-dark); color: #fff; }

        .form-control-custom::placeholder { color: rgba(69, 162, 158, 0.5); }
        
        .form-control-custom:focus {
            border-color: var(--neon-cyan);
            box-shadow: 0 0 10px rgba(102, 252, 241, 0.2);
        }

        .input-container .form-control-custom { padding-right: 45px; }

        .toggle-password {
            position: absolute; right: 15px; cursor: pointer; 
            color: var(--muted-teal); font-size: 16px; z-index: 10;
        }
        .toggle-password:hover { color: var(--neon-cyan); }

        /* Real-time Indicator Hint Badges */
        .hint { display: block; font-size: 11px; margin-top: 5px; color: var(--muted-teal); transition: 0.2s; }
        .invalid { color: var(--error-red) !important; font-weight: 500; }
        .valid { color: var(--success-green) !important; font-weight: 500; }

        /* Form Submissions */
        .btn-primary {
            width: 100%; background: var(--neon-cyan); color: var(--bg-dark);
            padding: 16px; border: none;
            border-radius: 4px; font-size: 13px; font-weight: 700;
            cursor: pointer; margin-top: 15px; text-transform: uppercase;
            letter-spacing: 1px; box-shadow: 0 4px 15px rgba(102, 252, 241, 0.2);
            transition: all 0.3s ease;
        }
        .btn-primary:hover:not(:disabled) {
            background-color: var(--muted-teal); color: #fff;
            transform: translateY(-2px);
        }
        .btn-primary:disabled { opacity: 0.25; cursor: not-allowed; box-shadow: none; }
        
        .footer-link { text-align: center; margin-top: 25px; font-size: 13px; padding-bottom: 10px; color: var(--text-light); }
        .footer-link a { color: var(--neon-cyan); font-weight: 600; text-decoration: none; }
        .footer-link a:hover { text-decoration: underline; }

        @media (max-width: 992px) { #register-wrapper { width: 95%; height: 90vh; } }
        @media (max-width: 768px) {
            .left-side { display: none; }
            .right-side { padding: 35px 25px; }
        }
    </style>
</head>
<body>

<div id="register-wrapper">
    <div class="left-side">
        <img src="<?= base_url('images/imglogin.jpg') ?>" alt="Register Illustration">
    </div>

    <div class="right-side">
        <h1>Create Account</h1>
        <p style="text-align:center; font-size: 12px; margin-bottom: 25px; color: var(--muted-teal);">Complete all fields to finalize credentials</p>

        <form id="registerForm" action="<?= base_url('register/store') ?>" method="post" enctype="multipart/form-data" autocomplete="off">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" class="form-control-custom" placeholder="Enter your full name">
                <small id="nameHint" class="hint">Required: Please enter your name.</small>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control-custom" placeholder="Enter a unique username">
                <small id="userHint" class="hint">Required: Space-free name unique from your full name.</small>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="text" id="email" name="email" class="form-control-custom" placeholder="example@mail.com">
                <small id="emailHint" class="hint">Required: Must be a valid format.</small>
            </div>

            <div class="form-group">
                <label for="contact">Contact Number</label>
                <input type="text" id="contact" name="contact" class="form-control-custom" placeholder="e.g. 0123456789">
                <small id="phoneHint" class="hint">Required: 10 to 12 numerical digits.</small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-container">
                    <input type="password" id="password" name="password" class="form-control-custom" placeholder="Minimum 6 characters">
                    <i class="fa-solid fa-eye toggle-password" onclick="toggleVisibility('password', this)"></i>
                </div>
                <small id="passHint" class="hint">Required: At least 6 elements.</small>
            </div>

            <div class="form-group">
                <label for="pass_confirm">Confirm Password</label>
                <div class="input-container">
                    <input type="password" id="pass_confirm" name="pass_confirm" class="form-control-custom" placeholder="Repeat security password">
                    <i class="fa-solid fa-eye toggle-password" onclick="toggleVisibility('pass_confirm', this)"></i>
                </div>
                <small id="matchHint" class="hint">Required: Must match original input password.</small>
            </div>

            <div class="form-group">
                <label for="userlevel">Register As</label>
                <select id="userlevel" name="userlevel" class="form-control-custom">
                    <option value="">-- Select Platform Access --</option>
                    <option value="renter">Renter</option>
                    <option value="car owner">Car Owner</option>
                </select>
                <small id="levelHint" class="hint">Required: Choose your platform intent mapping role.</small>
            </div>

            <div class="form-group" id="icGroup" style="display: none;">
                <label for="ic_number">IC Number (Identification Card)</label>
                <input type="text" id="ic_number" name="ic_number" class="form-control-custom" placeholder="e.g. 950101115566">
                <small id="icHint" class="hint">Required for Owners: 12 numerical digits.</small>
            </div>

            <div class="form-group">
                <label for="image">Profile Photo Asset</label>
                <input type="file" id="image" name="image" class="form-control-custom" accept="image/*" style="padding: 9px 12px; color: var(--text-light);">
                <small id="imageHint" class="hint">Required: Upload image file identity.</small>
            </div>

            <button type="submit" id="submitBtn" class="btn-primary" disabled>Register Account</button>
            
            <div class="footer-link">
                Already have an account? <a href="<?= base_url('login') ?>">Sign In</a>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleVisibility(id, icon) {
        const field = document.getElementById(id);
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            field.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }

    const inputs = {
        fullname: document.getElementById('fullname'),
        username: document.getElementById('username'),
        email: document.getElementById('email'),
        contact: document.getElementById('contact'),
        pass: document.getElementById('password'),
        confirm: document.getElementById('pass_confirm'),
        level: document.getElementById('userlevel'),
        ic: document.getElementById('ic_number'),
        image: document.getElementById('image')
    };

    const hints = {
        fullname: document.getElementById('nameHint'),
        username: document.getElementById('userHint'),
        email: document.getElementById('emailHint'),
        contact: document.getElementById('phoneHint'),
        pass: document.getElementById('passHint'),
        confirm: document.getElementById('matchHint'),
        level: document.getElementById('levelHint'),
        ic: document.getElementById('icHint'),
        image: document.getElementById('imageHint')
    };

    function validateForm() {
        const icGroup = document.getElementById('icGroup');
        const isCarOwner = inputs.level.value === "car owner";
        
        if (isCarOwner) {
            icGroup.style.display = "block";
        } else {
            icGroup.style.display = "none";
            inputs.ic.value = ""; 
        }

        const isNameValid = inputs.fullname.value.trim().length >= 3;
        updateUI(inputs.fullname, hints.fullname, isNameValid);

        const isUserValid = inputs.username.value.trim().length > 0 && 
                          !/\s/.test(inputs.username.value) && 
                          inputs.username.value.toLowerCase() !== inputs.fullname.value.toLowerCase();
        updateUI(inputs.username, hints.username, isUserValid);

        const isEmailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inputs.email.value);
        updateUI(inputs.email, hints.email, isEmailValid);

        const phoneDigits = inputs.contact.value.replace(/[^0-9]/g, '');
        const isPhoneValid = phoneDigits.length >= 10 && phoneDigits.length <= 12;
        updateUI(inputs.contact, hints.contact, isPhoneValid);

        const isPassValid = inputs.pass.value.length >= 6;
        updateUI(inputs.pass, hints.pass, isPassValid);

        const isMatch = inputs.confirm.value === inputs.pass.value && inputs.confirm.value !== "";
        updateUI(inputs.confirm, hints.confirm, isMatch);

        const isLevelValid = inputs.level.value !== "";
        updateUI(inputs.level, hints.level, isLevelValid);

        const icDigits = inputs.ic.value.replace(/[^0-9]/g, '');
        const isIcValid = !isCarOwner || (icDigits.length === 12);
        if(isCarOwner) updateUI(inputs.ic, hints.ic, isIcValid);

        const isImageValid = inputs.image.files.length > 0;
        updateUI(inputs.image, hints.image, isImageValid);

        document.getElementById('submitBtn').disabled = !(
            isNameValid && isUserValid && isEmailValid && isPhoneValid && 
            isPassValid && isMatch && isLevelValid && isIcValid && isImageValid
        );
    }

    function updateUI(input, hint, isValid) {
        if (input.value === "" && input.type !== 'file') {
            hint.className = "hint"; 
        } else if (isValid) {
            hint.className = "hint valid";
        } else {
            hint.className = "hint invalid";
        }
    }

    Object.values(inputs).forEach(input => {
        input.addEventListener('input', validateForm);
        input.addEventListener('change', validateForm);
    });
</script>
</body>
</html>