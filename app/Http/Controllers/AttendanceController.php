<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Display attendance page with tabs
     */
    public function index()
    {
        $user = auth()->user();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        // Get current month attendance logs
        $attendanceLogs = Attendance::where('user_id', $user->id)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->orderBy('date', 'desc')
            ->get();
        
        // Get user's leaves
        $leaves = Leave::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Leave analytics
        $leaveAnalytics = [
            'casual' => Leave::where('user_id', $user->id)
                ->where('leave_type', 'casual')
                ->where('status', 'approved')
                ->whereYear('start_date', $currentYear)
                ->sum('total_days'),
            'earned' => Leave::where('user_id', $user->id)
                ->where('leave_type', 'earned')
                ->where('status', 'approved')
                ->whereYear('start_date', $currentYear)
                ->sum('total_days'),
            'half_day' => Leave::where('user_id', $user->id)
                ->where('leave_type', 'half_day')
                ->where('status', 'approved')
                ->whereYear('start_date', $currentYear)
                ->sum('total_days'),
        ];
        
        // Holidays
        $holidays = Holiday::where('year', $currentYear)
            ->orderBy('date', 'asc')
            ->get();
        
        return view('attendance.index', compact('attendanceLogs', 'leaves', 'leaveAnalytics', 'holidays'));
    }
    
    /**
     * Clock in
     */
    public function clockIn(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::today();
        
        // Check if already clocked in today
        $existingAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();
        
        if ($existingAttendance) {
            return back()->with('error', 'You have already clocked in today.');
        }
        
        Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'clock_in' => Carbon::now()->format('H:i:s'),
            'status' => 'present',
        ]);
        
        return back()->with('success', 'Clocked in successfully at ' . Carbon::now()->format('h:i A'));
    }
    
    /**
     * Clock out
     */
    public function clockOut(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::today();
        
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();
        
        if (!$attendance) {
            return back()->with('error', 'You need to clock in first.');
        }
        
        if ($attendance->clock_out) {
            return back()->with('error', 'You have already clocked out today.');
        }
        
        $clockIn = Carbon::parse($attendance->clock_in);
        $clockOut = Carbon::now();
        $hoursWorked = $clockIn->diffInMinutes($clockOut) / 60;
        
        $attendance->update([
            'clock_out' => $clockOut->format('H:i:s'),
            'hours_worked' => round($hoursWorked, 2),
        ]);
        
        return back()->with('success', 'Clocked out successfully at ' . $clockOut->format('h:i A'));
    }
    
    /**
     * Get attendance logs
     */
    public function logs()
    {
        $user = auth()->user();
        
        $attendances = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->paginate(20);
        
        return view('attendance.logs', compact('attendances'));
    }
    
    /**
     * Get attendance analytics
     */
    public function analytics()
    {
        $user = auth()->user();
        $currentYear = Carbon::now()->year;
        
        // Monthly attendance data for charts
        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData[] = [
                'month' => Carbon::create($currentYear, $month, 1)->format('M'),
                'present' => Attendance::where('user_id', $user->id)
                    ->whereYear('date', $currentYear)
                    ->whereMonth('date', $month)
                    ->where('status', 'present')
                    ->count(),
                'absent' => Attendance::where('user_id', $user->id)
                    ->whereYear('date', $currentYear)
                    ->whereMonth('date', $month)
                    ->where('status', 'absent')
                    ->count(),
            ];
        }
        
        $leaveData = [
            ['type' => 'Casual', 'count' => Leave::where('user_id', $user->id)
                ->where('leave_type', 'casual')
                ->where('status', 'approved')
                ->whereYear('start_date', $currentYear)
                ->sum('total_days')],
            ['type' => 'Earned', 'count' => Leave::where('user_id', $user->id)
                ->where('leave_type', 'earned')
                ->where('status', 'approved')
                ->whereYear('start_date', $currentYear)
                ->sum('total_days')],
            ['type' => 'Half Day', 'count' => Leave::where('user_id', $user->id)
                ->where('leave_type', 'half_day')
                ->where('status', 'approved')
                ->whereYear('start_date', $currentYear)
                ->sum('total_days')],
        ];
        
        return view('attendance.analytics', compact('monthlyData', 'leaveData'));
    }
}
