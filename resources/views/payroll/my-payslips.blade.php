@extends('layouts.app')

@section('title', 'My Payslips')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-wallet2"></i> My Payslips</h2>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-receipt"></i> Salary History
    </div>
    <div class="card-body">
        @if($payrolls->count() > 0)
            <div class="row">
                @foreach($payrolls as $payroll)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="mb-0">{{ \Carbon\Carbon::create($payroll->year, $payroll->month, 1)->format('F Y') }}</h5>
                                        <small class="text-muted">Generated: {{ $payroll->generated_date->format('M d, Y') }}</small>
                                    </div>
                                    <span class="badge bg-{{ $payroll->status == 'paid' ? 'success' : ($payroll->status == 'generated' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst($payroll->status) }}
                                    </span>
                                </div>
                                
                                <div class="mb-2">
                                    <small class="text-muted">Gross Salary</small>
                                    <h4 class="mb-0 text-primary">₹{{ number_format($payroll->gross_salary, 2) }}</h4>
                                </div>
                                
                                <div class="mb-3">
                                    <small class="text-muted">Net Salary</small>
                                    <h5 class="mb-0 text-success">₹{{ number_format($payroll->net_salary, 2) }}</h5>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="{{ route('payroll.view', $payroll) }}" class="btn btn-sm btn-primary flex-fill">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="{{ route('payroll.download', $payroll) }}" class="btn btn-sm btn-success flex-fill">
                                        <i class="bi bi-download"></i> PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-3">
                {{ $payrolls->links() }}
            </div>
        @else
            <div class="text-center p-5 text-muted">
                <i class="bi bi-receipt" style="font-size: 3rem;"></i>
                <p class="mt-3">No payslips generated yet</p>
                <small>Payslips will appear here once admin generates them</small>
            </div>
        @endif
    </div>
</div>
@endsection

