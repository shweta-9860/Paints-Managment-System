<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ZapPaintPro')</title>

    {{-- ZapPaintPro Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/images/zappaint.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/images/zappaint.png') }}">

    <!-- Bootstrap 4 + AdminLTE + Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #13112b;
            --muted: #5c647d;
            --cyan: #06b6d4;
            --magenta: #ec4899;
            --teal: #10b981;
            --cobalt: #2563eb;
            --violet: #7c3aed;
            --studio-dark: #13112b;
            --studio-mid: #1e1b4b;
            --studio-accent: #312e81;
            --page-bg: #eef2ff;
            --sidebar-w: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background:
                radial-gradient(ellipse at 85% 5%, rgba(6, 182, 212, 0.08), transparent 32%),
                radial-gradient(ellipse at 18% 45%, rgba(124, 58, 237, 0.08), transparent 35%),
                radial-gradient(ellipse at 90% 90%, rgba(236, 72, 153, 0.07), transparent 32%),
                var(--page-bg);
            background-attachment: fixed;
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            overflow-x: hidden;
        }

        a {
            text-decoration: none !important;
        }

        .wrapper {
            min-height: 100vh;
        }

        /* =====================================
           3D STUDIO SIDEBAR (CYAN + VIOLET)
        ===================================== */
        html body .main-sidebar {
            position: fixed !important;
            top: 0 !important;
            bottom: 0 !important;
            left: 0 !important;
            width: var(--sidebar-w) !important;
            height: 100vh !important;
            min-height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            background: linear-gradient(175deg, #13112b 0%, #1e1b4b 52%, #241f5e 100%) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.10) !important;
            box-shadow:
                14px 0 40px -10px rgba(19, 17, 43, 0.36),
                inset -1px 0 0 rgba(255, 255, 255, 0.08) !important;
            z-index: 1038;
        }

        html body .main-sidebar::before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            top: -80px;
            left: -60px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.22), transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        html body .main-sidebar::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            bottom: -70px;
            right: -60px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.22), transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        html body .main-sidebar .brand-link,
        html body .main-sidebar .sidebar,
        html body .main-sidebar .user-panel,
        html body .main-sidebar nav,
        html body .main-sidebar .nav-sidebar,
        html body .main-sidebar .nav-treeview {
            background: transparent !important;
            background-image: none !important;
            position: relative;
            z-index: 1;
        }

        /* BRAND HEADER */
        html body .main-sidebar > .brand-link {
            display: flex !important;
            align-items: center !important;
            flex: 0 0 78px !important;
            height: 78px !important;
            min-height: 78px !important;
            padding: 0 20px !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09) !important;
        }

        .brand-logo-wrap {
            width: 46px;
            height: 46px;
            min-width: 46px;
            margin-right: 12px;
            border-radius: 50%;
            padding: 2px;
            background: linear-gradient(135deg, #06b6d4, #7c3aed);
            box-shadow:
                0 8px 18px rgba(6, 182, 212, 0.42),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            border-radius: 50%;
            background: #ffffff;
            display: block;
        }
        .brand-title-box {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .brand-text {
            color: #ffffff !important;
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800 !important;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .brand-sub-tag {
            margin-top: 3px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #22d3ee;
        }

        /* SCROLLABLE SIDEBAR AREA */
        html body .main-sidebar > .sidebar {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            height: auto !important;
            max-height: calc(100vh - 78px) !important;
            display: flex !important;
            flex-direction: column !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            padding: 16px 13px 20px !important;
        }

        html body .main-sidebar > .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        html body .main-sidebar > .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.03);
        }

        html body .main-sidebar > .sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #06b6d4, #7c3aed);
            border-radius: 10px;
        }

        /* 3D GLASS USER POD */
        html body .main-sidebar .user-panel {
            display: flex !important;
            align-items: center !important;
            width: 100% !important;
            min-height: 62px !important;
            margin: 0 0 16px !important;
            padding: 11px 12px !important;
            border-radius: 16px !important;
            background: rgba(255, 255, 255, 0.07) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            box-shadow:
                0 10px 20px -8px rgba(0, 0, 0, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.16) !important;
            flex-shrink: 0 !important;
        }

        .sidebar-avatar {
            width: 38px !important;
            min-width: 38px !important;
            height: 38px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 12px;
            color: #ffffff;
            background: linear-gradient(135deg, #10b981, #06b6d4);
            box-shadow: 0 6px 14px rgba(6, 182, 212, 0.38);
            font-size: 15px;
            flex-shrink: 0 !important;
        }

        html body .main-sidebar .user-panel .info {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            padding: 0 0 0 11px !important;
            white-space: normal !important;
            overflow: visible !important;
        }

        html body .main-sidebar .user-panel .info a {
            display: block !important;
            color: #ffffff !important;
            font-size: 12px !important;
            font-weight: 800 !important;
            line-height: 1.35 !important;
            white-space: normal !important;
        }

        .user-role {
            display: inline-flex !important;
            align-items: center;
            gap: 5px;
            margin-top: 3px !important;
            color: #67e8f9 !important;
            font-size: 10px !important;
            font-weight: 700;
            text-transform: capitalize;
        }

        /* SECTION HEADERS */
        .main-sidebar .nav-header {
            padding: 14px 10px 6px !important;
            color: #94a3b8 !important;
            font-size: 9px !important;
            font-weight: 800 !important;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .main-sidebar .sidebar > nav {
            display: block;
            width: 100%;
            min-width: 0;
        }

        .main-sidebar .nav-sidebar {
            display: flex;
            flex-direction: column;
            width: 100%;
            padding-bottom: 8px;
        }

        .nav-sidebar .nav-item {
            margin-bottom: 4px;
        }

        /* MENU LINKS + 3D ICON TILES */
        .main-sidebar .nav-sidebar .nav-link {
            display: flex !important;
            align-items: center !important;
            min-height: 42px;
            padding: 7px 11px !important;
            margin: 0 !important;
            border-radius: 13px !important;
            color: #cbd5e1 !important;
            border: 1px solid transparent;
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .main-sidebar .nav-sidebar .nav-link p {
            margin: 0;
            font-size: 11.5px;
            font-weight: 600;
            color: inherit !important;
        }

        .main-sidebar .nav-sidebar .nav-link .nav-icon {
            width: 28px !important;
            min-width: 28px !important;
            height: 28px !important;
            margin-right: 10px !important;
            border-radius: 9px;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: rgba(255, 255, 255, 0.06);
            color: #a5b4fc !important;
            font-size: 12px !important;
            transition: all 0.22s ease;
        }

        /* HOVER STATE */
        .main-sidebar .nav-sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.09) !important;
            border-color: rgba(255, 255, 255, 0.12);
            color: #ffffff !important;
            transform: translateX(4px);
        }

        .main-sidebar .nav-sidebar .nav-link:hover .nav-icon {
            background: rgba(6, 182, 212, 0.22);
            color: #67e8f9 !important;
        }

        /* ACTIVE 3D VIBRANT PILL (CYAN -> COBALT -> VIOLET) */
        .main-sidebar .nav-sidebar .nav-link.active {
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%) !important;
            border-color: rgba(255, 255, 255, 0.32) !important;
            color: #ffffff !important;
            box-shadow:
                0 10px 22px -6px rgba(37, 99, 235, 0.55),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
                inset 0 -2px 4px rgba(30, 27, 75, 0.30) !important;
            transform: translateX(2px);
        }

        .main-sidebar .nav-sidebar .nav-link.active p {
            color: #ffffff !important;
            font-weight: 800;
        }

        .main-sidebar .nav-sidebar .nav-link.active .nav-icon {
            background: rgba(255, 255, 255, 0.24) !important;
            color: #ffffff !important;
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.45);
        }

        /* TREEVIEW SUBMENU */
        .nav-treeview {
            padding: 4px 0 4px 14px !important;
        }

        .nav-treeview .nav-link {
            min-height: 38px;
            background: rgba(255, 255, 255, 0.03) !important;
        }

        .nav-treeview .nav-link p {
            font-size: 11px;
        }

        /* LOGOUT BUTTON */
        .sidebar-logout {
            display: block !important;
            position: relative;
            flex: 0 0 auto;
            clear: both;
            margin: 18px 0 6px !important;
            padding: 14px 0 0 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.10);
            list-style: none;
        }

        .sidebar-logout form {
            display: block;
            width: 100%;
            margin: 0;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            width: 100%;
            min-height: 43px;
            padding: 10px 13px;
            border: 1px solid rgba(236, 72, 153, 0.30);
            border-radius: 13px;
            background: rgba(236, 72, 153, 0.14);
            color: #fbcfe8;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            text-align: left;
            white-space: nowrap;
            transition: all 0.22s ease;
            cursor: pointer;
        }

        .logout-btn i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: rgba(236, 72, 153, 0.25);
            color: #f9a8d4;
        }

        .logout-btn:hover,
        .logout-btn:focus {
            background: linear-gradient(135deg, #ec4899, #be185d);
            border-color: rgba(255, 255, 255, 0.3);
            color: #ffffff;
            box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.55);
            outline: none;
        }

        .logout-btn:hover i {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        /* =====================================
           3D GLASS TOP NAVBAR
        ===================================== */
        .main-header {
            height: 74px;
            margin-left: var(--sidebar-w) !important;
            padding: 0 28px;
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.86) !important;
            border-bottom: 1px solid rgba(199, 210, 254, 0.65) !important;
            box-shadow: 0 8px 26px -10px rgba(30, 27, 75, 0.10);
            backdrop-filter: blur(16px);
        }

        .menu-toggle {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border: 1px solid #e0e7ff;
            color: var(--ink);
            font-size: 15px;
            box-shadow: 0 4px 12px rgba(30, 27, 75, 0.06);
            transition: all 0.2s ease;
        }

        .menu-toggle:hover {
            background: var(--studio-mid);
            color: #ffffff;
        }

        .navbar-search-wrap {
            position: relative;
            width: 310px;
            margin-left: 16px;
        }

        .navbar-search {
            display: flex;
            align-items: center;
            width: 100%;
            height: 41px;
            padding: 0 14px;
            border: 1px solid #dde4ff;
            border-radius: 14px;
            background: #f8faff;
            box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .navbar-search:focus-within {
            background: #ffffff;
            border-color: #67e8f9;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.14);
        }

        .navbar-search i {
            margin-right: 9px;
            color: var(--cyan);
        }

        .navbar-search input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--ink);
            font-size: 11.5px;
            font-weight: 600;
        }

        .search-shortcut {
            white-space: nowrap;
            padding: 2px 7px;
            border-radius: 6px;
            background: #ecfeff;
            color: #0891b2;
            font-size: 9.5px;
            font-weight: 800;
        }

        .global-search-results {
            display: none;
            position: absolute;
            top: 49px;
            left: 0;
            width: 360px;
            max-width: 85vw;
            max-height: 350px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #e0e7ff;
            border-radius: 16px;
            box-shadow: 0 18px 40px -10px rgba(30, 27, 75, 0.22);
            z-index: 99999;
            padding: 8px;
        }

        .global-search-results.show {
            display: block;
        }

        .global-search-result {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            border-radius: 11px;
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none !important;
        }

        .global-search-result i {
            width: 26px;
            color: var(--cyan);
        }

        .global-search-result:hover,
        .global-search-result.selected {
            background: linear-gradient(135deg, #ecfeff, #ede9fe);
            color: var(--violet);
        }

        .global-search-empty {
            padding: 18px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        .nav-action {
            position: relative;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
            border: 1px solid #e0e7ff;
            border-radius: 13px;
            background: #ffffff;
            color: var(--ink) !important;
            box-shadow: 0 5px 14px -4px rgba(30, 27, 75, 0.10);
            transition: all 0.2s ease;
        }

        .nav-action:hover {
            color: #ffffff !important;
            background: linear-gradient(135deg, #06b6d4, #7c3aed);
            border-color: transparent;
            transform: translateY(-2px);
        }

        .navbar-badge {
            position: absolute;
            top: -5px !important;
            right: -5px !important;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 20px;
            background: linear-gradient(135deg, #06b6d4, #7c3aed) !important;
            color: #ffffff;
            font-size: 9px;
            font-weight: 800;
            line-height: 18px;
            box-shadow: 0 4px 10px rgba(124, 58, 237, 0.45);
        }

        .notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ec4899;
            border: 1px solid #ffffff;
        }

        .top-profile-dropdown .top-user {
            display: flex;
            align-items: center;
            margin-left: 16px;
            padding: 5px 8px 5px 12px;
            border-radius: 15px;
            background: #ffffff;
            border: 1px solid #e0e7ff;
            box-shadow: 0 5px 14px -4px rgba(30, 27, 75, 0.08);
            color: inherit;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .top-profile-dropdown .top-user:hover {
            border-color: #c7d2fe;
            transform: translateY(-1px);
        }

        .top-profile-dropdown .top-user::after {
            display: none;
        }

        .top-user-info {
            margin-right: 10px;
            text-align: right;
        }

        .top-user-info strong {
            display: block;
            color: var(--ink);
            font-size: 11.5px;
            font-weight: 800;
        }

        .top-user-info small {
            color: var(--violet);
            font-size: 9.5px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            color: #ffffff;
            background: linear-gradient(135deg, #06b6d4, #7c3aed);
            box-shadow: 0 6px 14px rgba(124, 58, 237, 0.32);
        }

        .top-profile-menu {
            min-width: 235px;
            margin-top: 12px;
            padding: 8px;
            border: 1px solid #e0e7ff;
            border-radius: 16px;
            box-shadow: 0 18px 40px -10px rgba(30, 27, 75, 0.20);
        }

        .top-profile-menu .dropdown-header {
            padding: 10px 12px;
            color: var(--ink);
            font-size: 12px;
            font-weight: 800;
        }

        .top-profile-menu .dropdown-item {
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
        }

        .top-profile-menu .dropdown-item i {
            width: 20px;
            color: var(--violet);
        }

        .top-profile-menu .dropdown-item:hover {
            background: #eef2ff;
            color: var(--violet);
        }

        .top-profile-menu form {
            margin: 0;
        }

        .top-profile-menu form button {
            width: 100%;
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        /* NOTIFICATION DROPDOWN */
        .notification-dropdown {
            width: 340px;
            max-width: 90vw;
            padding: 0;
            border: 1px solid #e0e7ff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 40px -10px rgba(30, 27, 75, 0.20);
        }

        .notification-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 16px;
            background: linear-gradient(135deg, #ecfeff, #ede9fe);
        }

        .notification-heading strong {
            color: var(--ink);
            font-size: 13px;
            font-weight: 800;
        }

        .notification-item {
            padding: 13px 15px !important;
            white-space: normal;
            border-bottom: 1px solid #f1f5f9;
        }

        .notification-item:hover {
            background: #f8faff !important;
        }

        .notification-item i {
            color: var(--cyan);
        }

        .notification-item strong {
            color: var(--ink);
            font-size: 12px;
        }

        .notification-item p {
            font-size: 11px;
        }

        .notification-footer {
            padding: 11px;
            background: #f8faff;
            text-align: center;
        }

        .notification-footer a {
            color: var(--violet);
            font-size: 11px;
            font-weight: 800;
        }

        /* =====================================
           GLOBAL RIGHT SIDE TOAST MESSAGES
        ===================================== */
        .global-toast-container {
            position: fixed;
            top: 84px;
            right: 20px;
            width: 315px;
            max-width: calc(100vw - 24px);
            z-index: 99990;
            pointer-events: none;
        }

        .global-toast,
        .live-notification-toast {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 11px;
            width: 100%;
            margin-bottom: 10px;
            padding: 12px 36px 12px 12px;
            border: 1px solid #e0e7ff;
            border-left: 4px solid #10b981;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 14px 32px -8px rgba(30, 27, 75, 0.22);
            pointer-events: auto;
            animation: toastSlideIn 0.3s ease forwards;
        }

        .global-toast.success { border-left-color: #10b981; }
        .global-toast.error { border-left-color: #ec4899; }
        .global-toast.warning { border-left-color: #06b6d4; }
        .global-toast.info,
        .live-notification-toast { border-left-color: #7c3aed; }

        .toast-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 10px;
            background: #d1fae5;
            color: #047857;
            font-size: 14px;
        }

        .global-toast.error .toast-icon { background: #fce7f3; color: #be185d; }
        .global-toast.warning .toast-icon { background: #cffafe; color: #0e7490; }
        .global-toast.info .toast-icon,
        .live-notification-toast .toast-icon { background: #ede9fe; color: #6d28d9; }

        .toast-content { flex: 1; min-width: 0; }
        .toast-title { margin-bottom: 3px; color: var(--ink); font-size: 12px; font-weight: 800; }
        .toast-message { color: var(--muted); font-size: 11px; line-height: 1.5; overflow-wrap: anywhere; }

        .toast-close {
            position: absolute;
            top: 8px;
            right: 9px;
            padding: 2px 5px;
            border: 0;
            background: transparent;
            color: #94a3b8;
            font-size: 13px;
            cursor: pointer;
        }

        .toast-close:hover { color: #ec4899; }

        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 100%;
            background: currentColor;
            opacity: 0.2;
            transform-origin: left;
            animation: toastProgress 5.5s linear forwards;
        }

        @keyframes toastSlideIn {
            from { opacity: 0; transform: translateX(25px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes toastProgress {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }

        .global-toast.toast-hide,
        .live-notification-toast.toast-hide {
            animation: toastSlideOut 0.25s ease forwards;
        }

        @keyframes toastSlideOut {
            to { opacity: 0; transform: translateX(25px); }
        }

        /* =====================================
           MAIN CONTENT & FOOTER
        ===================================== */
        .content-wrapper {
            position: relative;
            margin-left: var(--sidebar-w) !important;
            min-height: calc(100vh - 74px);
            background: transparent !important;
            overflow-x: hidden;
        }

        .content-header {
            padding: 24px 30px 10px;
        }

        .page-title {
            margin: 0;
            color: var(--ink);
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .page-subtitle {
            margin-top: 6px;
            color: var(--muted);
            font-size: 11.5px;
        }

        .content {
            padding: 10px 30px 30px;
        }

        .main-footer {
            margin-left: var(--sidebar-w) !important;
            padding: 16px 30px;
            border-top: 1px solid rgba(199, 210, 254, 0.5);
            background: transparent;
            color: var(--muted);
            font-size: 11px;
        }

        .main-footer strong {
            color: var(--ink);
        }

        /* COMMON COMPONENT STYLING */
        .card {
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 12px 28px -10px rgba(30, 27, 75, 0.10);
        }

        .card-header {
            background: #ffffff;
            border-bottom: 1px solid #eef2ff;
            border-radius: 20px 20px 0 0 !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #06b6d4, #7c3aed);
            border: 0;
            box-shadow: 0 8px 18px -5px rgba(124, 58, 237, 0.45);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(135deg, #0891b2, #6d28d9);
        }

        .form-control {
            border-radius: 11px;
            border-color: #dde4ff;
            font-size: 12px;
        }

        .form-control:focus {
            border-color: #67e8f9;
            box-shadow: 0 0 0 0.15rem rgba(6, 182, 212, 0.16);
        }

        .table thead th {
            background: #f5f7ff;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            border-top: 0;
        }

        /* =====================================
           MATCHING PAGE SKELETON LOADER
        ===================================== */
        .page-loader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            background: var(--page-bg);
            opacity: 1;
            visibility: visible;
            transition: opacity 0.18s ease, visibility 0.18s ease;
        }

        .page-loader.hide-loader {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .page-skeleton-sidebar {
            width: var(--sidebar-w);
            flex: 0 0 var(--sidebar-w);
            padding: 24px 16px;
            background: #13112b;
        }

        .page-skeleton-brand {
            width: 165px;
            height: 38px;
            margin: 0 0 32px 6px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.14);
        }

        .page-skeleton-menu {
            height: 36px;
            margin: 12px 0;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.09);
        }

        .page-skeleton-menu.short {
            width: 72%;
        }

        .page-skeleton-main {
            flex: 1;
            min-width: 0;
            padding: 0 28px 28px;
        }

        .page-skeleton-topbar {
            height: 74px;
            margin: 0 -28px 28px;
            padding: 0 28px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .page-skeleton-top-item {
            width: 38px;
            height: 38px;
            border-radius: 12px;
        }

        .page-skeleton-heading { width: 230px; height: 26px; margin-bottom: 10px; }
        .page-skeleton-subheading { width: 330px; max-width: 70%; height: 12px; margin-bottom: 28px; }

        .page-skeleton-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .page-skeleton-kpi { height: 115px; border-radius: 20px; }
        .page-skeleton-panel { min-height: 260px; margin-bottom: 18px; border-radius: 20px; }

        .page-skeleton-columns {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 18px;
        }

        .page-skeleton {
            position: relative;
            overflow: hidden;
            background: #e0e7ff;
            border-radius: 12px;
        }

        .page-skeleton::after {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.78), transparent);
            animation: page-skeleton-shimmer 0.95s linear infinite;
        }

        @keyframes page-skeleton-shimmer {
            to { transform: translateX(100%); }
        }

        /* =====================================
           RESPONSIVE
        ===================================== */
        @media (max-width: 1199px) {
            .navbar-search-wrap {
                width: 240px;
            }
        }

        @media (max-width: 991px) {
            html body .main-sidebar {
                margin-left: calc(-1 * var(--sidebar-w)) !important;
                transition: margin-left 0.25s ease;
            }

            body.sidebar-open .main-sidebar {
                margin-left: 0 !important;
            }

            .content-wrapper,
            .main-header,
            .main-footer {
                margin-left: 0 !important;
            }

            .page-skeleton-sidebar {
                display: none;
            }

            .page-skeleton-main {
                padding: 0 18px 20px;
            }

            .page-skeleton-topbar {
                margin: 0 -18px 22px;
                padding: 0 18px;
            }

            .page-skeleton-kpis {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            .main-header {
                padding: 0 14px;
            }

            .navbar-search-wrap,
            .top-user-info {
                display: none;
            }

            .content-header {
                padding: 18px 15px 8px;
            }

            .content {
                padding: 10px 15px 22px;
            }

            .page-title {
                font-size: 21px;
            }

            .main-footer {
                padding: 15px;
            }
        }

        @media (max-width: 575px) {
            .page-skeleton-columns {
                grid-template-columns: 1fr;
            }
        }/* =====================================
   DESKTOP SIDEBAR COLLAPSE FIX
   Expanded: 260px
   Collapsed: 75px
===================================== */

@media (min-width: 992px) {

    /* Sidebar collapsed width */
    body.sidebar-collapse .main-sidebar {
        width: 75px !important;
        min-width: 75px !important;
        transition: width 0.25s ease !important;
    }

    /* Header, content and footer alignment */
    body.sidebar-collapse .main-header,
    body.sidebar-collapse .content-wrapper,
    body.sidebar-collapse .main-footer {
        margin-left: 75px !important;
        transition: margin-left 0.25s ease !important;
    }

    /* Hide brand text */
    body.sidebar-collapse .main-sidebar .brand-title-box {
        display: none !important;
    }

    body.sidebar-collapse .main-sidebar > .brand-link {
        justify-content: center !important;
        padding: 0 !important;
    }

    body.sidebar-collapse .main-sidebar .brand-logo-wrap {
        margin: 0 !important;
    }

    /* Hide user details */
    body.sidebar-collapse .main-sidebar .user-panel {
        justify-content: center !important;
        padding: 8px 0 !important;
        min-height: 54px !important;
    }

    body.sidebar-collapse .main-sidebar .user-panel .info {
        display: none !important;
    }

    /* Hide section headings */
    body.sidebar-collapse .main-sidebar .nav-header {
        display: none !important;
    }

    /* Center menu icons */
    body.sidebar-collapse .main-sidebar .nav-sidebar .nav-link {
        justify-content: center !important;
        padding: 7px 0 !important;
        margin: 0 auto !important;
        width: 48px !important;
    }

    body.sidebar-collapse .main-sidebar .nav-sidebar .nav-link p {
        display: none !important;
    }

    body.sidebar-collapse .main-sidebar .nav-sidebar .nav-link .nav-icon {
        margin: 0 !important;
        width: 30px !important;
        min-width: 30px !important;
    }

    /* Hide submenus in collapsed mode */
    body.sidebar-collapse .main-sidebar .nav-treeview {
        display: none !important;
    }

    /* Logout icon alignment */
    body.sidebar-collapse .main-sidebar .logout-btn {
        justify-content: center !important;
        padding: 8px 0 !important;
        font-size: 0 !important;
        gap: 0 !important;
    }

    body.sidebar-collapse .main-sidebar .logout-btn i {
        font-size: 14px !important;
        margin: 0 !important;
    }

    body.sidebar-collapse .main-sidebar .sidebar-logout {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    /* Keep sidebar fixed at collapsed width on hover */
    body.sidebar-collapse .main-sidebar:hover {
        width: 75px !important;
    }
}
    </style>

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<!-- =====================================
     PAGE SKELETON LOADER
===================================== -->
<div class="page-loader" id="pageLoader" aria-hidden="true">
    <aside class="page-skeleton-sidebar">
        <div class="page-skeleton page-skeleton-brand"></div>
        <div class="page-skeleton page-skeleton-menu"></div>
        <div class="page-skeleton page-skeleton-menu short"></div>
        <div class="page-skeleton page-skeleton-menu"></div>
        <div class="page-skeleton page-skeleton-menu short"></div>
        <div class="page-skeleton page-skeleton-menu"></div>
        <div class="page-skeleton page-skeleton-menu short"></div>
        <div class="page-skeleton page-skeleton-menu"></div>
    </aside>

    <main class="page-skeleton-main">
        <div class="page-skeleton-topbar">
            <div class="page-skeleton page-skeleton-top-item"></div>
            <div class="page-skeleton page-skeleton-top-item"></div>
            <div class="page-skeleton page-skeleton-top-item"></div>
        </div>

        <div class="page-skeleton page-skeleton-heading"></div>
        <div class="page-skeleton page-skeleton-subheading"></div>

        <div class="page-skeleton-kpis">
            <div class="page-skeleton page-skeleton-kpi"></div>
            <div class="page-skeleton page-skeleton-kpi"></div>
            <div class="page-skeleton page-skeleton-kpi"></div>
            <div class="page-skeleton page-skeleton-kpi"></div>
        </div>

        <div class="page-skeleton-columns">
            <div class="page-skeleton page-skeleton-panel"></div>
            <div class="page-skeleton page-skeleton-panel"></div>
        </div>
    </main>
</div>

<div class="wrapper">

    <!-- =====================================
         TOP NAVBAR
    ====================================== -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <a href="#" class="menu-toggle" data-widget="pushmenu" role="button">
            <i class="fas fa-bars"></i>
        </a>

        <div class="navbar-search-wrap">
            <div class="navbar-search">
                <i class="fas fa-search"></i>
                <input type="text"
                       id="globalPageSearch"
                       placeholder="Search any page..."
                       autocomplete="off">
                <span class="search-shortcut">Ctrl K</span>
            </div>
            <div class="global-search-results" id="globalSearchResults"></div>
        </div>

        <ul class="navbar-nav ml-auto align-items-center">

            <!-- NOTIFICATIONS -->
            <li class="nav-item dropdown" id="notificationDropdown">
                <a class="nav-action"
                   href="#"
                   id="notificationBell"
                   data-toggle="dropdown"
                   title="Notifications">
                    <i class="far fa-bell"></i>

                    @auth
                        @php
                            $unreadCount = auth()->user()->unreadNotifications()->count();
                        @endphp

                        <span class="badge navbar-badge"
                              id="notificationBadge"
                              style="{{ $unreadCount > 0 ? '' : 'display:none;' }}">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endauth
                </a>

                <div class="dropdown-menu dropdown-menu-right notification-dropdown">
                    <div class="notification-heading">
                        <strong>Notifications</strong>
                        <span class="badge badge-primary" id="notificationNewCount">
                            {{ auth()->user()->unreadNotifications()->count() }} New
                        </span>
                    </div>

                    <div id="notificationList" style="max-height:350px;overflow-y:auto;">
                        @auth
                            @forelse(auth()->user()->unreadNotifications()->latest()->take(7)->get() as $notification)
                                <a href="{{ route('notifications.read', $notification->id) }}"
                                   class="dropdown-item notification-item">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-bell mt-1 mr-3"></i>
                                        <div class="flex-grow-1">
                                            <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                                            <p class="mb-1 text-muted">{{ \Illuminate\Support\Str::limit($notification->data['message'] ?? '', 75) }}</p>
                                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </div>
                                        <span class="notification-dot" style="position:static;display:inline-block;margin-left:8px;"></span>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center p-4 notification-empty">
                                    <i class="far fa-bell-slash fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0" style="font-size:12px;">No new notifications.</p>
                                </div>
                            @endforelse
                        @endauth
                    </div>

                    <div class="notification-footer">
                        <a href="{{ route('notifications.index') }}">
                            View All Notifications <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </li>

            <!-- SETTINGS -->
            @if(auth()->user()->role !== 'branch_user')
                <li class="nav-item">
                    <a href="{{ route('two-factor.settings') }}" class="nav-action" title="Settings">
                        <i class="fas fa-sliders"></i>
                    </a>
                </li>
            @endif

            <!-- USER PROFILE DROPDOWN -->
            <li class="nav-item dropdown top-profile-dropdown">
                <a class="nav-link dropdown-toggle top-user"
                   href="#"
                   id="topUserDropdown"
                   role="button"
                   data-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false">

                    <div class="top-user-info">
                        <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                        <small>{{ str_replace('_', ' ', auth()->user()->role ?? 'Shop Manager') }}</small>
                    </div>

                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                </a>

                <div class="dropdown-menu dropdown-menu-right top-profile-menu" aria-labelledby="topUserDropdown">
                    <div class="dropdown-header">
                        {{ auth()->user()->name ?? 'Administrator' }}
                        <small class="d-block text-muted">{{ auth()->user()->username ?? '' }}</small>
                    </div>

                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item" href="{{ route('password.change') }}">
                        <i class="fas fa-key mr-2"></i>
                        Change Password
                    </a>

                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </li>

        </ul>
    </nav>

    <!-- =====================================
         3D STUDIO SIDEBAR
    ====================================== -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="{{ route('dashboard') }}" class="brand-link">
            <div class="brand-logo-wrap">
                <img src="{{ asset('storage/images/zappaint.png') }}" alt="ZapPaint Logo" class="brand-logo">
            </div>
            <div class="brand-title-box">
                <span class="brand-text">ZapPaintPro</span>
                <span class="brand-sub-tag">Paint Studio POS</span>
            </div>
        </a>

        <div class="sidebar">

            <!-- SIDEBAR USER POD -->
            <div class="user-panel">
                <div class="sidebar-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="info">
                    <a href="#">{{ auth()->user()->name ?? 'Administrator' }}</a>
                    <span class="user-role">
                        <i class="fas fa-circle" style="font-size:6px;"></i>
                        {{ str_replace('_', ' ', auth()->user()->role ?? 'Shop Manager') }}
                    </span>
                </div>
            </div>

            <nav>
                @php
                    $sidebarUser = auth()->user();
                    $isBranchUser = $sidebarUser && $sidebarUser->role === 'branch_user';
                    $branchUserModules = $isBranchUser
                        ? $sidebarUser->modulePermissions()->pluck('module_key')->toArray()
                        : [];
                    $canSeeModule = function ($module) use ($branchUserModules) {
                        return in_array($module, $branchUserModules, true);
                    };
                @endphp

                @if($isBranchUser)
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        @if($canSeeModule('dashboard'))
                            <li class="nav-header">WORKSPACE</li>
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-chart-pie"></i><p>Dashboard</p>
                                </a>
                            </li>
                        @endif

                        @if($canSeeModule('brands') || $canSeeModule('categories') || $canSeeModule('products'))
                            <li class="nav-header">PRODUCT MANAGEMENT</li>
                            @if($canSeeModule('brands'))
                                <li class="nav-item"><a href="{{ route('brands.index') }}" class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}"><i class="nav-icon fas fa-tags"></i><p>Brands</p></a></li>
                            @endif
                            @if($canSeeModule('categories'))
                                <li class="nav-item"><a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"><i class="nav-icon fas fa-layer-group"></i><p>Categories</p></a></li>
                            @endif
                            @if($canSeeModule('products'))
                                <li class="nav-item"><a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"><i class="nav-icon fas fa-box-open"></i><p>Products</p></a></li>
                                <li class="nav-item"><a href="{{ route('products.variants.all') }}" class="nav-link {{ request()->routeIs('products.variants.all') ? 'active' : '' }}"><i class="nav-icon fas fa-layer-group"></i><p>Product Variants</p></a></li>
                                <li class="nav-item"><a href="{{ route('product-batches.index') }}" class="nav-link {{ request()->routeIs('product-batches.*') ? 'active' : '' }}"><i class="nav-icon fas fa-boxes-stacked"></i><p>Product Batches</p></a></li>
                                <li class="nav-item"><a href="{{ route('barcodes.index') }}" class="nav-link {{ request()->routeIs('barcodes.*') ? 'active' : '' }}"><i class="nav-icon fas fa-barcode"></i><p>Barcode Management</p></a></li>
                            @endif
                        @endif

                        @if($canSeeModule('quotations'))
                            <li class="nav-header">SALES</li>
                            <li class="nav-item"><a href="{{ route('quotations.index') }}" class="nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}"><i class="nav-icon fas fa-file-invoice"></i><p>Quotation Management</p></a></li>
                        @endif

                        @if($canSeeModule('inventory') || $canSeeModule('stock_adjustments') || $canSeeModule('stock_counts') || $canSeeModule('pos') || $canSeeModule('purchases') || $canSeeModule('sales_returns'))
                            <li class="nav-header">SHOP OPERATIONS</li>
                            @if($canSeeModule('inventory'))
                                <li class="nav-item"><a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}"><i class="nav-icon fas fa-warehouse"></i><p>Inventory</p></a></li>
                                <li class="nav-item"><a href="{{ route('stock-valuation.index') }}" class="nav-link {{ request()->routeIs('stock-valuation.*') ? 'active' : '' }}"><i class="nav-icon fas fa-calculator"></i><p>Stock Valuation</p></a></li>
                            @endif
                            @if($canSeeModule('stock_adjustments'))
                                <li class="nav-item"><a href="{{ route('stock-adjustments.index') }}" class="nav-link {{ request()->routeIs('stock-adjustments.*') ? 'active' : '' }}"><i class="nav-icon fas fa-sliders-h"></i><p>Stock Adjustments</p></a></li>
                            @endif
                            @if($canSeeModule('stock_counts'))
                                <li class="nav-item"><a href="{{ route('stock-counts.index') }}" class="nav-link {{ request()->routeIs('stock-counts.*') ? 'active' : '' }}"><i class="nav-icon fas fa-clipboard-check"></i><p>Stock Counts</p></a></li>
                            @endif
                            @if($canSeeModule('pos'))
                                <li class="nav-item"><a href="{{ route('pos-billing.index') }}" class="nav-link {{ request()->routeIs('pos-billing.*') ? 'active' : '' }}"><i class="nav-icon fas fa-cash-register"></i><p>POS Billing</p></a></li>
                            @endif
                            @if($canSeeModule('purchases'))
                                <li class="nav-item"><a href="{{ route('purchase-invoices.index') }}" class="nav-link {{ request()->routeIs('purchase-invoices.*') ? 'active' : '' }}"><i class="nav-icon fas fa-file-invoice"></i><p>Purchase Invoices</p></a></li>
                                <li class="nav-item"><a href="{{ route('purchase-returns.index') }}" class="nav-link {{ request()->routeIs('purchase-returns.*') ? 'active' : '' }}"><i class="nav-icon fas fa-undo-alt"></i><p>Purchase Returns</p></a></li>
                            @endif
                            @if($canSeeModule('sales_returns'))
                                <li class="nav-item"><a href="{{ route('sales-returns.index') }}" class="nav-link {{ request()->routeIs('sales-returns.*') ? 'active' : '' }}"><i class="nav-icon fas fa-rotate-left"></i><p>Sales Returns</p></a></li>
                            @endif
                        @endif

                        @if($canSeeModule('customers') || $canSeeModule('suppliers') || $canSeeModule('contractors'))
                            <li class="nav-header">PEOPLE</li>
                            @if($canSeeModule('customers'))
                                <li class="nav-item"><a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"><i class="nav-icon fas fa-users"></i><p>Customers</p></a></li>
                            @endif
                            @if($canSeeModule('suppliers'))
                                <li class="nav-item"><a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"><i class="nav-icon fas fa-truck"></i><p>Supplier Master</p></a></li>
                                <li class="nav-item"><a href="{{ route('supplier-payments.index') }}" class="nav-link {{ request()->routeIs('supplier-payments.*') ? 'active' : '' }}"><i class="nav-icon fas fa-money-bill-wave"></i><p>Supplier Payments</p></a></li>
                            @endif
                            @if($canSeeModule('contractors'))
                                <li class="nav-item"><a href="{{ route('contractors.index') }}" class="nav-link {{ request()->routeIs('contractors.*') ? 'active' : '' }}"><i class="nav-icon fas fa-user-tie"></i><p>Contractor Management</p></a></li>
                            @endif
                        @endif

                        @if($canSeeModule('colour_shades') || $canSeeModule('paint_finishes') || $canSeeModule('colour_mixing') || $canSeeModule('paint_calculator'))
                            <li class="nav-header">PAINT STUDIO</li>
                            @if($canSeeModule('colour_shades'))
                                <li class="nav-item"><a href="{{ route('colour-shades.index') }}" class="nav-link {{ request()->routeIs('colour-shades.*') ? 'active' : '' }}"><i class="nav-icon fas fa-droplet"></i><p>Colour Shades</p></a></li>
                            @endif
                            @if($canSeeModule('paint_finishes'))
                                <li class="nav-item"><a href="{{ route('paint-finishes.index') }}" class="nav-link {{ request()->routeIs('paint-finishes.*') ? 'active' : '' }}"><i class="nav-icon fas fa-palette"></i><p>Paint Finishes</p></a></li>
                            @endif
                            @if($canSeeModule('colour_mixing'))
                                <li class="nav-item {{ request()->routeIs('colour-mixing-formulas.*') ? 'menu-open' : '' }}">
                                    <a href="#" class="nav-link {{ request()->routeIs('colour-mixing-formulas.*') ? 'active' : '' }}"><i class="nav-icon fas fa-fill-drip"></i><p>Tinting <i class="right fas fa-angle-left"></i></p></a>
                                    <ul class="nav nav-treeview"><li class="nav-item"><a href="{{ route('colour-mixing-formulas.index') }}" class="nav-link {{ request()->routeIs('colour-mixing-formulas.*') ? 'active' : '' }}"><i class="nav-icon fas fa-flask"></i><p>Mixing Formulas</p></a></li></ul>
                                </li>
                            @endif
                            @if($canSeeModule('paint_calculator'))
                                <li class="nav-item"><a href="{{ route('paint-calculator.index') }}" class="nav-link {{ request()->routeIs('paint-calculator.*') ? 'active' : '' }}"><i class="nav-icon fas fa-calculator"></i><p>Paint Calculator</p></a></li>
                            @endif
                        @endif

                        @if($canSeeModule('expenses') || $canSeeModule('accounting') || $canSeeModule('reports'))
                            <li class="nav-header">FINANCE &amp; REPORTS</li>
                            @if($canSeeModule('expenses'))
                                <li class="nav-item"><a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}"><i class="nav-icon fas fa-wallet"></i><p>Expense Management</p></a></li>
                            @endif
                            @if($canSeeModule('accounting'))
                                <li class="nav-item"><a href="{{ route('accounting.dashboard') }}" class="nav-link {{ request()->routeIs('accounting.*') ? 'active' : '' }}"><i class="nav-icon fas fa-book-open"></i><p>Cashbook</p></a></li>
                            @endif
                            @if($canSeeModule('reports'))
                                <li class="nav-item"><a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="nav-icon fas fa-chart-line"></i><p>Reports &amp; Analytics</p></a></li>
                            @endif
                        @endif

                        <li class="sidebar-logout">
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button type="submit" class="logout-btn"><i class="fas fa-right-from-bracket"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                @else
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-header">WORKSPACE</li>
                        <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="nav-icon fas fa-chart-pie"></i><p>Dashboard</p></a></li>

                        <li class="nav-header">PRODUCT MANAGEMENT</li>
                        <li class="nav-item"><a href="{{ route('brands.index') }}" class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}"><i class="nav-icon fas fa-tags"></i><p>Brands</p></a></li>
                        <li class="nav-item"><a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"><i class="nav-icon fas fa-layer-group"></i><p>Categories</p></a></li>
                        <li class="nav-item"><a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"><i class="nav-icon fas fa-box-open"></i><p>Products</p></a></li>
                        <li class="nav-item"><a href="{{ route('products.variants.all') }}" class="nav-link {{ request()->routeIs('products.variants.all') ? 'active' : '' }}"><i class="nav-icon fas fa-layer-group"></i><p>Product Variants</p></a></li>
                        <li class="nav-item"><a href="{{ route('product-batches.index') }}" class="nav-link {{ request()->routeIs('product-batches.*') ? 'active' : '' }}"><i class="nav-icon fas fa-boxes-stacked"></i><p>Product Batches</p></a></li>
                        <li class="nav-item"><a href="{{ route('barcodes.index') }}" class="nav-link {{ request()->routeIs('barcodes.*') ? 'active' : '' }}"><i class="nav-icon fas fa-barcode"></i><p>Barcode Management</p></a></li>
                        <li class="nav-item"><a href="{{ route('quotations.index') }}" class="nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}"><i class="nav-icon fas fa-file-invoice"></i><p>Quotation Management</p></a></li>

                        <li class="nav-header">SHOP OPERATIONS</li>
                        @if(auth()->check() && auth()->user()->role === 'main_admin')
                            <li class="nav-item"><a href="{{ route('branches.index') }}" class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}"><i class="nav-icon fas fa-code-branch"></i><p>Branches</p></a></li>
                        @endif
                        <li class="nav-item"><a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}"><i class="nav-icon fas fa-warehouse"></i><p>Inventory</p></a></li>
                        <li class="nav-item"><a href="{{ route('stock-adjustments.index') }}" class="nav-link {{ request()->routeIs('stock-adjustments.*') ? 'active' : '' }}"><i class="nav-icon fas fa-sliders-h"></i><p>Stock Adjustments</p></a></li>
                        <li class="nav-item"><a href="{{ route('stock-counts.index') }}" class="nav-link {{ request()->routeIs('stock-counts.*') ? 'active' : '' }}"><i class="nav-icon fas fa-clipboard-check"></i><p>Stock Counts</p></a></li>
                        <li class="nav-item"><a href="{{ route('stock-valuation.index') }}" class="nav-link {{ request()->routeIs('stock-valuation.*') ? 'active' : '' }}"><i class="nav-icon fas fa-calculator"></i><p>Stock Valuation</p></a></li>
                        <li class="nav-item"><a href="{{ route('pos-billing.index') }}" class="nav-link {{ request()->routeIs('pos-billing.*') ? 'active' : '' }}"><i class="nav-icon fas fa-cash-register"></i><p>POS Billing</p></a></li>
                        <li class="nav-item"><a href="{{ route('purchase-invoices.index') }}" class="nav-link {{ request()->routeIs('purchase-invoices.*') ? 'active' : '' }}"><i class="nav-icon fas fa-file-invoice"></i><p>Purchase Invoices</p></a></li>
                        <li class="nav-item"><a href="{{ route('purchase-returns.index') }}" class="nav-link {{ request()->routeIs('purchase-returns.*') ? 'active' : '' }}"><i class="nav-icon fas fa-undo-alt"></i><p>Purchase Returns</p></a></li>
                        <li class="nav-item"><a href="{{ route('sales-returns.index') }}" class="nav-link {{ request()->routeIs('sales-returns.*') ? 'active' : '' }}"><i class="nav-icon fas fa-rotate-left"></i><p>Sales Returns</p></a></li>

                        <li class="nav-header">PEOPLE</li>
                        <li class="nav-item"><a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"><i class="nav-icon fas fa-users"></i><p>Customers</p></a></li>
                        <li class="nav-item"><a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"><i class="nav-icon fas fa-truck"></i><p>Supplier Master</p></a></li>
                        <li class="nav-item"><a href="{{ route('supplier-payments.index') }}" class="nav-link {{ request()->routeIs('supplier-payments.*') ? 'active' : '' }}"><i class="nav-icon fas fa-money-bill-wave"></i><p>Supplier Payments</p></a></li>
                        <li class="nav-item"><a href="{{ route('contractors.index') }}" class="nav-link {{ request()->routeIs('contractors.*') ? 'active' : '' }}"><i class="nav-icon fas fa-user-tie"></i><p>Contractor Management</p></a></li>

                        <li class="nav-header">PAINT STUDIO</li>
                        <li class="nav-item"><a href="{{ route('colour-shades.index') }}" class="nav-link {{ request()->routeIs('colour-shades.*') ? 'active' : '' }}"><i class="nav-icon fas fa-droplet"></i><p>Colour Shades</p></a></li>
                        <li class="nav-item"><a href="{{ route('paint-finishes.index') }}" class="nav-link {{ request()->routeIs('paint-finishes.*') ? 'active' : '' }}"><i class="nav-icon fas fa-palette"></i><p>Paint Finishes</p></a></li>
                        <li class="nav-item {{ request()->routeIs('colour-mixing-formulas.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('colour-mixing-formulas.*') ? 'active' : '' }}"><i class="nav-icon fas fa-fill-drip"></i><p>Tinting <i class="right fas fa-angle-left"></i></p></a>
                            <ul class="nav nav-treeview"><li class="nav-item"><a href="{{ route('colour-mixing-formulas.index') }}" class="nav-link {{ request()->routeIs('colour-mixing-formulas.*') ? 'active' : '' }}"><i class="nav-icon fas fa-flask"></i><p>Mixing Formulas</p></a></li></ul>
                        </li>
                        <li class="nav-item"><a href="{{ route('paint-calculator.index') }}" class="nav-link {{ request()->routeIs('paint-calculator.*') ? 'active' : '' }}"><i class="nav-icon fas fa-calculator"></i><p>Paint Calculator</p></a></li>

                        <li class="nav-header">FINANCE &amp; REPORTS</li>
                        <li class="nav-item"><a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}"><i class="nav-icon fas fa-wallet"></i><p>Expense Management</p></a></li>
                        <li class="nav-item"><a href="{{ route('accounting.dashboard') }}" class="nav-link {{ request()->routeIs('accounting.*') ? 'active' : '' }}"><i class="nav-icon fas fa-book-open"></i><p>Cashbook</p></a></li>
                        <li class="nav-item"><a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="nav-icon fas fa-chart-line"></i><p>Reports &amp; Analytics</p></a></li>

                        <li class="nav-header">SYSTEM</li>

                        @if(auth()->check() && auth()->user()->role === 'main_admin')
                            <li class="nav-item">
                                <a href="{{ route('subscription-upgrades.index') }}"
                                   class="nav-link {{ request()->routeIs('subscription-upgrades.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-crown"></i>
                                    <p>My Subscription</p>
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a href="{{ route('settings.index') }}"
                               class="nav-link {{ request()->routeIs('settings.index', 'two-factor.*', 'general-settings.*', 'backups.*', 'audit-logs.*', 'branch-users.*', 'branches.*', 'password.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-gear"></i>
                                <p>Settings</p>
                            </a>
                        </li>

                        <li class="sidebar-logout">
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button type="submit" class="logout-btn"><i class="fas fa-right-from-bracket"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                @endif
            </nav>

        </div>
    </aside>

    {{-- GLOBAL RIGHT SIDE TOAST MESSAGES --}}
    <div class="global-toast-container" id="globalToastContainer">
        @php
            $toastMessages = [
                'success' => ['title' => 'Success', 'icon' => 'fas fa-check-circle'],
                'error' => ['title' => 'Error', 'icon' => 'fas fa-times-circle'],
                'warning' => ['title' => 'Warning', 'icon' => 'fas fa-exclamation-triangle'],
                'info' => ['title' => 'Information', 'icon' => 'fas fa-info-circle'],
            ];
        @endphp

        @foreach($toastMessages as $type => $config)
            @if(session()->has($type))
                <div class="global-toast {{ $type }}" role="alert">
                    <div class="toast-icon"><i class="{{ $config['icon'] }}"></i></div>
                    <div class="toast-content">
                        <div class="toast-title">{{ $config['title'] }}</div>
                        <div class="toast-message">{{ session($type) }}</div>
                    </div>
                    <button type="button" class="toast-close" aria-label="Close" onclick="dismissToast(this)">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="toast-progress"></div>
                </div>
            @endif
        @endforeach

        @if($errors->any())
            <div class="global-toast error" role="alert">
                <div class="toast-icon"><i class="fas fa-exclamation-circle"></i></div>
                <div class="toast-content">
                    <div class="toast-title">Please Check</div>
                    <div class="toast-message">
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="toast-close" aria-label="Close" onclick="dismissToast(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- =====================================
         MAIN CONTENT
    ====================================== -->
    <div class="content-wrapper">
        <section class="content-header">
            <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
            <div class="page-subtitle">@yield('page_subtitle', 'Paint Shop Management System')</div>
        </section>

        <section class="content">
            @yield('content')
        </section>
    </div>

    <!-- FOOTER -->
    <footer class="main-footer">
        <strong>ZapPaintPro</strong> — Paint Shop Management System
        <span class="float-right">Version 1.0</span>
    </footer>

</div>

<!-- =====================================
     JAVASCRIPT
===================================== -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- Notification Sound -->
<audio id="notificationSound" preload="auto">
    <source src="{{ asset('storage/sounds/notification.mp3') }}" type="audio/mpeg">
</audio>

@stack('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       QUICK SKELETON LOADER
    ===================================== */
    const loader = document.getElementById('pageLoader');

    function hidePageLoader() {
        if (!loader || loader.classList.contains('hide-loader')) {
            return;
        }
        loader.classList.add('hide-loader');
        setTimeout(function () {
            loader.style.display = 'none';
        }, 260);
    }

    setTimeout(hidePageLoader, 250);

    /* =====================================
       LIVE NOTIFICATION SYSTEM
    ===================================== */
    const sound = document.getElementById('notificationSound');
    let soundUnlocked = false;
    let firstCheck = true;
    let notificationCheckRunning = false;
    const seenNotificationIds = new Set();
    const notificationUrl = "{{ route('notifications.unreadCount') }}";

    const toastContainer = document.getElementById('globalToastContainer');
    const notificationBadge = document.getElementById('notificationBadge');
    const notificationList = document.getElementById('notificationList');
    const notificationNewCount = document.getElementById('notificationNewCount');

    function unlockNotificationSound() {
        if (!sound || soundUnlocked) return;
        sound.muted = true;
        const playPromise = sound.play();
        if (playPromise !== undefined) {
            playPromise.then(function () {
                sound.pause();
                sound.currentTime = 0;
                sound.muted = false;
                soundUnlocked = true;
            }).catch(function () {
                sound.muted = false;
                soundUnlocked = false;
            });
        }
    }

    document.addEventListener('click', unlockNotificationSound);
    document.addEventListener('keydown', unlockNotificationSound);

    function updateNotificationBadge(count) {
        if (!notificationBadge) return;
        notificationBadge.textContent = count > 99 ? '99+' : count;
        notificationBadge.style.display = count > 0 ? 'inline-block' : 'none';
        if (notificationNewCount) {
            notificationNewCount.textContent = count + ' New';
        }
    }

    function renderNotificationList(notifications) {
        if (!notificationList) return;
        notificationList.innerHTML = '';

        if (!notifications || notifications.length === 0) {
            notificationList.innerHTML = `
                <div class="text-center p-4 notification-empty">
                    <i class="far fa-bell-slash fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0" style="font-size:12px;">No new notifications.</p>
                </div>
            `;
            return;
        }

        notifications.forEach(function (notification) {
            const link = document.createElement('a');
            link.href = notification.url || '#';
            link.className = 'dropdown-item notification-item';

            const wrapper = document.createElement('div');
            wrapper.className = 'd-flex align-items-start';

            const icon = document.createElement('i');
            icon.className = 'fas fa-bell mt-1 mr-3';

            const content = document.createElement('div');
            content.className = 'flex-grow-1';

            const title = document.createElement('strong');
            title.textContent = notification.title || 'New Notification';

            const message = document.createElement('p');
            message.className = 'mb-1 text-muted';
            message.style.fontSize = '11px';
            message.textContent = notification.message || '';

            const date = document.createElement('small');
            date.className = 'text-muted';
            date.textContent = notification.created_at || '';

            const dot = document.createElement('span');
            dot.className = 'notification-dot';
            dot.style.position = 'static';
            dot.style.display = 'inline-block';
            dot.style.marginLeft = '8px';

            content.appendChild(title);
            content.appendChild(message);
            content.appendChild(date);

            wrapper.appendChild(icon);
            wrapper.appendChild(content);
            wrapper.appendChild(dot);

            link.appendChild(wrapper);
            notificationList.appendChild(link);
        });
    }

    function showNotificationToast(notification) {
        if (!toastContainer) return;
        const toast = document.createElement('div');
        toast.className = 'live-notification-toast';

        const icon = document.createElement('div');
        icon.className = 'toast-icon';
        icon.innerHTML = '<i class="fas fa-bell"></i>';

        const content = document.createElement('div');
        content.className = 'toast-content';

        const title = document.createElement('div');
        title.className = 'toast-title';
        title.textContent = notification.title || 'New Notification';

        const message = document.createElement('div');
        message.className = 'toast-message';
        message.textContent = notification.message || 'You have received a new notification.';

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'toast-close';
        close.setAttribute('aria-label', 'Close');
        close.innerHTML = '<i class="fas fa-times"></i>';
        close.addEventListener('click', function () {
            dismissLiveNotificationToast(toast);
        });

        const progress = document.createElement('div');
        progress.className = 'toast-progress';

        content.appendChild(title);
        content.appendChild(message);
        toast.appendChild(icon);
        toast.appendChild(content);
        toast.appendChild(close);
        toast.appendChild(progress);
        toastContainer.appendChild(toast);

        setTimeout(function () {
            dismissLiveNotificationToast(toast);
        }, 5500);
    }

    function dismissLiveNotificationToast(toast) {
        if (!toast || !toast.isConnected) return;
        toast.classList.add('toast-hide');
        setTimeout(function () { toast.remove(); }, 260);
    }

    function playNotificationSound() {
        if (!sound || !soundUnlocked) return;
        sound.pause();
        sound.currentTime = 0;
        const playPromise = sound.play();
        if (playPromise !== undefined) {
            playPromise.catch(function (error) {
                console.log('Notification sound error:', error);
            });
        }
    }

    function checkNotifications() {
        if (notificationCheckRunning) return;
        notificationCheckRunning = true;

        fetch(notificationUrl, {
            method: 'GET',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {
            if (!response.ok) throw new Error('Notification request failed');
            return response.json();
        })
        .then(function (data) {
            const notifications = Array.isArray(data.notifications) ? data.notifications : [];
            updateNotificationBadge(Number(data.count || 0));
            renderNotificationList(notifications);

            if (firstCheck) {
                notifications.forEach(function (notification) {
                    if (notification.id !== undefined && notification.id !== null) {
                        seenNotificationIds.add(String(notification.id));
                    }
                });
                firstCheck = false;
                return;
            }

            const newNotifications = notifications.filter(function (notification) {
                if (notification.id === undefined || notification.id === null) return false;
                return !seenNotificationIds.has(String(notification.id));
            });

            if (newNotifications.length > 0) {
                newNotifications.forEach(function (notification) {
                    seenNotificationIds.add(String(notification.id));
                });
                newNotifications.slice().reverse().forEach(function (notification) {
                    showNotificationToast(notification);
                });
                playNotificationSound();
            }
        })
        .catch(function (error) {
            console.log('Notification error:', error);
        })
        .finally(function () {
            notificationCheckRunning = false;
        });
    }

    checkNotifications();
    setInterval(checkNotifications, 5000);
});

function dismissToast(button) {
    const toast = button.closest('.global-toast');
    if (!toast) return;
    toast.classList.add('toast-hide');
    setTimeout(function () { toast.remove(); }, 260);
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.global-toast').forEach(function (toast) {
        if (toast.classList.contains('error') && toast.querySelector('ul')) return;
        setTimeout(function () {
            if (toast.isConnected) {
                toast.classList.add('toast-hide');
                setTimeout(function () { toast.remove(); }, 260);
            }
        }, 5500);
    });

    /* =====================================
       GLOBAL PAGE SEARCH
    ===================================== */
    const searchInput = document.getElementById('globalPageSearch');
    const resultsBox = document.getElementById('globalSearchResults');

    if (!searchInput || !resultsBox) return;

    const pageLinks = Array.from(
        document.querySelectorAll('.main-sidebar .nav-sidebar a.nav-link')
    )
    .filter(function (link) {
        return link.href && link.getAttribute('href') !== '#' && link.getAttribute('href') !== '';
    })
    .map(function (link) {
        return {
            title: link.querySelector('p')?.textContent.trim() || link.textContent.trim(),
            url: link.href,
            icon: link.querySelector('.nav-icon')?.className || 'fas fa-file'
        };
    });

    function renderResults(query) {
        resultsBox.innerHTML = '';
        if (!query) {
            resultsBox.classList.remove('show');
            return;
        }

        const matches = pageLinks.filter(function (page) {
            return page.title.toLowerCase().includes(query.toLowerCase());
        });

        if (matches.length === 0) {
            resultsBox.innerHTML =
                '<div class="global-search-empty"><i class="fas fa-search mb-2"></i><br>No matching page found</div>';
            resultsBox.classList.add('show');
            return;
        }

        matches.slice(0, 10).forEach(function (page) {
            const link = document.createElement('a');
            link.href = page.url;
            link.className = 'global-search-result';

            const icon = document.createElement('i');
            icon.className = page.icon;

            const title = document.createElement('span');
            title.textContent = page.title;

            link.appendChild(icon);
            link.appendChild(title);
            resultsBox.appendChild(link);
        });

        resultsBox.classList.add('show');
    }

    searchInput.addEventListener('input', function () {
        renderResults(this.value.trim());
    });

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            resultsBox.classList.remove('show');
            searchInput.value = '';
        }
        if (event.key === 'Enter') {
            const firstResult = resultsBox.querySelector('a');
            if (firstResult) window.location.href = firstResult.href;
        }
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.navbar-search-wrap')) {
            resultsBox.classList.remove('show');
        }
    });

    document.addEventListener('keydown', function (event) {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            searchInput.focus();
        }
    });
});
</script>

<script>
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});

document.addEventListener('keydown', function(e) {
    if (
        e.key === 'F12' ||
        (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(e.key.toUpperCase())) ||
        (e.ctrlKey && e.key.toUpperCase() === 'U')
    ) {
        e.preventDefault();
        e.stopPropagation();
        return false;
    }
});
</script>

</body>
</html>