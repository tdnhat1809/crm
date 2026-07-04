<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/account', [UserController::class, 'index'])->name('account')->middleware('auth');
Route::prefix('users')->name('users.')->group(function() {
    Route::get('/', [UserController::class, 'index'])->name('list');
    Route::get('/data', [UserController::class, 'getUsersData'])->name('data');
    Route::get('/filters', [UserController::class, 'getFilters'])->name('filters');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/create', [UserController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
})->middleware('auth');

// CRM Financials Routes
use App\Http\Controllers\FinanceController;
Route::middleware('auth')->prefix('finance')->name('finance.')->group(function () {
    Route::get('/balance-sheet', [FinanceController::class, 'balanceSheet'])->name('balance_sheet');
    Route::get('/expenses', [FinanceController::class, 'indexExpenses'])->name('expenses.index');
    Route::get('/expenses/data', [FinanceController::class, 'getExpensesData'])->name('expenses.data');
    Route::post('/expenses/store', [FinanceController::class, 'storeExpense'])->name('expenses.store');
    Route::put('/expenses/update/{expense}', [FinanceController::class, 'updateExpense'])->name('expenses.update');
    Route::delete('/expenses/destroy/{expense}', [FinanceController::class, 'destroyExpense'])->name('expenses.destroy');
    Route::get('/payroll', [FinanceController::class, 'payroll'])->name('payroll');
    Route::get('/atms', [FinanceController::class, 'indexAtms'])->name('atms.index');
    Route::post('/atms/store', [FinanceController::class, 'storeAtm'])->name('atms.store');
    Route::put('/atms/update/{atm}', [FinanceController::class, 'updateAtm'])->name('atms.update');
    Route::delete('/atms/destroy/{atm}', [FinanceController::class, 'destroyAtm'])->name('atms.destroy');
});

// CRM Logistics Routes
use App\Http\Controllers\LogisticsController;
Route::middleware('auth')->prefix('logistics')->name('logistics.')->group(function () {
    Route::get('/arranges', [LogisticsController::class, 'indexArranges'])->name('arranges.index');
    Route::get('/arranges/data', [LogisticsController::class, 'getArrangesData'])->name('arranges.data');
    Route::post('/arranges/store', [LogisticsController::class, 'storeArrange'])->name('arranges.store');
    Route::put('/arranges/update/{arrange}', [LogisticsController::class, 'updateArrange'])->name('arranges.update');
    Route::delete('/arranges/destroy/{arrange}', [LogisticsController::class, 'destroyArrange'])->name('arranges.destroy');

    Route::get('/shipments', [LogisticsController::class, 'indexShipments'])->name('shipments.index');
    Route::get('/shipments/data', [LogisticsController::class, 'getShipmentsData'])->name('shipments.data');
    Route::post('/shipments/store', [LogisticsController::class, 'storeShipment'])->name('shipments.store');
    Route::put('/shipments/update/{shipment}', [LogisticsController::class, 'updateShipment'])->name('shipments.update');
    Route::delete('/shipments/destroy/{shipment}', [LogisticsController::class, 'destroyShipment'])->name('shipments.destroy');

    Route::get('/customers', [LogisticsController::class, 'indexCustomers'])->name('customers.index');
    Route::get('/customers/data', [LogisticsController::class, 'getCustomersData'])->name('customers.data');
    Route::post('/customers/store', [LogisticsController::class, 'storeCustomer'])->name('customers.store');
    Route::put('/customers/update/{customer}', [LogisticsController::class, 'updateCustomer'])->name('customers.update');
    Route::delete('/customers/destroy/{customer}', [LogisticsController::class, 'destroyCustomer'])->name('customers.destroy');
});

