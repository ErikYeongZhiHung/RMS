<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController As AdminDashboardController;
use App\Http\Controllers\Admin\StaffController As AdminStaffController;
use App\Http\Controllers\Resident\ProfileController AS ResidentProfileController;
use App\Http\Controllers\Resident\DashboardController AS ResidentDashboardController;
use App\Http\Controllers\Resident\MaintenanceController;
use App\Http\Controllers\Staff\DashboardController AS StaffDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\EntryCardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResidentPreferenceController;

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

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'staff' => redirect()->route('staff.dashboard'),
            'resident' => redirect()->route('resident.dashboard'),
            default => redirect('/login'),
        };
    }
    return redirect()->route('login');
});

// Auth 
Route::middleware('guest')->group(function () {
    Route::match(['get', 'post'], '/login', [AuthController::class, 'login'])->name('login');
    Route::match(['get', 'post'], '/register', [AuthController::class, 'register'])->name('register');

    Route::match(['get', 'post'], '/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password');
    Route::get('/reset-password/{email}', [AuthController::class, 'showResetForm'])->name('reset.password');
    Route::post('/reset-password', [AuthController::class, 'updatePassword'])->name('reset.password.update');
});
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/verify-otp/{id}', [AuthController::class, 'verifyOtpForm'])->name('verify.otp.form');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');

//////////////////////// *************** Staff Routes **************** //////////////////////

Route::prefix('staff')->as('staff.')->middleware(['role:staff'])->group(function () {
    Route::get('/', [StaffDashboardController::class, 'index'])->name('dashboard');
    Route::match(['get', 'post'], '/profile', [AuthController::class, 'profile'])->name('profile');
    Route::match(['get', 'post'], '/password', [AuthController::class, 'password'])->name('password.update');

   
});


//////////////////////// *************** Staff Routes End **************** //////////////////////


//////////////////////// *************** Resident Routes **************** //////////////////////

Route::prefix('resident')->as('resident.')->middleware(['role:resident', 'resident.verified'])->group(function () {
    Route::get('/', [ResidentDashboardController::class, 'index'])->name('dashboard');
    Route::match(['get', 'post'], '/profile', [AuthController::class, 'profile'])->name('profile');
    Route::match(['get', 'post'], '/password', [AuthController::class, 'password'])->name('password.update');

    Route::get('/my-room', [ResidentDashboardController::class, 'myRoom'])->name('my.room');
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance');
    Route::post('/maintenance/store', [MaintenanceController::class, 'store'])->name('maintenance.store');
    Route::get('/maintenance/{id}', [MaintenanceController::class, 'show'])->name('maintenance.show');

    // preferences routes 
    
    Route::get('/preferences/add', [ResidentPreferenceController::class, 'create'])->name('preferences.create');
    Route::post('/preferences/store', [ResidentPreferenceController::class, 'store'])->name('preferences.store');
    Route::get('/preferences', [ResidentPreferenceController::class, 'index'])->name('preferences.view');

    // Rent Routes
    Route::prefix('room')->name('rent.')->group(function () {
        Route::get('/rent', [RentController::class, 'residentIndex'])->name('index');
        Route::post('/rent/pay/{month}', [RentController::class, 'payNow'])->name('pay');
        Route::get('/rent/history', [RentController::class, 'history'])->name('history');
    });
    // Stripe Routes
    Route::post('/rent/stripe/session', [RentController::class, 'createStripeSession'])->name('rent.stripe.session');
    Route::get('/rent/success', [RentController::class, 'stripeSuccess'])->name('rent.success');
    Route::get('/rent/cancel', [RentController::class, 'stripeCancel'])->name('rent.cancel');

    // Touch 'n Go Routes
    Route::post('/rent/tng/session', [RentController::class, 'createTngSession'])->name('rent.tng.session');
    Route::get('/rent/tng/qr/{paymentId}', [RentController::class, 'showTngQR'])->name('rent.tng.qr');
    Route::post('/rent/tng/verify', [RentController::class, 'verifyTngPayment'])->name('rent.tng.verify');
    Route::get('/rent/tng/status/{paymentId}', [RentController::class, 'checkTngStatus'])->name('rent.tng.status');
    Route::post('/webhook/tng', [RentController::class, 'handleTngWebhook']);

    // PayPal Routes
    Route::post('/rent/paypal/create', [RentController::class, 'createPaypalPayment'])->name('rent.paypal.create');
    Route::get('/rent/paypal/success', [RentController::class, 'paypalSuccess'])->name('rent.paypal.success');
    Route::get('/rent/paypal/cancel', [RentController::class, 'paypalCancel'])->name('rent.paypal.cancel');
});


