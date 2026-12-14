
@extends('layouts.app')

@section('title', 'Change Password')
@section('page_title', 'Change Password')
@section('page_subtitle', 'Update your account password securely')

@section('content')

<div class="container-fluid py-3 change-password-page">

    <style>
        .change-password-page {
            --cp-primary: #1677F2;
            --cp-primary-dark: #075BBA;
            --cp-dark: #082F52;
            --cp-light: #edf5ff;
            --cp-border: #e2ebf6;
            --cp-text: #29445e;
            color: var(--cp-text);
        }

        /* MAIN CARD */

        .cp-card {
            max-width: 850px;
            margin: 10px auto;
            background: #fff;
            border: 1px solid #e5edf7;
            border-radius: 20px;
            box-shadow:
                0 8px 22px rgba(19, 66, 110, .055),
                0 16px 35px rgba(19, 66, 110, .045);
            overflow: hidden;
        }

        /* HEADER */

        .cp-header {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            background: linear-gradient(
                115deg,
                #082F52 0%,
                #075B83 55%,
                #0B7894 100%
            );
            color: #fff;
        }

        .cp-header:before,
        .cp-header:after {
            content: '';
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .cp-header:before {
            width: 190px;
            height: 190px;
            right: 100px;
            top: -135px;
        }

        .cp-header:after {
            width: 260px;
            height: 260px;
            right: -85px;
            bottom: -205px;
        }

        .cp-header-content {
            position: relative;
            z-index: 2;
        }

        .cp-header h4 {
            font-weight: 800;
            margin-bottom: 6px;
            font-size: 21px;
            color: #fff;
        }

        .cp-header p {
            margin: 0;
            color: #d6eaf8;
            font-size: 12px;
        }

        .cp-icon {
            width: 58px;
            height: 58px;
            min-width: 58px;
            border-radius: 17px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.23);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            box-shadow: 0 6px 16px rgba(4,35,65,.15);
        }

        /* BODY */

        .cp-body {
            padding: 32px;
        }

        /* LABELS */

        .cp-label {
            display: block;
            font-weight: 800;
            color: #36536e;
            font-size: 12px;
            margin-bottom: 9px;
        }

        /* INPUTS */

        .cp-input {
            height: 47px;
            border-radius: 11px !important;
            border: 1px solid #dce7f4;
            background: #fbfdff;
            box-shadow: none !important;
            font-size: 13px;
            color: #344f68;
            padding: 10px 14px;
            transition: all .2s ease;
        }

        .cp-input::placeholder {
            color: #a1b0c0;
        }

        .cp-input:focus {
            background: #fff;
            border-color: #4b9af0;
            box-shadow: 0 0 0 3px rgba(22,119,242,.10) !important;
        }

        .cp-input.is-invalid {
            border-color: #dc6262;
        }

        .cp-input-group {
            position: relative;
        }

        .cp-input-group .cp-input {
            padding-right: 49px;
        }

        /* SHOW / HIDE PASSWORD */

        .cp-toggle {
            position: absolute;
            right: 13px;
            top: 12px;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            outline: none;
            background: transparent;
            color: #8198ae;
            cursor: pointer;
            z-index: 5;
            transition: color .2s ease;
        }

        .cp-toggle:hover {
            color: #1677F2;
        }

        .cp-toggle:focus {
            outline: none;
        }

        /* PASSWORD HINT */

        .cp-hint {
            font-size: 11px;
            color: #8195aa;
            margin-top: 8px;
        }

        .cp-hint i {
            color: #1677F2;
        }

        /* UPDATE BUTTON */

        .cp-submit {
            background: linear-gradient(135deg, #1677F2 0%, #075BBA 100%);
            color: #fff;
            border: 0;
            border-radius: 11px;
            padding: 12px 25px;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 6px 15px rgba(22,119,242,.23);
            transition: all .2s ease;
        }

        .cp-submit:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(22,119,242,.28);
        }

        .cp-submit:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(22,119,242,.15);
        }

        /* SECURITY NOTE */

        .cp-security {
            display: flex;
            align-items: flex-start;
            background: linear-gradient(135deg, #edf6ff, #e5f1ff);
            border: 1px solid #d6e7fa;
            border-radius: 13px;
            padding: 16px;
            color: #416e9b;
            font-size: 12px;
            line-height: 1.7;
        }

        .cp-security i {
            color: #1677F2;
            font-size: 16px;
            margin-top: 2px;
        }

        /* ALERTS */

        .change-password-page .alert {
            border-radius: 11px;
            font-size: 12px;
            border: 0;
        }

        .change-password-page .alert-success {
            background: #eaf8f0;
            color: #268456;
            border-left: 4px solid #32a56c;
        }

        .change-password-page .alert-danger {
            background: #fff0f0;
            color: #c65353;
            border-left: 4px solid #dc6262;
        }

        .change-password-page .alert .close {
            font-size: 19px;
            outline: none;
        }

        /* VALIDATION */

        .change-password-page .text-danger {
            display: inline-block;
            font-size: 11px;
            margin-top: 6px;
        }

        /* RESPONSIVE */

        @media(max-width: 576px) {
            .cp-card {
                border-radius: 16px;
                margin: 5px auto;
            }

            .cp-header,
            .cp-body {
                padding: 21px;
            }

            .cp-header h4 {
                font-size: 18px;
            }

            .cp-icon {
                width: 49px;
                height: 49px;
                min-width: 49px;
                font-size: 20px;
                border-radius: 14px;
            }

            .cp-submit {
                width: 100%;
            }

            .cp-body {
                padding-bottom: 24px;
            }
        }

/* BACK BUTTON */

.cp-back {
    background: #edf5ff;
    color: #176fc4;
    border: 1px solid #d5e5f8;
    border-radius: 11px;
    padding: 12px 23px;
    font-size: 12px;
    font-weight: 800;
    transition: all .2s ease;
}

.cp-back:hover {
    background: #dcecff;
    color: #075BBA;
    border-color: #bdd8f5;
    transform: translateY(-2px);
}

.cp-back:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(22,119,242,.10);
}

