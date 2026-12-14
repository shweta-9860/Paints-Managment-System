@extends('layouts.app')

@section('title', 'Settings')
@section('page_title', 'Settings')
@section('page_subtitle', 'Manage your shop configuration, security and administration')

@section('content')

<style>
    .settings-page {
        --st-ink: #13112b;
        --st-muted: #5c647d;
        --st-cyan: #06b6d4;
        --st-violet: #7c3aed;
        --st-magenta: #ec4899;
        --st-emerald: #10b981;
        --st-amber: #f59e0b;
        --st-cobalt: #2563eb;
        --st-border: #dde4ff;
        color: var(--st-ink);
        padding: 14px 5px 30px;
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .settings-page * {
        box-sizing: border-box;
    }

    /* =====================================
       3D TACTILE STUDIO BANNER
    ===================================== */
    .settings-banner {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        margin-bottom: 24px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        color: #fff;
    }

    .settings-banner:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        right: 115px;
        top: -120px;
        pointer-events: none;
    }

    .settings-banner:after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        right: -35px;
        bottom: -100px;
        pointer-events: none;
    }

    .settings-banner-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
    }

    .settings-eyebrow {
        color: #e0f7fa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 7px;
        text-transform: uppercase;
    }

    .settings-banner-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
        border-radius: 15px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        font-size: 19px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .settings-banner h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 6px;
        letter-spacing: -0.35px;
        color: #fff;
    }

    .settings-banner p {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
    }

    /* =====================================
       SECTION HEADINGS
    ===================================== */
    .settings-section-title {
        display: flex;
        align-items: center;
        margin: 26px 0 16px;
        color: var(--st-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
    }

    .settings-section-title i {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        border-radius: 11px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        font-size: 13px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* =====================================
       3D TACTILE CLAY SETTING CARDS
    ===================================== */
    .settings-card {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 180px;
        padding: 20px 21px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        text-decoration: none !important;
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        isolation: isolate;
    }

    .settings-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .settings-card-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }

    .settings-card-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        color: #fff;
        font-size: 16px;
        border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .settings-card-arrow {
        color: var(--st-muted);
        font-size: 13px;
        transition: transform 0.22s ease, color 0.22s ease;
    }

    .settings-card:hover .settings-card-arrow {
        transform: translateX(4px);
        color: var(--st-ink);
    }

    .settings-card h5 {
        position: relative;
        z-index: 2;
        font-family: 'Manrope', sans-serif;
        margin: 16px 0 6px;
        color: var(--st-ink);
        font-size: 15px;
        font-weight: 800;
    }

    .settings-card p {
        position: relative;
        z-index: 2;
        color: var(--st-muted);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.6;
        margin: 0 0 14px;
    }

    .settings-card-footer {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid rgba(30, 27, 75, 0.10);
        color: var(--st-ink);
        font-size: 11px;
        font-weight: 800;
    }

    .settings-blue {
        background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
    }

    .settings-blue .settings-card-icon {
        background: linear-gradient(145deg, #2563eb, #1d4ed8);
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .settings-green {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .settings-green .settings-card-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .settings-purple {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .settings-purple .settings-card-icon {
        background: linear-gradient(145deg, #7c3aed, #6d28d9);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .settings-orange {
        background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
    }

    .settings-orange .settings-card-icon {
        background: linear-gradient(145deg, #f59e0b, #d97706);
        box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .settings-teal {
        background: linear-gradient(145deg, #ffffff 0%, #cffafe 100%);
    }

    .settings-teal .settings-card-icon {
        background: linear-gradient(145deg, #06b6d4, #0891b2);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .settings-red {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .settings-red .settings-card-icon {
        background: linear-gradient(145deg, #ec4899, #db2777);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    @media(max-width: 767.98px) {
        .settings-page {
            padding: 10px 0 25px;
        }

        .settings-banner {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .settings-banner h3 {
            font-size: 20px;
        }

        .settings-banner-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 13px;
            font-size: 17px;
            margin-right: 12px;
        }

        .settings-card {
            min-height: 168px;
            border-radius: 20px;
            padding: 18px;
        }
    }
</style>

<div class="settings-page">

    {{-- PAGE BANNER --}}
    <div class="settings-banner">
        <div class="settings-banner-content">
            <div class="settings-banner-icon">
                <i class="fas fa-sliders-h"></i>
            </div>

            <div>
                <div class="settings-eyebrow">
                    <i class="fas fa-cog mr-1"></i>
                    SYSTEM &amp; ADMINISTRATION STUDIO
                </div>
                <h3>Settings &amp; Configuration</h3>
                <p>
                    Manage users, branches, security, backups and shop settings
                    from one place.
                </p>
            </div>
        </div>
    </div>

    {{-- USER AND BRANCH MANAGEMENT --}}
    <div class="settings-section-title">
        <i class="fas fa-users-cog"></i>
        User &amp; Branch Management
    </div>

    <div class="row">

        {{-- BRANCH MANAGEMENT --}}
        <div class="col-xl-6 col-md-6 mb-4">
            <a href="{{ route('branches.index') }}"
               class="settings-card settings-green">

                <div class="settings-card-top">
                    <div class="settings-card-icon">
                        <i class="fas fa-code-branch"></i>
                    </div>
                    <i class="fas fa-arrow-right settings-card-arrow"></i>
                </div>

                <h5>Branch Management</h5>
                <p>
                    Create, update and manage your shop branches.
                </p>

                <div class="settings-card-footer">
                    <span>Manage Branches</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

        {{-- BRANCH USERS --}}
        <div class="col-xl-6 col-md-6 mb-4">
            <a href="{{ route('branch-users.index') }}"
               class="settings-card settings-purple">

                <div class="settings-card-top">
                    <div class="settings-card-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <i class="fas fa-arrow-right settings-card-arrow"></i>
                </div>

                <h5>Branch Users</h5>
                <p>
                    View and manage users assigned to individual branches.
                </p>

                <div class="settings-card-footer">
                    <span>Manage Branch Users</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

    </div>

    {{-- SECURITY SETTINGS --}}
    <div class="settings-section-title">
        <i class="fas fa-shield-alt"></i>
        Security &amp; Access
    </div>

    <div class="row">

        {{-- TWO FACTOR AUTHENTICATION --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('two-factor.settings') }}"
               class="settings-card settings-teal">

                <div class="settings-card-top">
                    <div class="settings-card-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <i class="fas fa-arrow-right settings-card-arrow"></i>
                </div>

                <h5>Two-Factor Authentication</h5>
                <p>
                    Enable or disable 2FA and manage recovery codes.
                </p>

                <div class="settings-card-footer">
                    <span>Manage 2FA</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

        {{-- CHANGE PASSWORD --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('password.change') }}"
               class="settings-card settings-red">

                <div class="settings-card-top">
                    <div class="settings-card-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <i class="fas fa-arrow-right settings-card-arrow"></i>
                </div>

                <h5>Change Password</h5>
                <p>
                    Update your account password and maintain account security.
                </p>

                <div class="settings-card-footer">
                    <span>Change Password</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

    </div>

    {{-- SYSTEM SETTINGS --}}
    <div class="settings-section-title">
        <i class="fas fa-tools"></i>
        System &amp; Administration
    </div>

    <div class="row">

        {{-- GENERAL SETTINGS --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('general-settings.index') }}"
               class="settings-card settings-blue">

                <div class="settings-card-top">
                    <div class="settings-card-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <i class="fas fa-arrow-right settings-card-arrow"></i>
                </div>

                <h5>General Settings</h5>
                <p>
                    Configure general shop and application preferences.
                </p>

                <div class="settings-card-footer">
                    <span>General Settings</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

        {{-- BACKUP AND RESTORE --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('backups.index') }}"
               class="settings-card settings-orange">

                <div class="settings-card-top">
                    <div class="settings-card-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <i class="fas fa-arrow-right settings-card-arrow"></i>
                </div>

                <h5>Backup &amp; Restore</h5>
                <p>
                    Create database backups and manage restore operations.
                </p>

                <div class="settings-card-footer">
                    <span>Manage Backups</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

        {{-- AUDIT LOGS --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('audit-logs.index') }}"
               class="settings-card settings-purple">

                <div class="settings-card-top">
                    <div class="settings-card-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <i class="fas fa-arrow-right settings-card-arrow"></i>
                </div>

                <h5>Audit Logs</h5>
                <p>
                    Track user activities and review system changes.
                </p>

                <div class="settings-card-footer">
                    <span>View Audit Logs</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

    </div>

</div>

@endsection