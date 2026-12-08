<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\CourierPortalController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\CustomerShopController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\IntelController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehousePortalController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

/*
|--------------------------------------------------------------------------
| Publik: cek status paket lewat nomor resi (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/lacak', [PublicTrackingController::class, 'index'])
    ->middleware('throttle:30,1')
    ->name('public.track');

/*
|--------------------------------------------------------------------------
| Tamu (belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Sudah login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Mengarahkan ke dashboard sesuai peran (admin / pelanggan / kurir)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ----- Dapat diakses semua peran (data dibatasi sesuai peran) -----
    Route::get('tracking', [TrackingController::class, 'index'])->name('tracking.index');
    Route::get('tracking/{shipment}', [TrackingController::class, 'show'])->name('tracking.show');
    Route::resource('exceptions', ExceptionController::class)->only(['create', 'store']);

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::get('notifications/{notification}', [NotificationController::class, 'open'])->name('notifications.open');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    // ----- Administrator -----
    Route::middleware('role:admin')->group(function () {
        Route::get('peta', [MapController::class, 'index'])->name('map.index');

        Route::get('shipments/export', [ShipmentController::class, 'export'])->name('shipments.export');
        Route::resource('shipments', ShipmentController::class);
        Route::post('tracking/{shipment}/events', [TrackingController::class, 'storeEvent'])->name('tracking.events.store');

        Route::resource('exceptions', ExceptionController::class)->except(['show', 'create', 'store']);
        Route::patch('exceptions/{exception}/resolve', [ExceptionController::class, 'resolve'])->name('exceptions.resolve');

        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('carriers', CarrierController::class)->except(['show']);
        Route::resource('locations', LocationController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');

        Route::get('intelijen/cuaca', [IntelController::class, 'weather'])->name('intel.weather');
        Route::get('intelijen/kurs', [IntelController::class, 'currency'])->name('intel.currency');

        Route::get('audit-log', [AuditController::class, 'index'])->name('audit.index');
    });

    // ----- Pelanggan -----
    Route::middleware('role:customer')->prefix('pelanggan')->name('customer.')->group(function () {
        Route::get('dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('pengiriman', [CustomerPortalController::class, 'index'])->name('shipments.index');
        Route::get('pengiriman/buat', [CustomerPortalController::class, 'create'])->name('shipments.create');
        Route::post('pengiriman', [CustomerPortalController::class, 'store'])->name('shipments.store');

        Route::get('katalog', [CustomerShopController::class, 'catalog'])->name('catalog');
        Route::get('keranjang', [CustomerShopController::class, 'cart'])->name('cart');
        Route::post('keranjang/tambah', [CustomerShopController::class, 'add'])->name('cart.add');
        Route::post('keranjang/ubah', [CustomerShopController::class, 'update'])->name('cart.update');
        Route::post('keranjang/hapus', [CustomerShopController::class, 'remove'])->name('cart.remove');
        Route::get('checkout', [CustomerShopController::class, 'checkout'])->name('checkout');
        Route::post('checkout', [CustomerShopController::class, 'checkoutStore'])->name('checkout.store');
    });

    // ----- Staf Gudang -----
    Route::middleware('role:warehouse')->prefix('gudang')->name('warehouse.')->group(function () {
        Route::get('dashboard', [WarehousePortalController::class, 'dashboard'])->name('dashboard');
        Route::get('paket', [WarehousePortalController::class, 'packages'])->name('packages');
        Route::get('catat', [WarehousePortalController::class, 'scan'])->name('scan');
        Route::post('catat', [WarehousePortalController::class, 'store'])->name('scan.store');
    });

    // ----- Kurir -----
    Route::middleware('role:courier')->prefix('kurir')->name('courier.')->group(function () {
        Route::get('dashboard', [CourierPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('tugas', [CourierPortalController::class, 'tasks'])->name('tasks.index');
        Route::post('tugas/{shipment}/status', [CourierPortalController::class, 'update'])->name('tasks.update');
        Route::get('riwayat', [CourierPortalController::class, 'history'])->name('history');
    });
});
