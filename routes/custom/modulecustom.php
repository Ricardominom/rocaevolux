<?php

use App\Http\Controllers\AnnualreportsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CatalogosgeneralesController;
use App\Http\Controllers\CatalogsController;
use App\Http\Controllers\CollectionsController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\SpecialorderprogramController;

Route::get('notification/setreaded/{id}', [NotificationController::class, 'setReaded']);
Route::get('previewview/{view}',[HomeController::class, 'previewView']);

// collections
Route::get('/collections/categories/delete/{id?}',[CollectionsController::class, 'deleteCategory']);
Route::get('/collections/categories/{id?}',[CollectionsController::class, 'getCollectionCategories']);
Route::post('/collections/categories/saveorder',[CollectionsController::class, 'postSaveorder']);
Route::post('/collections/categories',[CollectionsController::class, 'postSaveCategory']);
// collections attributes
Route::get('/collections/attrs/delete/{id?}',[CollectionsController::class, 'deleteAttribute']);
Route::get('/collections/attrs/{id?}',[CollectionsController::class, 'getCollectionAttributes']);
Route::post('/collections/attrs/saveorder',[CollectionsController::class, 'postAttributesSaveorder']);
Route::post('/collections/attrs',[CollectionsController::class, 'postSaveAttribute']);
// collections products
Route::get('/category/{categoryslug}/{subcategoryslug?}',[CollectionsController::class, 'getListPublic']);
Route::get('/collections/{productslug}',[CollectionsController::class, 'getViewPublic']);



// roca events
Route::get('/roca-events',[EventsController::class, 'getListPublic']);
Route::get('/roca-events/{eventslug}',[EventsController::class, 'getViewPublic']);

// Obtener catalogo de opciones
Route::get('catalogosgenerales/catalog', [CatalogosgeneralesController::class, 'getCatalogData']);

// Catalogs
Route::get('catalogs/categories', [CatalogsController::class, 'showCategories']);
Route::post('catalogs/categories', [CatalogsController::class, 'postCategories']);
// acceso publico
Route::get('catalog', [CatalogsController::class, 'getList']);

// special order program
Route::get('/special-order',[SpecialorderprogramController::class, 'getListPublic']);
Route::get('/special-order/dune',[SpecialorderprogramController::class, 'getListPublic']);
Route::get('/special-order/ad',[SpecialorderprogramController::class, 'getListPublic']);
Route::get('/special-order/{programslug}',[SpecialorderprogramController::class, 'getViewPublic']);

// Contact page
Route::post('/contact-us', [HomeController::class, 'postContact']);

Route::get('/newsletter-form', [HomeController::class, 'getNewsletterForm']);
// Tokens 
// Route::get('dfsoft/rac/recreatetoken', [RacController::class, 'getGlobalToken'] );

Route::get('{module?}/editdetail/{id}',function($module, $id){
	$modulo = "App\Http\Controllers\\" . ucfirst($module) . "Controller";
	$app = app();
    $controller = $app->make($modulo);
    return $controller->callAction("getMasterdetailedit", array($module, $id));
});

// Route::get('sincronizaciones/syncSAP', [SincronizacionesController::class, 'getSAPCats'] );
// Route::get('sincronizaciones/getfieldsmap/{modulename}', [SincronizacionesController::class, 'getMapFields'] );

Route::get('testerror/{errornum?}', function($errornum){
	if($errornum == '403'){
		return view('errors.403');
	}
	elseif($errornum == '404'){
		return view('errors.404');
	}
	elseif($errornum == '500'){
		return view('errors.500');
	}
	elseif($errornum == '503'){
		return view('errors.503');
	}
	else{
		return view('errors.blocked');
	}
});

Route::get('previewmail/{mailname?}', function($mailname){
	return view('emails.' . $mailname);
});

Route::get('roca-stock', [HomeController::class, 'stockRocaNew']);
Route::post('items-inventory', [HomeController::class, 'getItemsInventoryByStore']);
Route::get('store/export-warehouse', [StoreController::class, 'export']);
Route::get('store/testfile', [StoreController::class, 'testFile']);
Route::get('store/update-status-stock', [StoreController::class, 'updateStatus']);