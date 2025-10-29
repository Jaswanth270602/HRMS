<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;
use App\Models\LeaveBalance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LeaveController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $currentYear = date('Y');
        
        // Get or create leave balance for current year
        $leaveBalance = LeaveBalance::firstOrCreate(
            ['user_id' => $user->id, 'year' => $currentYear],
            [
                'casual_total' => 12,
                'earned_total' => 12,
                'sick_total' => 7,
            ]
        );
        
        $leaves = Leave::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $leaveTypes = Leave::getLeaveTypes();
        
        return view('leaves.index', compact('leaves', 'leaveBalance', 'leaveTypes'));
    }

    public function apply(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leave_type' => 'required|in:casual,earned,sick,free_half_day,maternity,paternity,unpaid',
            'day_type' => 'required|in:full_day,half_day',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = auth()->user();
        $currentYear = date('Y');
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $leaveType = $request->leave_type;
        $dayType = $request->day_type;
        
        // Free half-day must be half-day type
        if ($leaveType === 'free_half_day' && $dayType !== Leave::DAY_HALF) {
            return back()->with('error', 'Free half-day leave can only be taken as half-day.');
        }
        
        // Get or create leave balance
        $leaveBalance = LeaveBalance::firstOrCreate(
            ['user_id' => $user->id, 'year' => $currentYear],
            [
                'casual_total' => 12,
                'earned_total' => 12,
                'sick_total' => 7,
            ]
        );

        // Calculate total days
        if ($dayType === Leave::DAY_HALF) {
            $totalDays = 0.5;
            
            $month = $startDate->month;
            
            // Check for free half-day leave
            if ($leaveType === 'free_half_day') {
                if (!$leaveBalance->canTakeFreeHalfDayInMonth($month)) {
                    return back()->with('error', 'You have already used your free half-day leave for ' . $startDate->format('F Y') . '.');
                }
            } else {
                // Check if half-day leave is already used in this month (for casual/earned/sick)
                if (!$leaveBalance->canTakeHalfDayInMonth($month)) {
                    return back()->with('error', 'You have already used your half-day leave for ' . $startDate->format('F Y') . '. Only 1 half-day leave is allowed per month.');
                }
            }
            
            // For half-day, start and end date must be same
            if (!$startDate->isSameDay($endDate)) {
                return back()->with('error', 'For half-day leave, start and end date must be the same.');
            }
        } else {
            // Calculate business days (excluding weekends)
            $totalDays = $this->calculateBusinessDays($startDate, $endDate);
            
            if ($totalDays === 0) {
                return back()->with('error', 'No working days found in the selected date range (weekends excluded).');
            }
        }

        // Check leave balance for casual, earned, and sick leaves
        if (in_array($leaveType, ['casual', 'earned', 'sick'])) {
            $remaining = $leaveBalance->getRemaining($leaveType);
            
            if ($remaining < $totalDays) {
                return back()->with('error', "Insufficient {$leaveType} leave balance. Available: {$remaining} days, Requested: {$totalDays} days.");
            }
        }

        // Create leave application
        DB::beginTransaction();
        try {
            Leave::create([
                'user_id' => $user->id,
                'leave_type' => $leaveType,
                'day_type' => $dayType,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_days' => $totalDays,
                'reason' => $request->reason,
                'status' => Leave::STATUS_PENDING,
            ]);

            DB::commit();
            return back()->with('success', 'Leave application submitted successfully! Waiting for approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to submit leave application. Please try again.');
        }
    }

    public function pending()
    {
        $pendingLeaves = Leave::where('status', Leave::STATUS_PENDING)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $recentLeaves = Leave::whereIn('status', [Leave::STATUS_APPROVED, Leave::STATUS_REJECTED])
            ->with('user', 'approver')
            ->orderBy('approved_at', 'desc')
            ->limit(20)
            ->get();
        
        return view('leaves.pending', compact('pendingLeaves', 'recentLeaves'));
    }

    public function approve(Leave $leave)
    {
        if ($leave->status !== Leave::STATUS_PENDING) {
            return back()->with('error', 'This leave application has already been processed.');
        }

        DB::beginTransaction();
        try {
            $leave->update([
                'status' => Leave::STATUS_APPROVED,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Update leave balance
            $leaveBalance = LeaveBalance::where('user_id', $leave->user_id)
                ->where('year', $leave->start_date->year)
                ->first();

            if ($leaveBalance) {
                if ($leave->leave_type === 'free_half_day') {
                    // Mark free half-day month as used
                    $leaveBalance->markFreeHalfDayUsed($leave->start_date->month);
                } elseif (in_array($leave->leave_type, ['casual', 'earned', 'sick'])) {
                    $usedField = $leave->leave_type . '_used';
                    $leaveBalance->$usedField += $leave->total_days;
                    
                    // Mark half-day month as used (for regular leave types)
                    if ($leave->day_type === Leave::DAY_HALF) {
                        $leaveBalance->markHalfDayUsed($leave->start_date->month);
                    }
                }
                
                $leaveBalance->save();
            }

            DB::commit();
            return redirect()->route('leaves.pending')->with('success', 'Leave application approved successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('leaves.pending')->with('error', 'Failed to approve leave. Please try again.');
        }
    }

    public function reject(Request $request, Leave $leave)
    {
        if ($leave->status !== Leave::STATUS_PENDING) {
            return redirect()->route('leaves.pending')->with('error', 'This leave application has already been processed.');
        }

        $leave->update([
            'status' => Leave::STATUS_REJECTED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_comments' => $request->comments,
        ]);

        return redirect()->route('leaves.pending')->with('success', 'Leave application rejected.');
    }

    public function analytics()
    {
        $user = auth()->user();
        $currentYear = Carbon::now()->year;
        
        $leaveBalance = LeaveBalance::firstOrCreate(
            ['user_id' => $user->id, 'year' => $currentYear],
            [
                'casual_total' => 12,
                'earned_total' => 12,
                'sick_total' => 7,
            ]
        );
        
        $leaveData = [
            'casual' => [
                'total' => $leaveBalance->casual_total,
                'used' => $leaveBalance->casual_used,
                'remaining' => $leaveBalance->getRemaining('casual'),
            ],
            'earned' => [
                'total' => $leaveBalance->earned_total + $leaveBalance->earned_carried_forward,
                'used' => $leaveBalance->earned_used,
                'remaining' => $leaveBalance->getRemaining('earned'),
                'carried_forward' => $leaveBalance->earned_carried_forward,
            ],
            'sick' => [
                'total' => $leaveBalance->sick_total,
                'used' => $leaveBalance->sick_used,
                'remaining' => $leaveBalance->getRemaining('sick'),
            ],
        ];
        
        return view('leaves.analytics', compact('leaveData', 'currentYear'));
    }

    /**
     * Calculate business days between two dates (excluding weekends)
     */
    private function calculateBusinessDays(Carbon $startDate, Carbon $endDate)
    {
        $days = 0;
        $current = $startDate->copy();
        
        while ($current->lte($endDate)) {
            // Skip weekends (Saturday = 6, Sunday = 0)
            if ($current->dayOfWeek !== Carbon::SATURDAY && $current->dayOfWeek !== Carbon::SUNDAY) {
                $days++;
            }
            $current->addDay();
        }
        
        return $days;
    }
}