// CRM HR Routes
use App\Http\Controllers\HRController;
Route::middleware('auth')->prefix('hr')->name('hr.')->group(function () {
    Route::get('/timesheets', [HRController::class, 'indexTimesheets'])->name('timesheets.index');
    Route::get('/timesheets/data', [HRController::class, 'getTimesheetsData'])->name('timesheets.data');
    Route::post('/timesheets/store', [HRController::class, 'storeTimesheet'])->name('timesheets.store');

    Route::get('/recruitments', [HRController::class, 'indexRecruitments'])->name('recruitments.index');
    Route::get('/recruitments/data', [HRController::class, 'getRecruitmentsData'])->name('recruitments.data');
    Route::post('/recruitments/store', [HRController::class, 'storeRecruitment'])->name('recruitments.store');
    Route::put('/recruitments/update/{recruitment}', [HRController::class, 'updateRecruitment'])->name('recruitments.update');
    Route::delete('/recruitments/destroy/{recruitment}', [HRController::class, 'destroyRecruitment'])->name('recruitments.destroy');

    Route::get('/candidates', [HRController::class, 'indexCandidates'])->name('candidates.index');
    Route::get('/candidates/data', [HRController::class, 'getCandidatesData'])->name('candidates.data');
    Route::post('/candidates/store', [HRController::class, 'storeCandidate'])->name('candidates.store');
    Route::put('/candidates/update/{candidate}', [HRController::class, 'updateCandidate'])->name('candidates.update');
    Route::delete('/candidates/destroy/{candidate}', [HRController::class, 'destroyCandidate'])->name('candidates.destroy');

    Route::get('/facilities', [HRController::class, 'indexFacilities'])->name('facilities.index');
    Route::get('/facilities/data', [HRController::class, 'getFacilitiesData'])->name('facilities.data');
    Route::post('/facilities/store', [HRController::class, 'storeFacility'])->name('facilities.store');
    Route::put('/facilities/update/{facility}', [HRController::class, 'updateFacility'])->name('facilities.update');
    Route::delete('/facilities/destroy/{facility}', [HRController::class, 'destroyFacility'])->name('facilities.destroy');
});

// CRM Sales Routes
use App\Http\Controllers\SalesController;
Route::middleware('auth')->prefix('sales')->name('sales.')->group(function () {
    Route::get('/sells', [SalesController::class, 'indexSells'])->name('sells.index');
    Route::get('/sells/data', [SalesController::class, 'getSellsData'])->name('sells.data');
    Route::post('/sells/store', [SalesController::class, 'storeSell'])->name('sells.store');
    Route::put('/sells/update/{sell}', [SalesController::class, 'updateSell'])->name('sells.update');
    Route::delete('/sells/destroy/{sell}', [SalesController::class, 'destroySell'])->name('sells.destroy');

    Route::get('/sell-products', [SalesController::class, 'indexSellProducts'])->name('sell_products.index');
    Route::get('/sell-products/data', [SalesController::class, 'getSellProductsData'])->name('sell_products.data');
    Route::post('/sell-products/store', [SalesController::class, 'storeSellProduct'])->name('sell_products.store');
    Route::put('/sell-products/update/{sellproduct}', [SalesController::class, 'updateSellProduct'])->name('sell_products.update');
    Route::delete('/sales/sell-products/destroy/{sellproduct}', [SalesController::class, 'destroySellProduct'])->name('sell_products.destroy');

    Route::get('/storages', [SalesController::class, 'indexStorages'])->name('storages.index');
    Route::get('/storages/data', [SalesController::class, 'getStoragesData'])->name('storages.data');
    Route::post('/storages/store', [SalesController::class, 'storeStorage'])->name('storages.store');
    Route::put('/storages/update/{storage}', [SalesController::class, 'updateStorage'])->name('storages.update');
    Route::delete('/storages/destroy/{storage}', [SalesController::class, 'destroyStorage'])->name('storages.destroy');

    Route::get('/products', [SalesController::class, 'indexProducts'])->name('products.index');
    Route::get('/products/data', [SalesController::class, 'getProductsData'])->name('products.data');
    Route::post('/products/store', [SalesController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/update/{product}', [SalesController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/destroy/{product}', [SalesController::class, 'destroyProduct'])->name('products.destroy');
});

// CRM Config Routes
use App\Http\Controllers\ConfigController;
Route::middleware('auth')->prefix('config')->name('config.')->group(function () {
    Route::get('/salary-mechanisms', [ConfigController::class, 'indexSalaryMechanisms'])->name('salary_mechanisms.index');
    Route::get('/salary-mechanisms/data', [ConfigController::class, 'getSalaryMechanismsData'])->name('salary_mechanisms.data');
    Route::post('/salary-mechanisms/store', [ConfigController::class, 'storeSalaryMechanism'])->name('salary_mechanisms.store');
    Route::put('/salary-mechanisms/update/{salarymechanism}', [ConfigController::class, 'updateSalaryMechanism'])->name('salary_mechanisms.update');
    Route::delete('/salary-mechanisms/destroy/{salarymechanism}', [ConfigController::class, 'destroySalaryMechanism'])->name('salary_mechanisms.destroy');

    Route::get('/type-accounts', [ConfigController::class, 'indexTypeAccounts'])->name('type_accounts.index');
    Route::post('/roles/store', [ConfigController::class, 'storeRole'])->name('roles.store');
    Route::post('/parts/store', [ConfigController::class, 'storePart'])->name('parts.store');
    Route::post('/positions/store', [ConfigController::class, 'storePosition'])->name('positions.store');
    Route::post('/teams/store', [ConfigController::class, 'storeTeam'])->name('teams.store');
});