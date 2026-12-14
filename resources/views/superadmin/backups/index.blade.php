@extends('superadmin.layouts.app')

@section('title', 'Backup & Restore | Super Admin')

@section('content')

@php
    $completedCount = $backups->getCollection()
        ->where('status', 'completed')->count();

    $failedCount = $backups->getCollection()
        ->where('status', 'failed')->count();
@endphp

<div class="container-fluid backup-page">

    {{-- HERO --}}
    <div class="backup-hero mb-4">
        <div class="hero-decoration hero-decoration-one"></div>
        <div class="hero-decoration hero-decoration-two"></div>

        <div class="row align-items-center position-relative">
            <div class="col-md-9">
                <div class="hero-kicker">
                    <i class="fas fa-database mr-2"></i>
                    ZAPPAINTPRO SYSTEM SECURITY
                </div>

                <h2>Backup & Restore Center</h2>

                <p>
                    Securely protect your complete ZapPaintPro system,
                    shops, branches and business data.
                </p>

                <div class="hero-tags mt-3">
                    <span><i class="fas fa-shield-alt mr-1"></i> System Protection</span>
                    <span><i class="fas fa-lock mr-1"></i> AES-256 Encryption</span>
                </div>
            </div>

            <div class="col-md-3 d-none d-md-flex justify-content-end">
                <div class="hero-icon">
                    <i class="fas fa-server"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success custom-alert alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger custom-alert alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger custom-alert">
            <ul class="mb-0 pl-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KPI CARDS --}}
    <div class="row mb-3">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-total">
                <div class="metric-top">
                    <span class="metric-tag">TOTAL BACKUPS</span>
                    <div class="metric-icon icon-orange">
                        <i class="fas fa-database"></i>
                    </div>
                </div>
                <div class="metric-number">{{ number_format($totalBackups) }}</div>
                <div class="metric-label">Backup Records</div>
                <div class="metric-foot">All recorded backup operations</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-completed">
                <div class="metric-top">
                    <span class="metric-tag">SUCCESSFUL</span>
                    <div class="metric-icon icon-green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="metric-number">{{ number_format($completedCount) }}</div>
                <div class="metric-label">Completed Backups</div>
                <div class="metric-foot">Successful backups on this page</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-failed">
                <div class="metric-top">
                    <span class="metric-tag">FAILED OPERATIONS</span>
                    <div class="metric-icon icon-red">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                </div>
                <div class="metric-number">{{ number_format($failedCount) }}</div>
                <div class="metric-label">Failed Backups</div>
                <div class="metric-foot">Failed operations on this page</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-security">
                <div class="metric-top">
                    <span class="metric-tag">DATA SECURITY</span>
                    <div class="metric-icon icon-blue">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
                <div class="metric-number">AES-256</div>
                <div class="metric-label">ZIP Encryption</div>
                <div class="metric-foot">Configured archive encryption</div>
            </div>
        </div>

    </div>

    {{-- OPERATIONS --}}
    <div class="row">

        {{-- CREATE BACKUP --}}
        <div class="col-lg-6 mb-4">
            <div class="operation-card h-100">

                <div class="operation-header">
                    <div class="operation-icon create-icon">
                        <i class="fas fa-file-archive"></i>
                    </div>
                    <div>
                        <h5>Create System Backup</h5>
                        <p>Create full or selected data backup</p>
                    </div>
                </div>

                <div class="operation-body">

                    <p class="operation-description">
                        Create an encrypted backup of the complete system
                        or selected Shop or Branch business data.
                    </p>

                    <div class="backup-info info-blue">
                        <div class="info-title">
                            <i class="fas fa-shield-alt mr-1"></i>
                            Secure Backup Protection
                        </div>
                        <div>
                            All backup archives are protected using the
                            configured Super Admin backup password and
                            AES-256 ZIP encryption.
                        </div>
                    </div>

                    <form action="{{ route('superadmin.backups.store') }}"
                          method="POST"
                          id="backupCreateForm"
                          onsubmit="return confirmBackupCreation();">

                        @csrf

                        <div class="form-group mb-3">
                            <label class="backup-form-label">
                                <i class="fas fa-layer-group mr-1"></i>
                                Select Backup Type
                            </label>

                            <select name="scope_type"
                                    id="backupScopeType"
                                    class="form-control backup-select"
                                    required>

                                <option value="full"
                                    {{ old('scope_type', 'full') == 'full' ? 'selected' : '' }}>
                                    Full System Backup
                                </option>

                                <option value="shop"
                                    {{ old('scope_type') == 'shop' ? 'selected' : '' }}>
                                    Shop-wise Backup
                                </option>

                                <option value="branch"
                                    {{ old('scope_type') == 'branch' ? 'selected' : '' }}>
                                    Branch-wise Backup
                                </option>

                                <option value="user" disabled>
                                    User-wise Backup (Coming Soon)
                                </option>

                            </select>
                        </div>

                        {{-- SHOP SELECT --}}
                        <div class="form-group mb-3 backup-scope-field"
                             id="shopBackupField"
                             style="display:none;">

                            <label class="backup-form-label">
                                <i class="fas fa-store mr-1"></i>
                                Select Shop
                            </label>

                            <select id="shopBackupSelect"
                                    class="form-control backup-select"
                                    disabled>

                                <option value="">Choose Shop</option>

                                @isset($shops)
                                    @foreach($shops as $shop)
                                        <option value="{{ $shop->id }}"
                                            {{ old('scope_id') == $shop->id && old('scope_type') == 'shop' ? 'selected' : '' }}>
                                            {{ $shop->shop_name }}
                                        </option>
                                    @endforeach
                                @endisset

                            </select>
                        </div>

                        {{-- BRANCH SELECT --}}
                        <div class="form-group mb-3 backup-scope-field"
                             id="branchBackupField"
                             style="display:none;">

                            <label class="backup-form-label">
                                <i class="fas fa-code-branch mr-1"></i>
                                Select Branch
                            </label>

                            <select id="branchBackupSelect"
                                    class="form-control backup-select"
                                    disabled>

                                <option value="">Choose Branch</option>

                                @isset($branches)
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('scope_id') == $branch->id && old('scope_type') == 'branch' ? 'selected' : '' }}>
                                            {{ $branch->branch_name ?? $branch->name ?? $branch->branch_code ?? ('Branch #' . $branch->id) }}
                                        </option>
                                    @endforeach
                                @endisset

                            </select>
                        </div>

                        {{-- USER SELECT --}}
                        <div class="form-group mb-3 backup-scope-field"
                             id="userBackupField"
                             style="display:none;">

                            <label class="backup-form-label">
                                <i class="fas fa-user mr-1"></i>
                                Logged-in Super Admin
                            </label>

                            <select id="userBackupSelect"
                                    class="form-control backup-select"
                                    disabled>

                                @if(isset($loggedInUser))
                                    <option value="{{ $loggedInUser->id }}" selected>
                                        {{ $loggedInUser->name ?? $loggedInUser->username ?? 'Logged-in Super Admin' }}
                                    </option>
                                @endif

                            </select>

                            <small class="text-muted">
                                User-wise backup will be available after Business User record mapping is completed.
                            </small>
                        </div>

                        <input type="hidden"
                               name="scope_id"
                               id="backupScopeId"
                               value="">

                        <div class="backup-scope-note mb-3" id="backupScopeNote">
                            <i class="fas fa-info-circle mr-1"></i>
                            Complete database and supported local uploads
                            will be included in this backup.
                        </div>

                        <button type="submit"
                                class="backup-btn btn-create"
                                id="createBackupButton">

                            <i class="fas fa-database mr-2"></i>
                            Create Full System Backup
                        </button>

                    </form>

                </div>
            </div>
        </div>

        {{-- RESTORE --}}
        <div class="col-lg-6 mb-4">
            <div class="operation-card h-100">

                <div class="operation-header">
                    <div class="operation-icon restore-icon">
                        <i class="fas fa-rotate-left"></i>
                    </div>
                    <div>
                        <h5>Restore System Backup</h5>
                        <p>Restore a verified Full System Backup</p>
                    </div>
                </div>

                <div class="operation-body">

                    <p class="operation-description">
                        Restore a previously created Full System Backup
                        to the live database and merge its supported
                        local storage files.
                    </p>

                    <div class="backup-info info-red">
                        <div class="info-title">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Critical Live Database Operation
                        </div>
                        <div>
                            The selected backup will replace the current
                            live database. An automatic safety backup
                            must complete before the restore begins.
                            Other users should stop working during this operation.
                        </div>
                    </div>

                    <form action="{{ route('superadmin.backups.restore') }}"
                          method="POST"
                          id="restoreBackupForm"
                          onsubmit="return confirmLiveRestore();">

                        @csrf

                        <div class="form-group mb-3">
                            <label class="backup-form-label">
                                <i class="fas fa-file-archive mr-1"></i>
                                Select Full System Backup
                            </label>

                            <select name="backup_id"
                                    id="restoreBackupId"
                                    class="form-control backup-select"
                                    required>

                                <option value="">Choose a completed Full Backup</option>

                                @forelse($restoreBackups ?? [] as $restoreBackup)
                                    <option value="{{ $restoreBackup->id }}"
                                        {{ old('backup_id') == $restoreBackup->id ? 'selected' : '' }}>
                                        #{{ $restoreBackup->id }}
                                        - {{ $restoreBackup->file_name }}
                                        - {{ optional($restoreBackup->created_at)->format('d-m-Y h:i A') }}
                                        - {{ number_format(($restoreBackup->file_size ?? 0) / 1024, 2) }} KB
                                    </option>
                                @empty
                                    <option value="" disabled>
                                        No completed Full System Backup available
                                    </option>
                                @endforelse

                            </select>

                            <small class="text-muted">
                                Only completed Full System Backups are available.
                                Shop-wise and Branch-wise backups cannot be restored here.
                            </small>
                        </div>

                        <div class="restore-safety-note mb-3">
                            <div class="restore-safety-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <strong>Automatic Safety Backup</strong>
                                <p>
                                    A new Full System Backup of the current
                                    system will be created before importing
                                    the selected backup.
                                </p>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="backup-form-label">
                                Type the confirmation phrase
                            </label>

                            <input type="text"
                                   name="restore_confirmation"
                                   id="restoreConfirmation"
                                   class="form-control backup-select"
                                   placeholder="RESTORE LIVE DATABASE"
                                   autocomplete="off"
                                   required>

                            <small class="text-muted">
                                Enter exactly:
                                <strong>RESTORE LIVE DATABASE</strong>
                            </small>
                        </div>

                        <div class="restore-acknowledgement mb-3">
                            <label class="restore-check-label">
                                <input type="checkbox"
                                       name="restore_acknowledgement"
                                       value="1"
                                       required>

                                <span>
                                    I understand that the selected backup
                                    will overwrite the current live database.
                                    I confirm that users have stopped working
                                    and that an automatic safety backup is required.
                                </span>
                            </label>
                        </div>

                        <button type="submit"
                                class="backup-btn btn-restore"
                                id="restoreBackupButton"
                                {{ ($restoreBackups ?? collect())->isEmpty() ? 'disabled' : '' }}>

                            <i class="fas fa-rotate-left mr-2"></i>
                            Restore Live Database
                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>

    {{-- BACKUP HISTORY --}}
    <div class="history-card">

        <div class="history-header">
            <div>
                <h5>
                    <span class="history-icon">
                        <i class="fas fa-clock-rotate-left"></i>
                    </span>
                    Backup History
                </h5>
                <p>View, download and manage your system backup archives.</p>
            </div>

            <span class="history-count">
                <i class="fas fa-database mr-2"></i>
                {{ number_format($totalBackups) }} Records
            </span>
        </div>

        <div class="table-responsive">
            <table class="table backup-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>BACKUP NAME</th>
                        <th>SCOPE</th>
                        <th>DATE & TIME</th>
                        <th>FILE SIZE</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($backups as $backup)
                        <tr>

                            <td>
                                <span class="row-number">
                                    {{ $backups->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="backup-file-icon">
                                        <i class="fas fa-file-zipper"></i>
                                    </div>
                                    <div class="backup-name">
                                        {{ $backup->file_name ?? 'Backup #' . $backup->id }}
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="scope-badge">
                                    {{ ucfirst($backup->scope_type) }}
                                </span>
                                <div class="small text-muted mt-1">
                                    {{ $backup->scope_label ?? 'System Backup' }}
                                </div>
                            </td>

                            <td>
                                @if($backup->created_at)
                                    <div class="backup-date">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ $backup->created_at->format('d-m-Y') }}
                                    </div>
                                    <div class="backup-date mt-1">
                                        <i class="far fa-clock mr-1"></i>
                                        {{ $backup->created_at->format('h:i A') }}
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="backup-size">
                                    {{ number_format(($backup->file_size ?? 0) / 1024, 2) }} KB
                                </span>
                            </td>

                            <td>
                                @if($backup->status === 'completed')
                                    <span class="status-badge status-completed">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Completed
                                    </span>
                                @elseif($backup->status === 'processing')
                                    <span class="status-badge status-processing">
                                        <i class="fas fa-spinner mr-1"></i>
                                        Processing
                                    </span>
                                @else
                                    <span class="status-badge status-failed">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Failed
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($backup->status === 'completed')
                                    <a href="{{ route('superadmin.backups.download', $backup->id) }}"
                                       class="download-btn">
                                        <i class="fas fa-download mr-1"></i>
                                        Download
                                    </a>
                                @else
                                    <span class="text-muted small">
                                        <i class="fas fa-ban mr-1"></i>
                                        Unavailable
                                    </span>
                                @endif

                                <form action="{{ route('superadmin.backups.destroy', $backup->id) }}"
                                      method="POST"
                                      class="delete-form"
                                      onsubmit="return confirm('Permanently delete this backup archive and its history record?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-backup">
                                <div class="empty-backup-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <div class="empty-backup-title">
                                    No System Backups Found
                                </div>
                                <div class="small mt-2">
                                    Create your first Full System Backup to get started.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($backups->hasPages())
            <div class="p-3">
                {{ $backups->links() }}
            </div>
        @endif

    </div>

    {{-- FOOTER --}}
    <div class="footer-note mt-3">
        <i class="fas fa-shield-alt"></i>
        <span>
            Always maintain a verified backup before performing major
            system updates or database restoration.
        </span>
    </div>

