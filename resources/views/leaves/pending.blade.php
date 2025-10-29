@extends('layouts.app')

@section('title', 'Pending Leave Applications')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Leaves', 'url' => route('leaves.index'), 'icon' => 'calendar-x'],
    ['label' => 'Pending Approvals', 'icon' => 'hourglass-split']
]" />

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="bi bi-hourglass-split"></i> Leave Approvals</h2>
                <p class="text-muted">Review pending requests and view recent approval history</p>
            </div>
            <div>
                <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to My Leaves
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Pending Leave Applications -->
<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">
            <i class="bi bi-hourglass-split"></i> Pending Approvals 
            <span class="badge bg-danger ms-2">{{ $pendingLeaves->count() }}</span>
        </h5>
    </div>
    <div class="card-body">
        @if($pendingLeaves->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>Day Type</th>
                            <th>Period</th>
                            <th>Days</th>
                            <th>Reason</th>
                            <th>Applied On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingLeaves as $leave)
                            <tr>
                                <td>
                                    <strong>{{ $leave->user->name }}</strong><br>
                                    <small class="text-muted">{{ $leave->user->designation ?? 'Employee' }}</small>
                                </td>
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
                                        <br>to {{ $leave->end_date->format('d M Y') }}
                                    @endif
                                </td>
                                <td><strong>{{ $leave->total_days }}</strong> {{ $leave->total_days == 1 ? 'day' : 'days' }}</td>
                                <td>
                                    <div style="max-width: 250px;">
                                        {{ $leave->reason }}
                                    </div>
                                </td>
                                <td>{{ $leave->created_at->format('d M Y') }}<br><small class="text-muted">{{ $leave->created_at->diffForHumans() }}</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-success" onclick="approveLeave({{ $leave->id }})">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </button>
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}">
                                            <i class="bi bi-x-circle"></i> Reject
                                        </button>
                                    </div>

                                    <!-- Approve Form (hidden) -->
                                    <form id="approveForm{{ $leave->id }}" action="{{ route('leaves.approve', $leave) }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>

                                    <!-- Reject Modal -->
                                    <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('leaves.reject', $leave) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Reject Leave Application</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to reject this leave application for <strong>{{ $leave->user->name }}</strong>?</p>
                                                        <div class="mb-3">
                                                            <label class="form-label">Comments (Optional)</label>
                                                            <textarea name="comments" class="form-control" rows="3" placeholder="Provide reason for rejection..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Reject Leave</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-check-circle" style="font-size: 3rem; color: #28a745;"></i>
                <p class="text-muted mt-3">No pending leave applications</p>
            </div>
        @endif
    </div>
</div>

<!-- Recent Leave History -->
<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">
            <i class="bi bi-clock-history"></i> Recent Approval History
            <span class="badge bg-light text-dark ms-2">Last 20</span>
        </h5>
    </div>
    <div class="card-body">
        @if($recentLeaves->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>Period</th>
                            <th>Days</th>
                            <th>Status</th>
                            <th>Approved By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentLeaves as $leave)
                            <tr>
                                <td>
                                    <strong>{{ $leave->user->name }}</strong><br>
                                    <small class="text-muted">{{ $leave->user->designation ?? 'Employee' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $leave->getLeaveTypeLabel() }}</span>
                                    @if($leave->day_type === 'half_day')
                                        <br><span class="badge bg-warning text-dark mt-1">Half Day</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $leave->start_date->format('d M Y') }}
                                    @if(!$leave->start_date->isSameDay($leave->end_date))
                                        <br>to {{ $leave->end_date->format('d M Y') }}
                                    @endif
                                </td>
                                <td><strong>{{ $leave->total_days }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ $leave->getStatusBadgeClass() }}">
                                        <i class="bi bi-{{ $leave->status === 'approved' ? 'check-circle' : 'x-circle' }}"></i>
                                        {{ ucfirst($leave->status) }}
                                    </span>
                                    @if($leave->admin_comments)
                                        <br><small class="text-muted" title="{{ $leave->admin_comments }}">
                                            <i class="bi bi-chat-left-text"></i> Has comments
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    {{ $leave->approver->name ?? 'N/A' }}<br>
                                    <small class="text-muted">{{ $leave->approved_at->diffForHumans() }}</small>
                                </td>
                                <td>{{ $leave->approved_at->format('d M Y H:i') }}</td>
                            </tr>
                            @if($leave->admin_comments)
                                <tr class="bg-light">
                                    <td colspan="7">
                                        <small><i class="bi bi-chat-left-text"></i> <strong>Admin Comments:</strong> {{ $leave->admin_comments }}</small>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No recent approval history</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function approveLeave(leaveId) {
        if (confirm('Are you sure you want to approve this leave application?')) {
            document.getElementById('approveForm' + leaveId).submit();
        }
    }
</script>
@endpush

