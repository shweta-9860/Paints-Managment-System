
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
{{-- ZapPaintPro Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/images/zappaint.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/images/zappaint.png') }}">

    <title>@yield('title', 'Super Admin') | ZapPaintPro</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sa-sidebar: #102d46;
            --sa-sidebar-dark: #0b2238;
            --sa-sidebar-light: #174d68;
            --sa-primary: #087f83;
            --sa-teal: #12aaa2;
            --sa-content: #f2f6fa;
            --sa-text: #243650;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: #ffffff;
            color: var(--sa-text);
            overflow-x: hidden;
        }

        .sa-wrapper {
            min-height: 100vh;
        }

        /* Sidebar */
        .sa-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            background: linear-gradient(180deg, #102d46 0%, #123e59 55%, #0d3048 100%);
            color: #fff;
            z-index: 1050;
            transition: .3s ease;
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: 6px 0 24px rgba(15, 45, 70, .14);
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.2) transparent;
        }

        .sa-sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sa-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.2);
            border-radius: 10px;
        }

        .sa-brand {
            height: 78px;
            display: flex;
            align-items: center;
            padding: 0 22px;
            color: #fff;
            font-size: 19px;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,.09);
            text-decoration: none !important;
            letter-spacing: -.4px;
        }

        .sa-brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            background: linear-gradient(135deg, #16b9ae, #087f83);
            color: #fff;
            font-size: 21px;
            box-shadow: 0 5px 13px rgba(0,0,0,.18);
        }

        .sa-brand-text small {
            display: block;
            color: #8db9c7;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-top: 3px;
        }

        .sa-sidebar-heading {
            padding: 25px 22px 10px;
            color: #83a9ba;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sa-nav {
            list-style: none;
            padding: 0 13px;
            margin: 0;
        }

        .sa-nav li {
            margin-bottom: 6px;
        }

        .sa-nav a {
            display: flex;
            align-items: center;
            min-height: 45px;
            padding: 11px 14px;
            border-radius: 11px;
            color: #c0d1dc;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all .25s ease;
            position: relative;
        }

        .sa-nav a i {
            width: 27px;
            font-size: 15px;
            color: #8db5c3;
            transition: .25s;
        }

        .sa-nav a:hover {
            background: rgba(255,255,255,.09);
            color: #fff;
            transform: translateX(3px);
        }

        .sa-nav a:hover i {
            color: #4fe0d4;
        }

        .sa-nav a.active {
            background: linear-gradient(105deg, #087f83, #12aaa2);
            color: #fff;
            box-shadow: 0 6px 16px rgba(5, 190, 176, .22);
        }

        .sa-nav a.active i {
            color: #fff;
        }

        .sa-nav a.active::before {
            content: "";
            position: absolute;
            left: -13px;
            top: 9px;
            bottom: 9px;
            width: 4px;
            border-radius: 0 5px 5px 0;
            background: #65eee0;
        }

        /* Sidebar Dropdown */
        .sa-dropdown-arrow {
            margin-left: auto;
            width: auto !important;
            font-size: 11px !important;
            transition: transform .25s ease;
        }

        .sa-dropdown-link[aria-expanded="true"] .sa-dropdown-arrow {
            transform: rotate(180deg);
        }

        .sa-subnav {
            list-style: none;
            padding: 5px 0 5px 18px;
            margin: 4px 0 8px 12px;
            border-left: 1px solid rgba(255,255,255,.16);
        }

        .sa-subnav li {
            margin-bottom: 4px;
        }

        .sa-subnav a {
            min-height: 38px;
            padding: 9px 12px;
            font-size: 11.5px;
            border-radius: 8px;
            color: #a9c2d0;
        }

        .sa-subnav a i {
            width: 23px;
            font-size: 12px;
        }

        .sa-subnav a.active {
            background: rgba(18,170,162,.20);
            color: #55e0d3;
            box-shadow: none;
        }

        .sa-subnav a.active::before {
            display: none;
        }

        /* Sidebar Bottom */
        .sa-sidebar-bottom {
            margin: 25px 14px 18px;
            padding: 15px;
            border-radius: 13px;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.08);
        }

        .sa-sidebar-bottom strong {
            display: block;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
        }

        .sa-sidebar-bottom span {
            display: block;
            color: #9bbbc8;
            font-size: 10px;
            margin-top: 5px;
        }

        .sa-sidebar-bottom i {
            color: #35d4c4;
            margin-right: 5px;
        }

        /* Main area */
        .sa-main {
            margin-left: 260px;
            min-height: 100vh;
            transition: .3s ease;
        }

        /* Top Navbar */
        .sa-topbar {
            height: 78px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            box-shadow: 0 3px 15px rgba(25,45,75,.045);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #edf1f5;
        }

        .sa-topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .sa-menu-toggle {
            border: 1px solid #e5edf2;
            background: #f3f8fa;
            width: 39px;
            height: 39px;
            border-radius: 10px;
            color: #23465d;
            cursor: pointer;
            transition: .2s;
        }

        .sa-menu-toggle:hover {
            background: #e4f6f5;
            color: #078f89;
            border-color: #c7e9e5;
        }

        .sa-topbar-title {
            font-size: 15px;
            font-weight: 800;
            color: #243650;
        }

        .sa-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sa-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #087f83, #20b8aa);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(8,127,131,.18);
        }

        .sa-user-name {
            font-size: 13px;
            font-weight: 800;
            color: #243650;
        }

        .sa-user-role {
            font-size: 11px;
            color: #8290a3;
        }

        /* Notifications */
        .sa-notification-wrapper {
            position: relative;
        }

        .sa-notification-btn {
            width: 42px;
            height: 42px;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            background: #fff;
            color: #52647b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            position: relative;
            cursor: pointer;
            transition: .2s;
        }

        .sa-notification-btn:hover,
        .sa-notification-btn:focus {
            background: #eefafa;
            color: #079b96;
            border-color: #bce9e5;
            outline: none;
        }

        .sa-notification-count {
            position: absolute;
            top: -6px;
            right: -5px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 20px;
            background: #f04452;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        .sa-notification-dropdown {
            width: 360px;
            max-width: calc(100vw - 20px);
            padding: 0;
            border: 0;
            border-radius: 14px;
            margin-top: 14px;
            box-shadow: 0 12px 35px rgba(25,45,75,.16);
            overflow: hidden;
        }

        .sa-notification-header {
            padding: 17px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border-bottom: 1px solid #edf0f5;
        }

        .sa-notification-header strong {
            color: #243650;
            font-size: 14px;
            font-weight: 800;
        }

        .sa-notification-header span {
            color: #079b96;
            font-size: 11px;
            font-weight: 700;
        }

        .sa-notification-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 17px;
            border-bottom: 1px solid #f0f2f6;
            text-decoration: none !important;
            transition: .2s;
            white-space: normal;
        }

        .sa-notification-item:hover {
            background: #f6fafc;
        }

        .sa-notification-icon {
            min-width: 36px;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .sa-notification-text {
            min-width: 0;
            flex: 1;
        }

        .sa-notification-text strong {
            display: block;
            color: #30445e;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .sa-notification-text p {
            color: #8190a4;
            font-size: 11px;
            margin: 0;
            line-height: 1.5;
        }

        .sa-notification-text small {
            display: block;
            color: #94a3b8;
            font-size: 10px;
            margin-top: 5px;
        }

        .sa-notification-footer {
            padding: 13px;
            text-align: center;
            background: #f8fafc;
        }

        .sa-notification-footer a {
            color: #079b96;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
        }

        .sa-notification-footer a:hover {
            color: #087f83;
        }

        .sa-notification-empty {
            padding: 25px 15px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        .sa-notification-empty i {
            display: block;
            font-size: 25px;
            margin-bottom: 8px;
            color: #cbd5e1;
        }

        .sa-notification-mark-read {
            padding: 10px 17px;
            border-bottom: 1px solid #edf0f5;
            background: #fff;
        }

        .sa-notification-mark-read button {
            padding: 0;
            border: 0;
            background: transparent;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .sa-notification-mark-read button:hover {
            color: #087f83;
        }

        /* Content */
        .sa-content {
            padding: 28px;
            min-height: calc(100vh - 140px);
        }

        .sa-footer {
            background: #fff;
            padding: 17px 28px;
            color: #8290a3;
            font-size: 12px;
            border-top: 1px solid #edf0f5;
        }

        .sa-logout-btn {
            border: 0;
            background: #fff0f0;
            color: #d64545;
            border-radius: 9px;
            padding: 9px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .sa-logout-btn:hover {
            background: #ffe0e0;
            transform: translateY(-1px);
        }

        .sa-overlay {
            display: none;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .sa-sidebar {
                transform: translateX(-100%);
            }

            .sa-sidebar.show {
                transform: translateX(0);
            }

            .sa-main {
                margin-left: 0;
            }

            .sa-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 1040;
            }

            .sa-content {
                padding: 18px;
            }

            .sa-topbar {
                padding: 0 16px;
            }
        }

        @media (min-width: 992px) {
            body.sa-sidebar-collapsed .sa-sidebar {
                transform: translateX(-260px);
            }

            body.sa-sidebar-collapsed .sa-main {
                margin-left: 0;
            }
        }

        @media (max-width: 480px) {
            .sa-notification-dropdown {
                position: fixed !important;
                top: 70px !important;
                right: 10px !important;
                left: auto !important;
                width: calc(100vw - 20px);
                transform: none !important;
            }

            .sa-topbar-title {
                font-size: 12px;
            }

            .sa-topbar-left {
                gap: 8px;
            }

            .sa-user-info {
                gap: 7px;
            }

            .sa-content {
                padding: 13px;
            }
        }

        /* Center Glass Notification Toast */
        .sa-toast-container {
            position: fixed;
            top: 92px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 99999;
            width: 420px;
            max-width: calc(100vw - 24px);
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .sa-toast {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px 42px 17px 16px;
            background: rgba(255,255,255,.91);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255,255,255,.8);
            border-left: 4px solid #12aaa2;
            border-radius: 15px;
            box-shadow: 0 12px 35px rgba(20,50,75,.18);
            pointer-events: auto;
            animation: saToastIn .4s ease forwards;
        }

        .sa-toast-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e6f7f2;
            color: #16a085;
            font-size: 19px;
        }

        .sa-toast-content {
            min-width: 0;
            flex: 1;
        }

        .sa-toast-content strong {
            display: block;
            color: #243650;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .sa-toast-content p {
            color: #64748b;
            font-size: 11px;
            margin: 0;
            line-height: 1.5;
        }

        .sa-toast-close {
            position: absolute;
            top: 9px;
            right: 11px;
            border: 0;
            background: transparent;
            color: #8290a3;
            cursor: pointer;
        }

        .sa-toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: #d9f2ed;
        }

        .sa-toast-progress span {
            display: block;
            width: 100%;
            height: 100%;
            background: #12aaa2;
            transform-origin: left;
            animation: saToastProgress 5s linear forwards;
        }

        .sa-toast.sa-toast-hide {
            animation: saToastOut .3s ease forwards;
        }

        @keyframes saToastIn {
            from {
                opacity: 0;
                transform: translateY(-18px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes saToastOut {
            to {
                opacity: 0;
                transform: translateY(-12px) scale(.97);
            }
        }

        @keyframes saToastProgress {
            to {
                transform: scaleX(0);
            }
        }

        @media (max-width: 480px) {
            .sa-toast-container {
                top: 82px;
            }
        }

/* Solid Green Toast */
.zp-toast-container {
    position: fixed;
    top: 82px;
    right: 22px;
    z-index: 99999;
    width: 340px;
    max-width: calc(100vw - 30px);
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.zp-toast {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 17px 40px 17px 16px;
    background: #16A34A;
    color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 28px rgba(22, 163, 74, .25);
    position: relative;
    overflow: hidden;
    animation: zpToastIn .35s ease;
}

.zp-toast-success,
.zp-toast-error,
.zp-toast-warning,
.zp-toast-info {
    background: #16A34A;
}

.zp-toast-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,.18);
    color: #ffffff;
    font-size: 19px;
}

.zp-toast-content {
    flex: 1;
    min-width: 0;
}

.zp-toast-content strong {
    display: block;
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 4px;
    color: #ffffff;
}

.zp-toast-content p {
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    color: #ffffff;
    overflow-wrap: anywhere;
}

.zp-toast-close {
    position: absolute;
    right: 12px;
    top: 12px;
    border: 0;
    background: transparent;
    color: #ffffff;
    cursor: pointer;
    font-size: 13px;
}

.zp-toast-close:hover {
    opacity: .75;
}

.zp-toast-hide {
    animation: zpToastOut .3s ease forwards;
}

@keyframes zpToastIn {
    from {
        opacity: 0;
        transform: translateX(35px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes zpToastOut {
    to {
        opacity: 0;
        transform: translateX(35px);
    }
}

@media (max-width: 480px) {
    .zp-toast-container {
        top: 75px;
        right: 10px;
        width: calc(100vw - 20px);
    }
}/* ==========================================
   SUPER ADMIN GLOBAL SKELETON LOADER
========================================== */

.sa-skeleton-loader {
    position: fixed;
    inset: 0;
    z-index: 200000;
    background: #f2f6fa;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
    opacity: 1;
    visibility: visible;
    transition: opacity .3s ease, visibility .3s ease;
}

.sa-skeleton-loader.sa-loader-hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

.sa-loader-content {
    width: 100%;
    max-width: 950px;
}

.sa-loader-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 35px;
}

.sa-loader-logo {
    width: 43px;
    height: 43px;
    border-radius: 12px;
    background: #087f83;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.sa-loader-brand-text {
    width: 150px;
    height: 14px;
}

.sa-skeleton {
    background: linear-gradient(
        90deg,
        #e4eaf0 25%,
        #f5f8fa 50%,
        #e4eaf0 75%
    );
    background-size: 200% 100%;
    animation: saSkeletonShimmer 1.4s ease infinite;
    border-radius: 8px;
}

@keyframes saSkeletonShimmer {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}

.sa-loader-title {
    width: 230px;
    height: 25px;
    margin-bottom: 12px;
}

.sa-loader-subtitle {
    width: 320px;
    max-width: 80%;
    height: 12px;
    margin-bottom: 30px;
}

.sa-loader-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.sa-loader-card {
    background: #fff;
    border: 1px solid #edf1f5;
    border-radius: 14px;
    padding: 20px;
    min-height: 125px;
}

.sa-loader-card-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.sa-loader-card-line {
    width: 65%;
    height: 11px;
    margin-bottom: 10px;
}

.sa-loader-card-value {
    width: 45%;
    height: 20px;
}

.sa-loader-panel {
    background: #fff;
    border: 1px solid #edf1f5;
    border-radius: 14px;
    padding: 22px;
}

.sa-loader-panel-title {
    width: 180px;
    height: 17px;
    margin-bottom: 24px;
}

.sa-loader-table-row {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #f0f2f5;
}

.sa-loader-table-row:last-child {
    border-bottom: 0;
}

.sa-loader-table-row .sa-skeleton {
    height: 12px;
    flex: 1;
}

.sa-loader-table-row .sa-loader-short {
    max-width: 90px;
}

.sa-loader-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #12aaa2;
    margin-right: 7px;
    animation: saLoaderPulse 1s infinite alternate;
}

@keyframes saLoaderPulse {
    from {
        opacity: .3;
    }
    to {
        opacity: 1;
    }
}

@media(max-width: 650px) {
    .sa-loader-cards {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .sa-loader-content {
        max-width: 100%;
    }

    .sa-loader-panel {
        padding: 14px;
    }

    .sa-loader-table-row {
        gap: 8px;
    }

    .sa-loader-table-row .sa-skeleton:nth-child(3) {
        display: none;
    }
}

@media(prefers-reduced-motion: reduce) {
    .sa-skeleton,
    .sa-loader-indicator {
        animation: none;
    }
}
    </style>

    @stack('styles')
</head>

<body>
    

{{-- Flash Message Toasts --}}
<div class="zp-toast-container" id="zpToastContainer">

    @if(session('success'))
        <div class="zp-toast zp-toast-success">
            <div class="zp-toast-icon">
                <i class="fas fa-check"></i>
            </div>
            <div class="zp-toast-content">
                <strong>Success</strong>
                <p>{{ session('success') }}</p>
            </div>
            <button type="button" class="zp-toast-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="zp-toast zp-toast-error">
            <div class="zp-toast-icon">
                <i class="fas fa-times"></i>
            </div>
            <div class="zp-toast-content">
                <strong>Error</strong>
                <p>{{ session('error') }}</p>
            </div>
            <button type="button" class="zp-toast-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if(session('warning'))
        <div class="zp-toast zp-toast-warning">
            <div class="zp-toast-icon">
                <i class="fas fa-exclamation"></i>
            </div>
            <div class="zp-toast-content">
                <strong>Warning</strong>
                <p>{{ session('warning') }}</p>
            </div>
            <button type="button" class="zp-toast-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if(session('info'))
        <div class="zp-toast zp-toast-info">
            <div class="zp-toast-icon">
                <i class="fas fa-info"></i>
            </div>
            <div class="zp-toast-content">
                <strong>Information</strong>
                <p>{{ session('info') }}</p>
            </div>
            <button type="button" class="zp-toast-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

</div>

<div class="sa-wrapper">

    <div class="sa-toast-container" id="saToastContainer"></div>

    {{-- Notification Sound --}}
    <audio id="saNotificationSound" preload="auto">
        <source src="{{ asset('storage/sounds/notification.mp3') }}" type="audio/mpeg">
    </audio>

    <!-- Sidebar -->
    <aside class="sa-sidebar" id="saSidebar">

        <a href="{{ route('superadmin.dashboard') }}" class="sa-brand">

            <span class="sa-brand-icon">
                <i class="fas fa-paint-roller"></i>
            </span>

            <span class="sa-brand-text">
                ZapPaintPro
                <small>SUPER ADMIN PANEL</small>
            </span>

        </a>

        <div class="sa-sidebar-heading">Main Menu</div>

        <ul class="sa-nav">

            {{-- Dashboard --}}
            <li>
                <a href="{{ route('superadmin.dashboard') }}"
                   class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">

                    <i class="fas fa-chart-pie"></i>
                    Dashboard

                </a>
            </li>

            {{-- Shop Management --}}
            <li>
                <a href="{{ route('superadmin.shops.index') }}"
                   class="{{ request()->routeIs('superadmin.shops.*') ? 'active' : '' }}">

                    <i class="fas fa-store"></i>
                    Shop Management

                </a>
            </li>

            {{-- Branch Management Dropdown --}}
            <li>

                <a href="#branchSubmenu"
                   class="sa-dropdown-link {{ request()->routeIs('superadmin.branches.*', 'superadmin.users.*') ? 'active' : '' }}"
                   data-toggle="collapse"
                   aria-expanded="{{ request()->routeIs('superadmin.branches.*', 'superadmin.users.*') ? 'true' : 'false' }}"
                   aria-controls="branchSubmenu">

                    <i class="fas fa-code-branch"></i>
                    Branches & Users
                    <i class="fas fa-chevron-down sa-dropdown-arrow"></i>

                </a>

                <ul class="sa-subnav collapse {{ request()->routeIs('superadmin.branches.*', 'superadmin.users.*') ? 'show' : '' }}"
                    id="branchSubmenu">

                    <li>
                        <a href="{{ route('superadmin.branches.index') }}"
                           class="{{ request()->routeIs('superadmin.branches.*') ? 'active' : '' }}">

                            <i class="fas fa-code-branch"></i>
                            Branch Management

                        </a>
                    </li>

                    <li>
                        <a href="{{ route('superadmin.users.index') }}"
                           class="{{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}">

                            <i class="fas fa-users-cog"></i>
                            User Management

                        </a>
                    </li>

                </ul>

            </li>

            {{-- Subscription Plans Dropdown --}}
            <li>

                <a href="#subscriptionSubmenu"
                   class="sa-dropdown-link {{ request()->routeIs('superadmin.subscription-plans.*', 'superadmin.subscription-upgrade-requests.*') ? 'active' : '' }}"
                   data-toggle="collapse"
                   aria-expanded="{{ request()->routeIs('superadmin.subscription-plans.*', 'superadmin.subscription-upgrade-requests.*') ? 'true' : 'false' }}"
                   aria-controls="subscriptionSubmenu">

                    <i class="fas fa-crown"></i>
                    Subscriptions
                    <i class="fas fa-chevron-down sa-dropdown-arrow"></i>

                </a>

                <ul class="sa-subnav collapse {{ request()->routeIs('superadmin.subscription-plans.*', 'superadmin.subscription-upgrade-requests.*') ? 'show' : '' }}"
                    id="subscriptionSubmenu">

                    <li>
                        <a href="{{ route('superadmin.subscription-plans.index') }}"
                           class="{{ request()->routeIs('superadmin.subscription-plans.*') ? 'active' : '' }}">

                            <i class="fas fa-list-alt"></i>
                            Subscription Plans

                        </a>
                    </li>

                    <li>
                        <a href="{{ route('superadmin.subscription-upgrade-requests.index') }}"
                           class="{{ request()->routeIs('superadmin.subscription-upgrade-requests.*') ? 'active' : '' }}">

                            <i class="fas fa-file-invoice-dollar"></i>
                            Upgrade Requests

                        </a>
                    </li>

                </ul>

            </li>

        </ul>

        <div class="sa-sidebar-heading">System Administration</div>

        <ul class="sa-nav">

            {{-- Backup Management --}}
            <li>
                <a href="{{ route('superadmin.backups.index') }}"
                   class="{{ request()->routeIs('superadmin.backups.*') ? 'active' : '' }}">

                    <i class="fas fa-database"></i>
                    Backup Management

                </a>
            </li>

            {{-- System Settings --}}
            <li>
                <a href="{{ route('superadmin.settings.index') }}"
                   class="{{ request()->routeIs('superadmin.settings.*') ? 'active' : '' }}">

                    <i class="fas fa-cog"></i>
                    System Settings

                </a>
            </li>

            {{-- Authentication Activity Logs --}}
            <li>
                <a href="{{ route('superadmin.audit-logs.index') }}"
                   class="{{ request()->routeIs('superadmin.audit-logs.index', 'superadmin.audit-logs.show') ? 'active' : '' }}">

                    <i class="fas fa-history"></i>
                    Authentication Logs

                </a>
            </li>

            {{-- Active Sessions --}}
            <li>
                <a href="{{ route('superadmin.audit-logs.active-sessions') }}"
                   class="{{ request()->routeIs('superadmin.audit-logs.active-sessions') ? 'active' : '' }}">

                    <i class="fas fa-desktop"></i>
                    Active Sessions

                </a>
            </li>

        </ul>

        <div class="sa-sidebar-bottom">

            <strong>
                <i class="fas fa-shield-alt"></i>
                Secure Administration
            </strong>

            <span>ZapPaintPro System Control</span>

        </div>

    </aside>

    <div class="sa-overlay" id="saOverlay"></div>

    <!-- Main -->
    <main class="sa-main">

        <!-- Navbar -->
        <nav class="sa-topbar">

            <div class="sa-topbar-left">

                <button type="button"
                        class="sa-menu-toggle"
                        id="saMenuToggle">

                    <i class="fas fa-bars"></i>

                </button>

                <div class="sa-topbar-title">
                    Super Admin Panel
                </div>

            </div>

            <div class="sa-user-info">

                {{-- Super Admin Dynamic Notifications --}}
                @php
                    $saUser = Auth::guard('superadmin')->user();

                    $saUnreadCount = $saUser
                        ? $saUser->unreadNotifications()->count()
                        : 0;

                    // Only unread notifications are displayed in dropdown.
                    $saLatestNotifications = $saUser
                        ? $saUser->unreadNotifications()->latest()->limit(5)->get()
                        : collect();
                @endphp

                <div class="dropdown sa-notification-wrapper">

                    <button type="button"
                            class="sa-notification-btn"
                            id="saNotificationDropdown"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                            title="Notifications">

                        <i class="far fa-bell"></i>

                        <span class="sa-notification-count"
                              style="{{ $saUnreadCount > 0 ? '' : 'display:none;' }}">

                            {{ $saUnreadCount > 99 ? '99+' : $saUnreadCount }}

                        </span>

                    </button>

                    <div class="dropdown-menu dropdown-menu-right sa-notification-dropdown"
                         aria-labelledby="saNotificationDropdown">

                        <div class="sa-notification-header">

                            <strong>
                                <i class="far fa-bell mr-1"></i>
                                Notifications
                            </strong>

                            <span id="saNotificationHeaderCount">
                                {{ $saUnreadCount }} New
                            </span>

                        </div>

                        {{-- Mark All as Read --}}
                        @if($saUnreadCount > 0)

                            <div class="sa-notification-mark-read">

                                <form method="POST"
                                      action="{{ route('superadmin.notifications.mark-all-read') }}">

                                    @csrf

                                    <button type="submit">

                                        <i class="fas fa-check-double mr-1"></i>
                                        Mark All as Read

                                    </button>

                                </form>

                            </div>

                        @endif

                        {{-- Unread Notifications --}}
                        @forelse($saLatestNotifications as $notification)

                            @php
                                $data = $notification->data ?? [];

                                $type = $data['type'] ?? 'info';

                                $iconColor = match ($type) {
                                    'success' => '#16a085',
                                    'warning' => '#e69b20',
                                    'danger' => '#e05260',
                                    default => '#2878c8',
                                };

                                $iconBackground = match ($type) {
                                    'success' => '#e6f7f2',
                                    'warning' => '#fff5df',
                                    'danger' => '#fff0f1',
                                    default => '#eaf3ff',
                                };
                            @endphp

                            <a href="{{ route('superadmin.notifications.read', $notification->id) }}"
                               class="sa-notification-item">

                                <div class="sa-notification-icon"
                                     style="background: {{ $iconBackground }};
                                            color: {{ $iconColor }};">

                                    <i class="{{ $data['icon'] ?? 'fas fa-bell' }}"></i>

                                </div>

                                <div class="sa-notification-text">

                                    <strong>

                                        {{ $data['title'] ?? 'System Notification' }}

                                        <span style="color:#087f83;font-size:9px;">
                                            NEW
                                        </span>

                                    </strong>

                                    <p>
                                        {{ $data['message'] ?? 'New notification received.' }}
                                    </p>

                                    <small>

                                        <i class="far fa-clock mr-1"></i>

                                        {{ $notification->created_at?->diffForHumans() }}

                                    </small>

                                </div>

                            </a>

                        @empty

                            <div class="sa-notification-empty">

                                <i class="far fa-bell-slash"></i>

                                All caught up! No unread notifications.

                            </div>

                        @endforelse

                        {{-- View All Notifications --}}
                        <div class="sa-notification-footer">

                            <a href="{{ route('superadmin.notifications.index') }}">

                                View All Notifications

                                <i class="fas fa-arrow-right ml-1"></i>

                            </a>

                        </div>

                    </div>

                </div>

                {{-- Super Admin Profile --}}
                <div class="text-right d-none d-sm-block">

                    <div class="sa-user-name">
                        {{ Auth::guard('superadmin')->user()->name ?? 'Super Admin' }}
                    </div>

                    <div class="sa-user-role">
                        System Administrator
                    </div>

                </div>

                <div class="sa-avatar">

                    {{ strtoupper(substr(Auth::guard('superadmin')->user()->name ?? 'S', 0, 1)) }}

                </div>

                {{-- Logout --}}
                <form method="POST" action="{{ route('superadmin.logout') }}">

                    @csrf

                    <button type="submit" class="sa-logout-btn">

                        <i class="fas fa-sign-out-alt mr-1"></i>

                        <span class="d-none d-md-inline">Logout</span>

                    </button>

                </form>

            </div>

        </nav>

        <!-- Page Content -->
        <section class="sa-content">

            @yield('content')

        </section>

        <!-- Footer -->
        <footer class="sa-footer d-flex justify-content-between flex-wrap">

            <span>
                © {{ date('Y') }} ZapPaintPro. All Rights Reserved.
            </span>

            <span>
                Super Admin Control Panel
            </span>

        </footer>

    </main>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

{{-- Sidebar JavaScript --}}
<script>
    const saSidebar = document.getElementById('saSidebar');
    const saOverlay = document.getElementById('saOverlay');
    const saMenuToggle = document.getElementById('saMenuToggle');

    // Sidebar Toggle
    saMenuToggle.addEventListener('click', function () {

        if (window.innerWidth <= 991) {

            saSidebar.classList.toggle('show');
            saOverlay.classList.toggle('show');

        } else {

            document.body.classList.toggle('sa-sidebar-collapsed');

        }

    });

    // Close Sidebar Overlay
    saOverlay.addEventListener('click', function () {

        saSidebar.classList.remove('show');
        saOverlay.classList.remove('show');

    });
</script>

{{-- Super Admin Notification Polling and Sound --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const pollUrl = @json(route('superadmin.notifications.poll'));

    const toastContainer = document.getElementById('saToastContainer');

    const notificationSound = document.getElementById('saNotificationSound');

    // Existing unread notification IDs.
    let knownIds = new Set(@json($saLatestNotifications->pluck('id')->values()));

    let firstPoll = true;

    let soundUnlocked = false;

    /**
     * Unlock browser audio after the first user interaction.
     */
    function unlockNotificationSound() {

        if (soundUnlocked || !notificationSound) {
            return;
        }

        notificationSound.muted = true;

        notificationSound.volume = 1;

        const playPromise = notificationSound.play();

        if (playPromise !== undefined) {

            playPromise.then(function () {

                notificationSound.pause();

                notificationSound.currentTime = 0;

                notificationSound.muted = false;

                soundUnlocked = true;

                document.removeEventListener('click', unlockNotificationSound);

                document.removeEventListener('keydown', unlockNotificationSound);

                console.log('Notification sound unlocked.');

            }).catch(function (error) {

                notificationSound.muted = false;

                console.log('Waiting for user interaction to unlock sound.');

            });

        } else {

            notificationSound.muted = false;

            soundUnlocked = true;

        }

    }

    /**
     * Play notification sound.
     */
    function playNotificationSound() {

        if (!notificationSound || !soundUnlocked) {
            return;
        }

        notificationSound.pause();

        notificationSound.currentTime = 0;

        notificationSound.muted = false;

        const playPromise = notificationSound.play();

        if (playPromise !== undefined) {

            playPromise.catch(function (error) {

                console.error('Notification sound playback failed:', error);

            });

        }

    }

    // Browser requires user interaction before audio playback.
    document.addEventListener('click', unlockNotificationSound);

    document.addEventListener('keydown', unlockNotificationSound);

    /**
     * Escape dynamic notification content.
     */
    function escapeHtml(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (char) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];

        });

    }

    /**
     * Update notification badge and header count.
     */
    function updateNotificationCount(count) {

        count = Number(count || 0);

        const wrapper = document.querySelector('.sa-notification-wrapper');

        if (!wrapper) return;

        let badge = wrapper.querySelector('.sa-notification-count');

        if (!badge) {

            badge = document.createElement('span');

            badge.className = 'sa-notification-count';

            const button = wrapper.querySelector('.sa-notification-btn');

            if (button) {
                button.appendChild(badge);
            }

        }

        badge.textContent = count > 99 ? '99+' : count;

        badge.style.display = count > 0 ? 'flex' : 'none';

        const headerCount = document.getElementById('saNotificationHeaderCount');

        if (headerCount) {
            headerCount.textContent = count + ' New';
        }

    }

    /**
     * Display a new notification toast.
     */
    function showToast(notification) {

        if (!toastContainer) return;

        const toast = document.createElement('div');

        toast.className = 'sa-toast';

        const icon = escapeHtml(notification.icon || 'fas fa-bell');

        const title = escapeHtml(notification.title);

        const message = escapeHtml(notification.message);

        toast.innerHTML = `

            <div class="sa-toast-icon">

                <i class="${icon}"></i>

            </div>

            <div class="sa-toast-content">

                <strong>${title}</strong>

                <p>${message}</p>

            </div>

            <button type="button"
                    class="sa-toast-close"
                    aria-label="Close">

                <i class="fas fa-times"></i>

            </button>

            <div class="sa-toast-progress">

                <span></span>

            </div>

        `;

        toastContainer.prepend(toast);

        let dismissed = false;

        function dismissToast() {

            if (dismissed) return;

            dismissed = true;

            toast.classList.add('sa-toast-hide');

            setTimeout(function () {

                toast.remove();

            }, 300);

        }

        toast.querySelector('.sa-toast-close')
            .addEventListener('click', dismissToast);

        setTimeout(dismissToast, 5000);

    }

    /**
     * Fetch latest unread notifications.
     */
    async function checkNotifications() {

        try {

            const response = await fetch(pollUrl, {

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },

                credentials: 'same-origin'

            });

            if (!response.ok) return;

            const result = await response.json();

            // Update unread notification count.
            updateNotificationCount(result.unread_count);

            const latest = result.notifications || [];

            // Show toast and play sound only for newly received notifications.
            if (!firstPoll) {

                latest.slice().reverse().forEach(function (notification) {

                    if (!knownIds.has(notification.id)) {

                        knownIds.add(notification.id);

                        playNotificationSound();

                        showToast(notification);

                    }

                });

            } else {

                latest.forEach(function (notification) {

                    knownIds.add(notification.id);

                });

                firstPoll = false;

            }

        } catch (error) {

            console.error('Notification polling failed:', error);

        }

    }

    // Initial notification check.
    checkNotifications();

    // Check for new notifications every 8 seconds.
    setInterval(checkNotifications, 8000);

});

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.zp-toast').forEach(function (toast) {

        let dismissed = false;

        function closeToast() {

            if (dismissed) return;

            dismissed = true;

            toast.classList.add('zp-toast-hide');

            setTimeout(function () {
                toast.remove();
            }, 300);
        }

        const closeButton = toast.querySelector('.zp-toast-close');

        if (closeButton) {
            closeButton.addEventListener('click', closeToast);
        }

        setTimeout(closeToast, 4500);

    });

});

</script>

@stack('scripts')

</body>
</html>
