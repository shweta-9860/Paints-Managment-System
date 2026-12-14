
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Verification | ZapPaintPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            font-family: Arial, sans-serif;
        }

        .verification-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            padding: 38px;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, .10);
        }

        .security-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 30px;
        }

        .otp-input {
            height: 58px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 10px;
            text-align: center;
            border-radius: 12px;
        }

        .verify-btn {
            height: 50px;
            border-radius: 12px;
            font-weight: 600;
            background: #4338ca;
            border: none;
        }

        .verify-btn:hover {
            background: #3730a3;
        }
    </style>
</head>
<body>

<div class="verification-card">

    <div class="security-icon">🔐</div>

    <h3 class="text-center fw-bold mb-2">Two-Factor Verification</h3>

    <p class="text-center text-muted mb-4">
        Open your authenticator app and enter your 6-digit verification code.
        You can also use a recovery code.
    </p>

    @if ($errors->any())
        <div class="alert alert-danger py-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('two-factor.verify') }}" method="POST">
        @csrf

        <label class="form-label fw-semibold">Authentication Code</label>

        <input
            type="text"
            name="code"
            class="form-control otp-input mb-3"
            placeholder="000000"
            inputmode="numeric"
            autocomplete="one-time-code"
            maxlength="100"
            required
            autofocus
        >

        <button type="submit" class="btn btn-primary verify-btn w-100">
            Verify & Continue
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('login') }}" class="text-decoration-none text-muted">
            Back to Login
        </a>
    </div>

    <p class="text-center text-muted small mt-4 mb-0">
        Protected by ZapPaintPro Security
    </p>

</div>

</body>
</html>
