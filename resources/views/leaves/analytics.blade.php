@extends('layouts.app')

@section('title', 'Leave Analytics')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="bi bi-bar-chart"></i> Leave Analytics {{ $currentYear }}</h2>
                <p class="text-muted">Detailed breakdown of your leave balance and usage</p>
            </div>
            <div>
                <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Leaves
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Leave Summary Cards -->
<div class="row mb-4">
    <!-- Casual Leave -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-calendar-day"></i> Casual Leave</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h1 class="display-4 text-primary">{{ $leaveData['casual']['remaining'] }}</h1>
                    <p class="text-muted mb-0">Days Remaining</p>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-muted">{{ $leaveData['casual']['total'] }}</h4>
                        <small class="text-muted">Total Allocated</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-danger">{{ $leaveData['casual']['used'] }}</h4>
                        <small class="text-muted">Days Used</small>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 20px;">
                    <div class="progress-bar bg-primary" style="width: {{ ($leaveData['casual']['remaining'] / $leaveData['casual']['total']) * 100 }}%">
                        {{ number_format(($leaveData['casual']['remaining'] / $leaveData['casual']['total']) * 100, 1) }}%
                    </div>
                </div>
                <div class="alert alert-info mt-3 mb-0">
                    <small><i class="bi bi-info-circle"></i> <strong>Note:</strong> Casual leaves do not carry forward to the next year. Unused leaves will lapse on Dec 31.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Earned Leave -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-star"></i> Earned Leave</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h1 class="display-4 text-success">{{ $leaveData['earned']['remaining'] }}</h1>
                    <p class="text-muted mb-0">Days Remaining</p>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-muted">{{ $leaveData['earned']['total'] - $leaveData['earned']['carried_forward'] }}</h4>
                        <small class="text-muted">Annual</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-info">{{ $leaveData['earned']['carried_forward'] }}</h4>
                        <small class="text-muted">Carried Fwd</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-danger">{{ $leaveData['earned']['used'] }}</h4>
                        <small class="text-muted">Used</small>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 20px;">
                    <div class="progress-bar bg-success" style="width: {{ $leaveData['earned']['total'] > 0 ? ($leaveData['earned']['remaining'] / $leaveData['earned']['total']) * 100 : 0 }}%">
                        {{ $leaveData['earned']['total'] > 0 ? number_format(($leaveData['earned']['remaining'] / $leaveData['earned']['total']) * 100, 1) : 0 }}%
                    </div>
                </div>
                <div class="alert alert-success mt-3 mb-0">
                    <small><i class="bi bi-check-circle"></i> <strong>Benefit:</strong> Earned leaves carry forward to the next year. Unused leaves will be added to next year's balance.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Sick Leave -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-thermometer-half"></i> Sick Leave</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h1 class="display-4 text-warning">{{ $leaveData['sick']['remaining'] }}</h1>
                    <p class="text-muted mb-0">Days Remaining</p>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-muted">{{ $leaveData['sick']['total'] }}</h4>
                        <small class="text-muted">Total Allocated</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-danger">{{ $leaveData['sick']['used'] }}</h4>
                        <small class="text-muted">Days Used</small>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 20px;">
                    <div class="progress-bar bg-warning" style="width: {{ ($leaveData['sick']['remaining'] / $leaveData['sick']['total']) * 100 }}%">
                        {{ number_format(($leaveData['sick']['remaining'] / $leaveData['sick']['total']) * 100, 1) }}%
                    </div>
                </div>
                <div class="alert alert-warning mt-3 mb-0">
                    <small><i class="bi bi-exclamation-triangle"></i> <strong>Note:</strong> Sick leaves do not carry forward. Medical certificates may be required for extended sick leave.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leave Policy Information -->
<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-file-text"></i> Leave Policy & Guidelines</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary"><i class="bi bi-calendar-check"></i> Leave Types Explained</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <strong>Casual Leave (CL):</strong>
                        <p class="text-muted mb-1">12 days per year. Used for personal work, family functions, or short breaks. Does not carry forward.</p>
                    </li>
                    <li class="mb-2">
                        <strong>Earned Leave (EL):</strong>
                        <p class="text-muted mb-1">12 days per year. Accrued through regular attendance. Unused EL carries forward to next year (max accumulation rules apply).</p>
                    </li>
                    <li class="mb-2">
                        <strong>Sick Leave (SL):</strong>
                        <p class="text-muted mb-1">7 days per year. For medical reasons. Medical certificate required for 3+ consecutive days. Does not carry forward.</p>
                    </li>
                    <li class="mb-2">
                        <strong>Half-Day Leave:</strong>
                        <p class="text-muted mb-1">Only 1 half-day leave allowed per month (0.5 day). Can be used for urgent personal work. Once used in a month, no more half-day leaves allowed that month.</p>
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="text-success"><i class="bi bi-arrow-right-circle"></i> Carry Forward Rules</h6>
                <div class="alert alert-success">
                    <h6>Earned Leave Carry Forward</h6>
                    <ul class="mb-0">
                        <li>Unused Earned Leaves carry forward to next year</li>
                        <li>Maximum accumulation: As per company policy</li>
                        <li>Encashment available on exit/resignation</li>
                    </ul>
                </div>
                <div class="alert alert-danger">
                    <h6>Non-Carry Forward Leaves</h6>
                    <ul class="mb-0">
                        <li>Casual Leave: Resets on Jan 1st every year</li>
                        <li>Sick Leave: Resets on Jan 1st every year</li>
                        <li>Use them before year-end to avoid lapse</li>
                    </ul>
                </div>

                <h6 class="text-warning mt-3"><i class="bi bi-exclamation-triangle"></i> Important Notes</h6>
                <ul class="text-muted">
                    <li>Leaves should be applied at least 3 days in advance (except emergencies)</li>
                    <li>Emergency leaves require immediate notification to supervisor</li>
                    <li>Half-day leaves: Only morning (first half) or afternoon (second half)</li>
                    <li>Leave applications are subject to manager approval</li>
                    <li>Public holidays and weekends are not counted in leave calculations</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

