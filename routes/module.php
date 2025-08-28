<?php
//Definimos las clases a usar
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LogExcelInventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecordsExcelInventoryController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\GroupsController;
use App\Http\Controllers\CatalogosgruposController;
use App\Http\Controllers\CatalogosgeneralesController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\CatalogsController;
use App\Http\Controllers\SpecialorderprogramController;
use App\Http\Controllers\FilemanagerController;
use App\Http\Controllers\CollectionsController;
use App\Http\Controllers\ContactController;

// Start Routes for users 
Route::get('users', [UsersController::class, 'getIndex']);
Route::get('users/show/{any?}', [UsersController::class, 'getShow']);
Route::get('users/update/{any?}', [UsersController::class, 'getUpdate']);
Route::get('users/comboselect', [UsersController::class, 'getComboselect']);
Route::get('users/download', [UsersController::class, 'getDownload']);
Route::get('users/search/{any?}', [UsersController::class, 'getSearch']);
Route::get('users/export/{any?}', [UsersController::class, 'getExport']);
Route::get('users/lookup/{id?}/{id2?}', [UsersController::class, 'getLookup']);
Route::get('users/data', [UsersController::class, 'postData']);
Route::get('users/import', [UsersController::class, 'getImport']);
// -- Post Method --
Route::post('users/data', [UsersController::class, 'postData']);
Route::post('users/save/{any?}', [UsersController::class, 'postSave']);
Route::post('users/copy', [UsersController::class, 'postCopy']);
Route::post('users/filter', [UsersController::class, 'postFilter']);
Route::post('users/delete/{any?}', [UsersController::class, 'postDelete']);
Route::post('users/import', [UsersController::class, 'postImport']);
// End Routes for users 


// Start Routes for groups 
Route::get('groups', [GroupsController::class, 'getIndex']);
Route::get('groups/show/{any?}', [GroupsController::class, 'getShow']);
Route::get('groups/update/{any?}', [GroupsController::class, 'getUpdate']);
Route::get('groups/comboselect', [GroupsController::class, 'getComboselect']);
Route::get('groups/download', [GroupsController::class, 'getDownload']);
Route::get('groups/search/{any?}', [GroupsController::class, 'getSearch']);
Route::get('groups/export/{any?}', [GroupsController::class, 'getExport']);
Route::get('groups/lookup/{id?}/{id2?}', [GroupsController::class, 'getLookup']);
Route::get('groups/data', [GroupsController::class, 'postData']);
Route::get('groups/import', [GroupsController::class, 'getImport']);
// -- Post Method --
Route::post('groups/data', [GroupsController::class, 'postData']);
Route::post('groups/save/{any?}', [GroupsController::class, 'postSave']);
Route::post('groups/copy', [GroupsController::class, 'postCopy']);
Route::post('groups/filter', [GroupsController::class, 'postFilter']);
Route::post('groups/delete/{any?}', [GroupsController::class, 'postDelete']);
Route::post('groups/import', [GroupsController::class, 'postImport']);
// End Routes for groups 


// Start Routes for catalogosgrupos 
Route::get('catalogosgrupos', [CatalogosgruposController::class, 'getIndex']);
Route::get('catalogosgrupos/show/{any?}', [CatalogosgruposController::class, 'getShow']);
Route::get('catalogosgrupos/update/{any?}', [CatalogosgruposController::class, 'getUpdate']);
Route::get('catalogosgrupos/comboselect', [CatalogosgruposController::class, 'getComboselect']);
Route::get('catalogosgrupos/download', [CatalogosgruposController::class, 'getDownload']);
Route::get('catalogosgrupos/search/{any?}', [CatalogosgruposController::class, 'getSearch']);
Route::get('catalogosgrupos/export/{any?}', [CatalogosgruposController::class, 'getExport']);
Route::get('catalogosgrupos/lookup/{id?}/{id2?}', [CatalogosgruposController::class, 'getLookup']);
Route::get('catalogosgrupos/data', [CatalogosgruposController::class, 'postData']);
Route::get('catalogosgrupos/import', [CatalogosgruposController::class, 'getImport']);
// -- Post Method --
Route::post('catalogosgrupos/data', [CatalogosgruposController::class, 'postData']);
Route::post('catalogosgrupos/save/{any?}', [CatalogosgruposController::class, 'postSave']);
Route::post('catalogosgrupos/copy', [CatalogosgruposController::class, 'postCopy']);
Route::post('catalogosgrupos/filter', [CatalogosgruposController::class, 'postFilter']);
Route::post('catalogosgrupos/delete/{any?}', [CatalogosgruposController::class, 'postDelete']);
Route::post('catalogosgrupos/import', [CatalogosgruposController::class, 'postImport']);
// End Routes for catalogosgrupos 


