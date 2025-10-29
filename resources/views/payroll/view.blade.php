@extends('layouts.app')

@section('title', 'Payslip')

@push('styles')
<style>
    .payslip-container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 40px;
        border: 2px solid #dee2e6;
    }
    .company-header {
        border-bottom: 3px solid #0066cc;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }
    .company-logo {
        height: 80px;
        margin-bottom: 10px;
    }
    .payslip-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        padding: 12px;
    }
    .payslip-table td {
        padding: 10px 12px;
    }
    .total-row {
        background-color: #e7f3ff;
        font-weight: 700;
        font-size: 1.1em;
    }
    .net-salary-box {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        margin-top: 20px;
    }
    @media print {
        .no-print {
            display: none;
        }
        .payslip-container {
            border: none;
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="no-print mb-3">
    <a href="{{ route('payroll.my-payslips') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Payslips
    </a>
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer"></i> Print Payslip
    </button>
    <a href="{{ route('payroll.download', $payroll) }}" class="btn btn-success">
        <i class="bi bi-download"></i> Download PDF
    </a>
</div>

<div class="payslip-container">
    <!-- Company Header -->
    <div class="company-header text-center">
        <img src="{{ asset('images/agdp-logo.svg') }}" alt="AGDP Fintech Logo" class="company-logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
        <div style="display:none;">
            <h2 class="mb-0" style="color: #0066cc; font-weight: 700;">AGDP FINTECH PVT LTD</h2>
        </div>
        <p class="mb-0 mt-2" style="color: #666;">Hyderabad, Telangana, India</p>
        <p style="color: #666;">Email: hr@agdpfintech.com | Phone: +91-40-XXXXXXXX</p>
    </div>

    <!-- Payslip Title -->
    <div class="text-center mb-4">
        <h3 style="color: #0066cc; font-weight: 700;">PAYSLIP</h3>
        <p class="text-muted">{{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}</p>
    </div>

    <!-- Employee Details -->
    <div class="row mb-4">
        <div class="col-6">
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="fw-bold">Employee Name:</td>
                    <td>{{ $payroll->user->name }}</td>
                </tr>
                <tr>
                    <td class="fw-bold">Employee Code:</td>
                    <td>{{ $payroll->user->employee->employee_code ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold">Designation:</td>
                    <td>{{ $payroll->user->designation }}</td>
                </tr>
            </table>
        </div>
        <div class="col-6">
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="fw-bold">Department:</td>
                    <td>{{ $payroll->user->employee->department ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold">Pay Period:</td>
                    <td>{{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}</td>
                </tr>
                <tr>
                    <td class="fw-bold">Working Days:</td>
                    <td>{{ $payroll->present_days }} / {{ $payroll->working_days }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Earnings and Deductions -->
    <div class="row">
        <!-- Earnings -->
        <div class="col-md-6">
            <h5 class="text-success mb-3"><i class="bi bi-plus-circle"></i> Earnings</h5>
            <table class="table table-bordered payslip-table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th class="text-end">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td class="text-end">{{ number_format($payroll->basic_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>House Rent Allowance (HRA)</td>
                        <td class="text-end">{{ number_format($payroll->hra, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Conveyance Allowance</td>
                        <td class="text-end">{{ number_format($payroll->conveyance, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Medical Allowance</td>
                        <td class="text-end">{{ number_format($payroll->medical_allowance, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Leave Travel Allowance (LTA)</td>
                        <td class="text-end">{{ number_format($payroll->lta, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Other Allowances</td>
                        <td class="text-end">{{ number_format($payroll->other_allowances, 2) }}</td>
                    </tr>
                    @if($payroll->performance_bonus > 0)
                    <tr>
                        <td>Performance Bonus</td>
                        <td class="text-end">{{ number_format($payroll->performance_bonus, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td><strong>Gross Salary</strong></td>
                        <td class="text-end"><strong>₹ {{ number_format($payroll->gross_salary, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Deductions -->
        <div class="col-md-6">
            <h5 class="text-danger mb-3"><i class="bi bi-dash-circle"></i> Deductions</h5>
            <table class="table table-bordered payslip-table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th class="text-end">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Provident Fund (PF)</td>
                        <td class="text-end">{{ number_format($payroll->provident_fund, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Professional Tax (PT)</td>
                        <td class="text-end">{{ number_format($payroll->professional_tax, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Tax Deducted at Source (TDS)</td>
                        <td class="text-end">{{ number_format($payroll->tds, 2) }}</td>
                    </tr>
                    @if($payroll->esi > 0)
                    <tr>
                        <td>ESI</td>
                        <td class="text-end">{{ number_format($payroll->esi, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td><strong>Total Deductions</strong></td>
                        <td class="text-end"><strong>₹ {{ number_format($payroll->deductions, 2) }}</strong></td>
                    </tr>
                    <tr style="height: 40px;">
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-muted small">
                            <i class="bi bi-info-circle"></i> Employer PF Contribution: ₹ {{ number_format($payroll->employer_pf, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Net Salary -->
    <div class="net-salary-box">
        <h4 class="mb-2">NET SALARY</h4>
        <h2 class="mb-0">₹ {{ number_format($payroll->net_salary, 2) }}</h2>
        <p class="mb-0 mt-2 small">{{ ucwords(\App\Helpers\NumberHelper::convertToWords($payroll->net_salary)) }} Rupees Only</p>
    </div>

    <!-- Footer -->
    <div class="mt-4 pt-4 border-top text-center">
        <p class="text-muted small mb-2">
            <i class="bi bi-info-circle"></i> This is a computer-generated payslip and does not require a signature.
        </p>
        <p class="text-muted small mb-0">
            {{ $companySetting->payslip_footer_note ?? 'For any queries, please contact HR Department.' }}
        </p>
        <p class="text-muted small mt-3">
            <strong>AGDP Fintech Private Limited</strong> | Confidential Document
        </p>
    </div>
</div>
@endsection



