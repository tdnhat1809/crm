<?php

namespace App\Repositories\Interfaces;

use App\Models\TotalFee;
use App\Models\Atm;
use Illuminate\Http\Request;

interface FinanceRepositoryInterface
{
    public function getExpensesData(Request $request);
    public function storeExpense(array $validated);
    public function updateExpense(array $validated, TotalFee $expense);
    public function destroyExpense(TotalFee $expense);

    public function getPayrollData($month, $year);
    public function calculatePayrollForUser($userId, $month, $year);

    public function getAtmsList();
    public function storeAtm(array $validated);
    public function updateAtm(array $validated, Atm $atm);
    public function destroyAtm(Atm $atm);

    public function getTypeFeesList();
    public function getBalanceSheetData($month = null, $year = null);
}