// Start Routes for catalogosgenerales 
Route::get('catalogosgenerales', [CatalogosgeneralesController::class, 'getIndex']);
Route::get('catalogosgenerales/show/{any?}', [CatalogosgeneralesController::class, 'getShow']);
Route::get('catalogosgenerales/update/{any?}', [CatalogosgeneralesController::class, 'getUpdate']);
Route::get('catalogosgenerales/comboselect', [CatalogosgeneralesController::class, 'getComboselect']);
Route::get('catalogosgenerales/download', [CatalogosgeneralesController::class, 'getDownload']);
Route::get('catalogosgenerales/search/{any?}', [CatalogosgeneralesController::class, 'getSearch']);
Route::get('catalogosgenerales/export/{any?}', [CatalogosgeneralesController::class, 'getExport']);
Route::get('catalogosgenerales/lookup/{id?}/{id2?}', [CatalogosgeneralesController::class, 'getLookup']);
Route::get('catalogosgenerales/data', [CatalogosgeneralesController::class, 'postData']);
Route::get('catalogosgenerales/import', [CatalogosgeneralesController::class, 'getImport']);
// -- Post Method --
Route::post('catalogosgenerales/data', [CatalogosgeneralesController::class, 'postData']);
Route::post('catalogosgenerales/save/{any?}', [CatalogosgeneralesController::class, 'postSave']);
Route::post('catalogosgenerales/copy', [CatalogosgeneralesController::class, 'postCopy']);
Route::post('catalogosgenerales/filter', [CatalogosgeneralesController::class, 'postFilter']);
Route::post('catalogosgenerales/delete/{any?}', [CatalogosgeneralesController::class, 'postDelete']);
Route::post('catalogosgenerales/import', [CatalogosgeneralesController::class, 'postImport']);
// End Routes for catalogosgenerales 


// Start Routes for newsletter 
Route::get('newsletter', [NewsletterController::class, 'getIndex']);
Route::get('newsletter/show/{any?}', [NewsletterController::class, 'getShow']);
Route::get('newsletter/update/{any?}', [NewsletterController::class, 'getUpdate']);
Route::get('newsletter/comboselect', [NewsletterController::class, 'getComboselect']);
Route::get('newsletter/download', [NewsletterController::class, 'getDownload']);
Route::get('newsletter/search/{any?}', [NewsletterController::class, 'getSearch']);
Route::get('newsletter/export/{any?}', [NewsletterController::class, 'getExport']);
Route::get('newsletter/lookup/{id?}/{id2?}', [NewsletterController::class, 'getLookup']);
Route::get('newsletter/data', [NewsletterController::class, 'postData']);
Route::get('newsletter/import', [NewsletterController::class, 'getImport']);
// -- Post Method --
Route::post('newsletter/data', [NewsletterController::class, 'postData']);
Route::post('newsletter/save/{any?}', [NewsletterController::class, 'postSave']);
Route::post('newsletter/copy', [NewsletterController::class, 'postCopy']);
Route::post('newsletter/filter', [NewsletterController::class, 'postFilter']);
Route::post('newsletter/delete/{any?}', [NewsletterController::class, 'postDelete']);
Route::post('newsletter/import', [NewsletterController::class, 'postImport']);
// End Routes for newsletter 


