<?php


use PharIo\Manifest\Author;
use App\Models\DataCustomer;
use Illuminate\Support\Facades\Route;
use PharIo\Manifest\AuthorCollection;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserAllController;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\DataCustomerController;
use App\Http\Controllers\ElectronicController;
use App\Http\Controllers\FashionController;
use App\Http\Controllers\MessageController;


// product
use App\Http\Controllers\FruitController;
use App\Http\Controllers\MedicaneController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ToyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HomeController::class, 'index'])->name('index');
// Product

Route::prefix('home')->name('home.')->group(function () {
    Route::get('/fruit/{slug}', [HomeController::class, 'showFruit'])->name('fruits.detail');
    Route::get('/fashion/{slug}', [HomeController::class, 'showFashion'])->name('fashions.detail');
    Route::get('/electronic/{slug}', [HomeController::class, 'showElectronic'])->name('electronics.detail');
    Route::get('/pet/{slug}', [HomeController::class, 'showPet'])->name('pets.detail');
    Route::get('/toy/{slug}', [HomeController::class, 'showToy'])->name('toys.detail');
    Route::get('/medicane/{slug}', [HomeController::class, 'showMedicane'])->name('medicanes.detail');

    //ABOUT
    Route::get('/about/team/{id}', [HomeController::class, 'showTeam'])->name('team_show.detail');
});


Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
// Route::get('/sign', [HomeController::class, 'sign'])->name('sign');
Route::get('/registeruser', [HomeController::class, 'registeruser'])->name('registeruser');

// ADMIN = USERS
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
// Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// COSTUMER 
// Route::get('/sign', [CustomerController::class, 'showLoginForm'])->name('sign');
Route::get('/sign', [CustomerController::class, 'sign'])->name('sign');
Route::post('/customer/register', [CustomerController::class, 'register'])->name('customer.register');
Route::post('/customer/login', [CustomerController::class, 'login'])->name('customer.login');
Route::get('/customer/logout', [CustomerController::class, 'logout'])->name('customer.logout');
Route::get('/verify/{key}', [CustomerController::class, 'verify'])->name('verify');
Route::post('/register', [CustomerController::class, 'register'])->name('registeruser');
Route::get('/register', [CustomerController::class, 'showRegisterForm'])->name('registerform');

Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');

Route::get('/login', function() {return redirect()->route('sign');})->name('login');
// =========================
// ADMIN ROUTES
// =========================
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AdminController::class, 'count'])->name('dashboard');
    // DataCustomer
    Route::get('/datacustomer', [DataCustomerController::class, 'index'])->name('datacustomer.index');
    Route::get('/dacustambah', [DataCustomerController::class, 'create'])->name('datacustomer.create');
    Route::post('/dacustambah', [DataCustomerController::class, 'store'])->name('datacustomer.store');
    Route::get('/dacusedit/{id}', [DataCustomerController::class, 'edit'])->name('datacustomer.edit');
    Route::post('/dacusedit/{id}', [DataCustomerController::class, 'update'])->name('datacustomer.update');
    Route::post('/dacushapus/{id}', [DataCustomerController::class, 'delete'])->name('datacustomer.hapus');

    // UserALLadmin
    Route::get('/userall', [UserAllController::class, 'index'])->name('userall.index');
    // ADMIN
    Route::get('/userall/admin/{id}/edit', [UserAllController::class, 'editAdmin'])->name('userall.editAdmin');
    Route::put('/userall/admin/{id}', [UserAllController::class, 'updateAdmin'])->name('userall.updateAdmin');
    Route::delete('/userall/admin/{id}', [UserAllController::class, 'destroyAdmin'])->name('userall.destroyAdmin');
    Route::post('/userall/upgrade-role/{id}', [UserAllController::class, 'upgradeRole'])->name('userall.upgradeRole');
    // CUSTOMER
    Route::get('/userall/customer/{id}/edit', [UserAllController::class, 'editCustomer'])->name('userall.editCustomer');
    Route::put('/userall/customer/{id}', [UserAllController::class, 'updateCustomer'])->name('userall.updateCustomer');
    Route::delete('/userall/customer/{id}', [UserAllController::class, 'destroyCustomer'])->name('userall.destroyCustomer');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::delete('/messages/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');

    // Product Fruits
    Route::resource('fruits', FruitController::class);
    Route::delete('admin/fruit-images/{image}', [FruitController::class, 'deleteImage'])->name('fruits.image.destroy'); 
    // Product Fashions
    Route::resource('fashions', FashionController::class);
    Route::delete('admin/fashions-images/{image}', [FruitController::class, 'deleteImage'])->name('fashions.image.destroy');
    // Product Electronics
    Route::resource('electronics', ElectronicController::class);
    Route::delete('admin/electronics-images/{image}', [ElectronicController::class, 'deleteImage'])->name('electronics.image.destroy');
    // Product Pets
    Route::resource('pets', PetController::class);
    Route::delete('admin/pets-images/{image}', [PetController::class, 'deleteImage'])->name('pets.image.destroy');
    // Product Toys
    Route::resource('toys', ToyController::class);
    Route::delete('admin/toys-images/{image}', [ToyController::class, 'deleteImage'])->name('toys.image.destroy');
    // Product Medicanes
    Route::resource('medicanes', MedicaneController::class);
    Route::delete('admin/medicanes-images/{image}', [MedicaneController::class, 'deleteImage'])->name('medicanes.image.destroy');
    Route::resource('sliders', SliderController::class);

    // About Admin
    Route::resource('teams', TeamController::class);

});

// =========================
// CUSTOMER ROUTES
// =========================
Route::prefix('customer')->name('customer.')->middleware('auth:customer')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'index'])->name('dashboard');
    Route::post('/logout', [CustomerController::class, 'logout'])->name('logout');
});

