<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Shop\CategoryController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\PaymentController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use Illuminate\Support\Facades\Route;

// ============ ADMIN ============
Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', AdminCategoryController::class)->names('categories');
        Route::resource('products', AdminProductController::class)->names('products');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [AdminOrderController::class, 'index'])->name('index');
    Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
    Route::post('/{order}/valider', [AdminOrderController::class, 'validatePayment'])->name('validate');
    Route::post('/{order}/rejeter', [AdminOrderController::class, 'rejectPayment'])->name('reject');
    Route::post('/{order}/statut', [AdminOrderController::class, 'updateStatus'])->name('update-status');
    Route::post('/{order}/annuler', [AdminOrderController::class, 'cancel'])->name('cancel');
    }); 
});

// ============ BOUTIQUE PUBLIQUE ============
Route::get('/', [HomeController::class, 'index'])->name('shop.home');
Route::get('/categorie/{category:slug}', [CategoryController::class, 'show'])->name('shop.category');
Route::get('/produit/{product:slug}', [ProductController::class, 'show'])->name('shop.product');

Route::get('/panier', [CartController::class, 'index'])->name('shop.cart');
Route::post('/panier/ajouter', [CartController::class, 'add'])->name('shop.cart.add');
Route::post('/panier/mettre-a-jour', [CartController::class, 'update'])->name('shop.cart.update');
Route::post('/panier/retirer', [CartController::class, 'remove'])->name('shop.cart.remove');

Route::get('/commander', [CheckoutController::class, 'show'])->name('shop.checkout');
Route::post('/commander', [CheckoutController::class, 'store'])->name('shop.checkout.store');

Route::get('/commande/{order:order_number}/confirmation', [OrderController::class, 'confirmation'])->name('shop.order.confirmation');

Route::get('/commande/{order:order_number}/paiement', [PaymentController::class, 'show'])->name('shop.payment');
Route::post('/commande/{order:order_number}/paiement', [PaymentController::class, 'store'])->name('shop.payment.store');