// Start Routes for events 
Route::get('events', [EventsController::class, 'getIndex']);
Route::get('events/show/{any?}', [EventsController::class, 'getShow']);
Route::get('events/update/{any?}', [EventsController::class, 'getUpdate']);
Route::get('events/comboselect', [EventsController::class, 'getComboselect']);
Route::get('events/download', [EventsController::class, 'getDownload']);
Route::get('events/search/{any?}', [EventsController::class, 'getSearch']);
Route::get('events/export/{any?}', [EventsController::class, 'getExport']);
Route::get('events/lookup/{id?}/{id2?}', [EventsController::class, 'getLookup']);
Route::get('events/data', [EventsController::class, 'postData']);
Route::get('events/import', [EventsController::class, 'getImport']);
// -- Post Method --
Route::post('events/data', [EventsController::class, 'postData']);
Route::post('events/save/{any?}', [EventsController::class, 'postSave']);
Route::post('events/copy', [EventsController::class, 'postCopy']);
Route::post('events/filter', [EventsController::class, 'postFilter']);
Route::post('events/delete/{any?}', [EventsController::class, 'postDelete']);
Route::post('events/import', [EventsController::class, 'postImport']);
// End Routes for events 


// Start Routes for catalogs 
Route::get('catalogs', [CatalogsController::class, 'getIndex']);
Route::get('catalogs/show/{any?}', [CatalogsController::class, 'getShow']);
Route::get('catalogs/update/{any?}', [CatalogsController::class, 'getUpdate']);
Route::get('catalogs/comboselect', [CatalogsController::class, 'getComboselect']);
Route::get('catalogs/download', [CatalogsController::class, 'getDownload']);
Route::get('catalogs/search/{any?}', [CatalogsController::class, 'getSearch']);
Route::get('catalogs/export/{any?}', [CatalogsController::class, 'getExport']);
Route::get('catalogs/lookup/{id?}/{id2?}', [CatalogsController::class, 'getLookup']);
Route::get('catalogs/data', [CatalogsController::class, 'postData']);
Route::get('catalogs/import', [CatalogsController::class, 'getImport']);
// -- Post Method --
Route::post('catalogs/data', [CatalogsController::class, 'postData']);
Route::post('catalogs/save/{any?}', [CatalogsController::class, 'postSave']);
Route::post('catalogs/copy', [CatalogsController::class, 'postCopy']);
Route::post('catalogs/filter', [CatalogsController::class, 'postFilter']);
Route::post('catalogs/delete/{any?}', [CatalogsController::class, 'postDelete']);
Route::post('catalogs/import', [CatalogsController::class, 'postImport']);
// End Routes for catalogs 


// Start Routes for specialorderprogram 
Route::get('specialorderprogram', [SpecialorderprogramController::class, 'getIndex']);
Route::get('specialorderprogram/show/{any?}', [SpecialorderprogramController::class, 'getShow']);
Route::get('specialorderprogram/update/{any?}', [SpecialorderprogramController::class, 'getUpdate']);
Route::get('specialorderprogram/comboselect', [SpecialorderprogramController::class, 'getComboselect']);
Route::get('specialorderprogram/download', [SpecialorderprogramController::class, 'getDownload']);
Route::get('specialorderprogram/search/{any?}', [SpecialorderprogramController::class, 'getSearch']);
Route::get('specialorderprogram/export/{any?}', [SpecialorderprogramController::class, 'getExport']);
Route::get('specialorderprogram/lookup/{id?}/{id2?}', [SpecialorderprogramController::class, 'getLookup']);
Route::get('specialorderprogram/data', [SpecialorderprogramController::class, 'postData']);
Route::get('specialorderprogram/import', [SpecialorderprogramController::class, 'getImport']);
// -- Post Method --
Route::post('specialorderprogram/data', [SpecialorderprogramController::class, 'postData']);
Route::post('specialorderprogram/save/{any?}', [SpecialorderprogramController::class, 'postSave']);
Route::post('specialorderprogram/copy', [SpecialorderprogramController::class, 'postCopy']);
Route::post('specialorderprogram/filter', [SpecialorderprogramController::class, 'postFilter']);
Route::post('specialorderprogram/delete/{any?}', [SpecialorderprogramController::class, 'postDelete']);
Route::post('specialorderprogram/import', [SpecialorderprogramController::class, 'postImport']);
// End Routes for specialorderprogram 


