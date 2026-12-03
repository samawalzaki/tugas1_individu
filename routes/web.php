<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminFoodController;
use App\Models\Food;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminCompanyProfileController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\FoodReportController;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;

Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/food', [FoodController::class, 'index'])
    ->name('food');

Route::get('/food/{id}', [FoodController::class, 'show'])
    ->name('food.detail');

Route::get('/about', function () {
    return view('about');
})->name('about');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Login Admin
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/actionlogin', [LoginController::class, 'actionLogin'])
    ->name('action.login');

    // Logout Admin
Route::post('/logout', [LoginController::class, 'actionLogout'])
    ->name('logout');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
Route::get('/', function () {
    $totalFood = Food::count();
    $totalArticles = Article::count();
    $totalProfiles = CompanyProfile::count();
    $totalGallery = Gallery::count();

    return view('admin.dashboard', compact(
        'totalFood',
        'totalArticles',
        'totalProfiles',
        'totalGallery'
    ));
})->name('dashboard');

    // CRUD Food
Route::resource('food', AdminFoodController::class)->except(['show']);

Route::get('/food/pdf', [FoodReportController::class, 'index'])
    ->name('food.pdf');

Route::resource('articles', AdminArticleController::class)->except(['show']);

Route::resource('company-profile', AdminCompanyProfileController::class)
    ->except(['show']);
    
Route::resource('gallery', AdminGalleryController::class)->except(['show']);
});

