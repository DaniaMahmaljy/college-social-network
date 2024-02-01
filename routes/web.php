<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\MyprofileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\MajorController;


use Illuminate\Support\Facades\Auth;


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

Route::post('/myprofile/update', [MyprofileController::class, 'update'])->name('myprofile.update');
Route::get('/myprofile/edit{user}', [MyprofileController::class, 'edit'])->name('myprofile.edit');



Route::get('/', [HomeController ::class , 'index'])->name('home');
Route::resource('posts', PostController::class);
Route::resource('news', NewsController::class);

Route::get('search', [HomeController::class,'search'])->name('search');


Route::get('/majors/create',[MajorController::class, 'create'])->name('majors.create');
Route::post('/majors/store',[MajorController::class, 'store'])->name('majors.store');
Route::get('/majors/{major}',[MajorController::class, 'show'])->name('majors.show');



Route::post('/comment/store', [CommentController::class, 'store'])->name('comment.add');
Route::post('/reply/store',  [CommentController::class, 'replyStore'])->name('reply.add');

Route::get('/dash',[DashboardController ::class , 'dashboard'])->name('dash');
  //return view('admin-dashboard');
Route::get('/users',[DashboardController::class, 'users'])->name('users');
Route::get('/requests',[RequestController::class, 'index'])->name('requests');
Route::get('/request/{request}',[RequestController::class, 'show'])->name('request.show');
Route::get('/accept/{request}', [RequestController::class, 'accept'])->name('request.accept');


Route::get('myprofile/{user}', [MyprofileController::class, 'show'])->name('myprofile.show');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
