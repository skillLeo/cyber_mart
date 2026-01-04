<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/* ===========================
   PUBLIC ROUTES
   =========================== */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product_details/{id}', [HomeController::class, 'ProductDetails']);
Route::get('/shop', [HomeController::class, 'ShopPage'])->name('user.shop');
Route::get('/contact', [HomeController::class, 'ContactPage'])->name('user.contact');
Route::get('/search-a-product', [HomeController::class, 'SearchProduct']);
Route::get('/technology-news', [HomeController::class, 'GetTechnologyNews'])->name('news');

/* ===========================
   AUTHENTICATED ROUTES
   =========================== */
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    
    // Main Dashboard Redirect
    Route::get('/dashboard', [HomeController::class, 'Home'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'Home']);
    
    // Common User Routes
    Route::get('/user/logout', [HomeController::class, 'UserLogout'])->name('user.logout');
    Route::get('/update-password', [HomeController::class, 'UpdatePassword']);
    
    /* ===========================
       BUYER ROUTES (usertype = 0)
       =========================== */
    Route::middleware(['role:0'])->group(function () {
        Route::get('/my-account', [HomeController::class, 'UserAccount'])->name('user.account');
        Route::post('/add-to-cart/{id}', [HomeController::class, 'AddToCart']);
        Route::get('/my-cart', [HomeController::class, 'CartPage'])->name('user.cart');
        Route::get('/remove-product-from-cart/{id}', [HomeController::class, 'RemoveProductFromCart']);
        Route::get('/clear-cart', [HomeController::class, 'ClearCart'])->name('user.clear_cart');
        Route::get('/checkout', [HomeController::class, 'Checkout'])->name('user.checkout');
        Route::get('/cash-order', [HomeController::class, 'CashOrder']);
        Route::get('/order-received/{id}', [HomeController::class, 'OrderReceived']);
        Route::get('/cancel-order/{id}', [HomeController::class, 'CancelOrder']);
   
        Route::get('/user/orders', [HomeController::class, 'UserOrders'])->name('user.orders');

    });
    
    /* ===========================
       SELLER ROUTES (usertype = 1)
       =========================== */
    Route::middleware(['role:1'])->prefix('seller')->group(function () {
        Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('seller.dashboard');
        Route::get('/add-product', [SellerController::class, 'addProductView'])->name('seller.add_product_view');
        Route::post('/add-product', [SellerController::class, 'addProduct'])->name('seller.add_product');
        Route::get('/products', [SellerController::class, 'showProducts'])->name('seller.products');
        Route::get('/edit-product/{id}', [SellerController::class, 'editProduct'])->name('seller.edit_product');
        Route::post('/update-product/{id}', [SellerController::class, 'updateProduct'])->name('seller.update_product');
        Route::get('/delete-product/{id}', [SellerController::class, 'deleteProduct'])->name('seller.delete_product');
        Route::get('/orders', [SellerController::class, 'viewOrders'])->name('seller.orders');
    });
    
    /* ===========================
       SUPER ADMIN ROUTES (usertype = 2)
       =========================== */
    Route::middleware(['role:2'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('superadmin.dashboard');
        
        // Categories
        Route::get('/view_category', [AdminController::class, 'ViewCategory'])->name('admin.category');
        Route::post('/add_category', [AdminController::class, 'AddCategory'])->name('admin.add_category');
        Route::get('/delete_category/{id}', [AdminController::class, 'DeleteCategory']);
        
        // Products
        Route::get('/admin/products', [AdminController::class, 'ShowAllProducts'])->name('admin.products');
        Route::get('/admin/approve-product/{id}', [AdminController::class, 'ApproveProduct'])->name('admin.approve_product');
        Route::get('/admin/reject-product/{id}', [AdminController::class, 'RejectProduct'])->name('admin.reject_product');
        Route::get('/admin/delete-product/{id}', [AdminController::class, 'DeleteProduct'])->name('admin.delete_product');
        Route::get('/admin/search-product', [AdminController::class, 'SearchProduct'])->name('admin.search_product');;

        // Orders
        Route::get('/admin/search-order', [AdminController::class, 'SearchOrder'])->name('admin.search_order');

        Route::get('/orders', [AdminController::class, 'ViewOrders'])->name('admin.orders');
        Route::get('/show_products', [AdminController::class, 'ShowAllProducts'])->name('admin.show_products');

        Route::get('/user-orders', [AdminController::class, 'ViewOrders'])->name('admin.user_orders');
        Route::post('/update-order/{id}', [AdminController::class, 'UpdateOrderStatus'])->name('admin.update_order');
        Route::get('/print-bill/{id}', [AdminController::class, 'PrintBill'])->name('admin.print_bill');
        Route::get('/search-order', [AdminController::class, 'SearchOrder']);
        
        // Users
        Route::get('/sellers', [AdminController::class, 'ViewSellers'])->name('admin.sellers');
        Route::get('/buyers', [AdminController::class, 'ViewBuyers'])->name('admin.buyers');
        Route::get('/delete-user/{id}', [AdminController::class, 'DeleteUser'])->name('admin.delete_user');

    });
});