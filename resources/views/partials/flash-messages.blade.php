
{{-- =========================================
     GLOBAL FLASH MESSAGE SYSTEM
========================================= --}}

@php
    $flashMessages = [
        'success' => [
            'title' => 'Success!',
            'icon' => 'fas fa-check-circle',
            'class' => 'flash-success',
        ],
        'error' => [
            'title' => 'Error!',
            'icon' => 'fas fa-times-circle',
            'class' => 'flash-error',
        ],
        'warning' => [
            'title' => 'Warning!',
            'icon' => 'fas fa-exclamation-triangle',
            'class' => 'flash-warning',
        ],
        'info' => [
            'title' => 'Information',
            'icon' => 'fas fa-info-circle',
            'class' => 'flash-info',
        ],
    ];
@endphp

<style>
    /* Right Side Toast Wrapper */
    .global-flash-wrapper {
        position: fixed;
        top: 75px;
        right: 20px;
        width: 300px;
        max-width: calc(100% - 30px);
        z-index: 99999;
        pointer-events: none;
    }

    /* Compact Toast */
    .global-flash {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 38px 10px 11px;
        margin-bottom: 9px;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
        border: 1px solid rgba(0,0,0,.05);
        box-shadow: 0 5px 18px rgba(20,40,70,.14);
        animation: flashSlideIn .3s ease both;
        pointer-events: auto;
    }

    .global-flash::after {
        content: "";
        position: absolute;
        width: 75px;
        height: 75px;
        right: 15px;
        top: -45px;
        border-radius: 50%;
        background: currentColor;
        opacity: .045;
        pointer-events: none;
    }

    .flash-icon {
        width: 32px;
        height: 32px;
        min-width: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        font-size: 16px;
    }

    .flash-content {
        flex: 1;
        min-width: 0;
    }

    .flash-title {
        display: block;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 2px;
    }

    .flash-message {
        display: block;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        color: #536176;
        overflow-wrap: anywhere;
    }

    /* Success */
    .flash-success {
        color: #16834a;
        border-left: 4px solid #22a568;
    }

    .flash-success .flash-icon {
        background: #e3f8ec;
        color: #159653;
    }

    /* Error */
    .flash-error {
        color: #c83242;
        border-left: 4px solid #dc3545;
    }

    .flash-error .flash-icon {
        background: #ffeaed;
        color: #dc3545;
    }

    /* Warning */
    .flash-warning {
        color: #a86b00;
        border-left: 4px solid #f0ad27;
    }

    .flash-warning .flash-icon {
        background: #fff4d9;
        color: #d89413;
    }

    /* Info */
    .flash-info {
        color: #0876a8;
        border-left: 4px solid #1596ce;
    }

    .flash-info .flash-icon {
        background: #e2f5ff;
        color: #0786bd;
    }

    /* Close Button */
    .flash-close {
        position: absolute;
        top: 7px;
        right: 7px;
        width: 23px;
        height: 23px;
        border: 0;
        border-radius: 6px;
        background: #f2f4f8;
        color: #7b8494;
        font-size: 11px;
        cursor: pointer;
        transition: .2s ease;
        z-index: 2;
    }

    .flash-close:hover {
        background: #e5eaf2;
        color: #26344a;
    }

    /* Progress Bar */
    .flash-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 2px;
        width: 100%;
        background: currentColor;
        opacity: .55;
        transform-origin: left;
        animation: flashProgress 5.5s linear forwards;
    }

    .global-flash.flash-hiding {
        animation: flashSlideOut .25s ease forwards;
    }

    @keyframes flashSlideIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes flashSlideOut {
        to {
            opacity: 0;
            transform: translateX(20px);
        }
    }

    @keyframes flashProgress {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }

    /* Validation Errors */
    .flash-validation-list {
        margin: 3px 0 0;
        padding-left: 16px;
        color: #536176;
        font-size: 11px;
    }

    .flash-validation-list li {
        margin-bottom: 2px;
    }

    @media(max-width:576px) {
        .global-flash-wrapper {
            top: 65px;
            right: 10px;
            width: 270px;
        }

        .global-flash {
            padding: 9px 34px 9px 9px;
            gap: 8px;
        }

        .flash-icon {
            width: 29px;
            height: 29px;
            min-width: 29px;
            font-size: 14px;
        }
    }

    @media(prefers-reduced-motion:reduce) {
        .global-flash,
        .flash-progress {
            animation: none !important;
        }
    }
</style>

<div class="global-flash-wrapper">

    {{-- Session Flash Messages --}}
    @foreach($flashMessages as $type => $config)
        @if(session()->has($type))
            <div class="global-flash {{ $config['class'] }}" role="alert">

                <div class="flash-icon">
                    <i class="{{ $config['icon'] }}"></i>
                </div>

                <div class="flash-content">
                    <span class="flash-title">
                        {{ $config['title'] }}
                    </span>

                    <span class="flash-message">
                        {{ session($type) }}
                    </span>
                </div>

                <button type="button"
                        class="flash-close"
                        aria-label="Close notification"
                        onclick="dismissGlobalFlash(this)">
                    <i class="fas fa-times"></i>
                </button>

                <div class="flash-progress"></div>
            </div>
        @endif
    @endforeach

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="global-flash flash-error" role="alert">

            <div class="flash-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <div class="flash-content">
                <span class="flash-title">
                    Please check the errors
                </span>

                <div class="flash-message">
                    <ul class="flash-validation-list">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <button type="button"
                    class="flash-close"
                    aria-label="Close notification"
                    onclick="dismissGlobalFlash(this)">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

</div>

<script>
    function dismissGlobalFlash(button) {
        const message = button.closest('.global-flash');

        if (!message) return;

        message.classList.add('flash-hiding');

        setTimeout(function () {
            message.remove();
        }, 250);
    }

    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.global-flash').forEach(function (message) {

            // Keep validation errors visible until manually closed.
            if (message.classList.contains('flash-error') &&
                message.querySelector('ul')) {
                return;
            }

            setTimeout(function () {

                if (message.isConnected) {
                    message.classList.add('flash-hiding');

                    setTimeout(function () {
                        message.remove();
                    }, 250);
                }

            }, 5500);

        });

    });
</script>
