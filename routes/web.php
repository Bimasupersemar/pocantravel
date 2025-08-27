<?php

use App\Models\Bus; 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\RoutesController;
use App\Http\Controllers\RouteBusController;
use App\Http\Controllers\SchedulesController;
use App\Models\Schedules;

Route::get('/', [App\Http\Controllers\SchedulesController::class, 'publicIndex']);
Route::get('/dashboard', [App\Http\Controllers\SchedulesController::class, 'publicIndex'])->name('dashboard');
Route::get('/search-schedules', [SchedulesController::class, 'search'])->name('search.schedules');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
Route::get('/dashboard', [App\Http\Controllers\SchedulesController::class, 'publicIndex'])->name('dashboard');

    Route::resource('buses', BusController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('routes', RoutesController::class);
    Route::resource('schedules', SchedulesController::class);
    Route::get('/orders/create/{schedule_id}', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/payments/create/{order_id}', [PaymentController::class, 'create'])->name('payments.create');
Route::post('/payments/store/{order}', [PaymentController::class, 'store'])->name('payments.store');

    
});

Route::middleware(['auth'])->group(function () {
       Route::get('/admin', [OrderController::class, 'adminIndex'])->name('admin.dashboard');   
    Route::get('admin.orders', [OrderController::class, 'orders'])->name('admin.orders');
        Route::resource('routebus', RouteBusController::class)->only(['create', 'store', 'index']);
     Route::resource('buses', BusController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('payment', PaymentController::class);
    Route::resource('routes', RoutesController::class);
    Route::resource('schedules', SchedulesController::class);

    Route::get('/get-price/{route_id}/{bus_id}', function ($route_id, $bus_id) {
    $price = \App\Models\RouteBus::where('route_id', $route_id)
             ->where('bus_id', $bus_id)
             ->value('price');
    return response()->json(['price' => $price]);
})->name('get.price');

});
