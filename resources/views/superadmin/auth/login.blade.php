
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Login | ZapPaintPro</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary: #087e8b;
            --primary-dark: #075b68;
            --secondary: #1769aa;
            --text: #183247;
            --muted: #718096;
            --border: #e3ebf1;
            --background: #f3f8fb;
            --danger: #dc3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 15%, rgba(8,126,139,.10), transparent 30%),
                radial-gradient(circle at 90% 85%, rgba(23,105,170,.10), transparent 30%),
                var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: var(--text);
        }

        .login-wrapper {
            width: 100%;
            max-width: 1020px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(26, 66, 91, .13),
                        0 5px 15px rgba(26, 66, 91, .05);
            border: 1px solid rgba(255,255,255,.9);
        }

        .brand-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #075b68 0%, #087e8b 52%, #1769aa 100%);
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #fff;
            min-height: 590px;
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }

        .brand-panel::before {
            width: 330px;
            height: 330px;
            right: -120px;
            top: -100px;
        }

        .brand-panel::after {
            width: 260px;
            height: 260px;
            left: -100px;
            bottom: -90px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand-heading {
            margin-top: 90px;
        }

        .brand-heading .eyebrow {
            font-size: 11px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #c9f5f1;
            font-weight: 700;
        }

        .brand-heading h1 {
            font-size: 36px;
            line-height: 1.25;
            margin: 18px 0;
            font-weight: 800;
            letter-spacing: -1.3px;
        }

        .brand-heading p {
            color: rgba(255,255,255,.82);
            font-size: 14px;
            line-height: 1.8;
            max-width: 350px;
        }

        .feature-list {
            margin-top: 35px;
            display: grid;
            gap: 17px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: rgba(255,255,255,.92);
        }

        .feature i {
            width: 27px;
            height: 27px;
            border-radius: 8px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .brand-footer {
            color: rgba(255,255,255,.7);
            font-size: 11px;
        }

        .form-panel {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .security-icon {
            width: 58px;
            height: 58px;
            border-radius: 17px;
            background: linear-gradient(145deg, #e4f7f5, #e8f1fc);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 5px 12px rgba(8,126,139,.10);
            margin-bottom: 25px;
        }

        .form-panel h2 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-bottom: 9px;
        }

        .form-subtitle {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #344b5d;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper > i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #91a3b1;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            height: 51px;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 0 45px;
            font-family: inherit;
            font-size: 13px;
            color: var(--text);
            background: #fbfdff;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(8,126,139,.09);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8295a4;
            cursor: pointer;
            background: none;
            border: none;
            padding: 5px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 25px;
            font-size: 12px;
            color: #64798a;
        }

        .remember-row label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-row input {
            accent-color: var(--primary);
            width: 15px;
            height: 15px;
        }

        .login-btn {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(110deg, var(--primary-dark), var(--primary), var(--secondary));
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(8,126,139,.23);
            transition: .25s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 23px rgba(8,126,139,.30);
        }

        .login-btn i {
            margin-left: 8px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .alert-danger {
            background: #fff0f1;
            color: #b42332;
            border: 1px solid #ffd5d9;
        }

        .alert-success {
            background: #eaf8f0;
            color: #167347;
            border: 1px solid #c7ebd6;
        }

        .field-error {
            color: var(--danger);
            font-size: 11px;
            margin-top: 6px;
        }

        .security-note {
            margin-top: 30px;
            padding: 13px;
            border-radius: 10px;
            background: #f3f8fb;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #6a8191;
            font-size: 11px;
            line-height: 1.6;
        }

        .security-note i {
            color: var(--primary);
            margin-top: 2px;
        }

        .copyright {
            text-align: center;
            font-size: 10px;
            color: #9aabb7;
            margin-top: 25px;
        }

        @media(max-width: 800px) {
            .login-wrapper {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                min-height: auto;
                padding: 30px;
            }

            .brand-heading {
                margin-top: 35px;
            }

            .brand-heading h1 {
                font-size: 27px;
            }

            .feature-list,
            .brand-footer {
                display: none;
            }

            .form-panel {
                padding: 40px 30px;
            }
        }

        @media(max-width: 420px) {
            body {
                padding: 12px;
            }

            .form-panel {
                padding: 32px 22px;
            }

            .brand-panel {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- Brand Panel -->
    <div class="brand-panel">

        <div class="brand-content">

            <div class="brand-logo">
                <div class="logo-icon">
                    <i class="fas fa-paint-roller"></i>
                </div>
                <span>ZapPaintPro</span>
            </div>

            <div class="brand-heading">

                <div class="eyebrow">System Administration</div>

                <h1>Manage Your<br>Business Ecosystem.</h1>

                <p>
                    A centralized control platform for managing shops,
                    branches, users and business operations securely.
                </p>

                <div class="feature-list">

                    <div class="feature">
                        <i class="fas fa-shield-halved"></i>
                        <span>Secure Super Admin Access</span>
                    </div>

                    <div class="feature">
                        <i class="fas fa-store"></i>
                        <span>Centralized Shop Management</span>
                    </div>

                    <div class="feature">
                        <i class="fas fa-chart-line"></i>
                        <span>System-wide Business Overview</span>
                    </div>

                </div>

            </div>

        </div>

        <div class="brand-footer">
            &copy; {{ date('Y') }} ZapPaintPro. All rights reserved.
        </div>

    </div>


    <!-- Login Form Panel -->
    <div class="form-panel">

        <div class="security-icon">
            <i class="fas fa-user-shield"></i>
        </div>

        <h2>Super Admin Login</h2>

        <p class="form-subtitle">
            Sign in to access the central administration panel.
        </p>


        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif


        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-circle-exclamation"></i>

                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif


        <form method="POST" action="{{ route('superadmin.login.submit') }}">

            @csrf

            <div class="form-group">

                <label for="username">Username</label>

                <div class="input-wrapper">
                    <i class="fas fa-user"></i>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Enter Super Admin username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                @error('username')
                    <div class="field-error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="password">Password</label>

                <div class="input-wrapper">

                    <i class="fas fa-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                        aria-label="Show password"
                    >
                        <i class="fas fa-eye"></i>
                    </button>

                </div>

                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror

            </div>


            <div class="remember-row">

                <label>
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>

                <span>
                    <i class="fas fa-lock"></i>
                    Secure Login
                </span>

            </div>


            <button type="submit" class="login-btn">
                Sign In to Dashboard
                <i class="fas fa-arrow-right"></i>
            </button>

        </form>


        <div class="security-note">
            <i class="fas fa-shield-halved"></i>

            <span>
                This is a restricted administration area.
                Only authorized Super Admin accounts can access this panel.
            </span>
        </div>


        <div class="copyright">
            Powered by ZapPaintPro Management System
        </div>

    </div>

</div>


<script>
    document.getElementById('togglePassword').addEventListener('click', function () {

        const password = document.getElementById('password');
        const icon = this.querySelector('i');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            this.setAttribute('aria-label', 'Hide password');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
            this.setAttribute('aria-label', 'Show password');
        }

    });
</script>

</body>
</html>
