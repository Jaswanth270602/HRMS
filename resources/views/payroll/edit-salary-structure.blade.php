@extends('layouts.app')

@section('title', 'Edit Salary Structure')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Salary Structure</h2>
                <p class="text-muted">Update salary components for {{ $salaryStructure->user->name }}</p>
            </div>
            <div>
                <a href="{{ route('payroll.salary-structures') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Salary Structures
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> {{ $salaryStructure->user->name }}</h5>
                <small>{{ $salaryStructure->user->designation }} | Employee Code: {{ $salaryStructure->user->employee->employee_code ?? 'N/A' }}</small>
            </div>
            <div class="card-body">
                <form action="{{ route('payroll.salary-structures.update', $salaryStructure) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>Note:</strong> Changes will apply to future payslips only. Already generated payslips will not be affected.
                    </div>

                    <h6 class="text-success mb-3"><i class="bi bi-plus-circle"></i> Earnings</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Basic Salary <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="basic_salary" class="form-control @error('basic_salary') is-invalid @enderror" value="{{ old('basic_salary', $salaryStructure->basic_salary) }}" step="0.01" required>
                            </div>
                            @error('basic_salary')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Monthly basic salary</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">HRA (House Rent Allowance) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="hra" class="form-control @error('hra') is-invalid @enderror" value="{{ old('hra', $salaryStructure->hra) }}" step="0.01" required>
                            </div>
                            @error('hra')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Conveyance Allowance <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="conveyance" class="form-control @error('conveyance') is-invalid @enderror" value="{{ old('conveyance', $salaryStructure->conveyance) }}" step="0.01" required>
                            </div>
                            @error('conveyance')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Medical Allowance <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="medical_allowance" class="form-control @error('medical_allowance') is-invalid @enderror" value="{{ old('medical_allowance', $salaryStructure->medical_allowance) }}" step="0.01" required>
                            </div>
                            @error('medical_allowance')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">LTA (Leave Travel Allowance) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="lta" class="form-control @error('lta') is-invalid @enderror" value="{{ old('lta', $salaryStructure->lta) }}" step="0.01" required>
                            </div>
                            @error('lta')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Other Allowances <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="other_allowances" class="form-control @error('other_allowances') is-invalid @enderror" value="{{ old('other_allowances', $salaryStructure->other_allowances) }}" step="0.01" required>
                            </div>
                            @error('other_allowances')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Performance Bonus</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="performance_bonus" class="form-control @error('performance_bonus') is-invalid @enderror" value="{{ old('performance_bonus', $salaryStructure->performance_bonus) }}" step="0.01">
                            </div>
                            @error('performance_bonus')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Optional performance-based bonus</small>
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-danger mb-3"><i class="bi bi-dash-circle"></i> Deductions</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Provident Fund (Employee) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="provident_fund" class="form-control @error('provident_fund') is-invalid @enderror" value="{{ old('provident_fund', $salaryStructure->provident_fund) }}" step="0.01" required>
                            </div>
                            @error('provident_fund')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Usually 12% of basic (max ₹1,800 if basic ≤ ₹15,000)</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Professional Tax <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="professional_tax" class="form-control @error('professional_tax') is-invalid @enderror" value="{{ old('professional_tax', $salaryStructure->professional_tax) }}" step="0.01" required>
                            </div>
                            @error('professional_tax')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">State-wise professional tax</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employer PF Contribution <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="employer_pf" class="form-control @error('employer_pf') is-invalid @enderror" value="{{ old('employer_pf', $salaryStructure->employer_pf) }}" step="0.01" required>
                            </div>
                            @error('employer_pf')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Usually same as employee PF</small>
                        </div>
                    </div>

                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-exclamation-triangle"></i> <strong>TDS (Tax Deduction)</strong> will be calculated automatically based on annual CTC during payroll generation.
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Salary Structure
                        </button>
                        <a href="{{ route('payroll.salary-structures') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-calculator"></i> Current Breakdown</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>Annual CTC:</td>
                        <td class="text-end"><strong>₹ {{ number_format($salaryStructure->ctc, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <td>Monthly Gross:</td>
                        <td class="text-end">
                            ₹ {{ number_format(
                                $salaryStructure->basic_salary + 
                                $salaryStructure->hra + 
                                $salaryStructure->conveyance + 
                                $salaryStructure->medical_allowance + 
                                $salaryStructure->lta + 
                                $salaryStructure->other_allowances + 
                                $salaryStructure->performance_bonus, 2
                            ) }}
                        </td>
                    </tr>
                    <tr>
                        <td>Total Deductions:</td>
                        <td class="text-end text-danger">
                            ₹ {{ number_format(
                                $salaryStructure->provident_fund + 
                                $salaryStructure->professional_tax, 2
                            ) }}
                        </td>
                    </tr>
                </table>

                <div class="alert alert-secondary mt-3 mb-0">
                    <small><i class="bi bi-info-circle"></i> Net salary will vary based on attendance and TDS calculations</small>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="bi bi-shield-check"></i> Guidelines</h6>
            </div>
            <div class="card-body">
                <ul class="small mb-0">
                    <li>PF is typically 12% of basic salary</li>
                    <li>PF capped at ₹15,000 basic (₹1,800 deduction)</li>
                    <li>Professional Tax varies by state</li>
                    <li>TDS calculated automatically as per income tax slabs</li>
                    <li>Changes apply to future payrolls only</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

