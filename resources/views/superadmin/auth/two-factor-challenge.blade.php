
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Verification | ZapPaintPro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #eaf3f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1100px;
            min-height: 620px;
            background: #fff;
            display: flex;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(15, 65, 85, 0.15);
        }

        /* Left Branding Panel */

        .brand-panel {
            width: 50%;
            padding: 55px 45px;
            color: #fff;
            position: relative;
            overflow: hidden;
            background: linear-gradient(140deg, #087c82 0%, #087d9b 55%, #1768a8 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: rgba(255,255,255,0.045);
            top: -170px;
            right: -170px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255,255,255,0.045);
            bottom: -270px;
            left: -100px;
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
            font-size: 23px;
            font-weight: 800;
            color: #fff;
        }

        .brand-logo-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255,255,255,0.17);
            border: 1px solid rgba(255,255,255,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand-heading {
            margin-top: 85px;
        }

        .brand-eyebrow {
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: 800;
            margin-bottom: 18px;
            color: #b9f2ee;
        }

        .brand-heading h1 {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 22px;
        }

        .brand-heading p {
            font-size: 14px;
            line-height: 1.9;
            color: rgba(255,255,255,0.85);
            max-width: 390px;
        }

        .feature-list {
            margin-top: 32px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 19px;
            font-size: 13px;
            font-weight: 500;
        }

        .feature-icon {
            width: 30px;
            height: 30px;
            background: rgba(255,255,255,0.15);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-footer {
            font-size: 11px;
            color: rgba(255,255,255,0.7);
        }

        /* Right Verification Panel */

        .form-panel {
            width: 50%;
            background: #fff;
            padding: 55px 55px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-content {
            width: 100%;
            max-width: 400px;
        }

        .form-icon {
            width: 62px;
            height: 62px;
            border-radius: 15px;
            background: #e9f7f5;
            color: #087f83;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 25px;
            box-shadow: 0 6px 18px rgba(8,127,131,0.10);
        }

        .form-content h2 {
            font-size: 27px;
            font-weight: 800;
            color: #203747;
            margin-bottom: 10px;
        }

        .form-description {
            font-size: 13px;
            line-height: 1.8;
            color: #87939c;
            margin-bottom: 30px;
        }

        .alert {
            font-size: 12px;
            border-radius: 9px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 700;
            color: #34495a;
            margin-bottom: 9px;
        }

        .otp-input {
            height: 58px;
            border: 1px solid #dce5ee;
            border-radius: 11px;
            background: #f3f6ff;
            text-align: center;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 13px;
            color: #087e87;
            padding-left: 22px;
            transition: all 0.2s ease;
        }

        .otp-input:focus {
            background: #fff;
            border-color: #078b91;
            box-shadow: 0 0 0 3px rgba(8,139,145,0.12);
        }

        .verify-btn {
            height: 53px;
            border: 0;
            border-radius: 11px;
            width: 100%;
            margin-top: 16px;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            background: linear-gradient(110deg, #087b7d, #176eae);
            box-shadow: 0 8px 18px rgba(8,111,133,0.20);
            transition: all 0.25s ease;
        }

        .verify-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(8,111,133,0.27);
        }

        .security-note {
            margin-top: 28px;
            padding: 14px;
            border-radius: 10px;
            background: #f0f8f8;
            color: #71838d;
            font-size: 11px;
            line-height: 1.7;
            display: flex;
            gap: 10px;
        }

        .security-note i {
            color: #07878a;
            margin-top: 2px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            color: #71838d;
            text-decoration: none;
        }

        .back-link:hover {
            color: #087e87;
            text-decoration: none;
        }

        /* Responsive */

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .auth-wrapper {
                flex-direction: column;
                max-width: 480px;
            }

            .brand-panel {
                width: 100%;
                min-height: 260px;
                padding: 30px;
            }

            .brand-heading {
                margin-top: 35px;
            }

            .brand-heading h1 {
                font-size: 25px;
            }

            .brand-heading p {
                font-size: 12px;
            }

            .feature-list,
            .brand-footer {
                display: none;
            }

            .form-panel {
                width: 100%;
                padding: 40px 28px;
            }

            .form-content h2 {
                font-size: 23px;
            }
        }

        @media (max-width: 380px) {
            .form-panel {
                padding: 30px 20px;
            }

            .otp-input {
                letter-spacing: 9px;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    <!-- Left Branding Panel -->
    <div class="brand-panel">

        <div class="brand-content">

            <div class="brand-logo">
                <div class="brand-logo-icon">
                    <i class="fas fa-paint-roller"></i>
                </div>
                <span>ZapPaintPro</span>
            </div>

            <div class="brand-heading">

                <div class="brand-eyebrow">
                    SYSTEM SECURITY
                </div>

                <h1>
                    Protect Your<br>
                    Business Ecosystem.
                </h1>

                <p>
                    Verify your identity with an additional security layer
                    to access the centralized administration platform.
                </p>

                <div class="feature-list">

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        Secure Super Admin Access
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        Google Authenticator Protection
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        Two-Step Identity Verification
                    </div>

                </div>
            </div>

        </div>

        <div class="brand-footer">
            &copy; {{ date('Y') }} ZapPaintPro. All rights reserved.
        </div>

    </div>


    <!-- Right OTP Verification Panel -->
    <div class="form-panel">

        <div class="form-content">

            <div class="form-icon">
                <i class="fas fa-user-shield"></i>
            </div>

            <h2>Security Verification</h2>

            <p class="form-description">
                Enter the 6-digit verification code from your
                Google Authenticator app to securely access your account.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $error }}
                        </div>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('superadmin.two-factor.verify') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="one_time_password">
                        AUTHENTICATION CODE
                    </label>

                    <input
                        type="text"
                        name="one_time_password"
                        id="one_time_password"
                        class="form-control otp-input"
                        placeholder="000000"
                        maxlength="6"
                        minlength="6"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        pattern="[0-9]{6}"
                        required
                        autofocus
                    >
                </div>

                <button type="submit" class="btn verify-btn">
                    Verify & Continue
                    <i class="fas fa-arrow-right ml-2"></i>
                </button>

            </form>

            <div class="security-note">
                <i class="fas fa-shield-alt"></i>
                <span>
                    This is a restricted administration area.
                    Only authorized Super Admin accounts can access this panel.
                </span>
            </div>

            <a href="{{ route('superadmin.login') }}" class="back-link">
                <i class="fas fa-arrow-left mr-1"></i>
                Back to Super Admin Login
            </a>

        </div>

    </div>

</div>

<script>
    document.getElementById('one_time_password').addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
    });
</script>

</body>
</html>
