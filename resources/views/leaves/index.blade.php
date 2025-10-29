@extends('layouts.app')

@section('title', 'Leave Management')

@section('content')
<x-breadcrumb :items="[['label' => 'Leaves', 'icon' => 'calendar-x']]" />

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="bi bi-calendar-x"></i> Leave Management</h2>
                <p class="text-muted">Apply for leaves and track your leave balance</p>
            </div>
            <div>
                <a href="{{ route('leaves.analytics') }}" class="btn btn-outline-primary">
                    <i class="bi bi-bar-chart"></i> Leave Analytics
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Leave Balance Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body">
                <h6 class="text-muted mb-2">Casual Leave</h6>
                <h3 class="mb-0">{{ $leaveBalance->getRemaining('casual') }}<small class="text-muted"> / {{ $leaveBalance->casual_total }}</small></h3>
                <small class="text-muted">Days Remaining</small>
                <div class="progress mt-2" style="height: 5px;">
                    <div class="progress-bar bg-primary" style="width: {{ ($leaveBalance->getRemaining('casual') / $leaveBalance->casual_total) * 100 }}%"></div>
                </div>
                <small class="text-muted d-block mt-1">Used: {{ $leaveBalance->casual_used }} days</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body">
                <h6 class="text-muted mb-2">Earned Leave</h6>
                <h3 class="mb-0">{{ $leaveBalance->getRemaining('earned') }}<small class="text-muted"> / {{ $leaveBalance->earned_total + $leaveBalance->earned_carried_forward }}</small></h3>
                <small class="text-muted">Days Remaining (Carries Forward)</small>
                <div class="progress mt-2" style="height: 5px;">
                    <div class="progress-bar bg-success" style="width: {{ (($leaveBalance->earned_total + $leaveBalance->earned_carried_forward) > 0) ? ($leaveBalance->getRemaining('earned') / ($leaveBalance->earned_total + $leaveBalance->earned_carried_forward)) * 100 : 0 }}%"></div>
                </div>
                <small class="text-muted d-block mt-1">Used: {{ $leaveBalance->earned_used }} | CF: {{ $leaveBalance->earned_carried_forward }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body">
                <h6 class="text-muted mb-2">Sick Leave</h6>
                <h3 class="mb-0">{{ $leaveBalance->getRemaining('sick') }}<small class="text-muted"> / {{ $leaveBalance->sick_total }}</small></h3>
                <small class="text-muted">Days Remaining</small>
                <div class="progress mt-2" style="height: 5px;">
                    <div class="progress-bar bg-warning" style="width: {{ ($leaveBalance->getRemaining('sick') / $leaveBalance->sick_total) * 100 }}%"></div>
                </div>
                <small class="text-muted d-block mt-1">Used: {{ $leaveBalance->sick_used }} days</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body">
                <h6 class="text-muted mb-2">Half-Day Leaves</h6>
                <h3 class="mb-0">{{ count($leaveBalance->half_day_months_used ?? []) }}<small class="text-muted"> / 12</small></h3>
                <small class="text-muted">Months Used (1 per month)</small>
                <div class="progress mt-2" style="height: 5px;">
                    <div class="progress-bar bg-info" style="width: {{ (count($leaveBalance->half_day_months_used ?? []) / 12) * 100 }}%"></div>
                </div>
                <small class="text-muted d-block mt-1">This Month: {{ $leaveBalance->canTakeHalfDayInMonth(date('n')) ? 'Available' : 'Used' }}</small>
            </div>
        </div>
    </div>
</div>

<!-- Apply for Leave -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Apply for Leave</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('leaves.apply') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Leave Type <span class="text-danger">*</span></label>
                    <select name="leave_type" class="form-select @error('leave_type') is-invalid @enderror" required>
                        <option value="">Select Leave Type</option>
                        @foreach($leaveTypes as $value => $label)
                            <option value="{{ $value }}" {{ old('leave_type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('leave_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <strong>Note:</strong> Casual leaves don't carry forward. Earned leaves carry forward to next year.
                    </small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Day Type <span class="text-danger">*</span></label>
                    <select name="day_type" id="dayType" class="form-select @error('day_type') is-invalid @enderror" required>
                        <option value="">Select Day Type</option>
                        <option value="full_day" {{ old('day_type') == 'full_day' ? 'selected' : '' }}>Full Day</option>
                        <option value="half_day" {{ old('day_type') == 'half_day' ? 'selected' : '' }}>Half Day (0.5 day)</option>
                    </select>
                    @error('day_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <strong>Half-Day:</strong> Only 1 half-day leave allowed per month
                    </small>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" id="startDate" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" id="endDate" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}" required>
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Reason <span class="text-danger">*</span></label>
                    <textarea name="reason" rows="3" class="form-control @error('reason') is-invalid @enderror" placeholder="Please provide a reason for your leave application (minimum 10 characters)" required>{{ old('reason') }}</textarea>
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Submit Leave Application
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Leave History -->
<div class="card">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Leave History</h5>
    </div>
    <div class="card-body">
        @if($leaves->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Leave Type</th>
                            <th>Day Type</th>
                            <th>Period</th>
                            <th>Days</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Applied On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaves as $leave)
                            <tr>
                                <td><span class="badge bg-info">{{ $leave->getLeaveTypeLabel() }}</span></td>
                                <td>
                                    @if($leave->day_type === 'half_day')
                                        <span class="badge bg-warning text-dark">Half Day</span>
                                    @else
                                        <span class="badge bg-secondary">Full Day</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $leave->start_date->format('d M Y') }}
                                    @if(!$leave->start_date->isSameDay($leave->end_date))
                                        - {{ $leave->end_date->format('d M Y') }}
                                    @endif
                                </td>
                                <td>{{ $leave->total_days }} {{ $leave->total_days == 1 ? 'day' : 'days' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($leave->reason, 50) }}</td>
                                <td>
                                    <span class="badge bg-{{ $leave->getStatusBadgeClass() }}">
                                        {{ ucfirst($leave->status) }}
                                    </span>
                                    @if($leave->status === 'approved' && $leave->approver)
                                        <br><small class="text-muted">by {{ $leave->approver->name }}</small>
                                    @endif
                                </td>
                                <td>{{ $leave->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            @if($leave->admin_comments)
                                <tr>
                                    <td colspan="7" class="bg-light">
                                        <small><strong>Admin Comments:</strong> {{ $leave->admin_comments }}</small>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $leaves->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No leave applications yet</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-set end date same as start date for half-day leaves
    document.getElementById('dayType').addEventListener('change', function() {
        const startDate = document.getElementById('startDate');
        const endDate = document.getElementById('endDate');
        
        if (this.value === 'half_day') {
            endDate.value = startDate.value;
            endDate.setAttribute('readonly', true);
        } else {
            endDate.removeAttribute('readonly');
        }
    });

    document.getElementById('startDate').addEventListener('change', function() {
        const dayType = document.getElementById('dayType');
        const endDate = document.getElementById('endDate');
        
        if (dayType.value === 'half_day') {
            endDate.value = this.value;
        }
    });
</script>
@endpush

