{{-- resources/views/admin/settings/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'System Settings')
@section('page-title', 'System Settings')
@section('page-subtitle', 'Configure application preferences, notifications, and quick administration')

@section('content')
<div class="container-fluid px-0">
    <div class="page-hero-strip mb-4">
        <div class="strip-rule"></div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2>System Settings</h2>
                <p class="mb-0">Manage general system preferences, mail configuration, and account security</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.profile') }}" class="btn btn-light btn-sm fw-bold">
                    <i class="fas fa-user-shield me-1 text-success"></i> Admin Profile
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm fw-bold">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- General Settings --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <div class="header-icon"><i class="fas fa-sliders-h"></i></div>
                    General Settings
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.settings.general') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Organization / Application Name</label>
                            <input type="text" name="app_name" class="form-control"
                                   value="{{ session('ems_settings.app_name', $appInfo['name']) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Timezone</label>
                            <select name="timezone" class="form-select" required>
                                @php $tz = session('ems_settings.timezone', $appInfo['timezone']); @endphp
                                <option value="Asia/Kolkata" {{ $tz === 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST)</option>
                                <option value="UTC" {{ $tz === 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="America/New_York" {{ $tz === 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                                <option value="Europe/London" {{ $tz === 'Europe/London' ? 'selected' : '' }}>Europe/London</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Save General Settings
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Mail & Notifications --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <div class="header-icon"><i class="fas fa-envelope-open-text"></i></div>
                    Mail & Notification Settings
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.settings.mail') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Sender Name</label>
                            <input type="text" name="mail_from_name" class="form-control"
                                   value="{{ session('ems_settings.mail_from_name', $appInfo['mail_from_name']) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sender Email Address</label>
                            <input type="email" name="mail_from_address" class="form-control"
                                   value="{{ session('ems_settings.mail_from_address', $appInfo['mail_from_address']) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i> Save Mail Preferences
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Quick Account & System Tools --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <div class="header-icon"><i class="fas fa-user-cog"></i></div>
                    Account & Access
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light mb-3">
                        <div>
                            <div class="fw-bold text-dark">{{ $admin->name ?? 'Super Admin' }}</div>
                            <small class="text-muted">{{ $admin->email ?? '' }}</small>
                        </div>
                        <a href="{{ route('admin.profile') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit me-1"></i> Edit Profile & Password
                        </a>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.shifts.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-clock me-1"></i> Shift Management
                        </a>
                        <a href="{{ route('admin.activity-log.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-history me-1"></i> Activity Log
                        </a>
                        <a href="{{ route('admin.notifications.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-bell me-1"></i> Notifications
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- System Maintenance --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <div class="header-icon"><i class="fas fa-server"></i></div>
                    System Maintenance & Info
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3 small">
                        <div class="col-6"><strong>Environment:</strong> {{ strtoupper($appInfo['env']) }}</div>
                        <div class="col-6"><strong>Mailer:</strong> {{ strtoupper($appInfo['mail_mailer']) }}</div>
                        <div class="col-6"><strong>PHP Version:</strong> {{ $appInfo['php_version'] }}</div>
                        <div class="col-6"><strong>Laravel:</strong> {{ $appInfo['laravel_version'] }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.settings.backup') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-broom me-1"></i> Clear Application Cache
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
