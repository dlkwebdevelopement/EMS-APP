{{-- resources/views/admin/reports/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Master Reports')
@section('page-subtitle', 'Generate and export attendance, payroll, and asset inventory reports')

@section('content')
<div class="container-fluid px-0 fade-in">

    <div class="page-hero-strip mb-4">
        <div class="strip-rule"></div>
        <h2>Reports Center</h2>
        <p>Generate monthly analytics or download CSV statements across Attendance, Payroll, and Asset Inventory</p>
    </div>

    <div class="row g-4 align-items-stretch">

        {{-- ── Attendance Report Card ──────────────────────────────────────── --}}
        <div class="col-xl-4 col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <div class="header-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <span>Attendance Report</span>
                </div>
                <div class="card-body d-flex flex-column">
                    <form method="POST" action="{{ route('admin.reports.attendance') }}" class="d-flex flex-column flex-grow-1">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Month</label>
                            <select name="month" class="form-select" required>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-select" required>
                                @for($i = date('Y') - 2; $i <= date('Y') + 1; $i++)
                                    <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Employee (optional)</label>
                            <select name="employee_id" class="form-select">
                                <option value="">All Employees</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->employee_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-auto">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                <i class="fas fa-chart-bar me-1"></i> Generate Report
                            </button>
                            <button type="submit" name="export" value="csv" class="btn btn-success btn-sm flex-grow-1">
                                <i class="fas fa-download me-1"></i> Export CSV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── Payroll Report Card ─────────────────────────────────────────── --}}
        <div class="col-xl-4 col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <div class="header-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <span>Payroll Report</span>
                </div>
                <div class="card-body d-flex flex-column">
                    <form method="POST" action="{{ route('admin.reports.payroll') }}" class="d-flex flex-column flex-grow-1">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Month</label>
                            <select name="month" class="form-select" required>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-select" required>
                                @for($i = date('Y') - 2; $i <= date('Y') + 1; $i++)
                                    <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Department (optional)</label>
                            <select name="department" class="form-select">
                                <option value="">All Departments</option>
                                @foreach($departments ?? [] as $dept)
                                    <option value="{{ $dept }}">{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-auto">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                <i class="fas fa-chart-bar me-1"></i> Generate Report
                            </button>
                            <button type="submit" name="export" value="csv" class="btn btn-success btn-sm flex-grow-1">
                                <i class="fas fa-download me-1"></i> Export CSV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── Asset Report Card ───────────────────────────────────────────── --}}
        <div class="col-xl-4 col-md-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="header-icon">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <span>Asset Inventory & Allocation</span>
                </div>
                <div class="card-body d-flex flex-column">
                    <form method="POST" action="{{ route('admin.reports.asset') }}" class="d-flex flex-column flex-grow-1">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Asset Category (optional)</label>
                            <select name="category_id" class="form-select">
                                <option value="">All Categories</option>
                                @foreach(\App\Models\AssetCategory::orderBy('name')->get() as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Allocation Status (optional)</label>
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="allocated">Allocated</option>
                                <option value="available">Available</option>
                                <option value="repairing">Under Maintenance / Repairing</option>
                                <option value="faulty">Faulty / Damaged</option>
                            </select>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-auto">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                <i class="fas fa-chart-bar me-1"></i> Generate Report
                            </button>
                            <button type="submit" name="export" value="csv" class="btn btn-success btn-sm flex-grow-1">
                                <i class="fas fa-download me-1"></i> Export CSV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
