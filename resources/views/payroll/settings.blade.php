@extends('layouts.app')

@section('title', 'Company Settings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-gear"></i> Company Settings</h2>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-building"></i> Company Information & Payroll Configuration
    </div>
    <div class="card-body">
        <form action="{{ route('payroll.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <h5 class="mb-3">Company Details</h5>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Company Name *</label>
                    <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                           name="company_name" value="{{ old('company_name', $setting->company_name ?? 'AGDP Fintech Private Limited') }}" required>
                    @error('company_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Company Logo</label>
                    <input type="file" class="form-control" name="company_logo" accept="image/*">
                    <small class="text-muted">Will be used in payslips</small>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-control" name="address" 
                           value="{{ old('address', $setting->address ?? 'Hyderabad, India') }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Contact Email</label>
                    <input type="email" class="form-control" name="contact_email" 
                           value="{{ old('contact_email', $setting->contact_email ?? 'info@agdpfintech.com') }}">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Contact Phone</label>
                    <input type="text" class="form-control" name="contact_phone" 
                           value="{{ old('contact_phone', $setting->contact_phone ?? '') }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Website</label>
                    <input type="text" class="form-control" name="website" 
                           value="{{ old('website', $setting->website ?? 'www.agdpfintech.com') }}">
                </div>
            </div>
            
            <hr>
            
            <h5 class="mb-3">Payroll Settings</h5>
            
            <div class="mb-3">
                <label class="form-label">Tax Regime</label>
                <select class="form-select" name="tax_regime">
                    <option value="old" {{ (old('tax_regime', $setting->tax_regime ?? 'new') == 'old') ? 'selected' : '' }}>Old Tax Regime</option>
                    <option value="new" {{ (old('tax_regime', $setting->tax_regime ?? 'new') == 'new') ? 'selected' : '' }}>New Tax Regime</option>
                </select>
                <small class="text-muted">Default tax regime for payslips</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Payslip Footer Note</label>
                <textarea class="form-control" name="payslip_footer_note" rows="3">{{ old('payslip_footer_note', $setting->payslip_footer_note ?? 'This is a system-generated payslip. For any queries, please contact HR department. All information is confidential.') }}</textarea>
                <small class="text-muted">This note will appear at the bottom of all payslips</small>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Save Settings
            </button>
        </form>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-info text-white">
        <i class="bi bi-info-circle"></i> Salary Component Configuration
    </div>
    <div class="card-body">
        <h6 class="mb-3">Current Salary Breakdown Formula:</h6>
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>Component</th>
                    <th>Formula</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Basic Salary</td>
                    <td>40% of Annual CTC (divided by 12)</td>
                </tr>
                <tr>
                    <td>HRA</td>
                    <td>20% of Annual CTC (divided by 12)</td>
                </tr>
                <tr>
                    <td>Conveyance</td>
                    <td>₹1,600 (Fixed)</td>
                </tr>
                <tr>
                    <td>Medical Allowance</td>
                    <td>₹1,250 (Fixed)</td>
                </tr>
                <tr>
                    <td>LTA</td>
                    <td>3.3% of Annual CTC (divided by 12)</td>
                </tr>
                <tr>
                    <td>Other Allowances</td>
                    <td>Balance amount to reach monthly CTC</td>
                </tr>
                <tr class="table-light">
                    <td><strong>Deductions:</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Employee PF</td>
                    <td>12% of Basic Salary</td>
                </tr>
                <tr>
                    <td>Professional Tax</td>
                    <td>₹200 (Fixed)</td>
                </tr>
                <tr>
                    <td>Employer PF</td>
                    <td>12% of Basic Salary (shown separately)</td>
                </tr>
            </tbody>
        </table>
        
        <div class="alert alert-warning mt-3">
            <i class="bi bi-exclamation-triangle"></i>
            <strong>Note:</strong> To modify the salary breakdown formula, edit the 
            <code>storeSalaryStructure</code> method in 
            <code>app/Http/Controllers/PayrollController.php</code>
        </div>
    </div>
</div>
@endsection

