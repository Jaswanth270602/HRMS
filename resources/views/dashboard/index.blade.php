@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<x-breadcrumb :items="[['label' => 'Dashboard', 'icon' => 'speedometer2']]" />

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Welcome back, {{ auth()->user()->name }}!</h2>
        <p class="text-muted mb-0">Here's what's happening today</p>
    </div>
    <div class="text-end">
        <small class="text-muted d-block" id="currentDate">{{ now()->format('l, F j, Y') }}</small>
        <strong class="text-primary" id="currentTime" style="font-size: 1.3rem;">{{ now()->format('h:i:s A') }}</strong>
        <small class="text-muted d-block">🇮🇳 Indian Standard Time (IST)</small>
    </div>
</div>

<!-- Admin Statistics -->
@if(auth()->user()->isAdmin())
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="dashboard-card bg-primary-gradient">
            <h3>{{ $stats['total_employees'] ?? 0 }}</h3>
            <p>Total Employees</p>
            <i class="bi bi-people"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card bg-success-gradient">
            <h3>{{ $stats['present_today'] ?? 0 }}</h3>
            <p>Present Today</p>
            <i class="bi bi-check-circle"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card bg-warning-gradient">
            <h3>{{ $stats['on_leave_today'] ?? 0 }}</h3>
            <p>On Leave</p>
            <i class="bi bi-calendar-x"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card bg-info-gradient">
            <h3>{{ $stats['pending_leave_requests'] ?? 0 }}</h3>
            <p>Pending Requests</p>
            <i class="bi bi-clock-history"></i>
        </div>
    </div>
</div>
@endif

