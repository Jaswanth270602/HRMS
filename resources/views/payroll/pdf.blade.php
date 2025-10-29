<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Payslip - {{ $payroll->user->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #0066cc;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .company-name {
            color: #0066cc;
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0 5px;
        }
        .company-details {
            font-size: 10px;
            color: #666;
        }
        h3 {
            color: #0066cc;
            text-align: center;
            margin: 15px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 5px;
            font-size: 11px;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 40%;
        }
        .payslip-table {
            border: 1px solid #ddd;
        }
        .payslip-table th {
            background-color: #f8f9fa;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
        }
        .payslip-table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
        }
        .text-end {
            text-align: right;
        }
        .total-row {
            background-color: #e7f3ff;
            font-weight: bold;
        }
        .net-salary-box {
            background-color: #0066cc;
            color: white;
            padding: 15px;
            text-align: center;
            margin: 20px 0;
        }
        .net-salary-box h2 {
            margin: 5px 0;
            font-size: 28px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .row-50 {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">AGDP FINTECH PVT LTD</div>
            <div class="company-details">
                Hyderabad, Telangana, India<br>
                Email: hr@agdpfintech.com | Phone: +91-40-XXXXXXXX
            </div>
        </div>

        <!-- Title -->
        <h3>PAYSLIP</h3>
        <p style="text-align: center; margin: 0 0 20px; color: #666;">
            {{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}
        </p>

        <!-- Employee Details -->
        <table class="info-table" style="margin-bottom: 20px;">
            <tr>
                <td>Employee Name:</td>
                <td>{{ $payroll->user->name }}</td>
                <td>Department:</td>
                <td>{{ $payroll->user->employee->department ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Employee Code:</td>
                <td>{{ $payroll->user->employee->employee_code ?? 'N/A' }}</td>
                <td>Pay Period:</td>
                <td>{{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}</td>
            </tr>
            <tr>
                <td>Designation:</td>
                <td>{{ $payroll->user->designation }}</td>
                <td>Working Days:</td>
                <td>{{ $payroll->present_days }} / {{ $payroll->working_days }}</td>
            </tr>
        </table>

        <!-- Earnings and Deductions Tables -->
        <div class="row-50">
            <h4 style="color: #28a745;">EARNINGS</h4>
            <table class="payslip-table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th class="text-end">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td class="text-end">{{ number_format($payroll->basic_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>HRA</td>
                        <td class="text-end">{{ number_format($payroll->hra, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Conveyance</td>
                        <td class="text-end">{{ number_format($payroll->conveyance, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Medical Allowance</td>
                        <td class="text-end">{{ number_format($payroll->medical_allowance, 2) }}</td>
                    </tr>
                    <tr>
                        <td>LTA</td>
                        <td class="text-end">{{ number_format($payroll->lta, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Other Allowances</td>
                        <td class="text-end">{{ number_format($payroll->other_allowances, 2) }}</td>
                    </tr>
                    @if($payroll->performance_bonus > 0)
                    <tr>
                        <td>Performance Bonus</td>
                        <td class="text-end">{{ number_format($payroll->performance_bonus, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td><strong>Gross Salary</strong></td>
                        <td class="text-end"><strong>Rs. {{ number_format($payroll->gross_salary, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row-50" style="margin-left: 4%;">
            <h4 style="color: #dc3545;">DEDUCTIONS</h4>
            <table class="payslip-table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th class="text-end">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Provident Fund</td>
                        <td class="text-end">{{ number_format($payroll->provident_fund, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Professional Tax</td>
                        <td class="text-end">{{ number_format($payroll->professional_tax, 2) }}</td>
                    </tr>
                    <tr>
                        <td>TDS</td>
                        <td class="text-end">{{ number_format($payroll->tds, 2) }}</td>
                    </tr>
                    @if($payroll->esi > 0)
                    <tr>
                        <td>ESI</td>
                        <td class="text-end">{{ number_format($payroll->esi, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td><strong>Total Deductions</strong></td>
                        <td class="text-end"><strong>Rs. {{ number_format($payroll->deductions, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top: 20px; font-size: 10px; color: #666;">
                            <em>Employer PF: Rs. {{ number_format($payroll->employer_pf, 2) }}</em>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Net Salary -->
        <div style="clear: both;"></div>
        <div class="net-salary-box">
            <div style="font-size: 14px; margin-bottom: 5px;">NET SALARY</div>
            <h2>Rs. {{ number_format($payroll->net_salary, 2) }}</h2>
            <div style="font-size: 11px; margin-top: 5px;">
                {{ ucwords(\App\Helpers\NumberHelper::convertToWords($payroll->net_salary)) }} Rupees Only
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is a computer-generated payslip and does not require a signature.</p>
            <p>{{ $companySetting->payslip_footer_note ?? 'For any queries, please contact HR Department.' }}</p>
            <p style="margin-top: 10px;"><strong>AGDP Fintech Private Limited</strong> | Confidential Document</p>
        </div>
    </div>
</body>
</html>

