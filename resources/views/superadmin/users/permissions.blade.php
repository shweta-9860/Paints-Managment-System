
@extends('superadmin.layouts.app')

@section('content')

<style>
    .permission-banner {
        background: linear-gradient(120deg, #073b50, #087e8b);
        color: #fff;
        border-radius: 18px;
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: 0 9px 22px rgba(7,59,80,.16);
    }

    .permission-card {
        background: #fff;
        border: 0;
        border-radius: 17px;
        box-shadow: 0 6px 22px rgba(31,45,61,.07);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .permission-card .card-header {
        background: #fff;
        border-bottom: 1px solid #edf1f5;
        padding: 18px 22px;
    }

    .permission-card .card-header h5 {
        color: #17384d;
        font-weight: 800;
        margin: 0;
    }

    .permission-card .card-body {
        padding: 23px;
    }

    .user-info-box {
        background: #eef7fc;
        border: 1px solid #dcecf5;
        border-radius: 12px;
        padding: 15px 18px;
        margin-bottom: 22px;
    }

    .info-label {
        color: #71889a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .info-value {
        color: #17384d;
        font-size: 13px;
        font-weight: 800;
    }

    .permission-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        background: #f5f9fc;
        border: 1px solid #e4edf4;
        border-radius: 12px;
        padding: 14px 17px;
        margin-bottom: 20px;
    }

    .permission-count {
        color: #087e8b;
        font-size: 22px;
        font-weight: 800;
    }

    .permission-count-label {
        color: #71889a;
        font-size: 11px;
        font-weight: 700;
    }

    .permission-item {
        display: flex;
        align-items: center;
        gap: 12px;
        height: 100%;
        min-height: 72px;
        padding: 13px 15px;
        background: #f8fbfe;
        border: 1px solid #e2ebf2;
        border-radius: 12px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .permission-item:hover {
        background: #eef8fc;
        border-color: #9bcbd9;
        transform: translateY(-2px);
        box-shadow: 0 5px 13px rgba(7,126,139,.08);
    }

    .permission-item.selected {
        background: #eaf7f5;
        border-color: #8bcfc0;
    }

    .permission-checkbox {
        width: 18px;
        height: 18px;
        accent-color: #087e8b;
        flex-shrink: 0;
        cursor: pointer;
    }

    .permission-icon {
        width: 39px;
        height: 39px;
        min-width: 39px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e4f1fb;
        color: #2476a5;
        font-size: 16px;
    }

    .permission-name {
        color: #25445a;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .permission-description {
        color: #8293a2;
        font-size: 10px;
    }

    .section-heading {
        color: #087e8b;
        font-size: 14px;
        font-weight: 800;
        margin: 24px 0 13px;
        padding-bottom: 10px;
        border-bottom: 1px solid #edf1f5;
    }

    .btn-permission-primary {
        background: linear-gradient(135deg,#087e9b,#07516e);
        border: 0;
        color: #fff;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 700;
    }

    .btn-permission-primary:hover {
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-permission-light {
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        padding: 8px 13px;
    }

    .permission-note {
        background: #fff8e8;
        border: 1px solid #f4e3b8;
        color: #856404;
        border-radius: 10px;
        padding: 13px 15px;
        font-size: 12px;
        margin-bottom: 20px;
    }
</style>

@php
    $moduleIcons = [
        'dashboard' => 'fa-tachometer-alt',
        'brands' => 'fa-tags',
        'categories' => 'fa-layer-group',
        'products' => 'fa-box',
        'customers' => 'fa-users',
        'inventory' => 'fa-warehouse',
        'stock_adjustments' => 'fa-sliders-h',
        'stock_counts' => 'fa-clipboard-check',
        'suppliers' => 'fa-truck',
        'purchases' => 'fa-shopping-cart',
        'paint_finishes' => 'fa-paint-brush',
        'colour_shades' => 'fa-palette',
        'colour_mixing' => 'fa-fill-drip',
        'pos' => 'fa-cash-register',
        'sales_returns' => 'fa-undo',
        'expenses' => 'fa-money-bill-wave',
        'accounting' => 'fa-calculator',
        'reports' => 'fa-chart-line',
        'contractors' => 'fa-hard-hat',
        'quotations' => 'fa-file-invoice',
        'paint_calculator' => 'fa-calculator',
    ];

    $moduleDescriptions = [
        'dashboard' => 'View business dashboard',
        'brands' => 'Manage paint brands',
        'categories' => 'Manage product categories',
        'products' => 'Manage products and pricing',
        'customers' => 'Customers, ledger and payments',
        'inventory' => 'View and manage stock',
        'stock_adjustments' => 'Manage stock adjustments',
        'stock_counts' => 'Manage physical stock counts',
        'suppliers' => 'Suppliers, ledger and payments',
        'purchases' => 'Purchase invoices and returns',
        'paint_finishes' => 'Manage paint finishes',
        'colour_shades' => 'Manage colour shades',
        'colour_mixing' => 'Manage colour mixing',
        'pos' => 'POS billing and invoice history',
        'sales_returns' => 'Manage sales returns',
        'expenses' => 'Manage business expenses',
        'accounting' => 'Cashbook and accounting',
        'reports' => 'Business reports and exports',
        'contractors' => 'Contractor and painter management',
        'quotations' => 'Manage customer quotations',
        'paint_calculator' => 'Paint quantity calculator',
    ];

    $selectedPermissions = old(
    'permissions',
    $assignedPermissions ?? $permissions ?? []
);

    $moduleGroups = [
        'Dashboard' => ['dashboard'],
        'Product Management' => ['brands', 'categories', 'products'],
        'Customer Management' => ['customers'],
        'Inventory Management' => ['inventory', 'stock_adjustments', 'stock_counts'],
        'Purchase & Supplier Management' => ['suppliers', 'purchases'],
        'Paint & Colour Management' => ['paint_finishes', 'colour_shades', 'colour_mixing'],
        'Sales Management' => ['pos', 'sales_returns', 'quotations'],
        'Finance & Reports' => ['expenses', 'accounting', 'reports'],
        'Other Modules' => ['contractors', 'paint_calculator'],
    ];
@endphp

<div class="permission-banner">
    <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div>
            <h3 class="font-weight-bold mb-2">
                <i class="fas fa-user-lock mr-2"></i>
                Module Permissions
            </h3>
            <p class="mb-0" style="color:rgba(255,255,255,.8)">
                Control which modules this Branch User can access.
            </p>
        </div>

        <div class="mt-3 mt-md-0" style="font-size:42px;opacity:.8">
            <i class="fas fa-shield-alt"></i>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="permission-card">

    <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
        <h5>
            <i class="fas fa-user-shield text-info mr-2"></i>
            User Access Configuration
        </h5>

        <a href="{{ route('superadmin.users.index') }}"
           class="btn btn-light border btn-permission-light mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Users
        </a>
    </div>

    <div class="card-body">

        <div class="user-info-box">
            <div class="row">
                <div class="col-md-3 mb-2 mb-md-0">
                    <div class="info-label">User Name</div>
                    <div class="info-value">{{ $user->name }}</div>
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <div class="info-label">Username</div>
                    <div class="info-value">{{ $user->username }}</div>
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <div class="info-label">Shop</div>
                    <div class="info-value">{{ $user->shop->shop_name ?? 'N/A' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="info-label">Branch</div>
                    <div class="info-value">{{ $user->branch->branch_name ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <div class="permission-note">
            <i class="fas fa-info-circle mr-1"></i>
            <strong>Important:</strong>
            Selecting a module grants access to that complete module, including its available pages and operations.
            Unselected modules will be blocked.
        </div>

        <form action="{{ route('superadmin.users.permissions.update', $user->id) }}"
              method="POST"
              id="permissionsForm">

            @csrf
            @method('PUT')

            <div class="permission-summary">
                <div>
                    <div class="permission-count" id="selectedPermissionCount">0</div>
                    <div class="permission-count-label">SELECTED MODULES</div>
                </div>

                <div>
                    <button type="button"
                            class="btn btn-outline-primary btn-permission-light mr-1"
                            id="selectAllPermissions">
                        <i class="fas fa-check-double mr-1"></i>
                        Select All
                    </button>

                    <button type="button"
                            class="btn btn-outline-secondary btn-permission-light"
                            id="clearAllPermissions">
                        <i class="fas fa-times mr-1"></i>
                        Clear All
                    </button>
                </div>
            </div>

            @foreach($moduleGroups as $groupTitle => $groupModules)

                <h6 class="section-heading">
                    <i class="fas fa-folder-open mr-2"></i>
                    {{ $groupTitle }}
                </h6>

                <div class="row">

                    @foreach($groupModules as $moduleKey)

                        @php
                            $moduleExists = is_array($modules)
                                ? (array_is_list($modules)
                                    ? in_array($moduleKey, $modules, true)
                                    : array_key_exists($moduleKey, $modules))
                                : false;

                            $moduleLabel = is_array($modules) && !array_is_list($modules)
                                ? ($modules[$moduleKey] ?? null)
                                : null;

                            $moduleLabel = $moduleLabel ?: ucwords(str_replace('_', ' ', $moduleKey));

                            $isChecked = in_array($moduleKey, $selectedPermissions, true);
                        @endphp

                        @if($moduleExists)
                            <div class="col-xl-4 col-md-6 mb-3">

                                <label class="permission-item {{ $isChecked ? 'selected' : '' }}">

                                    <input type="checkbox"
                                           class="permission-checkbox module-permission"
                                           name="permissions[]"
                                           value="{{ $moduleKey }}"
                                           {{ $isChecked ? 'checked' : '' }}>

                                    <span class="permission-icon">
                                        <i class="fas {{ $moduleIcons[$moduleKey] ?? 'fa-cube' }}"></i>
                                    </span>

                                    <span>
                                        <span class="permission-name d-block">
                                            {{ $moduleLabel }}
                                        </span>

                                        <span class="permission-description">
                                            {{ $moduleDescriptions[$moduleKey] ?? 'Access this module' }}
                                        </span>
                                    </span>

                                </label>

                            </div>
                        @endif

                    @endforeach

                </div>

            @endforeach

            <div class="d-flex justify-content-end flex-wrap mt-4 pt-3"
                 style="border-top:1px solid #edf1f5">

                <a href="{{ route('superadmin.users.index') }}"
                   class="btn btn-light border btn-permission-light mr-2 mb-2">
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-permission-primary mb-2">
                    <i class="fas fa-save mr-1"></i>
                    Save Permissions
                </button>

            </div>

        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const checkboxes = document.querySelectorAll('.module-permission');
        const countElement = document.getElementById('selectedPermissionCount');

        function updatePermissionCount() {
            let selectedCount = 0;

            checkboxes.forEach(function (checkbox) {
                const card = checkbox.closest('.permission-item');

                if (checkbox.checked) {
                    selectedCount++;
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
                }
            });

            countElement.textContent = selectedCount;
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updatePermissionCount);
        });

        document.getElementById('selectAllPermissions')
            .addEventListener('click', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = true;
                });

                updatePermissionCount();
            });

        document.getElementById('clearAllPermissions')
            .addEventListener('click', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = false;
                });

                updatePermissionCount();
            });

        updatePermissionCount();
    });
</script>

@endsection