@media(max-width:576px) {
    .cp-back {
        width: 100%;
        margin-bottom: 10px;
    }
}

    </style>

    <div class="cp-card">

        {{-- HEADER --}}
        <div class="cp-header">
            <div class="cp-header-content">
                <div class="d-flex align-items-center">

                    <div class="cp-icon mr-3">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div>
                        <h4>Change Your Password</h4>
                        <p>Keep your ZapPaintPro account secure.</p>
                    </div>

                </div>
            </div>
        </div>

        {{-- BODY --}}
        <div class="cp-body">

            {{-- VALIDATION SUMMARY --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    Please correct the errors below.
                </div>
            @endif

            {{-- PASSWORD UPDATE FORM --}}
            <form action="{{ route('password.update') }}" method="POST">
                @csrf

                {{-- CURRENT PASSWORD --}}
                <div class="form-group mb-4">

                    <label class="cp-label">Current Password</label>

                    <div class="cp-input-group">

                        <input
                            type="password"
                            name="current_password"
                            id="current_password"
                            class="form-control cp-input @error('current_password') is-invalid @enderror"
                            placeholder="Enter your current password"
                            required
                            autocomplete="current-password"
                        >

                        <button type="button" class="cp-toggle"
                            onclick="togglePassword('current_password', this)">
                            <i class="fas fa-eye"></i>
                        </button>

                    </div>

                    @error('current_password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                {{-- NEW PASSWORD --}}
                <div class="form-group mb-4">

                    <label class="cp-label">New Password</label>

                    <div class="cp-input-group">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control cp-input @error('password') is-invalid @enderror"
                            placeholder="Enter your new password"
                            required
                            autocomplete="new-password"
                        >

                        <button type="button" class="cp-toggle"
                            onclick="togglePassword('password', this)">
                            <i class="fas fa-eye"></i>
                        </button>

                    </div>

                    <div class="cp-hint">
                        <i class="fas fa-info-circle mr-1"></i>
                        Password must contain at least 8 characters.
                    </div>

                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                {{-- CONFIRM NEW PASSWORD --}}
                <div class="form-group mb-4">

                    <label class="cp-label">Confirm New Password</label>

                    <div class="cp-input-group">

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control cp-input"
                            placeholder="Re-enter your new password"
                            required
                            autocomplete="new-password"
                        >

                        <button type="button" class="cp-toggle"
                            onclick="togglePassword('password_confirmation', this)">
                            <i class="fas fa-eye"></i>
                        </button>

                    </div>

                </div>

                {{-- SECURITY INFORMATION --}}
                <div class="cp-security mb-4">

                    <i class="fas fa-shield-alt mr-2"></i>

                    <span>
                        Your password is securely encrypted before saving.
                        Your current password must be verified before the change.
                    </span>

                </div>

               
{{-- BACK AND SUBMIT BUTTONS --}}
<div class="d-flex justify-content-between align-items-center flex-wrap">

    <button type="button"
            class="btn cp-back"
            onclick="window.history.back()">
        <i class="fas fa-arrow-left mr-2"></i>
        Back
    </button>

    <button type="submit" class="btn cp-submit">
        <i class="fas fa-save mr-2"></i>
        Update Password
    </button>

</div>


            </form>

        </div>
    </div>

</div>

{{-- PASSWORD VISIBILITY SCRIPT --}}
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

@endsection