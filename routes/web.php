<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Model Imports
use App\Models\Product;
use App\Models\Order;

// User Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserOrderController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (GUEST & USER)
|--------------------------------------------------------------------------
*/

// 1. HOME PAGE
Route::get('/', function () {
    // Ambil 4 produk buat ditampilkan di halaman depan
    $best_sellers = Product::take(4)->get();
    return view('home', compact('best_sellers'));
})->name('home');

// 2. MENU & PRODUK
Route::get('/menu', [ProductController::class, 'index'])->name('menu.index');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// 3. KERANJANG (CART)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::delete('/remove-from-cart', [CartController::class, 'remove'])->name('cart.remove');

// 4. CHECKOUT
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// 5. HALAMAN LAIN
Route::get('/about', function () {
    return view('about');
})->name('about');


/*
|--------------------------------------------------------------------------
| USER AUTH ROUTES (DASHBOARD & PROFILE)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard User (Lihat Riwayat Pesanan Sendiri)
    Route::get('/dashboard', function () {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->get();
        return view('dashboard', compact('orders'));
    })->name('dashboard');

    // Detail Pesanan User
    Route::get('/my-orders/{id}', [UserOrderController::class, 'show'])->name('user.orders.show');
});

// Profile Management (Bawaan Breeze/Laravel)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (KHUSUS ROLE ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // 1. Dashboard Utama Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // 2. Manajemen Menu (Produk) - CRUD LENGKAP
    // Route resource otomatis bikin: index, create, store, edit, update, destroy
    Route::resource('products', AdminProductController::class);

    // 3. Manajemen Pesanan (Lihat Detail & Update Status)
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{id}', [AdminOrderController::class, 'update'])->name('orders.update');

});

require __DIR__ . '/auth.php';
