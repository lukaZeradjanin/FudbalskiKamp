<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomePageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrijavaController;
use App\Http\Controllers\KampController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TreningController;


Route::get('/',[HomePageController::class,'index'])->name('welcome');

Route::get('/kontakt',[HomePageController::class,'contact'])->name('contact');

Route::get('/register', [AuthController::class, 'showRegister'])->name('show.register');
Route::post('/register', [AuthController::class, 'store'])->name('register');

Route::get('/login', [AuthController::class, 'showLogin'])->name('show.login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['admin'])->group(function() {
 Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
   Route::get('/admin/kampovi/create', [AdminController::class, 'createKamp'])->name('kampovi.create');
    Route::post('/admin/kampovi', [AdminController::class, 'storeKamp'])->name('kampovi.store');
    Route::get('/admin/kampovi/{id}/edit', [AdminController::class, 'editKamp'])->name('kampovi.edit');
    Route::put('/admin/kampovi/{id}', [AdminController::class, 'updateKamp'])->name('kampovi.update');
    Route::delete('/admin/kampovi/{id}', [AdminController::class, 'destroyKamp'])->name('kampovi.destroy');

     Route::get('/admin/user/create', [AdminController::class, 'createUser'])->name('admin.user.create');
    Route::post('/admin/user', [AdminController::class, 'storeUser'])->name('admin.user.store');
    Route::get('/admin/user/{id}/edit', [AdminController::class, 'editUser'])->name('admin.user.edit');
    Route::put('/admin/user/{id}', [AdminController::class, 'updateUser'])->name('admin.user.update');
    Route::delete('/admin/user/{id}', [AdminController::class, 'destroyUser'])->name('admin.user.destroy');

     Route::get('/admin/prijave', [AdminController::class, 'prijave'])->name('admin.prijave');
       Route::put('/admin/prijave/{id}', [AdminController::class, 'updatePrijava'])->name('admin.prijava.update');
    Route::put('/admin/prijave/{id}/status', [AdminController::class, 'updatePrijavaStatus'])->name('admin.prijave.updateStatus');


Route::get('/admin/trening/create', [AdminController::class, 'createTrening'])->name('admin.treninzi1.create');
Route::post('/admin/trening', [AdminController::class, 'storeTrening'])->name('admin.treninzi1.store');
Route::get('/admin/trening/{id}/edit', [AdminController::class, 'editTrening'])->name('admin.treninzi1.edit');
Route::put('/admin/trening/{id}', [AdminController::class, 'updateTrening'])->name('admin.treninzi1.update');
Route::delete('/admin/trening/{id}', [AdminController::class, 'destroyTrening'])->name('admin.treninzi1.destroy');

});
Route::post('/contact/send', [HomePageController::class, 'sendContact'])->name('contact.send');

Route::get('/okampu', [HomePageController::class, 'about'])->name('about');



Route::post('/prijava', [PrijavaController::class, 'store'])->name('prijava.store');
Route::get('/prijave', [PrijavaController::class, 'index'])->name('prijava.index');
Route::delete('/prijava/{id}', [PrijavaController::class, 'destroy'])->name('prijava.destroy');


Route::get('/kampovi1/filter', [KampController::class, 'filter'])->name('kampovi1.filter');



Route::middleware('auth')->group(function () {

    Route::get('/profil', [UserController::class, 'profil'])->name('user.profil');


 Route::put('/profil/update/{id}', [UserController::class, 'updateUser'])->name('user.update');

});



Route::middleware(['auth'])->group(function () {
    Route::get('/treninzi', [TreningController::class, 'index'])->name('treninzi.index');
  Route::get('/treninzi/create/{kamp_id?}', [TreningController::class, 'create'])->name('treninzi.create');
    Route::post('/treninzi', [TreningController::class, 'store'])->name('treninzi.store'); 
    Route::get('/treninzi/{id}/edit', [TreningController::class, 'edit'])->name('treninzi.edit');
    Route::put('/treninzi/{id}', [TreningController::class, 'update'])->name('treninzi.update');
    Route::delete('/treninzi/{id}', [TreningController::class, 'destroy'])->name('treninzi.destroy');
});



