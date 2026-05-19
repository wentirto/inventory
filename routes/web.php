<?php

use App\Http\Controllers\BastController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LatterSupportController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SphController;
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

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('actionlogin', [LoginController::class, 'actionlogin'])->name('actionlogin');

// ACCESS SESSION
Route::get('index', [HomeController::class, 'index'])->name('index')->middleware('auth');
Route::get('actionlogout', [LoginController::class, 'actionlogout'])->name('actionlogout')->middleware('auth');

Route::get('profile/{id}', [ProfileController::class, 'profile'])->name('profile')->middleware('auth');
Route::patch('update/{id}', [ProfileController::class, 'update'])->name('update')->middleware('auth');

Route::get('Add-Product', [HomeController::class, 'addproduct'])->name('addproduct')->middleware('auth');
Route::get('List-Product', [HomeController::class, 'listproduct'])->name('listproduct')->middleware('auth');
Route::get('Edit-Product/{id}', [HomeController::class, 'editproduct'])->name('editproduct')->middleware('auth');
Route::post('Save-Product', [HomeController::class, 'saveproduct'])->name('saveproduct')->middleware('auth');
Route::post('Update-Product/{id}', [HomeController::class, 'updateproduct'])->name('updateproduct')->middleware('auth');
Route::post('Delete-Product/{id}', [HomeController::class, 'deleteproduct'])->name('deleteproduct')->middleware('auth');
// Route::get('View-Product/{id}', [HomeController::class, 'viewproduct'])->name('viewproduct')->middleware('auth');

Route::get('Damaged-Product', [HomeController::class, 'damagedproduct'])->name('damagedproduct')->middleware('auth');
Route::get('Edit-Damage-Product/{id}', [HomeController::class, 'editdamageproduct'])->name('editdamageproduct')->middleware('auth');
Route::post('Save-Demaged-Product', [HomeController::class, 'savedemagedproduct'])->name('savedemagedproduct')->middleware('auth');
Route::post('Update-Demage-Product/{id}', [HomeController::class, 'updatedmgproduct'])->name('updatedmgproduct')->middleware('auth');
Route::post('Delete-Demage-Product/{id}', [HomeController::class, 'deletedmgproduct'])->name('deletedmgproduct')->middleware('auth');
// Route::get('View-Damage-Product/{id}', [HomeController::class, 'viewdmgproduct'])->name('viewdmgproduct')->middleware('auth');


Route::get('Add-SPH', [SphController::class, 'addsph'])->name('addsph')->middleware('auth');
Route::get('Edit-SPH/{id}', [SphController::class, 'editsph'])->name('editsph')->middleware('auth');
Route::post('Save-SPH', [SphController::class, 'savesph'])->name('savesph')->middleware('auth');
Route::get('List-SPH', [SphController::class, 'listsph'])->name('listsph')->middleware('auth');
Route::post('Delete-SPH/{id}', [SphController::class, 'deletesph'])->name('deletesph')->middleware('auth');
Route::post('Update-SPH/{id}', [SphController::class, 'updatesph'])->name('updatesph')->middleware('auth');

Route::get('Add-PO', [PoController::class, 'addpo'])->name('addpo')->middleware('auth');
Route::get('List-PO', [PoController::class, 'listpo'])->name('listpo')->middleware('auth');
Route::get('Detail-PO/{id}', [PoController::class, 'detailpo'])->name('detailpo')->middleware('auth');
Route::post('Save-PO', [PoController::class, 'savepo'])->name('savepo')->middleware('auth');
Route::get('Edit-PO/{id}', [PoController::class, 'editpo'])->name('editpo')->middleware('auth');
Route::post('Delete-PO/{id}', [PoController::class, 'deletepo'])->name('deletepo')->middleware('auth');
Route::post('Update-PO/{id}', [PoController::class, 'updatepo'])->name('updatepo')->middleware('auth');

Route::get('Add-Invoice', [InvoiceController::class, 'addinvoice'])->name('addinvoice')->middleware('auth');
Route::get('Create-Invoice', [InvoiceController::class, 'createinvoice'])->name('createinvoice')->middleware('auth');
Route::get('View-Invoice/{id}', [InvoiceController::class, 'viewinvoice'])->name('viewinvoice')->middleware('auth');
Route::post('Save-Invoice', [InvoiceController::class, 'saveinvoice'])->name('saveinvoice')->middleware('auth');
Route::get('Edit-Invoice/{id}', [InvoiceController::class, 'editinvoice'])->name('editinvoice')->middleware('auth');
Route::post('Update-Invoice/{id}', [InvoiceController::class, 'updateinvoice'])->name('updateinvoice')->middleware('auth');

// Route::get('Add-Vendor', [SphController::class, 'addvendor'])->name('addvendor')->middleware('auth');
// Route::get('List-Vendor', [SphController::class, 'listvendor'])->name('listvendor')->middleware('auth');
Route::get('Add-Latter-Support', [LatterSupportController::class, 'addlattersupport'])->name('addlattersupport')->middleware('auth');
Route::get('List-Latter-Support', [LatterSupportController::class, 'listlattersupport'])->name('listlattersupport')->middleware('auth');
Route::post('Save-Latter-Support', [LatterSupportController::class, 'savelattersupport'])->name('savelattersupport')->middleware('auth');
Route::get('Detail-Latter-Support/{id}', [LatterSupportController::class, 'detaillattersupport'])->name('detaillattersupport')->middleware('auth');
Route::post('Delete-Latter-Support/{id}', [LatterSupportController::class, 'deletelattersupport'])->name('deletelattersupport')->middleware('auth');

Route::get('Add-BAST', [BastController::class, 'addbast'])->name('addbast')->middleware('auth');
Route::get('List-BAST', [BastController::class, 'listbast'])->name('listbast')->middleware('auth');
Route::post('Save-BAST', [BastController::class, 'savebast'])->name('savebast')->middleware('auth');
// Route::get('List-Latter-Support', [BastController::class, 'listlattersupport'])->name('listlattersupport')->middleware('auth');
// Route::post('Save-Latter-Support', [BastController::class, 'savelattersupport'])->name('savelattersupport')->middleware('auth');
// Route::get('Detail-Latter-Support/{id}', [BastController::class, 'detaillattersupport'])->name('detaillattersupport')->middleware('auth');
// Route::post('Delete-Latter-Support/{id}', [BastController::class, 'deletelattersupport'])->name('deletelattersupport')->middleware('auth');

Route::get('Add-User', [SphController::class, 'adduser'])->name('adduser')->middleware('auth');
Route::get('List-User', [SphController::class, 'listuser'])->name('listuser')->middleware('auth');

// // ADMIN SESSION
// Route::get('adminindex', [HomeController::class, 'adminindex'])->name('adminindex')->middleware('auth');
// Route::get('actionlogout', [LoginController::class, 'actionlogout'])->name('actionlogout')->middleware('auth');

// // MEMBER SESSION
// Route::get('memberindex', [HomeController::class, 'memberindex'])->name('memberindex')->middleware('auth');
// Route::get('actionlogout', [LoginController::class, 'actionlogout'])->name('actionlogout')->middleware('auth');

// // MEMBER USER SESSION
// Route::get('memberuserindex', [HomeController::class, 'memberuserindex'])->name('memberuserindex')->middleware('auth');
// Route::get('actionlogout', [LoginController::class, 'actionlogout'])->name('actionlogout')->middleware('auth');