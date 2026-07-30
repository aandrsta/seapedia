<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\RoleSelectionController;
use App\Http\Controllers\Seller\StoreController;
use App\Http\Controllers\Seller\ProductController;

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

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductCatalogController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductCatalogController::class, 'show'])->name('products.show');
Route::get('/stores/{id}', [ProductCatalogController::class, 'showStore'])->name('stores.show');
Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

// Guest only routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::get('/select-role', [RoleSelectionController::class, 'show'])->name('select-role');
    Route::post('/select-role', [RoleSelectionController::class, 'select'])->name('select-role.store');
    
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/partnership', [ProfileController::class, 'partnership'])->name('profile.partnership');
    Route::post('/profile/partnership', [ProfileController::class, 'storePartnership'])->name('profile.partnership.store');

    // Dashboard routes protected by active role middleware
    Route::middleware(['ensure_role'])->group(function () {
        Route::get('/dashboard/buyer', function () {
            return redirect()->route('home');
        })->middleware('role:buyer')->name('dashboard.buyer');

        // Buyer Specific Routes
        Route::middleware('role:buyer')->group(function () {
            Route::get('/buyer/wallet', [\App\Http\Controllers\Buyer\WalletController::class, 'index'])->name('buyer.wallet');
            Route::post('/buyer/wallet/topup', [\App\Http\Controllers\Buyer\WalletController::class, 'topup'])->name('buyer.wallet.topup');

            // Address Management Routes
            Route::get('/buyer/addresses', [\App\Http\Controllers\Buyer\AddressController::class, 'index'])->name('buyer.addresses.index');
            Route::post('/buyer/addresses', [\App\Http\Controllers\Buyer\AddressController::class, 'store'])->name('buyer.addresses.store');
            Route::put('/buyer/addresses/{address}', [\App\Http\Controllers\Buyer\AddressController::class, 'update'])->name('buyer.addresses.update');
            Route::delete('/buyer/addresses/{address}', [\App\Http\Controllers\Buyer\AddressController::class, 'destroy'])->name('buyer.addresses.destroy');
            // Cart Routes
            Route::get('/cart', [\App\Http\Controllers\Buyer\CartController::class, 'index'])->name('cart.index');
            Route::post('/cart/add', [\App\Http\Controllers\Buyer\CartController::class, 'store'])->name('cart.store');
            Route::put('/cart/{cartItem}', [\App\Http\Controllers\Buyer\CartController::class, 'update'])->name('cart.update');
            Route::delete('/cart/{cartItem}', [\App\Http\Controllers\Buyer\CartController::class, 'destroy'])->name('cart.destroy');

            // Checkout Routes
            Route::get('/checkout', [\App\Http\Controllers\Buyer\CheckoutController::class, 'index'])->name('checkout.index');
            Route::post('/checkout/process', [\App\Http\Controllers\Buyer\CheckoutController::class, 'process'])->name('checkout.process');
            Route::get('/checkout/success/{order}', [\App\Http\Controllers\Buyer\CheckoutController::class, 'success'])->name('checkout.success');

            // Order History Routes
            Route::get('/buyer/orders', [\App\Http\Controllers\Buyer\OrderHistoryController::class, 'index'])->name('buyer.orders.index');
            Route::get('/buyer/orders/{order}', [\App\Http\Controllers\Buyer\OrderHistoryController::class, 'show'])->name('buyer.orders.show');
        });

        Route::get('/dashboard/seller', function () {
            return view('dashboard.seller.index');
        })->middleware('role:seller')->name('dashboard.seller');

        Route::get('/dashboard/driver', function () {
            return view('dashboard.driver.index');
        })->middleware('role:driver')->name('dashboard.driver');

        Route::get('/dashboard/admin', function () {
            return view('dashboard.admin.index');
        })->middleware('role:admin')->name('dashboard.admin');

        // Seller Specific Management Routes
        Route::middleware('role:seller')->group(function () {
            Route::get('/seller/store/create', [StoreController::class, 'create'])->name('seller.store.create');
            Route::post('/seller/store', [StoreController::class, 'store'])->name('seller.store.store');
            Route::get('/seller/store/edit', [StoreController::class, 'edit'])->name('seller.store.edit');
            Route::put('/seller/store', [StoreController::class, 'update'])->name('seller.store.update');

            Route::resource('/seller/products', ProductController::class)->names('seller.products');

            // Seller Orders Management Routes
            Route::get('/seller/orders', [\App\Http\Controllers\Seller\OrderController::class, 'index'])->name('seller.orders.index');
            Route::get('/seller/orders/{order}', [\App\Http\Controllers\Seller\OrderController::class, 'show'])->name('seller.orders.show');
            Route::post('/seller/orders/{order}/process', [\App\Http\Controllers\Seller\OrderController::class, 'process'])->name('seller.orders.process');
        });
    });
});