</div>

<style>
.backup-page {
    --primary: #1677F2;
    --ink: #263b50;
    color: var(--ink);
    padding-bottom: 25px;
}

/* HERO */
.backup-hero {
    position: relative;
    overflow: hidden;
    padding: 29px 31px;
    border-radius: 20px;
    color: #fff;
    background: linear-gradient(115deg, #082F52 0%, #075B83 55%, #0B7894 100%);
    box-shadow: 0 10px 25px rgba(8,65,105,.17);
}

.backup-hero:before,
.backup-hero:after {
    content: '';
    position: absolute;
    border: 1px solid rgba(255,255,255,.13);
    border-radius: 50%;
    pointer-events: none;
}

.backup-hero:before {
    width: 270px;
    height: 270px;
    right: 100px;
    top: -190px;
}

.backup-hero:after {
    width: 350px;
    height: 350px;
    right: -100px;
    bottom: -270px;
}

.hero-decoration {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.045);
    pointer-events: none;
}

.hero-decoration-one {
    width: 130px;
    height: 130px;
    right: 28%;
    bottom: -90px;
}

.hero-decoration-two {
    width: 70px;
    height: 70px;
    right: 38%;
    top: -45px;
}

.backup-hero .row {
    z-index: 1;
}

.hero-kicker {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.6px;
    color: #b9e5f4;
}

