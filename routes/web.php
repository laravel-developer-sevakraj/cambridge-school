<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminLoginController;

// Route::get('/', [HomeComtroller::class, 'homelayout'])->name('homelayout');
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/about', [HomeController::class, 'about'])->name('home.about');
Route::get('/message', [HomeController::class, 'message'])->name('home.message');
Route::get('/facilities', [HomeController::class, 'facilities'])->name('home.facilities');
Route::get('/admission', [HomeController::class, 'admission'])->name('home.admission');
Route::get('/fees', [HomeController::class, 'fees'])->name('home.fees');

Route::get('/gallery', [HomeController::class, 'gallery'])->name('home.gallery');


    Route::get('/booklist', [HomeController::class, 'booklist'])
    ->name('home.booklist');
     Route::get('/publicdisclosure', [HomeController::class, 'publicdisclosure'])
    ->name('home.publicdisclosure');
      Route::get('/transfercertificate', [HomeController::class, 'transfercertificate'])
    ->name('home.transfercertificate');

    

          Route::get('/videogallery', [HomeController::class, 'videogallery'])
    ->name('home.videogallery');





Route::get('/admin/adminlayout', [AdminController::class, 'adminlayout'])
    ->name('admin.adminlayout');

    
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

//          Route::get('/contact', [ContactController::class, 'contact'])
//     ->name('home.contact');

//  Route::post('/contact/store', [ContactController::class, 'store'])
//      ->name('home.contact.store');


Route::get('/contact', [ContactController::class, 'contact'])
    ->name('home.contact');

Route::post('/contact/store', [ContactController::class, 'store'])
    ->name('home.contact.store');
Route::get('/admin/contacts', [ContactController::class, 'index'])
    ->name('admin.contacts.index');


// admin login routes //


Route::get('/admin', [AdminLoginController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'loginSubmit'])
    ->name('admin.login.submit');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])
    ->name('admin.logout');