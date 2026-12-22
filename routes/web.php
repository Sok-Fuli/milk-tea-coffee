<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\IngredientController as AdminIngredientController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Staff\AttendanceController as StaffAttendanceController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;

Route::get('/', [ProductController::class, 'index'])
    ->name('home');
// Public website pages
Route::view('/about', 'pages.about')->name('about');

Route::view('/store', 'pages.store')->name('store');

Route::view('/contact', 'pages.contact')->name('contact');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {

    // Admin routes
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'admin'])
                ->name('dashboard');

            // Admin Product Management
            Route::resource('products', AdminProductController::class)
                ->except(['show']);
                
            // Staff Management
            Route::resource('staff', AdminStaffController::class)
                ->except(['show']);
                       
            // Activate / Deactivate Staff
            Route::patch('/staff/{staff}/toggle-status', [
                AdminStaffController::class,
                'toggleStatus'
            ])->name('staff.toggleStatus');

            // Admin Category Management
            Route::resource('categories', AdminCategoryController::class)
                ->except(['show']);

            // Ingredient Inventory Management
            Route::get('/ingredients', [AdminIngredientController::class, 'index'])
                ->name('ingredients.index');

            Route::post('/ingredients/{ingredient}/restock', [AdminIngredientController::class, 'restock'])
                ->name('ingredients.restock');
                        
            // Admin Order Management
            Route::get('/orders', [AdminOrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
                ->name('orders.show');

            Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
                ->name('orders.updateStatus');
            
            Route::get('/account', function () {
                $user = auth()->user();

                $orders = $user->orders()
                    ->with('items.product')
                    ->latest()
                    ->take(5)
                    ->get();

                return view('account.index', compact('user', 'orders'));
            })->name('account.index');
            
            // Admin Attendance Management
            Route::get('/attendance', [AdminAttendanceController::class, 'index'])
                ->name('attendance.index');
            
            // Admin Attendance Management
            Route::get('/attendance', [
                AdminAttendanceController::class,
                'index'
            ])->name('attendance.index');

            Route::get('/attendance/{attendance}/edit', [
                AdminAttendanceController::class,
                'edit'
            ])->name('attendance.edit');

            Route::put('/attendance/{attendance}', [
                AdminAttendanceController::class,
                'update'
            ])->name('attendance.update');

            Route::post('/attendance/mark-absent', [
                AdminAttendanceController::class,
                'markAbsent'
            ])->name('attendance.markAbsent');
        });

            // Staff routes
            Route::middleware('role:staff')
                ->prefix('staff')
                ->name('staff.')
                ->group(function () {

                    // Staff Dashboard
                    Route::get('/dashboard', [DashboardController::class, 'staff'])
                        ->name('dashboard');

                    // Staff Attendance
                    Route::get('/attendance', [StaffAttendanceController::class, 'index'])
                        ->name('attendance.index');

                    Route::post('/attendance/check-in', [StaffAttendanceController::class, 'checkIn'])
                        ->name('attendance.checkIn');

                    Route::post('/attendance/check-out', [StaffAttendanceController::class, 'checkOut'])
                        ->name('attendance.checkOut');

                });
});

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add');

Route::post('/cart/update/{key}', [CartController::class, 'update'])
    ->name('cart.update');

Route::post('/cart/remove/{key}', [CartController::class, 'remove'])
    ->name('cart.remove');

// Customer checkout routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'placeOrder'])
        ->name('checkout.place');

    Route::get('/order-success/{orderId}', [CheckoutController::class, 'success'])
        ->name('checkout.success');
});

Route::middleware('auth')->group(function () {

    // Account page
    Route::get('/account', function () {
        $user = auth()->user();

        $orders = $user->orders()
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        return view('account.index', compact('user', 'orders'));
    })->name('account.index');

    // Customer order history
    Route::get('/my-orders', [OrderHistoryController::class, 'index'])
        ->name('orders.index');

    Route::get('/my-orders/{id}', [OrderHistoryController::class, 'show'])
        ->name('orders.show');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/orders', [AdminOrderController::class, 'index'])
    ->name('orders.index');

Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
    ->name('orders.show');

Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
    ->name('orders.updateStatus');