// Start Routes for filemanager 
Route::get('filemanager', [FilemanagerController::class, 'getIndex']);
Route::get('filemanager/show/{any?}', [FilemanagerController::class, 'getShow']);
Route::get('filemanager/update/{any?}', [FilemanagerController::class, 'getUpdate']);
Route::get('filemanager/comboselect', [FilemanagerController::class, 'getComboselect']);
Route::get('filemanager/download', [FilemanagerController::class, 'getDownload']);
Route::get('filemanager/search/{any?}', [FilemanagerController::class, 'getSearch']);
Route::get('filemanager/export/{any?}', [FilemanagerController::class, 'getExport']);
Route::get('filemanager/lookup/{id?}/{id2?}', [FilemanagerController::class, 'getLookup']);
Route::get('filemanager/data', [FilemanagerController::class, 'postData']);
Route::get('filemanager/import', [FilemanagerController::class, 'getImport']);
// -- Post Method --
Route::post('filemanager/data', [FilemanagerController::class, 'postData']);
Route::post('filemanager/save/{any?}', [FilemanagerController::class, 'postSave']);
Route::post('filemanager/copy', [FilemanagerController::class, 'postCopy']);
Route::post('filemanager/filter', [FilemanagerController::class, 'postFilter']);
Route::post('filemanager/delete/{any?}', [FilemanagerController::class, 'postDelete']);
Route::post('filemanager/import', [FilemanagerController::class, 'postImport']);
// End Routes for filemanager 


// Start Routes for collections 
Route::get('collections', [CollectionsController::class, 'getIndex']);
Route::get('collections/show/{any?}', [CollectionsController::class, 'getShow']);
Route::get('collections/update/{any?}', [CollectionsController::class, 'getUpdate']);
Route::get('collections/comboselect', [CollectionsController::class, 'getComboselect']);
Route::get('collections/download', [CollectionsController::class, 'getDownload']);
Route::get('collections/search/{any?}', [CollectionsController::class, 'getSearch']);
Route::get('collections/export/{any?}', [CollectionsController::class, 'getExport']);
Route::get('collections/lookup/{id?}/{id2?}', [CollectionsController::class, 'getLookup']);
Route::get('collections/data', [CollectionsController::class, 'postData']);
Route::get('collections/import', [CollectionsController::class, 'getImport']);
// -- Post Method --
Route::post('collections/data', [CollectionsController::class, 'postData']);
Route::post('collections/save/{any?}', [CollectionsController::class, 'postSave']);
Route::post('collections/copy', [CollectionsController::class, 'postCopy']);
Route::post('collections/filter', [CollectionsController::class, 'postFilter']);
Route::post('collections/delete/{any?}', [CollectionsController::class, 'postDelete']);
Route::post('collections/import', [CollectionsController::class, 'postImport']);
// End Routes for collections 


// Start Routes for contact 
Route::get('contact', [ContactController::class, 'getIndex']);
Route::get('contact/show/{any?}', [ContactController::class, 'getShow']);
Route::get('contact/update/{any?}', [ContactController::class, 'getUpdate']);
Route::get('contact/comboselect', [ContactController::class, 'getComboselect']);
Route::get('contact/download', [ContactController::class, 'getDownload']);
Route::get('contact/search/{any?}', [ContactController::class, 'getSearch']);
Route::get('contact/export/{any?}', [ContactController::class, 'getExport']);
Route::get('contact/lookup/{id?}/{id2?}', [ContactController::class, 'getLookup']);
Route::get('contact/data', [ContactController::class, 'postData']);
Route::get('contact/import', [ContactController::class, 'getImport']);
// -- Post Method --
Route::post('contact/data', [ContactController::class, 'postData']);
Route::post('contact/save/{any?}', [ContactController::class, 'postSave']);
Route::post('contact/copy', [ContactController::class, 'postCopy']);
Route::post('contact/filter', [ContactController::class, 'postFilter']);
Route::post('contact/delete/{any?}', [ContactController::class, 'postDelete']);
Route::post('contact/import', [ContactController::class, 'postImport']);
// End Routes for contact 

// Start Routes for store 
Route::get('store', [StoreController::class, 'index']);
Route::get('store/show/', [StoreController::class, 'show']);
Route::get('store/edit/{id}', [StoreController::class, 'edit']);
Route::get('store/remove/{id}', [StoreController::class, 'remove']);
// -- Post Method --
Route::post('store/save', [StoreController::class, 'save']);
Route::post('store/update', [StoreController::class, 'update']);
// End Routes for store