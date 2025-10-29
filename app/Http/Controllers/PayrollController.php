<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\SalaryStructure;
use App\Models\User;
use App\Models\Attendance;
use App\Models\CompanySetting;
use App\Services\PayrollCalculationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use PDF;

class PayrollController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $payrolls = Payroll::with('user')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->paginate(20);
        } else {
            $payrolls = Payroll::where('user_id', auth()->id())
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->paginate(20);
        }
        
        return view('payroll.index', compact('payrolls'));
    }

    public function myPayslips()
    {
        $payrolls = Payroll::where('user_id', auth()->id())
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->paginate(12);
        
        return view('payroll.my-payslips', compact('payrolls'));
    }

    public function view(Payroll $payroll)
    {
        // Check authorization
        if (!auth()->user()->isAdmin() && $payroll->user_id !== auth()->id()) {
            abort(403);
        }

        $payroll->load('user', 'salaryStructure');
        $companySetting = CompanySetting::first();
        
        return view('payroll.view', compact('payroll', 'companySetting'));
    }

    public function download(Payroll $payroll)
    {
        // Check authorization
        if (!auth()->user()->isAdmin() && $payroll->user_id !== auth()->id()) {
            abort(403);
        }

        $payroll->load('user', 'salaryStructure');
        $companySetting = CompanySetting::first();
        
        $pdf = Pdf::loadView('payroll.pdf', compact('payroll', 'companySetting'));
        
        $filename = 'payslip_' . $payroll->user->name . '_' . $payroll->month . '_' . $payroll->year . '.pdf';
        
        return $pdf->download($filename);
    }

    public function generateForm()
    {
        $users = User::where('is_active', true)->get();
        
        return view('payroll.generate', compact('users'));
    }

    public function generate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::findOrFail($request->user_id);
        $salaryStructure = $user->salaryStructure;

        if (!$salaryStructure) {
            return back()->with('error', 'Salary structure not found for this employee!');
        }

        // Check if payroll already exists
        $existingPayroll = Payroll::where('user_id', $user->id)
            ->where('month', $request->month)
            ->where('year', $request->year)
            ->first();

        if ($existingPayroll) {
            return back()->with('error', 'Payslip already generated for this month!');
        }

        // Calculate working days and present days
        $daysInMonth = Carbon::create($request->year, $request->month, 1)->daysInMonth;
        $presentDays = Attendance::where('user_id', $user->id)
            ->whereYear('date', $request->year)
            ->whereMonth('date', $request->month)
            ->whereIn('status', ['present', 'half_day'])
            ->count();

        // If no attendance found, assume full month
        if ($presentDays == 0) {
            $presentDays = $daysInMonth;
        }

        // Use PayrollCalculationService for accurate calculations
        $payrollService = new PayrollCalculationService();
        $breakdown = $payrollService->generatePayrollBreakdown($salaryStructure, $daysInMonth, $presentDays);

        Payroll::create([
            'user_id' => $user->id,
            'salary_structure_id' => $salaryStructure->id,
            'month' => $request->month,
            'year' => $request->year,
            'working_days' => $daysInMonth,
            'present_days' => $presentDays,
            'basic_salary' => $breakdown['earnings']['basic_salary'],
            'hra' => $breakdown['earnings']['hra'],
            'conveyance' => $breakdown['earnings']['conveyance'],
            'medical_allowance' => $breakdown['earnings']['medical_allowance'],
            'lta' => $breakdown['earnings']['lta'],
            'other_allowances' => $breakdown['earnings']['other_allowances'],
            'performance_bonus' => $breakdown['earnings']['performance_bonus'],
            'gross_salary' => $breakdown['gross_salary'],
            'provident_fund' => $breakdown['deductions']['provident_fund'],
            'professional_tax' => $breakdown['deductions']['professional_tax'],
            'tds' => $breakdown['deductions']['tds'],
            'esi' => $breakdown['deductions']['esi'],
            'deductions' => $breakdown['total_deductions'],
            'employer_pf' => $breakdown['employer_contributions']['employer_pf'],
            'net_salary' => $breakdown['net_salary'],
            'generated_date' => now(),
            'status' => 'generated',
        ]);

        return back()->with('success', 'Payslip generated successfully with TDS and PF calculations!');
    }

    public function salaryStructures()
    {
        $structures = SalaryStructure::with('user')
            ->where('is_active', true)
            ->paginate(20);
        
        $users = User::where('is_active', true)
            ->whereDoesntHave('salaryStructure')
            ->get();
        
        return view('payroll.salary-structures', compact('structures', 'users'));
    }

    public function storeSalaryStructure(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'ctc' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $ctc = $request->ctc;
        
        // Calculate salary components (example breakdown)
        $basicSalary = $ctc * 0.40 / 12;
        $hra = $ctc * 0.20 / 12;
        $conveyance = 1600;
        $medicalAllowance = 1250;
        $lta = $ctc * 0.033 / 12;
        $otherAllowances = ($ctc / 12) - ($basicSalary + $hra + $conveyance + $medicalAllowance + $lta);
        
        $providentFund = $basicSalary * 0.12;
        $professionalTax = 200;
        $employerPF = $providentFund;

        SalaryStructure::create([
            'user_id' => $request->user_id,
            'basic_salary' => round($basicSalary, 2),
            'hra' => round($hra, 2),
            'conveyance' => $conveyance,
            'medical_allowance' => $medicalAllowance,
            'lta' => round($lta, 2),
            'other_allowances' => round($otherAllowances, 2),
            'provident_fund' => round($providentFund, 2),
            'professional_tax' => $professionalTax,
            'employer_pf' => round($employerPF, 2),
            'performance_bonus' => 0,
            'ctc' => $ctc,
            'is_active' => true,
        ]);

        return back()->with('success', 'Salary structure created successfully!');
    }

    public function editSalaryStructure(SalaryStructure $salaryStructure)
    {
        $salaryStructure->load('user');
        return view('payroll.edit-salary-structure', compact('salaryStructure'));
    }

    public function updateSalaryStructure(Request $request, SalaryStructure $salaryStructure)
    {
        $validator = Validator::make($request->all(), [
            'basic_salary' => 'required|numeric|min:0',
            'hra' => 'required|numeric|min:0',
            'conveyance' => 'required|numeric|min:0',
            'medical_allowance' => 'required|numeric|min:0',
            'lta' => 'required|numeric|min:0',
            'other_allowances' => 'required|numeric|min:0',
            'provident_fund' => 'required|numeric|min:0',
            'professional_tax' => 'required|numeric|min:0',
            'employer_pf' => 'required|numeric|min:0',
            'performance_bonus' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $salaryStructure->update([
            'basic_salary' => $request->basic_salary,
            'hra' => $request->hra,
            'conveyance' => $request->conveyance,
            'medical_allowance' => $request->medical_allowance,
            'lta' => $request->lta,
            'other_allowances' => $request->other_allowances,
            'provident_fund' => $request->provident_fund,
            'professional_tax' => $request->professional_tax,
            'employer_pf' => $request->employer_pf,
            'performance_bonus' => $request->performance_bonus ?? 0,
        ]);

        return redirect()->route('payroll.salary-structures')->with('success', 'Salary structure updated successfully!');
    }

    public function settings()
    {
        $setting = CompanySetting::first();
        
        return view('payroll.settings', compact('setting'));
    }

    public function updateSettings(Request $request)
    {
        $setting = CompanySetting::first();
        
        $setting->update($request->only([
            'company_name',
            'payslip_footer_note',
            'tax_regime',
        ]));

        return back()->with('success', 'Settings updated successfully!');
    }
}
