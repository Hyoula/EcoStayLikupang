<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\KolabController;
use App\Http\Controllers\TherbalController;
use App\Http\Controllers\Backend\DataController;
use App\Http\Controllers\Backend\SpotController;
use App\Http\Controllers\Backend\CentrePointController;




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

// Route::get('/', function () {
//     return view('index');
// })->name('home');

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::view('about', 'about')->name('about');
Route::get('tanaman-herbal', [HomeController::class, 'therbal'])->name('tanaman-herbal');
Route::get('produk-kolab', [HomeController::class, 'umkm'])->name('produk-kolab');
// Route::view('booking', 'booking')->name('booking');
Route::view('contact', 'contact')->name('contact');
Route::view('destination', 'destination')->name('destination');
// Route::view('package', 'package')->name('package');
Route::get('homes', [HomeController::class, 'homes'])->name('homes');
Route::get('/detail-spot/{slug}',[HomeController::class,'detailSpot'])->name('detail-spot');
Route::get('/detail-umkm/{slug}',[HomeController::class,'detailUmkm'])->name('detail-umkm');
Route::get('/detail-kolab/{slug}',[HomeController::class,'detailKolab'])->name('detail-kolab');
Route::get('/detail-therbal/{slug}',[HomeController::class,'detailTherbal'])->name('detail-therbal');
Route::view('team', 'team')->name('team');
Route::view('guidebook', 'guidebook')->name('guidebook');
Route::view('testimonial', 'testimonial')->name('testimonial');
Route::view('404', '404')->name('404');
// routes/web.php// routes/web.php
Route::get('/search', [SearchController::class, 'search'])->name('search');

Route::post('/search-qr', [SearchController::class, 'store'])->name('search-qr');
Route::post('/search-qr-image', [SearchController::class, 'image'])->name('search-qr-image');
Route::post('/process-qr-code', [SearchController::class, 'process']);
Route::post('/send-message', [MessageController::class, 'store'])->name('send.message');



Route::get('/login', [LoginController::class, 'index'])->name('login');
// Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login_proses', [LoginController::class, 'login_proses'])->name('login_proses');

Route::group(['prefix' => 'admin', 'middleware' => ['auth'], 'as' => 'admin.'], function() {
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // Route::get('/detail-spot/{slug}',[\App\Http\Controllers\HomeController::class,'detailSpot'])->name('detail-spot');

    Route::middleware('userAkses:superAdmin,admin')->group(function() {
        Route::get('/layersGroup', [AdminController::class, 'layerGroup'])->name('layersGroup');
        Route::get('/Koordinat', [AdminController::class, 'getKoordinat'])->name('Koordinat');
        Route::get('/markers', [AdminController::class, 'marker'])->name('markers');
        Route::get('/kelola-homestay', [AdminController::class, 'map'])->name('kelola-homestay');

        // Route::get('/centre-point/data', [DataController::class, 'centrepoint'])->name('centre-point.data');
        // Route::get('/centre-point/create', [CentrePointController::class, 'create'])->name('centre-point.create');
        // Route::post('/centre-point/store', [CentrePointController::class, 'store'])->name('centre-point.store');
        // Route::get('/centre-point/edit/{id}', [CentrePointController::class, 'edit'])->name('centre-point.edit');
        // Route::put('/centre-point/update/{id}', [CentrePointController::class, 'update'])->name('centre-point.update');
        // Route::delete('/centre-point/destroy/{id}', [CentrePointController::class, 'destroy'])->name('centre-point.destroy');
        // Route::delete('/spot/destroy/{id}', [SpotPointController::class, 'destroy'])->name('spot.destroy');
        Route::get('/centre-point/data', [DataController::class, 'centrepoint'])->name('centre-point.data');
        Route::get('/spot/data', [DataController::class, 'spot'])->name('spot.data');
        Route::get('spots/{spot}/edit', [SpotController::class, 'edit'])->name('spot.edit');
        Route::delete('spots/{spot}', [SpotController::class, 'destroy'])->name('spot.destroy');

        // Route::resource('/centre-point', [CentrePointController::class]);
        // Route::resource('/centre-point', 'CentrePointController');
        // Route::resource('/spot', 'SpotController');
        Route::resource('centre-point', CentrePointController::class);
        Route::resource('spot', SpotController::class);
        // Route::resource('/spot', [SpotController::class]);
        // Route::get('/centre-point', [CentrePointController::class, 'index'])->name('centre-point');
        Route::resource('/testimonials', TestimonialController::class)->except(['create', 'show', 'edit']);

        Route::get('/createHost', [AdminController::class, 'createHost'])->name('userHost.create');
        Route::post('/storeHost', [AdminController::class, 'storeHost'])->name('userHost.store');
        Route::get('/editHost/{id}', [AdminController::class, 'editHost'])->name('userHost.edit');
        Route::put('/updateHost/{id}', [AdminController::class, 'updateHost'])->name('userHost.update');

        Route::resource('umkm', UmkmController::class);
        Route::get('umkm/{umkm}/edit', [UmkmController::class, 'edit'])->name('umkm.edit');
        Route::delete('umkm/{umkm}', [UmkmController::class, 'destroy'])->name('umkm.destroy');

        Route::resource('kolab', KolabController::class);
        Route::get('kolab/{kolab}/edit', [KolabController::class, 'edit'])->name('kolab.edit');
        Route::delete('kolab/{kolab}', [KolabController::class, 'destroy'])->name('kolab.destroy');

        Route::resource('therbal', TherbalController::class);
        Route::get('therbal/{therbal}/edit', [TherbalController::class, 'edit'])->name('therbal.edit');
        Route::delete('therbal/{therbal}', [TherbalController::class, 'destroy'])->name('therbal.destroy');
    });

    Route::middleware('userAkses:admin,superAdmin,host')->group(function() {
        Route::get('/data-host', [AdminController::class, 'dataHost'])->name('dataHost');
    });

    Route::middleware('userAkses:superAdmin')->group(function() {
        Route::get('/user', [AdminController::class, 'index'])->name('index');
        Route::get('/data-admin', [AdminController::class, 'admin'])->name('admin');
        Route::get('/create', [AdminController::class, 'create'])->name('user.create');
        Route::post('/store', [AdminController::class, 'store'])->name('user.store');
        Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('user.edit');
        Route::put('/update/{id}', [AdminController::class, 'update'])->name('user.update');
        Route::delete('/delete/{id}', [AdminController::class, 'delete'])->name('user.delete');

    });

    Route::middleware('userAkses:host')->group(function() {
        Route::get('/host', [AdminController::class, 'host'])->name('host');
    });



});