.backup-hero h2 {
    font-size: 25px;
    font-weight: 800;
    margin: 9px 0 6px;
    color: #fff;
}

.backup-hero p {
    font-size: 12px;
    color: #d3e9f3;
    margin: 0;
}

.hero-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.hero-tags span {
    display: inline-flex;
    align-items: center;
    padding: 8px 13px;
    border-radius: 30px;
    border: 1px solid rgba(255,255,255,.2);
    background: rgba(255,255,255,.10);
    color: #fff;
    font-size: 10px;
    font-weight: 700;
}

.hero-icon {
    width: 70px;
    height: 70px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 29px;
    color: #fff;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(0,0,0,.12);
}

/* KPI */
.metric-card {
    position: relative;
    overflow: hidden;
    min-height: 137px;
    height: 100%;
    padding: 18px 19px;
    border-radius: 17px;
    border: 1px solid rgba(255,255,255,.9);
    box-shadow: 0 5px 12px rgba(35,65,85,.055),
                0 10px 22px rgba(35,65,85,.045),
                inset 0 1px 0 rgba(255,255,255,.9);
    transition: all .25s ease;
}

.metric-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(35,65,85,.10);
}

.metric-card:before,
.metric-card:after {
    content: '';
    position: absolute;
    border: 12px solid rgba(255,255,255,.42);
    border-radius: 50%;
    pointer-events: none;
}

