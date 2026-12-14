
@extends('superadmin.layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card border-0 shadow-lg"
                 style="border-radius:18px;overflow:hidden;">

                <div class="card-header text-white p-4"
                     style="background:linear-gradient(135deg,#087f8c,#12a89d);">

                    <h4 class="mb-1">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Two-Factor Authentication Enabled
                    </h4>

                    <p class="mb-0">
                        Your Super Admin account is now protected.
                    </p>

                </div>

                <div class="card-body p-4">

                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-2"></i>
                        Google Authenticator has been successfully configured.
                    </div>

                    <div class="alert alert-warning">
                        <strong>
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Important Security Notice
                        </strong>

                        <p class="mb-0 mt-2">
                            Save these recovery codes in a secure location.
                            Each code can be used only once if you cannot access
                            your authenticator app.
                        </p>
                    </div>

                    <h5 class="font-weight-bold mb-3">
                        Your Recovery Codes
                    </h5>

                    <div class="row">

                        @foreach($recoveryCodes as $code)
                            <div class="col-md-6 mb-3">
                                <div class="p-3 text-center font-weight-bold"
                                     style="background:#f1f5f9;
                                            border:1px dashed #9ca3af;
                                            border-radius:10px;
                                            letter-spacing:1px;">

                                    {{ $code }}

                                </div>
                            </div>
                        @endforeach

                    </div>

                    <div class="text-center mt-3">

                        <button type="button"
                                class="btn btn-outline-primary"
                                onclick="window.print()">

                            <i class="fas fa-print mr-2"></i>
                            Print Recovery Codes

                        </button>

                    </div>

                    <hr>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        These codes are displayed only once. Make sure you save
                        them before leaving this page.
                    </div>

                    <a href="{{ route('superadmin.dashboard') }}"
                       class="btn btn-block btn-lg text-white"
                       style="background:linear-gradient(135deg,#087f8c,#12a89d);
                              border-radius:10px;">

                        Continue to Super Admin Dashboard
                        <i class="fas fa-arrow-right ml-2"></i>

                    </a>

                </div>

            </div>

        </div>
    </div>

</div>

<style>
@media print {
    .main-sidebar,
    .main-header,
    .main-footer,
    .content-header,
    .btn,
    nav {
        display: none !important;
    }

    .content-wrapper {
        margin: 0 !important;
        padding: 0 !important;
    }

    body {
        background: #fff !important;
    }
}
</style>

@endsection
