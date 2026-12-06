 <?php  

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SalaryAdvanceController;
use App\Http\Controllers\ProductSizeController;
use App\Http\Controllers\ProductTypeController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ProductionReportController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Admin\ShopController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('home'))->name('home');

Route::get('/company-dashboard', fn() => view('company-dashboard'))->name('company.dashboard');

Route::get('/about', fn() => view('about'))->name('about');
Route::get('/contact', fn() => view('contact'))->name('contact');


/*
|--------------------------------------------------------------------------
| CUSTOMER ORDER ROUTES (PUBLIC - NOT EMPLOYEES)
|--------------------------------------------------------------------------
*/

// Modal phone number check
Route::post('/customer-check', [OrderController::class, 'checkCustomer'])->name('customer.check');

// Registration
Route::get('/customer-register', [OrderController::class, 'registerForm'])->name('customer.register');
Route::post('/customer-register', [OrderController::class, 'register'])->name('customer.store');

// Place order
Route::get('/place-order', [OrderController::class, 'create'])->name('orders.create');
Route::post('/place-order', [OrderController::class, 'store'])->name('orders.store');
Route::post('/payments/mpesa/callback', [OrderController::class, 'mpesaCallback'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('payments.mpesa.callback');

// My orders

Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my.orders');
Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (EMPLOYEES ONLY)
|--------------------------------------------------------------------------
*/

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);


/*
|--------------------------------------------------------------------------
| AUTHENTICATED EMPLOYEE ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/change-password', [PasswordController::class, 'show'])->name('password.change');
    Route::post('/change-password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');

    /*
    |--------------------------------------------------------------------------
    | NORMAL USER ROUTES (EMPLOYEES)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:user'])->group(function () {

        Route::get('/attendance', [UserController::class, 'attendanceForm'])->name('attendance.form');
        Route::post('/attendance', [UserController::class, 'storeAttendance'])->name('attendance.store');
        Route::get('/attendance-summary', [UserController::class, 'attendanceSummary'])->name('attendance.summary');
        Route::get('/attendance/edit/{id}', [UserController::class, 'editAttendance'])->name('attendance.edit');
        Route::post('/attendance/update/{id}', [UserController::class, 'updateAttendance'])->name('attendance.update');
        Route::get('/attendance/delete/{id}', [UserController::class, 'deleteAttendance'])->name('attendance.delete');

        Route::get('/advance', [SalaryAdvanceController::class, 'index'])->name('advance.form');
        Route::post('/advance/save', [SalaryAdvanceController::class, 'save'])->name('advance.save');
    });

    /*
    |--------------------------------------------------------------------------
    | PRODUCTION ROUTES
    |--------------------------------------------------------------------------
    */

    Route::get('/production', [ProductionController::class, 'dashboard'])->name('production.dashboard');
    Route::get('/production/record', [ProductionController::class, 'create'])->name('production.record');
    Route::post('/production/store', [ProductionController::class, 'store'])->name('production.store');
    Route::get('/production/daily', [ProductionController::class, 'daily'])->name('production.daily');
    Route::get('/production/edit/{id}', [ProductionController::class, 'edit'])->name('production.edit');
    Route::post('/production/update/{id}', [ProductionController::class, 'update'])->name('production.update');
    Route::get('/production/delete/{id}', [ProductionController::class, 'delete'])->name('production.delete');

    Route::get('/production/sizes', [ProductSizeController::class, 'index'])->name('production.sizes');
    Route::post('/production/sizes/store', [ProductSizeController::class, 'store'])->name('production.sizes.store');
    Route::get('/production/sizes/delete/{id}', [ProductSizeController::class, 'delete'])->name('production.sizes.delete');
    Route::get('/production/sizes/load/{typeId}', [ProductSizeController::class, 'loadByType'])->name('production.sizes.load');

    Route::middleware(['role:production_manager'])->group(function () {
        Route::get('/production/products/create', [ProductTypeController::class, 'create'])->name('production.products.create');
        Route::post('/production/products', [ProductTypeController::class, 'store'])->name('production.products.store');
    });

    /*
    |--------------------------------------------------------------------------
    | SALES ROUTES
    |--------------------------------------------------------------------------
    */

    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::get('/sales/record', [SalesController::class, 'create'])->name('sales.record');
    Route::post('/sales/store', [SalesController::class, 'store'])->name('sales.store');
    Route::get('/sales/sizes/load/{typeId}', [SalesController::class, 'loadSizes'])->name('sales.sizes.load');
    Route::get('/sales/reports', [SalesController::class, 'reports'])->name('sales.reports');
});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/salary', [SalaryController::class, 'index'])->name('admin.salary.index');
    Route::post('/salary', [SalaryController::class, 'store'])->name('admin.salary.store');
    Route::get('/salary/{id}/edit', [SalaryController::class, 'edit'])->name('admin.salary.edit');
    Route::post('/salary/{id}', [SalaryController::class, 'update'])->name('admin.salary.update');

    Route::get('/payroll', [PayrollController::class, 'index'])->name('admin.payroll.index');
    Route::get('/payroll/approve/{id}', [PayrollController::class, 'approveAdvance'])->name('admin.payroll.approve');
    Route::get('/payroll/reject/{id}', [PayrollController::class, 'rejectAdvance'])->name('admin.payroll.reject');

    Route::get('/amount-received', [ReportController::class, 'amountReceived'])->name('admin.amount.received');
    Route::get('/production-report', [ProductionReportController::class, 'index'])->name('admin.production.report');
    Route::get('/sales-report', [SalesReportController::class, 'salesReport'])->name('admin.sales.report');

    /*
    |--------------------------------------------------------------------------
    | ADMIN ORDER MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('admin.orders');
    Route::post('/orders/{id}/approve', [OrderController::class, 'approve'])->name('admin.orders.approve');
    Route::post('/orders/{id}/deliver', [OrderController::class, 'deliver'])->name('admin.orders.deliver');

    Route::get('/admin/inventory', [App\Http\Controllers\Admin\InventoryController::class, 'index'])
        ->name('admin.inventory.index');
    Route::get('/shop', [ShopController::class, 'index'])->name('admin.shop.index');
});