@extends('layouts.app')

@section('title', 'Attendance Management')

@section('content')
<x-breadcrumb :items="[['label' => 'Attendance', 'icon' => 'clock-history']]" />

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-clock-history"></i> Attendance Management</h2>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#attendance-logs">
            <i class="bi bi-list-ul"></i> Attendance Logs
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#leave-application">
            <i class="bi bi-calendar-plus"></i> Leave Application
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#leave-analytics">
            <i class="bi bi-bar-chart"></i> Leave Analytics
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#holidays">
            <i class="bi bi-calendar-event"></i> Holidays
        </a>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content">
    <!-- Tab 1: Attendance Logs -->
    <div class="tab-pane fade show active" id="attendance-logs">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock"></i> This Month's Attendance
            </div>
            <div class="card-body">
                @if($attendanceLogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Clock In</th>
                                    <th>Clock Out</th>
                                    <th>Hours Worked</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendanceLogs as $log)
                                    <tr>
                                        <td>{{ $log->date->format('M d, Y') }} ({{ $log->date->format('l') }})</td>
                                        <td>
                                            @if($log->clock_in)
                                                <span class="text-success">
                                                    <i class="bi bi-box-arrow-in-right"></i> 
                                                    {{ \Carbon\Carbon::parse($log->clock_in)->format('h:i A') }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->clock_out)
                                                <span class="text-danger">
                                                    <i class="bi bi-box-arrow-right"></i> 
                                                    {{ \Carbon\Carbon::parse($log->clock_out)->format('h:i A') }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->hours_worked)
                                                <strong>{{ number_format($log->hours_worked, 2) }}</strong> hrs
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $log->status == 'present' ? 'success' : ($log->status == 'absent' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($log->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center p-5 text-muted">
                        <i class="bi bi-calendar-x" style="font-size: 3rem;"></i>
                        <p class="mt-3">No attendance records for this month</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tab 2: Leave Application -->
    <div class="tab-pane fade" id="leave-application">
        <div class="row">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-plus-circle"></i> Apply for Leave
                    </div>
                    <div class="card-body">
                        <form action="{{ route('leaves.apply') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Leave Type</label>
                                <select class="form-select" name="leave_type" required>
                                    <option value="">Select Type</option>
                                    <option value="casual">Casual Leave</option>
                                    <option value="earned">Earned Leave</option>
                                    <option value="half_day">Half Day</option>
                                    <option value="sick">Sick Leave</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" name="end_date" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <textarea class="form-control" name="reason" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-send"></i> Submit Leave Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-list"></i> My Leave Applications
                    </div>
                    <div class="card-body">
                        @if($leaves->count() > 0)
                            <div class="list-group">
                                @foreach($leaves as $leave)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">{{ ucfirst($leave->leave_type) }} Leave</h6>
                                                <p class="mb-1 small text-muted">
                                                    <i class="bi bi-calendar"></i> 
                                                    {{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d, Y') }}
                                                    ({{ $leave->total_days }} {{ $leave->total_days > 1 ? 'days' : 'day' }})
                                                </p>
                                                <p class="mb-0 small">{{ Str::limit($leave->reason, 60) }}</p>
                                            </div>
                                            <span class="badge bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($leave->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                {{ $leaves->links() }}
                            </div>
                        @else
                            <div class="text-center p-4 text-muted">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-3">No leave applications yet</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 3: Leave Analytics -->
    <div class="tab-pane fade" id="leave-analytics">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Leave Summary ({{ now()->year }})
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="p-4 bg-light rounded">
                            <h2 class="text-primary">{{ $leaveAnalytics['casual'] ?? 0 }}</h2>
                            <p class="mb-0">Casual Leaves Used</p>
                            <small class="text-muted">Out of 12</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 bg-light rounded">
                            <h2 class="text-success">{{ $leaveAnalytics['earned'] ?? 0 }}</h2>
                            <p class="mb-0">Earned Leaves Used</p>
                            <small class="text-muted">Out of 12</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 bg-light rounded">
                            <h2 class="text-warning">{{ $leaveAnalytics['half_day'] ?? 0 }}</h2>
                            <p class="mb-0">Half Days Used</p>
                            <small class="text-muted">This Year</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 4: Holidays -->
    <div class="tab-pane fade" id="holidays">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar-event"></i> Holiday Calendar {{ now()->year }}
            </div>
            <div class="card-body">
                @if($holidays->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Holiday Name</th>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($holidays as $holiday)
                                    <tr class="{{ $holiday->date->isPast() ? 'text-muted' : '' }}">
                                        <td><strong>{{ $holiday->name }}</strong></td>
                                        <td>{{ $holiday->date->format('M d, Y') }}</td>
                                        <td>{{ $holiday->date->format('l') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $holiday->type == 'office' ? 'primary' : ($holiday->type == 'optional' ? 'secondary' : 'info') }}">
                                                {{ ucfirst($holiday->type) }}
                                            </span>
                                        </td>
                                        <td>{{ $holiday->description ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center p-5 text-muted">
                        <i class="bi bi-calendar-x" style="font-size: 3rem;"></i>
                        <p class="mt-3">No holidays added for this year</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

