<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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
Route::get('/',[HomeController::class , 'index'])->name('index');

Route::get('/redirects', [HomeController::class, 'redirects'])->name('redirect');

Route::post('/addcart/{id}', [HomeController::class, 'addcart'])->name('addcart');

Route::get('/showcart/{id}', [HomeController::class, 'showcart'])->name('showcart');

Route::get('/remove/{id}', [HomeController::class, 'remove'])->name('remove');

Route::post('/orderconfirm', [HomeController::class, 'orderconfirm'])->name('orderconfirm');



Route::middleware('admin')->group(function () {
    
    Route::get('/users', [AdminController::class, 'user'])->name('users');

    Route::get('/deletemenu/{id}', [AdminController::class, 'deletemenu'])->name('deletemenu');
    Route::get('/editemenu/{id}', [AdminController::class, 'editemenu'])->name('editemenu');
    Route::post('/update/{id}', [AdminController::class, 'update'])->name('update');
    Route::get('/foodmenu', [AdminController::class, 'foodmenu'])->name('foodmenu');

    Route::post('/uploadfood', [AdminController::class, 'uploadfood'])->name('upload');

    Route::get('/deleteuser/{id}', [AdminController::class, 'delete'])->name('deleteuser');

    Route::post('/reservation', [AdminController::class, 'reservation'])->name('reservation');
    Route::get('/viewreservation', [AdminController::class, 'viewreservation'])->name('viewreservation');

    Route::get('/viewchef', [AdminController::class, 'viewchef'])->name('viewchef');
    Route::post('/uploadchef', [AdminController::class, 'uploadchef'])->name('uploadchef');
    Route::get('/editechef/{id}', [AdminController::class, 'editechef'])->name('editechef');
    Route::post('/updatechef/{id}', [AdminController::class, 'updatechef'])->name('updatechef');
    Route::get('/deletechef/{id}', [AdminController::class, 'deletechef'])->name('deletechef');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');

    Route::get('/search', [AdminController::class, 'search'])->name('search');

});




















Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
