@extends('superadmin.layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card border-0 shadow-lg"
                 style="border-radius:18px; overflow:hidden;">

                <div class="card-header text-white p-4"
                     style="background:linear-gradient(135deg,#123b52,#087f8c);">

                    <h4 class="mb-1">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Two-Factor Authentication
                    </h4>

                    <p class="mb-0">
                        Secure your Super Admin account with Google Authenticator.
                    </p>

                </div>

                <div class="card-body p-4">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <strong>Step 1:</strong>
                        Open Google Authenticator on your mobile and scan the QR code below.
                    </div>

                    <div class="text-center my-4">

                        <div class="d-inline-block p-3 bg-white shadow-sm"
                             style="border-radius:14px;">

                            <img src="{{ $qrCodeUrl }}"
                                 alt="Google Authenticator QR Code"
                                 style="width:220px;height:220px;">

                        </div>

                    </div>

                    <div class="text-center mb-4">
                        <span class="text-muted">Can't scan the QR code?</span>

                        <p class="font-weight-bold mt-2 mb-1">
                            Enter this setup key manually:
                        </p>

                        <div class="p-3"
                             style="background:#f1f5f9;border-radius:10px;
                                    word-break:break-all;">

                            <code class="text-dark font-weight-bold">
                                {{ $secret }}
                            </code>

                        </div>
                    </div>

                    <hr>

                    <div class="alert alert-warning">
                        <strong>Step 2:</strong>
                        Enter the 6-digit verification code displayed in your authenticator app.
                    </div>

                    <form method="POST"
                          action="{{ route('superadmin.two-factor.setup.confirm') }}">

                        @csrf

                        <div class="form-group">

                            <label for="one_time_password">
                                Authentication Code
                            </label>

                            <input type="text"
                                   name="one_time_password"
                                   id="one_time_password"
                                   class="form-control form-control-lg text-center"
                                   placeholder="Enter 6-digit OTP"
                                   maxlength="6"
                                   inputmode="numeric"
                                   pattern="[0-9]{6}"
                                   autocomplete="one-time-code"
                                   required
                                   autofocus>

                        </div>

                        <button type="submit"
                                class="btn btn-block btn-lg text-white"
                                style="background:linear-gradient(135deg,#087f8c,#12a89d);
                                       border-radius:10px;">

                            <i class="fas fa-check-circle mr-2"></i>
                            Verify & Enable 2FA

                        </button>

                    </form>

                    <form method="POST"
                          action="{{ route('superadmin.two-factor.setup.cancel') }}"
                          class="mt-3"
                          onsubmit="return confirm('Are you sure you want to cancel 2FA setup?');">

                        @csrf

                        <button type="submit"
                                class="btn btn-outline-secondary btn-block">

                            Cancel Setup

                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection