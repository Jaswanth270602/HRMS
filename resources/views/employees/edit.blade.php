@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Edit Employee</h2>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to List
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-person"></i> Update Employee Details
    </div>
    <div class="card-body">
        <form action="{{ route('employees.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Personal Information</h5>
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Company Email *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Personal Email</label>
                        <input type="email" class="form-control @error('personal_email') is-invalid @enderror" 
                               name="personal_email" value="{{ old('personal_email', $user->personal_email) }}">
                        @error('personal_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" class="form-control @error('mobile') is-invalid @enderror" 
                               name="mobile" value="{{ old('mobile', $user->mobile) }}">
                        @error('mobile')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control" name="city" value="{{ old('city', $user->city) }}">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h5 class="mb-3">Employment Details</h5>
                    
                    <div class="mb-3">
                        <label class="form-label">Employee Code</label>
                        <input type="text" class="form-control" value="{{ $user->employee->employee_code ?? 'N/A' }}" disabled>
                        <small class="text-muted">Employee code cannot be changed</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Designation</label>
                        <input type="text" class="form-control @error('designation') is-invalid @enderror" 
                               name="designation" value="{{ old('designation', $user->designation) }}">
                        @error('designation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <select class="form-select @error('department') is-invalid @enderror" name="department">
                            <option value="">Select Department</option>
                            <option value="Technology" {{ old('department', $user->employee->department ?? '') == 'Technology' ? 'selected' : '' }}>Technology</option>
                            <option value="Administration" {{ old('department', $user->employee->department ?? '') == 'Administration' ? 'selected' : '' }}>Administration</option>
                            <option value="Management" {{ old('department', $user->employee->department ?? '') == 'Management' ? 'selected' : '' }}>Management</option>
                            <option value="Human Resources" {{ old('department', $user->employee->department ?? '') == 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
                            <option value="Finance" {{ old('department', $user->employee->department ?? '') == 'Finance' ? 'selected' : '' }}>Finance</option>
                            <option value="Sales" {{ old('department', $user->employee->department ?? '') == 'Sales' ? 'selected' : '' }}>Sales</option>
                            <option value="Marketing" {{ old('department', $user->employee->department ?? '') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                        </select>
                        @error('department')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                            <option value="employee" {{ old('role', $user->role) == 'employee' ? 'selected' : '' }}>Employee</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active">
                            <option value="1" {{ $user->is_active ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$user->is_active ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Update Employee
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