.metric-card:before {
    width: 105px;
    height: 105px;
    top: -56px;
    right: -28px;
}

.metric-card:after {
    width: 65px;
    height: 65px;
    bottom: -43px;
    right: -13px;
    border-width: 9px;
}

.metric-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.metric-tag {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .65px;
    color: #657b8b;
}

.metric-icon {
    width: 43px;
    height: 43px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,.75);
    font-size: 16px;
}

.icon-orange { color: #e58a42; }
.icon-green { color: #269b67; }
.icon-red { color: #df6262; }
.icon-blue { color: #4789d2; }

.metric-number {
    position: relative;
    z-index: 1;
    margin-top: 11px;
    font-size: 25px;
    font-weight: 800;
    color: #263f52;
}

.metric-label {
    position: relative;
    z-index: 1;
    margin-top: 5px;
    font-size: 10px;
    font-weight: 800;
    color: #536e7d;
}

.metric-foot {
    position: relative;
    z-index: 1;
    margin-top: 5px;
    font-size: 9px;
    color: #8298a5;
}

.metric-total { background: linear-gradient(135deg,#fff8ed,#ffebd9); }
.metric-completed { background: linear-gradient(135deg,#effaf3,#def3e6); }
.metric-failed { background: linear-gradient(135deg,#fff3f2,#ffe6e5); }
.metric-security { background: linear-gradient(135deg,#f0f6ff,#e1edff); }

/* ALERTS */
.custom-alert {
    border-radius: 12px;
    padding: 14px 17px;
    font-size: 12px;
}

/* OPERATIONS */
.operation-card {
    background: #fff;
    border: 1px solid #e5edf7;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 6px 17px rgba(30,70,110,.055);
    transition: all .25s ease;
}

.operation-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 25px rgba(30,70,110,.09);
}

.operation-header {
    display: flex;
    align-items: center;
    padding: 21px 22px;
    border-bottom: 1px solid #edf2f8;
    background: linear-gradient(180deg,#f8fbff,#fff);
}

.operation-icon {
    width: 49px;
    height: 49px;
    min-width: 49px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 14px;
    font-size: 20px;
}

.create-icon {
    background: linear-gradient(135deg,#e5f1ff,#d5e8ff);
    color: #1677f2;
}

.restore-icon {
    background: linear-gradient(135deg,#fff0e9,#ffe2d8);
    color: #e46b48;
}

.operation-header h5 {
    margin: 0;
    color: #24435e;
    font-size: 14px;
    font-weight: 800;
}

.operation-header p {
    margin: 5px 0 0;
    color: #8b9daf;
    font-size: 10px;
}

.operation-body {
    padding: 22px;
}

.operation-description {
    color: #718596;
    font-size: 11px;
    line-height: 1.8;
    margin-bottom: 16px;
}

/* INFO */
.backup-info {
    padding: 14px 15px;
    border-radius: 11px;
    font-size: 10px;
    line-height: 1.7;
    margin: 16px 0 19px;
}

.info-blue {
    background: #eef6ff;
    color: #3c6f9e;
    border-left: 4px solid #1677f2;
}

.info-red {
    background: #fff3ef;
    color: #b9674f;
    border-left: 4px solid #e77b55;
}

.info-title {
    font-weight: 800;
    margin-bottom: 3px;
}

/* BACKUP FORM */
.backup-form-label {
    display: block;
    color: #405c75;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 8px;
}

.backup-select {
    height: 43px;
    border: 1px solid #dce7f2;
    border-radius: 9px;
    color: #405c75;
    font-size: 11px;
    font-weight: 600;
    box-shadow: none;
}

.backup-select:focus {
    border-color: #1677f2;
    box-shadow: 0 0 0 3px rgba(22,119,242,.10);
}

.backup-scope-note {
    padding: 11px 13px;
    background: #f5f9ff;
    border: 1px solid #e2edf9;
    border-radius: 9px;
    color: #64809a;
    font-size: 10px;
    line-height: 1.7;
}

/* RESTORE SAFETY */
.restore-safety-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 13px 14px;
    border-radius: 11px;
    background: #effaf4;
    border: 1px solid #d8efdf;
}

.restore-safety-icon {
    width: 35px;
    height: 35px;
    min-width: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #d9f3e3;
    color: #269b67;
    font-size: 15px;
}

.restore-safety-note strong {
    display: block;
    color: #28754d;
    font-size: 11px;
    font-weight: 800;
}

.restore-safety-note p {
    margin: 4px 0 0;
    color: #648875;
    font-size: 10px;
    line-height: 1.7;
}

.restore-acknowledgement {
    padding: 12px 13px;
    border: 1px solid #f2d8d3;
    border-radius: 10px;
    background: #fff8f6;
}

.restore-check-label {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin: 0;
    color: #865b52;
    font-size: 10px;
    line-height: 1.7;
    font-weight: 600;
    cursor: pointer;
}

.restore-check-label input {
    margin-top: 3px;
    flex-shrink: 0;
}

/* BUTTONS */
.backup-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 10px;
    padding: 11px 19px;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: all .25s ease;
    box-shadow: 0 5px 12px rgba(30,80,130,.13);
}

.backup-btn:hover {
    transform: translateY(-2px);
}

.btn-create {
    color: #fff;
    background: linear-gradient(135deg,#1677f2,#075bba);
}

.btn-create:hover {
    color: #fff;
}

.btn-restore {
    color: #fff;
    background: linear-gradient(135deg,#e87555,#d95757);
}

.btn-restore:hover {
    color: #fff;
}

.btn-restore:disabled {
    opacity: .55;
    cursor: not-allowed;
    transform: none;
}

/* HISTORY */
.history-card {
    background: #fff;
    border: 1px solid #e5edf7;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(30,70,110,.055);
}

.history-header {
    padding: 20px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 1px solid #eaf0f7;
}

.history-header h5 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    color: #25435e;
    font-size: 15px;
    font-weight: 800;
}

.history-header p {
    margin: 6px 0 0;
    color: #8a9caf;
    font-size: 10px;
}

.history-icon {
    width: 37px;
    height: 37px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #eaf3ff;
    color: #1677f2;
}

.history-count {
    padding: 8px 13px;
    border-radius: 30px;
    background: #edf5ff;
    color: #176bc2;
    font-size: 10px;
    font-weight: 800;
}

/* TABLE */
.backup-table {
    width: 100%;
    margin: 0;
}

.backup-table thead th {
    background: #eff6ff;
    border: 0;
    border-bottom: 1px solid #dfeafa;
    padding: 14px 15px;
    white-space: nowrap;
    color: #66819b;
    font-size: 9px;
    letter-spacing: .65px;
    font-weight: 800;
}

.backup-table tbody td {
    border-top: 1px solid #edf2f8;
    padding: 15px;
    vertical-align: middle;
    font-size: 11px;
    color: #526b80;
}

.backup-table tbody tr:hover {
    background: #f7faff;
}

.row-number {
    color: #67829b;
    font-weight: 800;
}

.backup-file-icon {
    width: 35px;
    height: 35px;
    min-width: 35px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #eaf3ff;
    color: #287bd0;
    margin-right: 10px;
}

.backup-name {
    font-size: 11px;
    font-weight: 800;
    color: #344e65;
    word-break: break-word;
}

.backup-date,
.backup-size {
    font-size: 10px;
    color: #6d8295;
    white-space: nowrap;
}

.backup-size {
    font-weight: 700;
}

.scope-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    background: #edf5ff;
    color: #176bc2;
    font-size: 9px;
    font-weight: 800;
}

/* STATUS */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.status-completed { background: #e8f7ed; color: #21965a; }
.status-failed { background: #ffebeb; color: #d84f55; }
.status-processing { background: #fff5df; color: #b78120; }

/* ACTIONS */
.download-btn,
.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    padding: 8px 11px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.download-btn {
    border: 1px solid #cfe2fb;
    background: #edf5ff;
    color: #176bc2;
}

.download-btn:hover {
    background: #dcecff;
    color: #0756a8;
    text-decoration: none;
}

.delete-form {
    display: inline-block;
    margin-left: 5px;
}

.delete-btn {
    border: 1px solid #f2d4d4;
    background: #fff3f2;
    color: #d14e55;
    cursor: pointer;
}

.delete-btn:hover {
    background: #ffe5e3;
    color: #b9323a;
}

/* EMPTY */
.empty-backup {
    padding: 45px 15px !important;
    text-align: center;
    color: #91a2b3 !important;
}

.empty-backup-icon {
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    border-radius: 19px;
    background: #eaf3ff;
    color: #287bd0;
    font-size: 24px;
}

.empty-backup-title {
    color: #405b73;
    font-size: 13px;
    font-weight: 800;
}

/* FOOTER */
.footer-note {
    display: flex;
    align-items: center;
    padding: 14px 17px;
    background: #eef6ff;
    border: 1px solid #dceafa;
    border-radius: 11px;
    color: #47749d;
    font-size: 10px;
    font-weight: 700;
}

.footer-note i {
    font-size: 16px;
    color: #1677f2;
    margin-right: 11px;
}

@media(max-width:767px) {
    .backup-hero { padding: 22px 19px; }
    .backup-hero h2 { font-size: 21px; }
    .metric-card { min-height: 130px; padding: 15px; }

    .operation-header,
    .operation-body,
    .history-header {
        padding: 16px;
    }

    .footer-note { align-items: flex-start; }
    .delete-form { margin-left: 0; margin-top: 6px; }
}

@media(max-width:480px) {
    .backup-btn { width: 100%; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const scopeType = document.getElementById('backupScopeType');
    const scopeId = document.getElementById('backupScopeId');

    const shopField = document.getElementById('shopBackupField');
    const branchField = document.getElementById('branchBackupField');

    const shopSelect = document.getElementById('shopBackupSelect');
    const branchSelect = document.getElementById('branchBackupSelect');

    const scopeNote = document.getElementById('backupScopeNote');
    const createButton = document.getElementById('createBackupButton');

    function updateBackupScope() {

        const selectedScope = scopeType.value;

        shopField.style.display = 'none';
        branchField.style.display = 'none';

        shopSelect.disabled = true;
        branchSelect.disabled = true;

        shopSelect.removeAttribute('name');
        branchSelect.removeAttribute('name');

        scopeId.value = '';
        scopeId.setAttribute('name', 'scope_id');

        createButton.disabled = false;

        if (selectedScope === 'full') {

            scopeNote.innerHTML =
                '<i class="fas fa-info-circle mr-1"></i> Complete database and supported local uploads will be included in this backup.';

            createButton.innerHTML =
                '<i class="fas fa-database mr-2"></i> Create Full System Backup';

        } else if (selectedScope === 'shop') {

            shopField.style.display = 'block';
            shopSelect.disabled = false;
            shopSelect.setAttribute('name', 'scope_id');

            scopeId.removeAttribute('name');

            scopeNote.innerHTML =
                '<i class="fas fa-store mr-1"></i> Backup will include the selected shop and its related database records. Local uploads are not included in this scoped backup.';

            createButton.innerHTML =
                '<i class="fas fa-store mr-2"></i> Create Shop Backup';

        } else if (selectedScope === 'branch') {

            branchField.style.display = 'block';
            branchSelect.disabled = false;
            branchSelect.setAttribute('name', 'scope_id');

            scopeId.removeAttribute('name');

            scopeNote.innerHTML =
                '<i class="fas fa-code-branch mr-1"></i> Backup will include the selected branch and its related database records. Local uploads are not included in this scoped backup.';

            createButton.innerHTML =
                '<i class="fas fa-code-branch mr-2"></i> Create Branch Backup';

        } else {

            scopeNote.innerHTML =
                '<i class="fas fa-info-circle mr-1"></i> User-wise backup is currently unavailable.';

            createButton.disabled = true;

            createButton.innerHTML =
                '<i class="fas fa-lock mr-2"></i> User Backup Coming Soon';
        }
    }

    scopeType.addEventListener('change', updateBackupScope);

    shopSelect.addEventListener('change', function () {
        scopeId.value = '';
    });

    branchSelect.addEventListener('change', function () {
        scopeId.value = '';
    });

    updateBackupScope();

    const oldScope = @json(old('scope_type', 'full'));
    const oldScopeId = @json(old('scope_id'));

    if (oldScope === 'shop') {
        shopSelect.value = oldScopeId || '';
    } else if (oldScope === 'branch') {
        branchSelect.value = oldScopeId || '';
    }

});

function confirmBackupCreation() {

    const scopeType = document.getElementById('backupScopeType').value;

    let selectedId = '';

    if (scopeType === 'shop') {
        selectedId = document.getElementById('shopBackupSelect').value;
    } else if (scopeType === 'branch') {
        selectedId = document.getElementById('branchBackupSelect').value;
    } else if (scopeType === 'user') {
        alert('User-wise backup is currently unavailable.');
        return false;
    }

    if (scopeType !== 'full' && !selectedId) {
        alert('Please select a ' + scopeType + ' before creating the backup.');
        return false;
    }

    let message = 'Create a new Full System Backup? This operation may take some time.';

    if (scopeType === 'shop') {
        message = 'Create a backup for the selected Shop?';
    } else if (scopeType === 'branch') {
        message = 'Create a backup for the selected Branch?';
    }

    return confirm(message);
}

function confirmLiveRestore() {

    const backupId = document.getElementById('restoreBackupId').value;
    const confirmation = document.getElementById('restoreConfirmation').value;
    const acknowledgement = document.querySelector(
        '#restoreBackupForm input[name="restore_acknowledgement"]'
    );

    if (!backupId) {
        alert('Please select a completed Full System Backup.');
        return false;
    }

    if (confirmation !== 'RESTORE LIVE DATABASE') {
        alert('Please type exactly: RESTORE LIVE DATABASE');
        return false;
    }

    if (!acknowledgement || !acknowledgement.checked) {
        alert('Please confirm that you understand the live database overwrite.');
        return false;
    }

    return confirm(
        'FINAL WARNING: The selected backup will replace the current live database. An automatic safety backup will be created first. Continue with restore?'
    );
}
</script>

@endsection