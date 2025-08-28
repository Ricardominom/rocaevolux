<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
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

/*
Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/', [HomeController::class, 'index']);

/* Auth & Profile */
Route::get('user/profile', [UserController::class, 'getProfile']);
Route::get('user/profile/social', [UserController::class, 'getSocial']);
Route::get('user/profile/address/{key?}', [UserController::class, 'getAddress']);
Route::get('user/profile/payments', [UserController::class, 'getPayments']);
Route::get('user/profile/toggleseller', [UserController::class, 'toggleSeller']);
Route::get('user/seller/deposits/{key?}', [UserController::class, 'getDeposits']);
Route::get('user/seller/deliveryzone/{key?}', [UserController::class, 'getDeliveryzone']);
Route::get('user/seller/marketing/{key?}', [UserController::class, 'getMarketing']);
Route::get('user/seller/codi', [UserController::class, 'getCodi']);
Route::get('user/getproducts', [ProductsController::class, 'getUserProducts']);
Route::get('user/login', [UserController::class, 'getLogin'])->name('login');
Route::get('user/register', [UserController::class, 'getRegister']);
Route::get('user/completedata', [UserController::class, 'getCompleteData']);
Route::get('user/logout', [UserController::class, 'getLogout']);
Route::get('user/reminder', [UserController::class, 'getReminder']);
Route::get('user/reset/{any?}', [UserController::class, 'getReset']);
Route::get('user/activation/{code?}', [UserController::class, 'getActivation']);
Route::get('user/emailvalidation/', [UserController::class, 'getEmailconfirm']);
Route::get('products/{key?}', [ProductsController::class, 'getIndex']);

//
Route::post('user/profile/social', [UserController::class, 'postSocial']);
Route::post('user/profile/address', [UserController::class, 'postAddress']);
Route::post('user/profile/payments', [UserController::class, 'postPayments']);
Route::post('user/seller/deposits', [UserController::class, 'postDeposits']);
Route::post('user/seller/deliveryzone', [UserController::class, 'postDeliveryzone']);
Route::post('user/seller/codi', [UserController::class, 'postCodi']);
Route::post('user/seller/marketing', [UserController::class, 'postMarketing']);
Route::post('user/banners/{type?}', [UserController::class, 'postBanner']);
Route::post('user/signin', [UserController::class, 'postSignin']);
Route::post('user/create', [UserController::class, 'postCreate']);
Route::post('user/saveprofile', [UserController::class, 'postSaveprofile']);
Route::post('user/savepassword', [UserController::class, 'postSavepassword']);
Route::post('user/doreset/{any?}', [UserController::class, 'postDoreset']);
Route::post('user/request', [UserController::class, 'postRequest']);
Route::post('user/regcomplete', [UserController::class, 'postRegComplete']);
Route::post('user/registeremail', [UserController::class, 'postRegEmail']);
Route::post('user/help/{type}', [UserController::class, 'postConfighelp']);
Route::post('products/{key}/photos', [ProductsController::class, 'postPicture']);

// delete methods
Route::delete('user/profile/address/{key?}', [UserController::class, 'deleteAddress']);
Route::delete('user/seller/deposits/{key?}', [UserController::class, 'deleteDeposits']);
Route::delete('user/seller/deliveryzone/{key?}', [UserController::class, 'deleteDeliveryzone']);
Route::delete('products/{key?}', [ProductsController::class, 'postDelete']);
Route::delete('products/{key}/photos/{id?}', [ProductsController::class, 'deletePicture']);

/* Posts & Blogs */
Route::get('/news',[PostController::class, 'getIndex']);
Route::get('/news/{alias}',[PostController::class, 'getView']);
//Route::get('post/label/{id?}',[PostController::class, 'getLabel']);
//Route::get('post/remove/{id?}/{id2?}/{id3?}',[PostController::class, 'getRemove']);
Route::post('post/comment',[PostController::class, 'postComment']);

// Start Routes for Notification 
Route::get('notification/load',[NotificationController::class, 'getLoad']);
Route::get('notification',[NotificationController::class, 'getIndex']);
Route::get('notification/show/{any?}',[NotificationController::class, 'getShow']);
Route::get('notification/update/{any?}',[NotificationController::class, 'getUpdate']);
Route::get('notification/comboselect',[NotificationController::class, 'getComboselect']);
Route::get('notification/download',[NotificationController::class, 'getDownload']);
Route::get('notification/search',[NotificationController::class, 'getSearch']);
Route::get('notification/export/{any?}',[NotificationController::class, 'getExport']);
// -- Post Method --
Route::post('notification/save',[NotificationController::class, 'postSave']);
Route::post('notification/filter',[NotificationController::class, 'postFilter']);
Route::post('notification/delete/{any?}',[NotificationController::class, 'postDelete']);
// End Routes for faq 

Route::get('home/lang/{any}',[HomeController::class, 'getLang']);

include('pages.php');


//Route::resource('sximoapi','SximoapiController');

// Routes for  all generated Module
include('module.php');
// Custom routes  
$path = base_path().'/routes/custom/';
$lang = scandir($path);
foreach($lang as $value) {
	if($value === '.' || $value === '..') {continue;} 
	include( 'custom/'. $value );	
	
}
// End custom routes

Route::group(['middleware' => 'auth'], function () {
	//Route::get('dashboard/{any?}', [DashboardController::class, 'index']);
	//Route::get('dashboard/import', [DashboardController::class, 'getImport']);
	Route::resource('dashboard',DashboardController::class);
});


Route::group(['namespace' => 'Dfsoft','middleware' => 'auth'], function () {
	// This is root for superadmin
	include('dfsoft.php');
});

Route::group(['namespace' => 'Core','middleware' => 'auth'], function () {
	include('core.php');
});

Route::get('/{slug?}', [HomeController::class, 'index']);