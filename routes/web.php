<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\FeePaymentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [HomeController::class, 'catalog'])->name('catalog');
Route::get('/book/{book}', [HomeController::class, 'bookDetails'])->name('book.details');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Profile
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Categories
    Route::resource('categories', CategoryController::class);

    // Books
    Route::resource('books', BookController::class);

    // Members
    Route::resource('members', MemberController::class);

    // Borrowings
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::get('/borrowings/overdue', [BorrowingController::class, 'overdue'])->name('borrowings.overdue');
    Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])->name('borrowings.show');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
    Route::post('/borrowings/{borrowing}/pay-fine', [BorrowingController::class, 'payFine'])->name('borrowings.pay-fine');

    // Fee Management
    Route::resource('fee-types', FeeTypeController::class)->except(['show']);
    Route::get('/fee-payments', [FeePaymentController::class, 'index'])->name('fee-payments.index');
    Route::get('/fee-payments/create', [FeePaymentController::class, 'create'])->name('fee-payments.create');
    Route::post('/fee-payments', [FeePaymentController::class, 'store'])->name('fee-payments.store');
    Route::get('/fee-payments/overdue', [FeePaymentController::class, 'overdue'])->name('fee-payments.overdue');
    Route::get('/fee-payments/{feePayment}', [FeePaymentController::class, 'show'])->name('fee-payments.show');
    Route::get('/fee-payments/{feePayment}/edit', [FeePaymentController::class, 'edit'])->name('fee-payments.edit');
    Route::put('/fee-payments/{feePayment}', [FeePaymentController::class, 'update'])->name('fee-payments.update');
    Route::delete('/fee-payments/{feePayment}', [FeePaymentController::class, 'destroy'])->name('fee-payments.destroy');
    Route::post('/fee-payments/{feePayment}/collect', [FeePaymentController::class, 'collectPayment'])->name('fee-payments.collect');
    Route::get('/fee-payments/{feePayment}/receipt', [FeePaymentController::class, 'receipt'])->name('fee-payments.receipt');
    Route::get('/members/{member}/fees', [FeePaymentController::class, 'memberFees'])->name('member.fees');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/borrowings', [ReportController::class, 'borrowingReport'])->name('reports.borrowings');
    Route::get('/reports/members', [ReportController::class, 'memberReport'])->name('reports.members');
    Route::get('/reports/books', [ReportController::class, 'bookReport'])->name('reports.books');
    Route::get('/reports/fines', [ReportController::class, 'fineReport'])->name('reports.fines');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/settings/users', [SettingController::class, 'users'])->name('settings.users');
    Route::get('/settings/users/create', [SettingController::class, 'createUser'])->name('settings.users.create');
    Route::post('/settings/users', [SettingController::class, 'storeUser'])->name('settings.users.store');
    Route::delete('/settings/users/{user}', [SettingController::class, 'destroyUser'])->name('settings.users.destroy');
});
