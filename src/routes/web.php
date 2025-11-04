<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserShopRequestController;
use App\Http\Controllers\CompanyUserController;
use App\Http\Controllers\CompanyUserRequestController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\SaleController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');




Route::middleware(['auth'])->group(function() {
    Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');

    Route::get('/companies/search', [CompanyController::class, 'search'])->name('companies.search');
    Route::post('/companies/join-request/{company}', [CompanyController::class, 'joinRequest'])->name('companies.join-request');

    Route::get('/companies/requests', [CompanyController::class, 'requests'])->name('companies.requests'); // admin only
    Route::post('/companies/requests/{user}/{company}/update', [CompanyController::class, 'updateRequest'])->name('companies.requests.update'); // approve/reject
});


Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// New: UserShopRequestController routes for shop requests
Route::middleware(['auth'])->group(function () {

    // Shops page দেখাবে
    Route::get('/shops', [UserShopRequestController::class, 'index'])->name('shops.index');

    // Shop এ request পাঠানো
    Route::post('/shops/request', [UserShopRequestController::class, 'sendRequest'])->name('shops.request');



Route::middleware('auth')->group(function () {
    Route::get('/companies/requests', [CompanyController::class, 'requests'])->name('companies.requests');
    Route::post('/companies/requests/{id}/approve', [CompanyController::class, 'approveRequest'])->name('companies.requests.approve');
    Route::post('/companies/requests/{id}/reject', [CompanyController::class, 'rejectRequest'])->name('companies.requests.reject');
     Route::get('/companies', [CompanyController::class, 'userCompanies'])->name('companies.userList');
    Route::post('/companies/{company}/request-join', [CompanyController::class, 'requestJoin'])->name('companies.requestJoin');

    Route::get('/companies/search', [CompanyController::class, 'search'])->name('companies.search');    

});

    Route::middleware(['auth'])->group(function () {
        Route::post('/join/{shop}', [CompanyUserController::class, 'sendJoinRequest'])->name('join.request');
        Route::post('/accept/{id}', [CompanyUserController::class, 'acceptRequest'])->name('join.accept');
    });


    Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::post('/dashboard/select-shop/{id}',[DashboardController::class,'selectShop']);

    Route::get('/company-user-requests',[CompanyUserRequestController::class,'index'])->name('company_user_requests.index');
    Route::post('/company-user-requests/{id}/approve',[CompanyUserRequestController::class,'approve'])->name('company_user_requests.approve');
    Route::post('/company-user-requests/{id}/reject',[CompanyUserRequestController::class,'reject'])->name('company_user_requests.reject');
    Route::post('/company-user-requests/{id}/pending', [CompanyUserRequestController::class, 'setPending'])->name('company_user_requests.pending');


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/add-item', [DashboardController::class, 'addItem'])->name('dashboard.add-item');
Route::post('/dashboard/add-sale', [DashboardController::class, 'addSale'])->name('dashboard.add-sale');
Route::post('/dashboard/select-shop/{id}', [DashboardController::class, 'selectShop']);
Route::post('/dashboard/add-stock', [DashboardController::class, 'addStock'])->name('dashboard.add-stock');


});

Route::post('/dashboard/add-stock', [DashboardController::class, 'addStock'])->name('dashboard.add-stock');
Route::put('/dashboard/update-item/{id}', [DashboardController::class, 'updateItem'])->name('dashboard.update-item');
Route::delete('/dashboard/delete-item/{id}', [DashboardController::class, 'deleteItem'])->name('dashboard.delete-item');


});






Route::middleware(['auth'])->group(function () {
    // Dashboard Route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/select-shop/{id}', [DashboardController::class, 'selectShop'])->name('select.shop');

    // --- ITEM ROUTES (Inventory/Purchasing) ---
    // Includes: index, create, store, show, edit, update, destroy
    Route::resource('items', ItemController::class)->except(['show']);

    // If you prefer to keep 'addStock' separate, you can add it back:
    // Route::post('/items/add-stock', [ItemController::class, 'addStock'])->name('items.add.stock'); 
    
    // --- SALE ROUTES (Transactions) ---
    // Includes: index, create, store
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store']);
});




Route::get('/sales/invoice', [App\Http\Controllers\SaleController::class, 'invoice'])->name('sales.invoice');