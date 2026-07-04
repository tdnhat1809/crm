<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\FinanceRepositoryInterface;
use App\Models\TotalFee;
use App\Models\Atm;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    protected $financeRepository;

    public function __construct(FinanceRepositoryInterface $financeRepository)
    {
        $this->financeRepository = $financeRepository;
    }

    public function balanceSheet(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        
        $data = $this->financeRepository->getBalanceSheetData($month, $year);

        return view('finance.balance_sheet', $data);
    }

    public function indexExpenses()
    {
        $atms = $this->financeRepository->getAtmsList();
        $typeFees = $this->financeRepository->getTypeFeesList();
        
        return view('finance.expenses', compact('atms', 'typeFees'));
    }

    public function getExpensesData(Request $request)
    {
        return $this->financeRepository->getExpensesData($request);
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|date',
            'content' => 'required|string|max:255',
            'money' => 'required|integer|min:0',
            'type_fee_id' => 'required|exists:type_fees,id',
            'atm_id' => 'required|exists:atms,id',
        ]);

        $this->financeRepository->storeExpense($validated);

        return response()->json(['success' => true, 'message' => 'Lưu khoản chi/thu thành công.']);
    }

    public function updateExpense(Request $request, TotalFee $expense)
    {
        $validated = $request->validate([
            'day' => 'required|date',
            'content' => 'required|string|max:255',
            'money' => 'required|integer|min:0',
            'type_fee_id' => 'required|exists:type_fees,id',
            'atm_id' => 'required|exists:atms,id',
        ]);

        $this->financeRepository->updateExpense($validated, $expense);

        return response()->json(['success' => true, 'message' => 'Cập nhật khoản chi/thu thành công.']);
    }

    public function destroyExpense(TotalFee $expense)
    {
        $this->financeRepository->destroyExpense($expense);
        return response()->json(['success' => true, 'message' => 'Xóa thành công.']);
    }

    public function payroll(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $payroll = $this->financeRepository->getPayrollData($month, $year);

        return view('finance.payroll', compact('payroll', 'month', 'year'));
    }

    public function indexAtms()
    {
        $atms = $this->financeRepository->getAtmsList();
        return view('finance.atms', compact('atms'));
    }

    public function storeAtm(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100',
            'money_start' => 'required|integer|min:0',
        ]);

        $this->financeRepository->storeAtm($validated);
        return response()->json(['success' => true, 'message' => 'Thêm tài khoản thành công.']);
    }

    public function updateAtm(Request $request, Atm $atm)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100',
            'money_start' => 'required|integer|min:0',
        ]);

        $this->financeRepository->updateAtm($validated, $atm);
        return response()->json(['success' => true, 'message' => 'Cập nhật tài khoản thành công.']);
    }

    public function destroyAtm(Atm $atm)
    {
        $this->financeRepository->destroyAtm($atm);
        return response()->json(['success' => true, 'message' => 'Xóa tài khoản thành công.']);
    }
}
