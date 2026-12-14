
@extends('superadmin.layouts.app')

@section('title', 'Edit Shop')

@section('content')

<style>
    .edit-shop-page {
        font-family: 'Inter', sans-serif;
    }

    .edit-shop-banner {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        padding: 27px 30px;
        color: #fff;
        background: linear-gradient(120deg, #123b59, #176b83);
        box-shadow: 0 8px 22px rgba(18,59,89,.20);
        margin-bottom: 25px;
    }

    .edit-shop-banner:before,
    .edit-shop-banner:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .edit-shop-banner:before {
        width: 190px;
        height: 190px;
        right: 70px;
        top: -105px;
    }

    .edit-shop-banner:after {
        width: 130px;
        height: 130px;
        right: -25px;
        bottom: -75px;
    }

    .edit-shop-banner h3 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
        position: relative;
        z-index: 1;
    }

    .edit-shop-banner p {
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 13px;
        position: relative;
        z-index: 1;
    }

    .edit-shop-banner-icon {
        position: absolute;
        right: 30px;
        top: 22px;
        font-size: 65px;
        opacity: .13;
    }

    .edit-shop-panel {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #e8eef4;
        box-shadow: 0 5px 18px rgba(31,55,75,.055);
        margin-bottom: 23px;
        overflow: hidden;
    }

    .edit-shop-panel-header {
        padding: 18px 22px;
        border-bottom: 1px solid #edf1f5;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .edit-section-icon {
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

    .edit-section-address {
        background: #fff1df;
        color: #d47a20;
    }

    .edit-section-owner {
        background: #e2f7ec;
        color: #168451;
    }

    .edit-shop-panel-header h5 {
        color: #183b55;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .edit-shop-panel-header p {
        color: #8493a2;
        font-size: 11px;
        margin: 4px 0 0;
    }

    .edit-shop-body {
        padding: 23px;
    }

    .edit-shop-body label {
        color: #526477;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .edit-shop-body .form-control {
        height: 42px;
        border-radius: 9px;
        border: 1px solid #dce6ef;
        font-size: 13px;
        box-shadow: none;
    }

    .edit-shop-body textarea.form-control {
        height: auto;
        min-height: 90px;
        resize: vertical;
    }

    .edit-shop-body .form-control:focus {
        border-color: #2785b7;
        box-shadow: 0 0 0 3px rgba(39,133,183,.10);
    }

    .edit-shop-body .is-invalid {
        border-color: #dc3545;
    }

    .field-required {
        color: #e05260;
    }

    .edit-info-box {
        background: #edf5fb;
        border: 1px solid #dceaf4;
        border-radius: 10px;
        padding: 13px 15px;
        color: #45647c;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .edit-info-box strong {
        color: #183b55;
    }

    .admin-info-box {
        background: #edf8f2;
        border: 1px solid #d6efdf;
        border-radius: 10px;
        padding: 15px;
        color: #47745a;
        font-size: 12px;
    }

    .admin-info-box strong {
        color: #176b43;
    }

    .admin-detail {
        background: #fff;
        border: 1px solid #e1eee6;
        border-radius: 9px;
        padding: 11px 13px;
        height: 100%;
    }

    .admin-detail small {
        display: block;
        color: #8493a2;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .admin-detail strong {
        color: #244b39;
        font-size: 13px;
        word-break: break-word;
    }

    .btn-update-shop {
        background: linear-gradient(135deg, #176c91, #155578);
        border: 0;
        color: #fff;
        border-radius: 9px;
        padding: 11px 21px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 4px 9px rgba(21,85,120,.18);
    }

    .btn-update-shop:hover {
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

    @media(max-width:767px) {
        .edit-shop-banner {
            padding: 23px 20px;
        }

        .edit-shop-banner h3 {
            font-size: 19px;
        }

        .edit-shop-banner-icon {
            right: 15px;
            font-size: 48px;
        }

        .edit-shop-body {
            padding: 17px;
        }
    }
</style>

<div class="container-fluid edit-shop-page">

    {{-- Page Banner --}}
    <div class="edit-shop-banner">

        <i class="fas fa-edit edit-shop-banner-icon"></i>

        <h3>
            <i class="fas fa-store mr-2"></i>
            EDIT SHOP
        </h3>

        <p>
            Update shop details and registered business address.
        </p>

    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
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

    {{-- Flash Error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('superadmin.shops.update', $shop->id) }}">

        @csrf
        @method('PUT')

        {{-- SHOP INFORMATION --}}
        <div class="edit-shop-panel">

            <div class="edit-shop-panel-header">

                <div class="edit-section-icon">
                    <i class="fas fa-store"></i>
                </div>

                <div>
                    <h5>Shop Information</h5>
                    <p>Update the shop's basic business information.</p>
                </div>

            </div>

            <div class="edit-shop-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>
                            Shop Name <span class="field-required">*</span>
                        </label>

                        <input type="text"
                               name="shop_name"
                               class="form-control @error('shop_name') is-invalid @enderror"
                               value="{{ old('shop_name', $shop->shop_name) }}"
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
                               value="{{ old('legal_name', $shop->legal_name) }}"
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
                               value="{{ old('gstin', $shop->gstin) }}"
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
                               value="{{ old('phone', $shop->phone) }}"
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
                               value="{{ old('email', $shop->email) }}"
                               placeholder="Enter shop email">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </div>

        </div>

        {{-- ADDRESS INFORMATION --}}
        <div class="edit-shop-panel">

            <div class="edit-shop-panel-header">

                <div class="edit-section-icon edit-section-address">
                    <i class="fas fa-map-marker-alt"></i>
                </div>

                <div>
                    <h5>Address Information</h5>
                    <p>Update the registered shop address.</p>
                </div>

            </div>

            <div class="edit-shop-body">

                <div class="row">

                    <div class="col-12 mb-3">

                        <label>Full Address</label>

                        <textarea name="address"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Enter complete shop address">{{ old('address', $shop->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>City</label>

                        <input type="text"
                               name="city"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city', $shop->city) }}"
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
                               value="{{ old('state', $shop->state) }}"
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
                               value="{{ old('pincode', $shop->pincode) }}"
                               placeholder="Enter 6-digit pincode">

                        @error('pincode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </div>

        </div>

        {{-- MAIN ADMIN INFORMATION --}}
        <div class="edit-shop-panel">

            <div class="edit-shop-panel-header">

                <div class="edit-section-icon edit-section-owner">
                    <i class="fas fa-user-shield"></i>
                </div>

                <div>
                    <h5>Main Admin Information</h5>
                    <p>Primary administrator currently assigned to this shop.</p>
                </div>

            </div>

            <div class="edit-shop-body">

                <div class="admin-info-box">

                    <div class="mb-3">
                        <i class="fas fa-info-circle mr-1"></i>

                        <strong>Main Admin account details are displayed here.</strong>
                        These details are not changed from this Shop Information form.
                    </div>

                    @if($shop->mainAdmin)

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <div class="admin-detail">
                                    <small>Owner Name</small>
                                    <strong>{{ $shop->mainAdmin->name ?: '—' }}</strong>
                                </div>

                            </div>

                            <div class="col-md-4 mb-3">

                                <div class="admin-detail">
                                    <small>Username</small>
                                    <strong>{{ $shop->mainAdmin->username ?: '—' }}</strong>
                                </div>

                            </div>

                            <div class="col-md-4 mb-3">

                                <div class="admin-detail">
                                    <small>Admin Email</small>
                                    <strong>{{ $shop->mainAdmin->email ?: '—' }}</strong>
                                </div>

                            </div>

                        </div>

                    @else

                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            No Main Admin is currently assigned to this shop.
                        </div>

                    @endif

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
                    class="btn btn-update-shop mb-2"
                    onclick="return confirm('Are you sure you want to update this shop information?')">

                <i class="fas fa-save mr-1"></i>
                Update Shop

            </button>

        </div>

    </form>

</div>

@endsection