<div class="row g-4">
    <!-- Attendance Clock In/Out Widget -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock"></i> Web Clock</span>
                <span class="badge bg-primary" id="clockWidget" style="font-size: 0.9rem;">{{ now()->format('h:i:s A') }}</span>
            </div>
            <div class="card-body text-center p-4">
                @if($todayAttendance)
                    <div class="mb-3">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Attendance Marked</h4>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <p class="text-muted mb-1">Clock In</p>
                            <h5 class="text-success">{{ $todayAttendance->clock_in ? \Carbon\Carbon::parse($todayAttendance->clock_in)->format('h:i A') : 'N/A' }}</h5>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1">Clock Out</p>
                            <h5 class="text-danger">{{ $todayAttendance->clock_out ? \Carbon\Carbon::parse($todayAttendance->clock_out)->format('h:i A') : 'Not Yet' }}</h5>
                        </div>
                    </div>
                    @if($todayAttendance->hours_worked)
                        <p class="mt-3 mb-0">
                            <strong>Hours Worked:</strong> {{ number_format($todayAttendance->hours_worked, 2) }} hrs
                        </p>
                    @endif
                    @if(!$todayAttendance->clock_out)
                        <form action="{{ route('attendance.clock-out') }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-box-arrow-right"></i> Clock Out
                            </button>
                        </form>
                    @endif
                @else
                    <div class="mb-3">
                        <i class="bi bi-clock" style="font-size: 3rem; color: #ccc;"></i>
                        <h4 class="mt-3">Mark Your Attendance</h4>
                        <p class="text-muted">Start your day by clocking in</p>
                    </div>
                    <form action="{{ route('attendance.clock-in') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Clock In
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Next Holiday Widget -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event"></i> Next Holiday</span>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#holidaysModal">
                    View All
                </button>
            </div>
            <div class="card-body">
                @if($nextHoliday)
                    <div class="text-center p-3">
                        <div class="mb-3">
                            <i class="bi bi-calendar-heart" style="font-size: 3rem; color: #3498db;"></i>
                        </div>
                        <h4>{{ $nextHoliday->name }}</h4>
                        <p class="text-muted mb-2">{{ $nextHoliday->date->format('l, F j, Y') }}</p>
                        <span class="badge bg-primary">{{ ucfirst($nextHoliday->type) }}</span>
                        @if($nextHoliday->description)
                            <p class="mt-3 mb-0 text-muted small">{{ $nextHoliday->description }}</p>
                        @endif
                        <div class="mt-3">
                            <small class="text-primary">
                                <i class="bi bi-clock"></i> 
                                {{ \Carbon\Carbon::now()->diffInDays($nextHoliday->date) }} days from now
                            </small>
                        </div>
                    </div>
                @else
                    <div class="text-center p-4 text-muted">
                        <i class="bi bi-calendar-x" style="font-size: 3rem;"></i>
                        <p class="mt-3 mb-0">No upcoming holidays</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <!-- Who's on Leave Today -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person-x"></i> On Leave Today
            </div>
            <div class="card-body">
                @if($onLeaveToday->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($onLeaveToday as $leave)
                            <div class="list-group-item d-flex align-items-center border-0 px-0">
                                <div class="avatar-placeholder me-3" style="width: 40px; height: 40px; border-radius: 50%; background: #3498db; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    {{ strtoupper(substr($leave->user->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <strong>{{ $leave->user->name }}</strong>
                                    <small class="d-block text-muted">{{ $leave->user->designation ?? 'Employee' }}</small>
                                </div>
                                <span class="badge bg-warning">{{ ucfirst($leave->leave_type) }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-4 text-muted">
                        <i class="bi bi-check-circle" style="font-size: 3rem;"></i>
                        <p class="mt-3 mb-0">Everyone is present today!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Upcoming Birthdays -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cake2"></i> Upcoming Birthdays
            </div>
            <div class="card-body">
                @if($upcomingBirthdays->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($upcomingBirthdays as $birthday)
                            <div class="list-group-item d-flex align-items-center border-0 px-0">
                                <div class="avatar-placeholder me-3" style="width: 40px; height: 40px; border-radius: 50%; background: #e74c3c; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    {{ strtoupper(substr($birthday->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <strong>{{ $birthday->name }}</strong>
                                    <small class="d-block text-muted">{{ $birthday->date_of_birth->format('M d') }}</small>
                                </div>
                                <span class="badge bg-danger">
                                    <i class="bi bi-cake"></i> 
                                    {{ \Carbon\Carbon::now()->diffInDays($birthday->date_of_birth->copy()->year(\Carbon\Carbon::now()->year)) }}d
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-4 text-muted">
                        <i class="bi bi-calendar" style="font-size: 3rem;"></i>
                        <p class="mt-3 mb-0">No birthdays this week</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Leave Balance (For Employees) -->
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Your Leave Balance ({{ now()->year }})
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <h4 class="text-primary">{{ 12 - ($userLeaves['casual'] ?? 0) }}</h4>
                        <p class="text-muted mb-0">Casual Leaves Left</p>
                        <small class="text-muted">({{ $userLeaves['casual'] ?? 0 }} used of 12)</small>
                    </div>
                    <div class="col-md-3">
                        <h4 class="text-success">{{ 12 - ($userLeaves['earned'] ?? 0) }}</h4>
                        <p class="text-muted mb-0">Earned Leaves Left</p>
                        <small class="text-muted">({{ $userLeaves['earned'] ?? 0 }} used of 12)</small>
                    </div>
                    <div class="col-md-3">
                        <h4 class="text-info">6</h4>
                        <p class="text-muted mb-0">Sick Leaves</p>
                        <small class="text-muted">(Available)</small>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('leaves.index') }}" class="btn btn-primary mt-3">
                            <i class="bi bi-plus-circle"></i> Apply for Leave
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Holidays Modal -->
<div class="modal fade" id="holidaysModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-calendar-event"></i> Holidays {{ now()->year }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Holiday</th>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($holidays as $holiday)
                                <tr>
                                    <td><strong>{{ $holiday->name }}</strong></td>
                                    <td>{{ $holiday->date->format('M d, Y') }}</td>
                                    <td>{{ $holiday->date->format('l') }}</td>
                                    <td><span class="badge bg-{{ $holiday->type == 'office' ? 'primary' : 'secondary' }}">{{ ucfirst($holiday->type) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Real-time Indian clock update
function updateIndianTime() {
    const now = new Date();
    
    // Indian time
    const istTime = now.toLocaleTimeString('en-IN', {
        timeZone: 'Asia/Kolkata',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    });
    
    const istDate = now.toLocaleDateString('en-IN', {
        timeZone: 'Asia/Kolkata',
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    const timeElement = document.getElementById('currentTime');
    const dateElement = document.getElementById('currentDate');
    const clockWidget = document.getElementById('clockWidget');
    
    if (timeElement) timeElement.textContent = istTime;
    if (dateElement) dateElement.textContent = istDate;
    if (clockWidget) clockWidget.textContent = istTime;
}

// Update every second
setInterval(updateIndianTime, 1000);
updateIndianTime(); // Initial call
</script>
@endpush

