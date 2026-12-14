
@extends('superadmin.layouts.app')

@section('title', 'Add New Shop')

@section('content')

<style>
    .create-shop-page {
        font-family: 'Inter', sans-serif;
    }

    .create-shop-banner {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        padding: 27px 30px;
        color: #fff;
        background: linear-gradient(120deg, #123b59, #176b83);
        box-shadow: 0 8px 22px rgba(18,59,89,.20);
        margin-bottom: 25px;
    }

    .create-shop-banner:before,
    .create-shop-banner:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .create-shop-banner:before {
        width: 190px;
        height: 190px;
        right: 70px;
        top: -105px;
    }

    .create-shop-banner:after {
        width: 130px;
        height: 130px;
        right: -25px;
        bottom: -75px;
    }

    .create-shop-banner h3 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
        position: relative;
        z-index: 1;
    }

    .create-shop-banner p {
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 13px;
        position: relative;
        z-index: 1;
    }

    .create-shop-banner-icon {
        position: absolute;
        right: 30px;
        top: 22px;
        font-size: 65px;
        opacity: .13;
    }

    .create-shop-panel {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #e8eef4;
        box-shadow: 0 5px 18px rgba(31,55,75,.055);
        margin-bottom: 23px;
        overflow: hidden;
    }

    .create-shop-panel-header {
        padding: 18px 22px;
        border-bottom: 1px solid #edf1f5;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .create-section-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #e7f1ff;
        color: #2872b4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        box-shadow: 0 3px 7px rgba(0,0,0,.05);
    }

    .section-owner {
        background: #e2f7ec;
        color: #168451;
    }

    .section-address {
        background: #fff1df;
        color: #d47a20;
    }

    .create-shop-panel-header h5 {
        color: #183b55;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .create-shop-panel-header p {
        color: #8493a2;
        font-size: 11px;
        margin: 4px 0 0;
    }

    .create-shop-body {
        padding: 23px;
    }

    .create-shop-body label {
        color: #526477;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .create-shop-body .form-control {
        height: 42px;
        border-radius: 9px;
        border: 1px solid #dce6ef;
        font-size: 13px;
        box-shadow: none;
    }

    .create-shop-body textarea.form-control {
        height: auto;
        min-height: 90px;
        resize: vertical;
    }

    .create-shop-body .form-control:focus {
        border-color: #2785b7;
        box-shadow: 0 0 0 3px rgba(39,133,183,.10);
    }

    .create-shop-body .is-invalid {
        border-color: #dc3545;
    }

    .field-required {
        color: #e05260;
    }

    .field-hint {
        color: #91a0ae;
        font-size: 10px;
        margin-top: 5px;
    }

    .account-info {
        background: #edf8f2;
        border: 1px solid #d6efdf;
        border-radius: 10px;
        padding: 13px 15px;
        color: #47745a;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .account-info strong {
        color: #176b43;
    }

    .main-branch-info {
        background: #edf5fb;
        border: 1px solid #dceaf4;
        border-radius: 10px;
        padding: 13px 15px;
        color: #45647c;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .main-branch-info strong {
        color: #183b55;
    }

    .btn-create-shop {
        background: linear-gradient(135deg, #176c91, #155578);
        border: 0;
        color: #fff;
        border-radius: 9px;
        padding: 11px 21px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 4px 9px rgba(21,85,120,.18);
    }

    .btn-create-shop:hover {
        color: #fff;
        background: linear-gradient(135deg, #125a7b, #104563);
    }

    .btn-cancel-shop {
        background: #edf4f9;
        color: #31546d;
        border: 1px solid #dce8f0;
        border-radius: 9px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 700;
    }

    .create-alert {
        border-radius: 10px;
        font-size: 13px;
    }

    @media(max-width:767px) {
        .create-shop-banner {
            padding: 23px 20px;
        }

        .create-shop-banner h3 {
            font-size: 19px;
        }

        .create-shop-banner-icon {
            right: 15px;
            font-size: 48px;
        }

        .create-shop-body {
            padding: 17px;
        }
    }
</style>

<div class="container-fluid create-shop-page">

    {{-- Page Banner --}}
    <div class="create-shop-banner">
        <i class="fas fa-store-alt create-shop-banner-icon"></i>

        <h3>
            <i class="fas fa-plus-circle mr-2"></i>
            ADD NEW SHOP
        </h3>

        <p>Register a new paint shop with its Main Admin account and Main Branch.</p>
    </div>

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert alert-danger create-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger create-alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('superadmin.shops.store') }}">
        @csrf

        {{-- SHOP INFORMATION --}}
        <div class="create-shop-panel">

            <div class="create-shop-panel-header">
                <div class="create-section-icon">
                    <i class="fas fa-store"></i>
                </div>

                <div>
                    <h5>Shop Information</h5>
                    <p>Enter the shop's basic business information.</p>
                </div>
            </div>

            <div class="create-shop-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>
                            Shop Name <span class="field-required">*</span>
                        </label>

                        <input type="text"
                               name="shop_name"
                               class="form-control @error('shop_name') is-invalid @enderror"
                               value="{{ old('shop_name') }}"
                               placeholder="Enter shop name"
                               maxlength="255"
                               required>

                        @error('shop_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Legal Business Name</label>

                        <input type="text"
                               name="legal_name"
                               class="form-control @error('legal_name') is-invalid @enderror"
                               value="{{ old('legal_name') }}"
                               placeholder="Enter legal business name">

                        @error('legal_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>GSTIN</label>

                        <input type="text"
                               name="gstin"
                               maxlength="15"
                               style="text-transform:uppercase;"
                               class="form-control @error('gstin') is-invalid @enderror"
                               value="{{ old('gstin') }}"
                               placeholder="Enter 15-character GSTIN">

                        @error('gstin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Shop Mobile Number</label>

                        <input type="text"
                               name="phone"
                               maxlength="10"
                               inputmode="numeric"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}"
                               placeholder="Enter 10-digit mobile number">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Shop Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="Enter shop email">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- ADDRESS INFORMATION --}}
        <div class="create-shop-panel">

            <div class="create-shop-panel-header">
                <div class="create-section-icon section-address">
                    <i class="fas fa-map-marker-alt"></i>
                </div>

                <div>
                    <h5>Address Information</h5>
                    <p>Enter the registered shop address.</p>
                </div>
            </div>

            <div class="create-shop-body">
                <div class="row">

                    <div class="col-12 mb-3">
                        <label>Full Address</label>

                        <textarea name="address"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Enter complete shop address">{{ old('address') }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>City</label>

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
                        <label>State</label>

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
                        <label>Pincode</label>

                        <input type="text"
                               name="pincode"
                               maxlength="6"
                               inputmode="numeric"
                               class="form-control @error('pincode') is-invalid @enderror"
                               value="{{ old('pincode') }}"
                               placeholder="Enter 6-digit pincode">

                        @error('pincode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- MAIN ADMIN ACCOUNT --}}
        <div class="create-shop-panel">

            <div class="create-shop-panel-header">
                <div class="create-section-icon section-owner">
                    <i class="fas fa-user-shield"></i>
                </div>

                <div>
                    <h5>Main Admin Account</h5>
                    <p>Create the primary administrator account for this shop.</p>
                </div>
            </div>

            <div class="create-shop-body">

                <div class="account-info">
                    <i class="fas fa-info-circle mr-1"></i>
                    <strong>Important:</strong>
                    This account will receive the <strong>Main Admin</strong> role
                    and access to the newly created shop.
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>
                            Owner Name <span class="field-required">*</span>
                        </label>

                        <input type="text"
                               name="owner_name"
                               class="form-control @error('owner_name') is-invalid @enderror"
                               value="{{ old('owner_name') }}"
                               placeholder="Enter owner full name"
                               required>

                        @error('owner_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                            Username <span class="field-required">*</span>
                        </label>

                        <input type="text"
                               name="username"
                               class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username') }}"
                               placeholder="Create unique username"
                               autocomplete="off"
                               required>

                        <div class="field-hint">
                            Letters, numbers, hyphens and underscores only.
                        </div>

                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                            Admin Email <span class="field-required">*</span>
                        </label>

                        <input type="email"
                               name="admin_email"
                               class="form-control @error('admin_email') is-invalid @enderror"
                               value="{{ old('admin_email') }}"
                               placeholder="Enter admin email address"
                               required>

                        @error('admin_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                            Password <span class="field-required">*</span>
                        </label>

                        <input type="password"
                               name="admin_password"
                               class="form-control @error('admin_password') is-invalid @enderror"
                               placeholder="Minimum 8 characters"
                               autocomplete="new-password"
                               required>

                        @error('admin_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                            Confirm Password <span class="field-required">*</span>
                        </label>

                        <input type="password"
                               name="admin_password_confirmation"
                               class="form-control"
                               placeholder="Re-enter password"
                               autocomplete="new-password"
                               required>
                    </div>

                </div>

                <div class="main-branch-info mt-2">
                    <i class="fas fa-code-branch mr-1"></i>
                    <strong>Main Branch:</strong>
                    A branch named <strong>Main Branch</strong> with code
                    <strong>MAIN</strong> will be created automatically.
                    The Main Admin account will be assigned to it.
                </div>

            </div>
        </div>

        {{-- FORM ACTIONS --}}
        <div class="d-flex justify-content-end flex-wrap mb-4">

            <a href="{{ route('superadmin.shops.index') }}"
               class="btn btn-cancel-shop mr-2 mb-2">
                <i class="fas fa-arrow-left mr-1"></i>
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-create-shop mb-2"
                    onclick="return confirm('Are you sure you want to register this new shop and create its Main Admin account?')">

                <i class="fas fa-save mr-1"></i>
                Create Shop
            </button>

        </div>

    </form>

</div>

@endsection
