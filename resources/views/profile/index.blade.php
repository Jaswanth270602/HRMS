@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<x-breadcrumb :items="[['label' => 'My Profile', 'icon' => 'person-circle']]" />

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-circle"></i> My Profile</h2>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<div class="row">
    <!-- Profile Information -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-person"></i> Personal Information
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company Email</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                            <small class="text-muted">Cannot be changed</small>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Personal Email</label>
                            <input type="email" class="form-control @error('personal_email') is-invalid @enderror" 
                                   name="personal_email" value="{{ old('personal_email', $user->personal_email) }}">
                            @error('personal_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" class="form-control @error('mobile') is-invalid @enderror" 
                                   name="mobile" value="{{ old('mobile', $user->mobile) }}">
                            @error('mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" value="{{ old('city', $user->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                   name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}">
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Profile Picture</label>
                        <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" 
                               name="profile_picture" accept="image/*">
                        @error('profile_picture')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($user->profile_picture)
                            <small class="text-muted">Current: <a href="{{ asset('storage/' . $user->profile_picture) }}" target="_blank">View</a></small>
                        @endif
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Profile
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Change Password -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lock"></i> Change Password
            </div>
            <div class="card-body">
                <form action="{{ route('profile.change-password') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Current Password *</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                               name="current_password" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">New Password *</label>
                        <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                               name="new_password" required minlength="8">
                        @error('new_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password *</label>
                        <input type="password" class="form-control" name="new_password_confirmation" required minlength="8">
                    </div>
                    
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-key"></i> Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Profile Summary -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                             alt="Profile" 
                             class="rounded-circle" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="avatar-placeholder mx-auto" 
                             style="width: 120px; height: 120px; border-radius: 50%; background: #3498db; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 3rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                
                <h4 class="mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-2">{{ $user->designation ?? 'Employee' }}</p>
                <span class="badge bg-{{ $user->isAdmin() ? 'danger' : 'primary' }} mb-3">
                    {{ ucfirst($user->role) }}
                </span>
                
                <hr>
                
                <div class="text-start">
                    <p class="mb-2"><i class="bi bi-envelope"></i> <strong>Email:</strong><br>
                        <small>{{ $user->email }}</small>
                    </p>
                    
                    @if($user->mobile)
                    <p class="mb-2"><i class="bi bi-phone"></i> <strong>Mobile:</strong><br>
                        <small>{{ $user->mobile }}</small>
                    </p>
                    @endif
                    
                    @if($user->employee)
                    <p class="mb-2"><i class="bi bi-person-badge"></i> <strong>Employee Code:</strong><br>
                        <small>{{ $user->employee->employee_code }}</small>
                    </p>
                    
                    @if($user->employee->department)
                    <p class="mb-2"><i class="bi bi-building"></i> <strong>Department:</strong><br>
                        <small>{{ $user->employee->department }}</small>
                    </p>
                    @endif
                    
                    @if($user->employee->joining_date)
                    <p class="mb-0"><i class="bi bi-calendar"></i> <strong>Joining Date:</strong><br>
                        <small>{{ $user->employee->joining_date->format('M d, Y') }}</small>
                    </p>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

