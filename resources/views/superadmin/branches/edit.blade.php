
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

    .form-control {
        min-height: 44px;
        border: 1px solid #dce5f0;
        border-radius: 9px;
        background: #f8fbff;
    }

    .form-control:focus {
        border-color: #3989c9;
        box-shadow: 0 0 0 .15rem rgba(57, 137, 201, .12);
        background: #fff;
    }

    .form-control:disabled {
        background: #edf2f7;
        color: #64748b;
        opacity: 1;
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

    .admin-info {
        background: #eef8f3;
        border: 1px solid #d4eadf;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
    }

    .admin-info-heading {
        color: #236747;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .admin-detail {
        background: #fff;
        border: 1px solid #dcebe3;
        border-radius: 11px;
        padding: 13px 15px;
        min-height: 64px;
        margin-bottom: 12px;
    }

    .admin-detail:last-child {
        margin-bottom: 0;
    }

    .admin-detail-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #87939b;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .admin-detail-value {
        color: #29483b;
        font-weight: 700;
        font-size: 14px;
        word-break: break-word;
    }
</style>

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="branch-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3>
                    <i class="fas fa-edit mr-2"></i>
                    Edit Branch
                </h3>
                <p>Update branch information and view administrator account details.</p>
            </div>

            <a href="{{ route('superadmin.branches.index') }}"
               class="btn btn-light">
                <i class="fas fa-arrow-left mr-1"></i>
                Back to Branches
            </a>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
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

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="card branch-card">

        <div class="card-header">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-code-branch text-primary mr-2"></i>
                Branch Information
            </h5>

            <small class="text-muted">
                Update branch details and view its administrator account information.
            </small>
        </div>

        <div class="card-body">

            <form action="{{ route('superadmin.branches.update', $branch->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- SHOP & BRANCH DETAILS --}}
                <h6 class="section-title">
                    <i class="fas fa-building mr-2"></i>
                    Shop & Branch Details
                </h6>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Shop Name</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $branch->shop->shop_name ?? 'N/A' }}"
                               disabled>

                        <small class="text-muted">
                            Branch cannot be moved to another shop.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Branch ID</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $branch->id }}"
                               disabled>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Branch Name <span class="required-star">*</span>
                        </label>

                        <input type="text"
                               name="branch_name"
                               class="form-control @error('branch_name') is-invalid @enderror"
                               value="{{ old('branch_name', $branch->branch_name) }}"
                               maxlength="255"
                               placeholder="Enter branch name"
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
                               value="{{ old('branch_code', $branch->branch_code) }}"
                               maxlength="50"
                               placeholder="Enter branch code"
                               required>

                        <small class="text-muted">
                            Unique code within this shop.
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
                               value="{{ old('phone', $branch->phone) }}"
                               maxlength="10"
                               inputmode="numeric"
                               placeholder="10 digit mobile number">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- BRANCH ADDRESS --}}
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
                                  placeholder="Enter complete branch address">{{ old('address', $branch->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">City</label>

                        <input type="text"
                               name="city"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city', $branch->city) }}"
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
                               value="{{ old('state', $branch->state) }}"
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
                               value="{{ old('pincode', $branch->pincode) }}"
                               maxlength="6"
                               inputmode="numeric"
                               placeholder="6 digit pincode">

                        @error('pincode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- BRANCH ADMIN ACCOUNT DETAILS --}}
                <h6 class="section-title mt-4">
                    <i class="fas fa-user-shield mr-2"></i>
                    Branch Admin Account Details
                </h6>

                <div class="admin-info">

                    <div class="admin-info-heading">
                        <i class="fas fa-info-circle mr-1"></i>
                        Branch Admin account details are displayed here.
                        These details are not changed from this Branch Information form.
                    </div>

                    @if ($branchAdmin)

                        <div class="admin-detail">
                            <span class="admin-detail-label">
                                Admin Name
                            </span>

                            <div class="admin-detail-value">
                                {{ $branchAdmin->name }}
                            </div>
                        </div>

                        <div class="admin-detail">
                            <span class="admin-detail-label">
                                Username
                            </span>

                            <div class="admin-detail-value">
                                {{ $branchAdmin->username }}
                            </div>
                        </div>

                        <div class="admin-detail">
                            <span class="admin-detail-label">
                                Admin Email
                            </span>

                            <div class="admin-detail-value">
                                {{ $branchAdmin->email ?: 'Not provided' }}
                            </div>
                        </div>

                    @else

                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            No Branch Admin account is currently assigned to this branch.
                        </div>

                    @endif

                </div>

                {{-- FORM BUTTONS --}}
                <div class="d-flex justify-content-end flex-wrap mt-4">

                    <a href="{{ route('superadmin.branches.index') }}"
                       class="btn btn-light mr-2 mb-2">
                        <i class="fas fa-times mr-1"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary mb-2">
                        <i class="fas fa-save mr-1"></i>
                        Update Branch
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
