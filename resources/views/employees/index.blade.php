@extends('layouts.app')

@section('title', 'Employee Management')

@section('content')
<x-breadcrumb :items="[['label' => 'Employees', 'icon' => 'people']]" />

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Employee Management</h2>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Employee
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-list"></i> All Employees
    </div>
    <div class="card-body">
        @if($employees->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Employee Code</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $employee)
                            <tr>
                                <td><strong>{{ $employee->employee->employee_code ?? 'N/A' }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-placeholder me-2" style="width: 35px; height: 35px; border-radius: 50%; background: #3498db; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.9rem;">
                                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                                        </div>
                                        <strong>{{ $employee->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->mobile ?? '-' }}</td>
                                <td>{{ $employee->designation ?? '-' }}</td>
                                <td>{{ $employee->employee->department ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $employee->role == 'admin' ? 'danger' : 'primary' }}">
                                        {{ ucfirst($employee->role) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $employee->is_active ? 'success' : 'secondary' }}">
                                        {{ $employee->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($employee->is_active)
                                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deactivate this employee?')">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $employees->links() }}
            </div>
        @else
            <div class="text-center p-5 text-muted">
                <i class="bi bi-people" style="font-size: 3rem;"></i>
                <p class="mt-3">No employees found</p>
                <a href="{{ route('employees.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle"></i> Add First Employee
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

