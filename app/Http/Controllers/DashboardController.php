<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard
     */
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today();
        
        // Get next upcoming holiday
        $nextHoliday = Holiday::where('date', '>=', $today)
            ->orderBy('date', 'asc')
            ->first();
        
        // Get all holidays for this year
        $holidays = Holiday::where('year', Carbon::now()->year)
            ->orderBy('date', 'asc')
            ->get();
        
        // Get employees on leave today
        $onLeaveToday = Leave::where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->with('user')
            ->get();
        
        // Get upcoming birthdays (next 7 days)
        $upcomingBirthdays = User::whereNotNull('date_of_birth')
            ->where('is_active', true)
            ->get()
            ->filter(function($user) use ($today) {
                $birthday = Carbon::parse($user->date_of_birth);
                $birthdayThisYear = $birthday->copy()->year(Carbon::now()->year);
                $daysUntil = $today->diffInDays($birthdayThisYear, false);
                return $daysUntil >= 0 && $daysUntil <= 7;
            })
            ->sortBy(function($user) {
                $birthday = Carbon::parse($user->date_of_birth);
                return $birthday->copy()->year(Carbon::now()->year)->dayOfYear;
            });
        
        // Get today's attendance for current user
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();
        
        // Statistics for admin
        $stats = [];
        if ($user->isAdmin()) {
            $stats['total_employees'] = User::where('is_active', true)->count();
            $stats['present_today'] = Attendance::whereDate('date', $today)
                ->where('status', 'present')
                ->count();
            $stats['on_leave_today'] = $onLeaveToday->count();
            $stats['pending_leave_requests'] = Leave::where('status', 'pending')->count();
        }
        
        // User's leave balance (simplified - can be enhanced)
        $userLeaves = [
            'casual' => Leave::where('user_id', $user->id)
                ->where('leave_type', 'casual')
                ->where('status', 'approved')
                ->whereYear('start_date', Carbon::now()->year)
                ->sum('total_days'),
            'earned' => Leave::where('user_id', $user->id)
                ->where('leave_type', 'earned')
                ->where('status', 'approved')
                ->whereYear('start_date', Carbon::now()->year)
                ->sum('total_days'),
        ];
        
        return view('dashboard.index', compact(
            'nextHoliday',
            'holidays',
            'onLeaveToday',
            'upcomingBirthdays',
            'todayAttendance',
            'stats',
            'userLeaves'
        ));
    }
}
