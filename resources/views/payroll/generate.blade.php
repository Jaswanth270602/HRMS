@extends('layouts.app')

@section('title', 'Generate Payslip')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Payroll', 'url' => route('payroll.index'), 'icon' => 'wallet2'],
    ['label' => 'Generate Payslip', 'icon' => 'calculator']
]" />

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calculator"></i> Generate Payslip</h2>
    <a href="{{ route('payroll.salary-structures') }}" class="btn btn-primary">
        <i class="bi bi-wallet"></i> Manage Salary Structures
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle"></i> Generate New Payslip
            </div>
            <div class="card-body">
                <form action="{{ route('payroll.generate.post') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Select Employee *</label>
                        <select class="form-select @error('user_id') is-invalid @enderror" name="user_id" required>
                            <option value="">Choose Employee</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} - {{ $user->employee->employee_code ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Month *</label>
                        <select class="form-select @error('month') is-invalid @enderror" name="month" required>
                            <option value="">Select Month</option>
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ old('month', now()->month) == $i ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create(null, $i, 1)->format('F') }}
                                </option>
                            @endfor
                        </select>
                        @error('month')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Year *</label>
                        <select class="form-select @error('year') is-invalid @enderror" name="year" required>
                            @for($y = now()->year; $y >= now()->year - 2; $y--)
                                <option value="{{ $y }}" {{ old('year', now()->year) == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                        @error('year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Note:</strong> Payslip will be calculated based on attendance records for the selected month.
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Generate Payslip
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> How It Works
            </div>
            <div class="card-body">
                <h6 class="mb-3">Payslip Generation Process:</h6>
                <ol>
                    <li class="mb-2">Select an employee with a configured salary structure</li>
                    <li class="mb-2">Choose the month and year</li>
                    <li class="mb-2">System calculates:
                        <ul>
                            <li>Working days in the month</li>
                            <li>Present days from attendance</li>
                            <li>Pro-rated salary based on attendance</li>
                        </ul>
                    </li>
                    <li class="mb-2">Payslip is generated with all components</li>
                    <li>Employee can view and download PDF</li>
                </ol>
                
                <div class="alert alert-warning mt-3">
                    <strong>Important:</strong> Ensure salary structure is configured before generating payslips.
                    <a href="{{ route('payroll.salary-structures') }}" class="alert-link">Configure Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

