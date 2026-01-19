<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    NewsController,
    PostController,
    LoginController,
    LoginPemilikController,
    RegisterController,
    RegisterPemilikController,
    DashboardViewController,
    DashboardPostController,
    DashboardPemilikController,
    AdminCategoryController,
    AdminNewsController,
    AdminSemuaKosController,
    AdminSemuaUserController,
    AdminProvinsiController,
    AdminSemuaPembayaran,
    KamarController,
    KamarViewController,
    KeranjangController,
    DashboardKostController,
    pembayaranController,
    InfosController,
    infosuserController
};
use App\Models\Province;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index']);
Route::get('/about', fn () => view('about', ['title'=>'Tentang','active'=>'about']));
Route::get('/syarat', fn () => view('syarat', ['title'=>'Syarat','active'=>'syarat']));
Route::get('/pusatbantuan', fn () => view('pusatbantuan'));
Route::get('/jenis', fn () => view('jenis'));

Route::get('/blog', [NewsController::class, 'index']);
Route::get('/blog/{news:slug}', [NewsController::class, 'show']);

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{post:slug}', [PostController::class, 'show']);

Route::get('/kamars', [KamarViewController::class, 'index']);
Route::get('/kamars/{kamar:slug}', [KamarViewController::class, 'show']);

Route::get('/provinces', function () {
    return view('provinces', [
        'title' => 'Area Kos Terpopuler',
        'provinces' => Province::all()
    ]);
});

// ===============================
// DASHBOARD NEWS
// ===============================
Route::get('/dashboard/news', [NewsController::class, 'index']);
Route::get('/dashboard/news/create', [NewsController::class, 'create']);
Route::post('/dashboard/news', [NewsController::class, 'store']);

/*
|--------------------------------------------------------------------------
| AUTH (GUEST)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('login.index'))->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);

    Route::get('/login-pemilik', fn () => view('loginpemilik.index'))->name('login.pemilik');
    Route::post('/login-pemilik', [LoginPemilikController::class, 'authenticate']);

    Route::get('/register', fn () => view('register.index'))->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/register-pemilik', fn () => view('registerpemilik.index'))->name('register.pemilik');
    Route::post('/register-pemilik', [RegisterPemilikController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD GATE (REDIRECT ROLE)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', [DashboardViewController::class, 'index']);

/*
|--------------------------------------------------------------------------
| DASHBOARD PEMILIK
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','isPemilik'])->group(function () {
    Route::get('/dashboard-pemilik', [DashboardPemilikController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])->group(function () {
    Route::get('/dashboard-admin', [DashboardViewController::class, 'admin']);

    Route::resource('/dashboard/categories', AdminCategoryController::class);
    Route::resource('/dashboard/news', AdminNewsController::class);
    Route::resource('/dashboard/infos', AdminSemuaKosController::class);
    Route::resource('/dashboard/infouser', infosuserController::class);
    Route::resource('/dashboard/semuapembayaran', AdminSemuaPembayaran::class);
});

/*
|--------------------------------------------------------------------------
| DASHBOARD SUPERADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','superadmin'])->group(function () {
    Route::resource('/dashboard/semuauser', AdminSemuaUserController::class);
});
