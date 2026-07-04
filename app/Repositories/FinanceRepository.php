<?php

namespace App\Repositories;

use App\Models\TotalFee;
use App\Models\Atm;
use App\Models\TypeFee;
use App\Models\User;
use App\Models\Timesheet;
use App\Models\SalaryMechanism;
use App\Repositories\Interfaces\FinanceRepositoryInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class FinanceRepository implements FinanceRepositoryInterface
{
    public function getExpensesData(Request $request)
    {
        $fees = TotalFee::with(['typeFee', 'atm'])->select('total_fees.*');
        
        if ($request->filled('type_fee_id')) {
            $fees->where('type_fee_id', $request->type_fee_id);
        }
        if ($request->filled('atm_id')) {
            $fees->where('atm_id', $request->atm_id);
        }

        return DataTables::of($fees)
            ->addIndexColumn()
            ->editColumn('day', function ($fee) {
                return $fee->day ? date('d-m-Y', strtotime($fee->day)) : '';
            })
            ->editColumn('money', function ($fee) {
                $sign = ($fee->typeFee && $fee->typeFee->type == 0) ? '-' : '+';
                $color = ($fee->typeFee && $fee->typeFee->type == 0) ? 'text-danger' : 'text-success';
                return '<span class="' . $color . '">' . $sign . ' ' . number_format($fee->money) . ' đ</span>';
            })
            ->addColumn('type_fee_name', function ($fee) {
                return $fee->typeFee ? $fee->typeFee->name : 'N/A';
            })
            ->addColumn('atm_name', function ($fee) {
                return $fee->atm ? $fee->atm->name . ' (' . $fee->atm->code . ')' : 'N/A';
            })
            ->addColumn('action', function ($fee) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $fee->id . '" data-day="' . $fee->day . '" data-content="' . htmlspecialchars($fee->content) . '" data-money="' . $fee->money . '" data-type-fee-id="' . $fee->type_fee_id . '" data-atm-id="' . $fee->atm_id . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $fee->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['money', 'action'])
            ->make(true);
    }

    public function storeExpense(array $validated)
    {
        return DB::transaction(function () use ($validated) {
            $fee = TotalFee::create([
                'day' => $validated['day'],
                'content' => $validated['content'],
                'money' => $validated['money'],
                'type_fee_id' => $validated['type_fee_id'],
                'atm_id' => $validated['atm_id'],
            ]);

            // Adjust ATM balance
            $atm = Atm::find($validated['atm_id']);
            if ($atm) {
                $typeFee = TypeFee::find($validated['type_fee_id']);
                if ($typeFee && $typeFee->type == 0) {
                    $atm->money_now -= $validated['money'];
                } else {
                    $atm->money_now += $validated['money'];
                }
                $atm->save();
            }

            return $fee;
        });
    }

    public function updateExpense(array $validated, TotalFee $expense)
    {
        return DB::transaction(function () use ($validated, $expense) {
            // Revert old ATM balance
            $oldAtm = Atm::find($expense->atm_id);
            if ($oldAtm) {
                $oldType = TypeFee::find($expense->type_fee_id);
                if ($oldType && $oldType->type == 0) {
                    $oldAtm->money_now += $expense->money;
                } else {
                    $oldAtm->money_now -= $expense->money;
                }
                $oldAtm->save();
            }

            // Update expense record
            $expense->update([
                'day' => $validated['day'],
                'content' => $validated['content'],
                'money' => $validated['money'],
                'type_fee_id' => $validated['type_fee_id'],
                'atm_id' => $validated['atm_id'],
            ]);

            // Apply new ATM balance
            $newAtm = Atm::find($validated['atm_id']);
            if ($newAtm) {
                $newType = TypeFee::find($validated['type_fee_id']);
                if ($newType && $newType->type == 0) {
                    $newAtm->money_now -= $validated['money'];
                } else {
                    $newAtm->money_now += $validated['money'];
                }
                $newAtm->save();
            }

            return $expense;
        });
    }

    public function destroyExpense(TotalFee $expense)
    {
        return DB::transaction(function () use ($expense) {
            // Revert ATM balance
            $atm = Atm::find($expense->atm_id);
            if ($atm) {
                $typeFee = TypeFee::find($expense->type_fee_id);
                if ($typeFee && $typeFee->type == 0) {
                    $atm->money_now += $expense->money;
                } else {
                    $atm->money_now -= $expense->money;
                }
                $atm->save();
            }
            return $expense->delete();
        });
    }

    public function getAtmsList()
    {
        return Atm::all();
    }

    public function storeAtm(array $validated)
    {
        return Atm::create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'money_start' => $validated['money_start'],
            'money_now' => $validated['money_start']
        ]);
    }

    public function updateAtm(array $validated, Atm $atm)
    {
        $diff = $validated['money_start'] - $atm->money_start;
        return $atm->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'money_start' => $validated['money_start'],
            'money_now' => $atm->money_now + $diff
        ]);
    }

    public function destroyAtm(Atm $atm)
    {
        return $atm->delete();
    }

    public function getTypeFeesList()
    {
        return TypeFee::all();
    }

    public function calculatePayrollForUser($userId, $month, $year)
    {
        $user = User::find($userId);
        if (!$user) return null;

        $mechanism = SalaryMechanism::where('user_id', $userId)->first();
        if (!$mechanism) {
            // Default empty mechanism
            $mechanism = new SalaryMechanism([
                'salary' => 0, 'ot_day' => 0, 'ot_hours' => 0,
                'responsibility' => 0, 'enthusiasm' => 0, 'support' => 0,
                'salary_keep' => 0, 'salary_need_keep' => 0, 'month_keep' => 0
            ]);
        }

        // Aggregate timesheet work days & overtime hours
        $timesheetSummary = Timesheet::where('user_id', $userId)
            ->whereYear('day', $year)
            ->whereMonth('day', $month)
            ->selectRaw('SUM(number) as total_days, SUM(hour) as total_ot_hours')
            ->first();

        $totalDays = $timesheetSummary->total_days ?? 0;
        $totalOtHours = $timesheetSummary->total_ot_hours ?? 0;

        // Calculate pay
        // Assumes a standard working month is 26 days
        $basePay = $totalDays > 0 ? (($mechanism->salary / 26) * $totalDays) : 0;
        $otPay = $totalOtHours * $mechanism->ot_hours;
        
        $allowances = $mechanism->responsibility + $mechanism->enthusiasm + $mechanism->support;
        $deductions = $mechanism->salary_need_keep;
        $netPay = $basePay + $otPay + $allowances - $deductions;

        return [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'total_days' => $totalDays,
            'total_ot_hours' => $totalOtHours,
            'base_salary' => $mechanism->salary,
            'base_pay' => round($basePay),
            'ot_rate' => $mechanism->ot_hours,
            'ot_pay' => round($otPay),
            'allowances' => $allowances,
            'deductions' => $deductions,
            'net_pay' => round($netPay)
        ];
    }

    public function getPayrollData($month, $year)
    {
        $users = User::where('status', 0)->get(); // only active users
        $payroll = [];

        foreach ($users as $user) {
            $payroll[] = $this->calculatePayrollForUser($user->id, $month, $year);
        }

        return $payroll;
    }

    public function getBalanceSheetData($month = null, $year = null)
    {
        if (!$month) $month = date('m');
        if (!$year) $year = date('Y');

        // Total Revenues (type_fee = 1 (thu))
        $revenues = TotalFee::whereHas('typeFee', function ($q) {
            $q->where('type', 1);
        })
        ->whereYear('day', $year)
        ->whereMonth('day', $month)
        ->sum('money');

        // Total Expenses (type_fee = 0 (chi))
        $expenses = TotalFee::whereHas('typeFee', function ($q) {
            $q->where('type', 0);
        })
        ->whereYear('day', $year)
        ->whereMonth('day', $month)
        ->sum('money');

        // Total Payroll (Calculated)
        $payrollList = $this->getPayrollData($month, $year);
        $totalPayroll = collect($payrollList)->sum('net_pay');

        // Net Cashflow
        $netCashflow = $revenues - $expenses - $totalPayroll;

        // Current bank accounts balance
        $bankBalances = Atm::sum('money_now');

        return [
            'month' => $month,
            'year' => $year,
            'revenues' => $revenues,
            'expenses' => $expenses,
            'payroll' => $totalPayroll,
            'net_cashflow' => $netCashflow,
            'bank_balances' => $bankBalances
        ];
    }
}
