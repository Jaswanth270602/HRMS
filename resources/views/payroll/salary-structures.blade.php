@extends('layouts.app')

@section('title', 'Salary Structures')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Payroll', 'url' => route('payroll.index'), 'icon' => 'wallet2'],
    ['label' => 'Salary Structures', 'icon' => 'wallet']
]" />

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-wallet2"></i> Salary Structures</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStructureModal">
        <i class="bi bi-plus-circle"></i> Add Salary Structure
    </button>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-list"></i> Configured Salary Structures
    </div>
    <div class="card-body">
        @if($structures->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Employee Code</th>
                            <th>Basic Salary</th>
                            <th>HRA</th>
                            <th>Gross (Monthly)</th>
                            <th>CTC (Annual)</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($structures as $structure)
                            <tr>
                                <td><strong>{{ $structure->user->name }}</strong></td>
                                <td>{{ $structure->user->employee->employee_code ?? 'N/A' }}</td>
                                <td>₹{{ number_format($structure->basic_salary, 2) }}</td>
                                <td>₹{{ number_format($structure->hra, 2) }}</td>
                                <td>₹{{ number_format($structure->getMonthlyGrossSalary(), 2) }}</td>
                                <td><strong>₹{{ number_format($structure->ctc, 2) }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ $structure->is_active ? 'success' : 'secondary' }}">
                                        {{ $structure->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('payroll.salary-structures.edit', $structure) }}" class="btn btn-sm btn-primary" title="Edit Salary Structure">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $structures->links() }}
            </div>
        @else
            <div class="text-center p-5 text-muted">
                <i class="bi bi-wallet" style="font-size: 3rem;"></i>
                <p class="mt-3">No salary structures configured yet</p>
                <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addStructureModal">
                    <i class="bi bi-plus-circle"></i> Add First Structure
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Add Structure Modal -->
<div class="modal fade" id="addStructureModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('payroll.salary-structures.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Salary Structure</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Employee *</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">Choose Employee</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} - {{ $user->employee->employee_code ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Only employees without salary structure are shown</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Annual CTC (₹) *</label>
                        <input type="number" class="form-control" name="ctc" 
                               placeholder="e.g., 1600000" step="0.01" required>
                        <small class="text-muted">Enter total annual Cost to Company</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>Auto Calculation:</strong>
                        <ul class="mb-0 mt-2 small">
                            <li>Basic: 40% of CTC (monthly)</li>
                            <li>HRA: 20% of CTC (monthly)</li>
                            <li>Conveyance: ₹1,600</li>
                            <li>Medical: ₹1,250</li>
                            <li>LTA: 3.3% of CTC (monthly)</li>
                            <li>Other Allowances: Balance amount</li>
                            <li>PF: 12% of Basic</li>
                            <li>Professional Tax: ₹200</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Structure
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

