
@extends('superadmin.layouts.app')

@section('content')

<style>
    .branch-header {
        background: linear-gradient(120deg, #123b65, #1676a8);
        color: #fff;
        border-radius: 16px;
        padding: 25px 30px;
        box-shadow: 0 8px 22px rgba(20, 70, 110, .20);
        margin-bottom: 25px;
    }

    .branch-header h3 {
        font-weight: 700;
        margin-bottom: 7px;
    }

    .branch-header p {
        margin: 0;
        opacity: .85;
    }

    .branch-card {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(30, 70, 110, .09);
        overflow: hidden;
    }

    .branch-card .card-header {
        background: #fff;
        border-bottom: 1px solid #edf1f7;
        padding: 20px 25px;
    }

    .branch-card .card-body {
        padding: 28px;
    }

    .form-label {
        font-weight: 600;
        color: #34445b;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        min-height: 44px;
        border: 1px solid #dce5f0;
        border-radius: 9px;
        background: #f8fbff;
    }

    .form-control:focus, .form-select:focus {
        border-color: #3989c9;
        box-shadow: 0 0 0 .15rem rgba(57, 137, 201, .12);
        background: #fff;
    }

    .section-title {
        color: #17618f;
        font-weight: 700;
        font-size: 15px;
        border-bottom: 1px solid #edf1f7;
        padding-bottom: 12px;
        margin: 10px 0 20px;
    }

    .btn-primary {
        background: linear-gradient(120deg, #1769a5, #248fc0);
        border: 0;
        border-radius: 9px;
        padding: 10px 22px;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(23, 105, 165, .2);
    }

    .btn-light {
        border-radius: 9px;
        padding: 10px 20px;
        font-weight: 600;
        border: 1px solid #dce5f0;
    }

    .required-star {
        color: #e55353;
    }

    .login-info {
        background: #f0f7ff;
        border: 1px solid #d8eaff;
        border-radius: 12px;
        padding: 15px 18px;
        margin-bottom: 22px;
    }

    .password-wrap {
        position: relative;
    }

    .password-wrap .form-control {
        padding-right: 45px;
    }

    .password-toggle {
        position: absolute;
        right: 13px;
        top: 12px;
        color: #718096;
        cursor: pointer;
        z-index: 5;
    }
</style>

<div class="container-fluid">

    <div class="branch-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3><i class="fas fa-code-branch mr-2"></i> Create New Branch</h3>
                <p>Register a new branch and create its login account.</p>
            </div>

            <a href="{{ route('superadmin.branches.index') }}" class="btn btn-light">
                <i class="fas fa-arrow-left mr-1"></i> Back to Branches
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card branch-card">

        <div class="card-header">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-store text-primary mr-2"></i>
                Branch Information
            </h5>
            <small class="text-muted">
                Enter branch details and its administrator login credentials.
            </small>
        </div>

        <div class="card-body">

            <form action="{{ route('superadmin.branches.store') }}" method="POST">
                @csrf

                <h6 class="section-title">
                    <i class="fas fa-building mr-2"></i>
                    Shop & Branch Details
                </h6>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Select Shop <span class="required-star">*</span>
                        </label>

                        <select name="shop_id"
                                class="form-control @error('shop_id') is-invalid @enderror"
                                required>
                            <option value="">-- Select Shop --</option>

                            @foreach ($shops as $shop)
                                <option value="{{ $shop->id }}"
                                    {{ old('shop_id') == $shop->id ? 'selected' : '' }}>
                                    {{ $shop->shop_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('shop_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Branch Name <span class="required-star">*</span>
                        </label>

                        <input type="text"
                               name="branch_name"
                               class="form-control @error('branch_name') is-invalid @enderror"
                               value="{{ old('branch_name') }}"
                               placeholder="Enter branch name"
                               maxlength="255"
                               required>

                        @error('branch_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Branch Code <span class="required-star">*</span>
                        </label>

                        <input type="text"
                               name="branch_code"
                               class="form-control @error('branch_code') is-invalid @enderror"
                               value="{{ old('branch_code') }}"
                               placeholder="Example: BR-002"
                               maxlength="50"
                               required>

                        <small class="text-muted">
                            Unique code within the selected shop.
                        </small>

                        @error('branch_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Number</label>

                        <input type="text"
                               name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}"
                               placeholder="10 digit mobile number"
                               maxlength="10"
                               inputmode="numeric">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <h6 class="section-title mt-4">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    Branch Address
                </h6>

                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Full Address</label>

                        <textarea name="address"
                                  rows="3"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Enter complete branch address">{{ old('address') }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">City</label>

                        <input type="text"
                               name="city"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city') }}"
                               placeholder="Enter city">

                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">State</label>

                        <input type="text"
                               name="state"
                               class="form-control @error('state') is-invalid @enderror"
                               value="{{ old('state') }}"
                               placeholder="Enter state">

                        @error('state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pincode</label>

                        <input type="text"
                               name="pincode"
                               class="form-control @error('pincode') is-invalid @enderror"
                               value="{{ old('pincode') }}"
                               placeholder="6 digit pincode"
                               maxlength="6"
                               inputmode="numeric">

                        @error('pincode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <h6 class="section-title mt-4">
                    <i class="fas fa-user-shield mr-2"></i>
                    Branch Admin Login Credentials
                </h6>

                <div class="login-info">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-info-circle text-primary mr-2 mt-1"></i>
                        <div>
                            <strong class="text-dark">Branch Login Account</strong>
                            <p class="text-muted mb-0 mt-1">
                                Create login credentials for the administrator
                                who will manage this branch.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Admin Full Name <span class="required-star">*</span>
                        </label>

                        <input type="text"
                               name="admin_name"
                               class="form-control @error('admin_name') is-invalid @enderror"
                               value="{{ old('admin_name') }}"
                               placeholder="Enter administrator full name"
                               maxlength="255"
                               required>

                        @error('admin_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Admin Email <span class="required-star">*</span>
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="admin@example.com"
                               maxlength="255"
                               required>

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Login Username <span class="required-star">*</span>
                        </label>

                        <input type="text"
                               name="username"
                               class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username') }}"
                               placeholder="Create unique username"
                               maxlength="50"
                               pattern="[A-Za-z0-9_-]+"
                               title="Only letters, numbers, dashes and underscores are allowed."
                               required>

                        <small class="text-muted">
                            Must be unique across the system. Only letters, numbers,
                            dashes (-) and underscores (_) are allowed.
                        </small>

                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Password <span class="required-star">*</span>
                        </label>

                        <div class="password-wrap">
                            <input type="password"
                                   name="password"
                                   id="branchPassword"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 8 characters"
                                   minlength="8"
                                   required>

                            <i class="fas fa-eye password-toggle"
                               onclick="togglePassword('branchPassword', this)"></i>
                        </div>

                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Confirm Password <span class="required-star">*</span>
                        </label>

                        <div class="password-wrap">
                            <input type="password"
                                   name="password_confirmation"
                                   id="branchPasswordConfirm"
                                   class="form-control"
                                   placeholder="Re-enter password"
                                   minlength="8"
                                   required>

                            <i class="fas fa-eye password-toggle"
                               onclick="togglePassword('branchPasswordConfirm', this)"></i>
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-end flex-wrap mt-4">

                    <a href="{{ route('superadmin.branches.index') }}"
                       class="btn btn-light mr-2 mb-2">
                        <i class="fas fa-times mr-1"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary mb-2">
                        <i class="fas fa-save mr-1"></i>
                        Create Branch & Login
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);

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
