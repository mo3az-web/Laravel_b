<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminOnly;



Route::get('/', function () {
    return view('welcome');
});



Route::get('/login', function () {
    return view('login');
})->name('login');
Route::get('/logout', [AuthController::class, 'logout'])
->name('logout');
Route::get('/register', function(){
    return view('register');
})->name('register');
Route::post('/handleSignup', [AuthController::class, 'register'])->name('handleSignup');





Route::get('/admin/users/{id}/edit', [AdminController::class, 'edit'])
    ->middleware(AdminOnly::class)
    ->name('admin.users.edit');
Route::put('/admin/users/{id}', [AdminController::class, 'update'])
    ->middleware(AdminOnly::class)
    ->name('admin.users.update');
Route::delete('/admin/users/{id}', [AdminController::class, 'destroy'])
    ->middleware(AdminOnly::class)
    ->name('admin.users.destroy');
Route::get('/admin/users', [AdminController::class, 'usersControl'])
     ->middleware(AdminOnly::class)
     ->name('admin.usersControl');
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(AdminOnly::class)->name('admin.dashboard');
Route::get('/admin/dashboard/usersControl', [AdminController::class, 'showUsers'])
     ->middleware(AdminOnly::class)
     ->name('admin.showUsers');
Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');



Route::get('/personal-profile/edit', [UserController::class, 'editProfile'])
     ->middleware('auth')
     ->name('user.editProfile');
Route::post('/personal-profile/update', [UserController::class, 'updateProfile'])
     ->middleware('auth')
     ->name('user.updateProfile');
Route::get('/blog',[UserController::class, 'index'], function () {
    return view('user.blog');
})->middleware('auth')->name('user.blog');
Route::get('/personal-profile', [UserController::class, 'personalProfile'])
     ->middleware('auth')
     ->name('user.personalProfile');
Route::post('/login', [AuthController::class, 'Login'])->name('handelSignin');