//////////////////////// *************** Resident Routes End **************** //////////////////////


//////////////////////// *************** Admin Routes **************** //////////////////////

// Route::prefix('admin')->middleware(['admin'])->group(function () {
Route::prefix('admin')->as('admin.')->middleware(['role:admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::match(['get', 'post'], '/profile', [AuthController::class, 'profile'])->name('profile');
    Route::match(['get', 'post'], '/password', [AuthController::class, 'password'])->name('password.update');
    // Staff route 
    Route::get('/staff/view', [AdminStaffController::class, 'index'])->name('staff.view');
    Route::match(['get', 'post'], '/staff/add', [AdminStaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/edit/{id}', [AdminStaffController::class, 'edit'])->name('staff.edit');
    Route::post('/staff/update/{id}', [AdminStaffController::class, 'update'])->name('staff.update');
    Route::get('/staff/status/{id}', [AdminStaffController::class, 'toggleStatus'])->name('staff.status');
    Route::post('/staff/delete/{id}', [AdminStaffController::class, 'delete'])->name('staff.delete');
});

//////////////////////// *************** Admin Routes End **************** //////////////////////




//////////////////////// *************** Admin & Staff Routes End **************** //////////////////////

Route::middleware(['auth', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    //  ROOMS
    Route::prefix('rooms')->name('rooms.')->group(function () {
        Route::get('/', [RoomController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/store', [RoomController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [RoomController::class, 'edit'])->name('edit');
        Route::post('/{id}', [RoomController::class, 'update'])->name('update');
        Route::delete('/{id}', [RoomController::class, 'delete'])->name('delete');
    });
    //  RESIDENTS
    Route::prefix('residents')->name('residents.')->group(function () {
        Route::get('/', [RoomController::class, 'resident'])->name('index');
        Route::get('/assign', [RoomController::class, 'assignView'])->name('assign.view');
        Route::post('/assign/{userId}', [RoomController::class, 'assign'])->name('assign.store');
        Route::post('/unassign/{id}', [RoomController::class, 'unassign'])->name('unassign');
        Route::get('/{id}/details', [RoomController::class, 'residentDetails'])->name('details');
        Route::post('/{id}', [RoomController::class, 'deleteResident'])->name('delete');
    });

    // Maintenance 
    // Route::get('/maintenance', [MaintenanceController::class, 'adminIndex'])->name('maintenance.index');
    // Route::post('/maintenance/status/{id}', [MaintenanceController::class, 'updateStatus'])->name('maintenance.status');
// Admin Maintenance Routes (ADD THESE)
    Route::get('/maintenance', [App\Http\Controllers\Admin\MaintenanceController::class, 'adminIndex'])->name('maintenance.index');
    Route::get('/maintenance/{id}', [App\Http\Controllers\Admin\MaintenanceController::class, 'show'])->name('maintenance.show');
    Route::post('/maintenance/status/{id}', [App\Http\Controllers\Admin\MaintenanceController::class, 'updateStatus'])->name('maintenance.status');
    
    // NEW ROUTES
    Route::post('/maintenance/timeline/{id}', [App\Http\Controllers\Admin\MaintenanceController::class, 'updateTimeline'])->name('maintenance.timeline');
    Route::post('/maintenance/expense/{id}', [App\Http\Controllers\Admin\MaintenanceController::class, 'addExpense'])->name('maintenance.expense.add');
    Route::delete('/maintenance/{maintenanceId}/expense/{expenseId}', [App\Http\Controllers\Admin\MaintenanceController::class, 'deleteExpense'])->name('maintenance.expense.delete');
    Route::get('/maintenance/expenditure/report', [App\Http\Controllers\Admin\MaintenanceController::class, 'expenditureIndex'])->name('maintenance.expenditure');


    Route::get('/rent', [RentController::class, 'index'])->name('rent.index');
    Route::post('/rent/pay/{id}', [RentController::class, 'markPaid'])->name('rent.pay');

    Route::get('/entry-cards', [EntryCardController::class, 'index'])->name('entry.cards.index');
    Route::post('/entry-cards/block/{id}', [EntryCardController::class, 'block'])->name('entry.cards.block');
    Route::post('/entry-cards/unblock/{id}', [EntryCardController::class, 'unblock'])->name('entry.cards.unblock');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports');

});

//////////////////////// *************** Admin & Staff Routes **************** //////////////////////

Route::middleware(['auth'])->group(function () {
    Route::post('/notification/read/{id}', [NotificationController::class, 'read'])->name('notification.read');
    Route::get('/maintenance/{id}', [NotificationController::class, 'show'])->name('admin.maintenance.show');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
});