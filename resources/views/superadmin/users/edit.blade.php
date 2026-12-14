
@extends('superadmin.layouts.app')

@section('content')

<style>
    .user-edit-banner {
        background: linear-gradient(120deg, #073b50, #087e8b);
        color: #fff;
        border-radius: 18px;
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: 0 9px 22px rgba(7,59,80,.16);
    }

    .user-edit-card {
        background: #fff;
        border: 0;
        border-radius: 17px;
        box-shadow: 0 6px 22px rgba(31,45,61,.07);
        overflow: hidden;
    }

    .user-edit-card .card-header {
        background: #fff;
        border-bottom: 1px solid #edf1f5;
        padding: 18px 22px;
    }

    .user-edit-card .card-header h5 {
        color: #17384d;
        font-weight: 800;
        margin: 0;
    }

    .user-edit-card .card-body {
        padding: 25px;
    }

    .form-label-custom {
        font-size: 13px;
        font-weight: 700;
        color: #38546a;
        margin-bottom: 7px;
    }

    .form-control-custom {
        border: 1px solid #dce7f0;
        background: #f8fbfe;
        border-radius: 9px;
        min-height: 43px;
        font-size: 13px;
    }

    .form-control-custom:focus {
        border-color: #1689a3;
        box-shadow: 0 0 0 3px rgba(22,137,163,.1);
    }

    .form-section-title {
        color: #087e8b;
        font-size: 14px;
        font-weight: 800;
        border-bottom: 1px solid #edf1f5;
        padding-bottom: 11px;
        margin-bottom: 20px;
    }

    .btn-save-user {
        background: linear-gradient(135deg,#087e9b,#07516e);
        border: 0;
        color: #fff;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 700;
    }

    .btn-save-user:hover {
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-cancel-user {
        border-radius: 9px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 700;
    }

    .form-note {
        color: #8291a0;
        font-size: 11px;
        margin-top: 5px;
    }

    .required-star {
        color: #dc3545;
    }

    .account-info {
        background: #eef7fc;
        border: 1px solid #dcecf5;
        border-radius: 12px;
        padding: 15px 18px;
        margin-bottom: 22px;
    }

    .account-info-label {
        color: #71889a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .account-info-value {
        color: #17384d;
        font-size: 13px;
        font-weight: 800;
    }
</style>

<div class="user-edit-banner">
    <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div>
            <h3 class="font-weight-bold mb-2">
                <i class="fas fa-user-edit mr-2"></i>
                Edit Branch User
            </h3>
            <p class="mb-0" style="color:rgba(255,255,255,.8)">
                Update user information and assigned shop or branch.
            </p>
        </div>

        <div class="mt-3 mt-md-0"
             style="font-size:42px;opacity:.8">
            <i class="fas fa-user-shield"></i>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>
            <i class="fas fa-exclamation-circle mr-1"></i>
            Please correct the following errors:
        </strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="user-edit-card">

    <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
        <h5>
            <i class="fas fa-id-card text-info mr-2"></i>
            User Account Details
        </h5>

        @if($user->is_active)
            <span class="badge badge-success px-3 py-2">Active Account</span>
        @else
            <span class="badge badge-danger px-3 py-2">Inactive Account</span>
        @endif
    </div>

    <div class="card-body">

        {{-- Account Information --}}
        <div class="account-info">
            <div class="row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="account-info-label">User ID</div>
                    <div class="account-info-value">#{{ $user->id }}</div>
                </div>

                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="account-info-label">Account Role</div>
                    <div class="account-info-value">Branch User</div>
                </div>

                <div class="col-md-4">
                    <div class="account-info-label">Created On</div>
                    <div class="account-info-value">
                        {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('superadmin.users.update', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <h6 class="form-section-title">
                <i class="fas fa-user mr-2"></i>
                Personal Information
            </h6>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">
                        Full Name <span class="required-star">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control form-control-custom"
                           value="{{ old('name', $user->name) }}"
                           maxlength="255"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">
                        Username <span class="required-star">*</span>
                    </label>

                    <input type="text"
                           name="username"
                           class="form-control form-control-custom"
                           value="{{ old('username', $user->username) }}"
                           minlength="4"
                           maxlength="50"
                           pattern="[A-Za-z0-9_-]+"
                           autocomplete="off"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">
                        Email Address <span class="required-star">*</span>
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control form-control-custom"
                           value="{{ old('email', $user->email) }}"
                           maxlength="255"
                           required>
                </div>

            </div>

            <h6 class="form-section-title mt-4">
                <i class="fas fa-lock mr-2"></i>
                Change Password
            </h6>

            <div class="alert alert-info"
                 style="border-radius:10px;font-size:12px">
                <i class="fas fa-info-circle mr-2"></i>
                Leave the password fields blank if you do not want to change the current password.
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">New Password</label>

                    <div class="input-group">
                        <input type="password"
                               name="password"
                               id="editUserPassword"
                               class="form-control form-control-custom"
                               placeholder="Enter new password"
                               minlength="8"
                               autocomplete="new-password">

                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-light border"
                                    onclick="toggleEditPassword('editUserPassword', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Confirm New Password</label>

                    <div class="input-group">
                        <input type="password"
                               name="password_confirmation"
                               id="editUserPasswordConfirm"
                               class="form-control form-control-custom"
                               placeholder="Confirm new password"
                               minlength="8"
                               autocomplete="new-password">

                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-light border"
                                    onclick="toggleEditPassword('editUserPasswordConfirm', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <h6 class="form-section-title mt-4">
                <i class="fas fa-store mr-2"></i>
                Shop & Branch Assignment
            </h6>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">
                        Select Shop <span class="required-star">*</span>
                    </label>

                    <select name="shop_id"
                            id="editShopSelect"
                            class="form-control form-control-custom"
                            required>

                        <option value="">Select Shop</option>

                        @foreach($shops as $shop)
                            <option value="{{ $shop->id }}"
                                {{ (string) old('shop_id', $user->shop_id) === (string) $shop->id ? 'selected' : '' }}>
                                {{ $shop->shop_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">
                        Assign Branch <span class="required-star">*</span>
                    </label>

                    <select name="branch_id"
                            id="editBranchSelect"
                            class="form-control form-control-custom"
                            required>
                        <option value="">Select Shop First</option>
                    </select>

                    <div class="form-note">
                        Only active branches belonging to the selected shop are available.
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-end flex-wrap mt-4">

                <a href="{{ route('superadmin.users.index') }}"
                   class="btn btn-light border btn-cancel-user mr-2 mb-2">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-save-user mb-2">
                    <i class="fas fa-save mr-1"></i>
                    Update User
                </button>

            </div>

        </form>

    </div>
</div>

@php
    $editBranchData = $branches->map(function ($branch) {
        return [
            'id' => $branch->id,
            'shop_id' => $branch->shop_id,
            'name' => $branch->branch_name,
            'code' => $branch->branch_code,
        ];
    })->values();
@endphp

<script>
    const editUserBranches = @json($editBranchData);

    const editShopSelect = document.getElementById('editShopSelect');
    const editBranchSelect = document.getElementById('editBranchSelect');

    const oldEditBranchId = @json(old('branch_id', $user->branch_id));

    function loadEditBranches(shopId, selectedBranchId = '') {
        editBranchSelect.innerHTML = '';

        if (!shopId) {
            editBranchSelect.add(new Option('Select Shop First', ''));
            return;
        }

        editBranchSelect.add(new Option('Select Branch', ''));

        const matchingBranches = editUserBranches.filter(function (branch) {
            return String(branch.shop_id) === String(shopId);
        });

        matchingBranches.forEach(function (branch) {
            const label = branch.code
                ? branch.name + ' (' + branch.code + ')'
                : branch.name;

            const option = new Option(label, branch.id);

            if (String(branch.id) === String(selectedBranchId)) {
                option.selected = true;
            }

            editBranchSelect.add(option);
        });

        if (matchingBranches.length === 0) {
            editBranchSelect.innerHTML = '';
            editBranchSelect.add(new Option('No active branches available', ''));
        }
    }

    editShopSelect.addEventListener('change', function () {
        loadEditBranches(this.value);
    });

    document.addEventListener('DOMContentLoaded', function () {
        loadEditBranches(editShopSelect.value, oldEditBranchId);
    });

    function toggleEditPassword(inputId, button) {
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
