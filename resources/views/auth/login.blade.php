<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | ZAP PaintPro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #111827;
            --muted: #6b7280;
            --surface: #ffffff;
            --canvas: #f3f4f6;
            --border: #e5e7eb;
            --brand: #0891b2;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'DM Sans', 'Segoe UI', Arial, sans-serif;
            color: var(--ink);
            background: var(--canvas);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .fande-login-wrapper {
            width: 100%;
            max-width: 980px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 420px 1fr;
            box-shadow: 0 24px 60px -24px rgba(17, 24, 39, 0.16);
        }

        /* LEFT: PAINT FANDE / SHADE DECK */
        .fande-deck {
            background: #141326;
            color: #ffffff;
            padding: 34px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .fande-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .fande-brand svg {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
        }

        .fande-brand-name {
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.4px;
            margin: 0;
            line-height: 1.1;
        }

        .fande-brand-name span {
            color: #22d3ee;
        }

        .fande-brand-sub {
            font-size: 11.5px;
            color: #9ca3af;
            margin-top: 2px;
        }

        .fande-hint {
            font-size: 12px;
            color: #d1d5db;
            margin-bottom: 18px;
        }

        /* STACKED FANDE SHADE CARDS */
        .shade-card-stack {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .fande-card {
            width: 100%;
            text-align: left;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 12px 14px;
            background: rgba(255, 255, 255, 0.04);
            color: #ffffff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }

        .fande-card:hover {
            transform: translateX(4px);
            background: rgba(255, 255, 255, 0.08);
        }

        .fande-card.active {
            border-color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(6px);
        }

        .fande-card-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .fande-swatch-block {
            width: 34px;
            height: 42px;
            border-radius: 8px;
            background: var(--swatch);
            flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.35);
        }

        .fande-shade-code {
            font-family: monospace;
            font-size: 10.5px;
            color: #9ca3af;
            display: block;
        }

        .fande-shade-title {
            font-family: 'Manrope', sans-serif;
            font-size: 13.5px;
            font-weight: 800;
            line-height: 1.25;
        }

        .fande-finish-tag {
            font-size: 10.5px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            color: #e5e7eb;
            white-space: nowrap;
        }

        .fande-footer {
            font-size: 11.5px;
            color: #6b7280;
            margin-top: 20px;
        }

        /* RIGHT: FORM PANEL */
        .login-form-side {
            padding: 46px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .active-shade-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .active-shade-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--brand);
            transition: background 0.25s ease;
        }

        .login-title {
            font-family: 'Manrope', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin: 0 0 6px;
            color: var(--ink);
        }

        .login-subtitle {
            font-size: 13.5px;
            color: var(--muted);
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .input-box {
            position: relative;
        }

        .input-box .ico {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 13.5px;
            pointer-events: none;
        }

        .form-control {
            height: 47px;
            border-radius: 12px;
            border: 1px solid var(--border);
            padding-left: 41px;
            padding-right: 42px;
            font-size: 13.5px;
            color: var(--ink);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--brand) 18%, transparent);
        }

        .pass-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            padding: 4px 6px;
        }

        .pass-toggle:hover {
            color: var(--ink);
        }

        .row-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .row-actions a {
            color: var(--brand);
            font-weight: 700;
            text-decoration: none;
        }

        .row-actions a:hover {
            text-decoration: underline;
        }

        .btn-submit-shade {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 12px;
            background: var(--brand);
            color: #ffffff;
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 22px -8px color-mix(in srgb, var(--brand) 65%, transparent);
            transition: transform 0.18s ease, filter 0.18s ease, background 0.25s ease;
        }

        .btn-submit-shade:hover {
            transform: translateY(-1.5px);
            filter: brightness(1.05);
        }

        @media (max-width: 840px) {
            .fande-login-wrapper {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .fande-deck {
                padding: 26px 22px;
            }

            .login-form-side {
                padding: 34px 24px;
            }
        }
    </style>
</head>
<body>

<div class="fande-login-wrapper">

    {{-- LEFT: PAINT SHADE FANDE DECK --}}
    <aside class="fande-deck">
        <div>
            <div class="fande-brand">
                <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="ZAP PaintPro Logo">
                    <rect width="40" height="40" rx="12" fill="#0891B2"/>
                    <rect x="9" y="10" width="17" height="7" rx="2.5" fill="#FFFFFF"/>
                    <path d="M26 13.5H29.5V21H19.5V25" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="17" y="25" width="5" height="7" rx="2" fill="#FFFFFF"/>
                    <circle cx="30" cy="27" r="3.5" fill="#EC4899"/>
                </svg>

                <div>
                    <h1 class="fande-brand-name">ZAP <span>PaintPro</span></h1>
                    <div class="fande-brand-sub">Shade Deck &amp; Store Control</div>
                </div>
            </div>

            <p class="fande-hint">Click a shade card to preview desk accent:</p>

            <div class="shade-card-stack" role="group" aria-label="Paint shade cards">
                <button type="button"
                        class="fande-card active"
                        style="--swatch: #0891b2;"
                        data-color="#0891b2"
                        data-label="ZAP-101 · Aqua Sheen">
                    <div class="fande-card-left">
                        <div class="fande-swatch-block"></div>
                        <div>
                            <span class="fande-shade-code">ZAP-101</span>
                            <div class="fande-shade-title">Aqua Sheen</div>
                        </div>
                    </div>
                    <span class="fande-finish-tag">Inventory</span>
                </button>

                <button type="button"
                        class="fande-card"
                        style="--swatch: #6d28d9;"
                        data-color="#6d28d9"
                        data-label="ZAP-204 · Royal Velvet">
                    <div class="fande-card-left">
                        <div class="fande-swatch-block"></div>
                        <div>
                            <span class="fande-shade-code">ZAP-204</span>
                            <div class="fande-shade-title">Royal Velvet</div>
                        </div>
                    </div>
                    <span class="fande-finish-tag">Batches</span>
                </button>

                <button type="button"
                        class="fande-card"
                        style="--swatch: #db2777;"
                        data-color="#db2777"
                        data-label="ZAP-309 · Rose Enamel">
                    <div class="fande-card-left">
                        <div class="fande-swatch-block"></div>
                        <div>
                            <span class="fande-shade-code">ZAP-309</span>
                            <div class="fande-shade-title">Rose Enamel</div>
                        </div>
                    </div>
                    <span class="fande-finish-tag">Billing</span>
                </button>
            </div>
        </div>

        <div class="fande-footer">
            &copy; {{ date('Y') }} ZAP PaintPro
        </div>
    </aside>

    {{-- RIGHT: LOGIN FORM --}}
    <main class="login-form-side">
        <div class="active-shade-badge">
            <span class="active-shade-dot" id="activeShadeDot"></span>
            <span id="activeShadeText">ZAP-101 · Aqua Sheen</span>
        </div>

        <h2 class="login-title">Counter Sign In</h2>
        <p class="login-subtitle">Enter your credentials to manage paint stock and sales</p>

        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 12.5px; border-radius: 10px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <div class="input-box">
                    <i class="fa-regular fa-user ico"></i>
                    <input type="text"
                           id="username"
                           name="username"
                           class="form-control"
                           placeholder="Enter username"
                           value="{{ old('username') }}"
                           required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="input-box">
                    <i class="fa-solid fa-lock ico"></i>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter password"
                           required>
                    <button type="button" class="pass-toggle" id="passToggle" aria-label="Show or hide password">
                        <i class="fa-regular fa-eye" id="passToggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="row-actions">
                <label class="d-inline-flex align-items-center gap-2 m-0" style="cursor: pointer;">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>

               
            </div>

            <button type="submit" class="btn-submit-shade">
                <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>
                Sign In to Workspace
            </button>
        </form>
    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const passToggle = document.getElementById('passToggle');
    const passInput = document.getElementById('password');
    const passIcon = document.getElementById('passToggleIcon');

    if (passToggle && passInput && passIcon) {
        passToggle.addEventListener('click', function () {
            const hidden = passInput.type === 'password';
            passInput.type = hidden ? 'text' : 'password';
            passIcon.className = hidden ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    }

    const cards = document.querySelectorAll('.fande-card');
    const dot = document.getElementById('activeShadeDot');
    const label = document.getElementById('activeShadeText');

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            cards.forEach(function (c) { c.classList.remove('active'); });
            this.classList.add('active');

            const color = this.getAttribute('data-color') || '#0891b2';
            const shadeText = this.getAttribute('data-label') || 'ZAP-101 · Aqua Sheen';

            document.documentElement.style.setProperty('--brand', color);
            if (dot) dot.style.background = color;
            if (label) label.textContent = shadeText;
        });
    });
});
</script>

</body>
</html>