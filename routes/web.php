<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentification;
use App\Http\Controllers\crud;
use App\Http\Controllers\crud1;
use App\Http\Controllers\servicecontroller;
use App\Http\Controllers\crudclient;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\ClientProfileController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\StaffViewController;

// Add this route at the top, after the use statements
Route::get('/debug/middleware', function() {
    dd(
        app()->make(\Illuminate\Contracts\Http\Kernel::class)->getMiddlewareGroups(),
        app()->make(\Illuminate\Contracts\Http\Kernel::class)->getMiddlewareAliases()
    );
});

// 🔐 Admin Login Routes
Route::get('/', [Authentification::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [Authentification::class, 'login'])->name('admin.login.submit');

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// 🔒 Protected Admin Routes
Route::middleware('auth:admin')->group(function () {
    // ✅ Admin Dashboard (with controller data + correct name)
    Route::get('/admin/dashboard', [crud::class, 'index'])->name('dashboard');

    // Admin Profile Routes
    Route::get('/admin/profile', [AdminProfileController::class, 'show'])->name('admin.profile');
    Route::put('/admin/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');

    // Admin Panel Section Routes
    Route::get('/admin/rooms', [crud::class, 'showRooms'])->name('rooms');
    Route::get('/admin/clients', [crud::class, 'showClients'])->name('clients');
    Route::get('/admin/services', [servicecontroller::class, 'showServices'])->name('services');
    Route::get('/admin/orders', [crudclient::class, 'showOrders'])->name('orders');
    Route::get('/admin/statistics', [StatisticsController::class, 'index'])->name('statistics');
    Route::get('/admin/reclamations', [crud::class, 'showReclamations'])->name('reclamations');
    Route::get('/admin/payments', [PaymentController::class, 'index'])->name('payments');
    Route::get('/admin/reservations', [crud::class, 'showReservations'])->name('reservations');

    // Logout
    Route::post('/admin/logout', [Authentification::class, 'logoutAdmin'])->name('admin.logout');

    // Clients
    Route::post("/store", [crud::class, "store"])->name("store");
    Route::delete("/delete/{id}", [crud::class, "destroy"])->name("delete");
    Route::put('/rooms/{id}', [crud::class, 'update'])->name('room.update');

    Route::post("/store1", [crud::class, "store1"])->name("store1");

    Route::delete("/delete1/{id}", [crud1::class, "destroy"])->name("delete1");

    // Services
Route::post("/store2", [servicecontroller::class, "store"])->name("store2");
Route::delete("/delete2/{id}", [servicecontroller::class, "destroy"])->name("delete2");
    Route::put('/update2/{id}', [servicecontroller::class, 'update'])->name('update2');
  Route::post('/admin/orders/{id}/update-status', [crudclient::class, 'updateStatus'])->name('admin.orders.updateStatus');
  Route::delete('/admin/orders/{id}', [crudclient::class, 'destroy'])->name('admin.orders.destroy');
Route::get('/admin/invoice/{reservationId}', [crud::class, 'generateInvoice'])->name('admin.invoice');
Route::put('/payments/{id}', [PaymentController::class, 'update'])->name('payments.update');
Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
Route::put('/reservations/{id}', [crud::class, 'update3'])->name('reservations.update');
Route::get('/reservations/{id}', [crud::class, 'show3'])->name('reservations.show');
Route::delete('/reservations/{id}', [crud::class, 'destroy3'])->name('reservations.destroy');

    // Staff Management Routes
    Route::prefix('admin')->group(function () {
        Route::get('/staff', [StaffController::class, 'index'])->name('admin.staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('admin.staff.store');
        Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('admin.staff.update');
        Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('admin.staff.destroy');
    });
});
Route::get('/client', [Authentification::class, 'showclientlogin'])->name('client.login');
Route::post('/client/login', [Authentification::class, 'loginclient'])->name('client.login.submit');
Route::middleware(['auth:client'])->group(function () {
    Route::get('/client/dashboard', [crudclient::class, 'index'])->name('client.dashboard');
    Route::post('/commander/{service}', [crudclient::class, 'store'])->name('commander');

    // Profile Management Routes
    Route::get('/client/profile', [ClientProfileController::class, 'show'])->name('client.profile');
    Route::put('/client/profile', [ClientProfileController::class, 'update'])->name('client.profile.update');

    Route::post('/client/logout', [Authentification::class, 'logoutClient'])->name('client.logout');
    Route::post('/service/payment/{id}', [crudclient::class, 'storePayment'])->name('service.payment.store');
    Route::get('/payment/checkout/{serviceId}', [PaymentController::class, 'createCheckoutSession'])->name('payment.checkout');
    Route::get('/payment/success/{serviceId}', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/cancel', [PaymentController::class, 'paymentCancel'])->name('payment.cancel');
Route::post('/reclamations', [crudclient::class, 'store88'])->name('reclamations.store');
Route::patch('/reclamations/{id}/status', [crudclient::class, 'updateStatus88'])->name('reclamations.updateStatus');
Route::delete('/reclamations/{id}', [crudclient::class, 'destroy88'])->name('reclamations.destroy');
Route::delete('/order/{id}', [crudclient::class, 'destroy'])->name('order.destroy')->middleware('auth:client');

});

// Staff Authentication Routes
Route::get('/staff/login', [StaffAuthController::class, 'showLogin'])->name('staff.login');
Route::post('/staff/login', [StaffAuthController::class, 'login'])->name('staff.login.submit');

// Protected Staff Routes
Route::middleware('auth:staff')->group(function () {
    // Dashboard
    Route::get('/staff/dashboard', [StaffViewController::class, 'dashboard'])
        ->middleware(\App\Http\Middleware\CheckPermission::class . ':view_dashboard')
        ->name('staff.dashboard');

    // Reservations
    Route::get('/staff/reservations', [StaffViewController::class, 'reservations'])
        ->middleware(\App\Http\Middleware\CheckPermission::class . ':manage_bookings')
        ->name('staff.reservations');

    // Rooms
    Route::get('/staff/rooms', [StaffViewController::class, 'rooms'])
        ->middleware(\App\Http\Middleware\CheckPermission::class . ':view_rooms')
        ->name('staff.rooms');

    // Clients
    Route::get('/staff/clients', [StaffViewController::class, 'clients'])
        ->middleware(\App\Http\Middleware\CheckPermission::class . ':manage_clients')
        ->name('staff.clients');

    // Services
    Route::get('/staff/services', [StaffViewController::class, 'services'])
        ->middleware(\App\Http\Middleware\CheckPermission::class . ':view_services')
        ->name('staff.services');

    Route::post('/staff/logout', [StaffAuthController::class, 'logout'])->name('staff.logout');

    // Staff Profile Routes
    Route::get('/staff/profile', [StaffViewController::class, 'profile'])->name('staff.profile');
    Route::put('/staff/profile', [StaffViewController::class, 'updateProfile'])->name('staff.profile.update');

    // Receptionist Routes
    Route::middleware(\App\Http\Middleware\CheckPermission::class . ':manage_bookings')->group(function () {
        // Reservations
        Route::post('/staff/reservations', [StaffViewController::class, 'storeReservation'])->name('staff.reservations.store');
        Route::put('/staff/reservations/{id}', [StaffViewController::class, 'updateReservation'])->name('staff.reservations.update');
        Route::delete('/staff/reservations/{id}', [StaffViewController::class, 'destroyReservation'])->name('staff.reservations.destroy');
        Route::post('/staff/reservations/{id}/check-in', [StaffViewController::class, 'checkIn'])->name('staff.reservations.check-in');
        Route::post('/staff/reservations/{id}/check-out', [StaffViewController::class, 'checkOut'])->name('staff.reservations.check-out');
    });

    // Manager and Admin Routes
    Route::middleware(\App\Http\Middleware\CheckPermission::class . ':manage_services')->group(function () {
        Route::post('/staff/services', [StaffViewController::class, 'storeService'])->name('staff.services.store');
        Route::put('/staff/services/{id}', [StaffViewController::class, 'updateService'])->name('staff.services.update');
        Route::delete('/staff/services/{id}', [StaffViewController::class, 'destroyService'])->name('staff.services.destroy');
    });

    Route::middleware(\App\Http\Middleware\CheckPermission::class . ':manage_rooms')->group(function () {
        Route::post('/staff/rooms', [StaffViewController::class, 'storeRoom'])->name('staff.rooms.store');
        Route::put('/staff/rooms/{id}', [StaffViewController::class, 'updateRoom'])->name('staff.rooms.update');
        Route::delete('/staff/rooms/{id}', [StaffViewController::class, 'destroyRoom'])->name('staff.rooms.destroy');
        Route::put('/staff/rooms/{id}/status', [StaffViewController::class, 'updateRoomStatus'])->name('staff.rooms.update-status');
    });
});

Route::middleware(['auth:staff'])->prefix('staff')->name('staff.')->group(function () {
    // Client routes
    Route::get('/clients', [StaffViewController::class, 'clients'])->name('clients');
    Route::get('/clients/create', [StaffViewController::class, 'createClient'])->name('clients.create');
    Route::post('/clients', [StaffViewController::class, 'storeClient'])->name('clients.store');
    Route::get('/clients/{client}/edit', [StaffViewController::class, 'editClient'])->name('clients.edit');
    Route::put('/clients/{client}', [StaffViewController::class, 'updateClient'])->name('clients.update');
    Route::delete('/clients/{client}', [StaffViewController::class, 'deleteClient'])->name('clients.delete');
});

Route::middleware(['auth'])->group(function () {
    // ... existing routes ...
    
    // Reservations routes
    Route::post('/reservations', [StaffViewController::class, 'storeReservation'])->name('reservations.store');
    
    // ... existing routes ...
});





