<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MerchantApplicationController as AdminMerchantApplicationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\MerchantApplicationController as CustomerMerchantApplicationController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Merchant\DashboardController as MerchantDashboardController;
use App\Http\Controllers\Merchant\ListingController as MerchantListingController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Merchant\ProfileController as MerchantProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\PublicPageController;
use App\Http\Controllers\SuperAdmin\AdminUserController as SuperAdminAdminUserController;
use App\Http\Controllers\SuperAdmin\AuditLogController as SuperAdminAuditLogController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\SettingController as SuperAdminSettingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/katalog', [PublicPageController::class, 'catalog'])->name('catalog.index');
Route::get('/katalog/{listing}', [PublicPageController::class, 'listingDetail'])->name('catalog.show');
Route::get('/food-rescue', [PublicPageController::class, 'foodRescue'])->name('food-rescue');
Route::get('/cara-kerja', [PublicPageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/mitra', [PublicPageController::class, 'partnerInfo'])->name('partner.info');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Pengalih Dashboard & Profil Umum
Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        return redirect()->route($request->user()->role->dashboardRoute());
    })->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/pengajuan-mitra/{application}/dokumen', [CustomerMerchantApplicationController::class, 'downloadDocument'])
        ->name('merchant-application.document');
});

// Area Konsumen
Route::middleware(['auth', 'role:customer'])
    ->prefix('pelanggan')
    ->name('customer.')
    ->group(function () {
        Route::get('/dashboard', CustomerDashboardController::class)->name('dashboard');
        Route::get('/daftar-mitra', [CustomerMerchantApplicationController::class, 'index'])->name('merchant-application.index');
        Route::post('/daftar-mitra', [CustomerMerchantApplicationController::class, 'store'])->name('merchant-application.store');
        Route::post('/daftar-mitra/{application}', [CustomerMerchantApplicationController::class, 'update'])->name('merchant-application.update');
        Route::get('/checkout/{listing}', [CustomerOrderController::class, 'checkoutForm'])->name('checkout.show');
        Route::post('/checkout', [CustomerOrderController::class, 'store'])->name('checkout.store');
        Route::get('/pesanan', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::post('/pesanan/{order}/bayar-simulasi', [CustomerOrderController::class, 'paySimulation'])->name('orders.pay-simulation');
        Route::post('/pesanan/{order}/batal', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
    });

// Area Mitra
Route::middleware(['auth', 'role:merchant'])
    ->prefix('mitra-panel')
    ->name('merchant.')
    ->group(function () {
        Route::get('/dashboard', MerchantDashboardController::class)->name('dashboard');
        Route::get('/profil', [MerchantProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profil', [MerchantProfileController::class, 'update'])->name('profile.update');
        Route::post('/profil/model-penjualan', [MerchantProfileController::class, 'scheduleModelSwitch'])->name('profile.sales-model');
        Route::get('/listing', [MerchantListingController::class, 'index'])->name('listings.index');
        Route::post('/listing', [MerchantListingController::class, 'store'])->name('listings.store');
        Route::post('/listing/{listing}', [MerchantListingController::class, 'update'])->name('listings.update');
        Route::patch('/listing/{listing}/status', [MerchantListingController::class, 'toggleStatus'])->name('listings.toggle');
        Route::delete('/listing/{listing}', [MerchantListingController::class, 'destroy'])->name('listings.destroy');
        Route::get('/pesanan', [MerchantOrderController::class, 'index'])->name('orders.index');
        Route::patch('/pesanan/{order}/status', [MerchantOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/pesanan/validasi-pickup', [MerchantOrderController::class, 'validatePickup'])->name('orders.validate-pickup');
    });

// Area Admin
Route::middleware(['auth', 'role:admin,super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::get('/pengajuan-mitra', [AdminMerchantApplicationController::class, 'index'])->name('applications.index');
        Route::patch('/pengajuan-mitra/{application}/review', [AdminMerchantApplicationController::class, 'review'])->name('applications.review');
        Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::patch('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::patch('/kategori/{category}/status', [AdminCategoryController::class, 'toggle'])->name('categories.toggle');
        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/pengguna/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    });

// Area Super Admin
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {
        Route::get('/dashboard', SuperAdminDashboardController::class)->name('dashboard');
        Route::get('/admin-users', [SuperAdminAdminUserController::class, 'index'])->name('admin-users.index');
        Route::post('/admin-users', [SuperAdminAdminUserController::class, 'store'])->name('admin-users.store');
        Route::patch('/admin-users/{adminUser}', [SuperAdminAdminUserController::class, 'update'])->name('admin-users.update');
        Route::patch('/admin-users/{adminUser}/status', [SuperAdminAdminUserController::class, 'toggleStatus'])->name('admin-users.toggle');
        Route::get('/pengaturan', [SuperAdminSettingController::class, 'index'])->name('settings.index');
        Route::patch('/pengaturan', [SuperAdminSettingController::class, 'update'])->name('settings.update');
        Route::get('/audit-logs', [SuperAdminAuditLogController::class, 'index'])->name('audit-logs.index');
    });
