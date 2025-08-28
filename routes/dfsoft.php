<?php

use App\Http\Controllers\Dfsoft\ModuleController;
use App\Http\Controllers\Dfsoft\CodeController;
use App\Http\Controllers\Dfsoft\ConfigController;
use App\Http\Controllers\Dfsoft\MenuController;
use App\Http\Controllers\Dfsoft\TablesController;
//use App\Http\Controllers\Dfsoft\RacController;

//-------------------------------------------------------------------------
/* Start Module Routes */


Route::get('dfsoft/module',[ModuleController::class, 'index']);
Route::get('dfsoft/module/create',[ModuleController::class, 'getCreate']);
Route::get('dfsoft/module/rebuild/{any}',[ModuleController::class, 'getRebuild']);
Route::get('dfsoft/module/build/{any}',[ModuleController::class, 'getBuild']);
Route::get('dfsoft/module/config/{any}',[ModuleController::class, 'getConfig']);
Route::get('dfsoft/module/sql/{any}',[ModuleController::class, 'getSql']);
Route::get('dfsoft/module/table/{any}',[ModuleController::class, 'getTable']);
Route::get('dfsoft/module/table/{any}/delete',[ModuleController::class, 'getRemoveField']);
Route::get('dfsoft/module/form/{any}',[ModuleController::class, 'getForm']);
Route::get('dfsoft/module/formdesign/{any}',[ModuleController::class, 'getFormdesign']);
Route::get('dfsoft/module/subform/{any}',[ModuleController::class, 'getSubform']);
Route::get('dfsoft/module/subformremove/{any}',[ModuleController::class, 'getSubformremove']);
Route::get('dfsoft/module/sub/{any}',[ModuleController::class, 'getSub']);
Route::get('dfsoft/module/removesub',[ModuleController::class, 'getRemovesub']);
Route::get('dfsoft/module/permission/{any}',[ModuleController::class, 'getPermission']);
Route::get('dfsoft/module/source/{any}',[ModuleController::class, 'getSource']);
Route::get('dfsoft/module/combotable',[ModuleController::class, 'getCombotable']);
Route::get('dfsoft/module/combotablefield',[ModuleController::class, 'getCombotablefield']);
Route::get('dfsoft/module/editform/{any?}',[ModuleController::class, 'getEditform']);
Route::get('dfsoft/module/destroy/{any?}',[ModuleController::class, 'getDestroy']);
Route::get('dfsoft/module/conn/{any?}',[ModuleController::class, 'getConn']);
Route::get('dfsoft/module/code/{any?}',[ModuleController::class, 'getCode']);
Route::get('dfsoft/module/duplicate/{any?}',[ModuleController::class, 'getDuplicate']);

/* POST METHODE */
Route::post('dfsoft/module/create',[ModuleController::class, 'postCreate']);
Route::post('dfsoft/module/saveconfig/{any}',[ModuleController::class, 'postSaveconfig']);
Route::post('dfsoft/module/savesetting/{any}',[ModuleController::class, 'postSavesetting']);
Route::post('dfsoft/module/savesql/{any}',[ModuleController::class, 'postSavesql']);
Route::post('dfsoft/module/savetable/{any}',[ModuleController::class, 'postSavetable']);
Route::post('dfsoft/module/saveform/{any}',[ModuleController::class, 'postSaveForm']);
Route::post('dfsoft/module/savesubform/{any}',[ModuleController::class, 'postSavesubform']);
Route::post('dfsoft/module/formdesign/{any}',[ModuleController::class, 'postFormdesign']);
Route::post('dfsoft/module/savepermission/{any}',[ModuleController::class, 'postSavePermission']);
Route::post('dfsoft/module/savesub/{any}',[ModuleController::class, 'postSaveSub']);
Route::post('dfsoft/module/dobuild/{any}',[ModuleController::class, 'postDobuild']);
Route::post('dfsoft/module/source/{any}',[ModuleController::class, 'postSource']);
Route::post('dfsoft/module/install',[ModuleController::class, 'postInstall']);
Route::post('dfsoft/module/package',[ModuleController::class, 'postPackage']);
Route::post('dfsoft/module/dopackage',[ModuleController::class, 'postDopackage']);
Route::post('dfsoft/module/saveformfield/{any?}',[ModuleController::class, 'postSaveformfield']);
Route::post('dfsoft/module/conn/{any?}',[ModuleController::class, 'postConn']);
Route::post('dfsoft/module/code/{any?}',[ModuleController::class, 'postCode']);
Route::post('dfsoft/module/duplicate/{any?}',[ModuleController::class, 'postDuplicate']);
Route::post('dfsoft/module/table/{any}',[ModuleController::class, 'postNewField']);


/* End  Module Routes */
//-------------------------------------------------------------------------

/* Start  Code Routes */
Route::get('dfsoft/code',[CodeController::class, 'index']);
Route::get('dfsoft/code/edit',[CodeController::class, 'getEdit']);
Route::post('dfsoft/code/source/{any?}',[CodeController::class, 'PostSource']);
Route::post('dfsoft/code/save',[CodeController::class, 'PostSave']);

Route::get('dfsoft/config/email',[ConfigController::class, 'getEmail']);
Route::get('dfsoft/config/security',[ConfigController::class, 'getSecurity']);
//Route::post('dfsoft/config/source/:any',[ConfigController::class, 'postSource']);
/* End  Code Routes */

//-------------------------------------------------------------------------
/* Start  Config Routes */
Route::get('dfsoft/config',[ConfigController::class, 'getIndex']);
Route::get('dfsoft/config/email',[ConfigController::class, 'getEmail']);
Route::get('dfsoft/config/security',[ConfigController::class, 'getSecurity']);
Route::get('dfsoft/config/translation',[ConfigController::class, 'getTranslation']);
Route::get('dfsoft/config/log',[ConfigController::class, 'getLog']);
Route::get('dfsoft/config/clearlog',[ConfigController::class, 'getClearlog']);
Route::get('dfsoft/config/addtranslation',[ConfigController::class, 'getAddtranslation']);
Route::get('dfsoft/config/removetranslation/{any}',[ConfigController::class, 'getRemovetranslation']);
// POST METHOD
Route::post('dfsoft/config/save',[ConfigController::class, 'postSave']);
Route::post('dfsoft/config/email',[ConfigController::class, 'postEmail']);
Route::post('dfsoft/config/login',[ConfigController::class, 'postLogin']);
Route::post('dfsoft/config/email',[ConfigController::class, 'postEmail']);
Route::post('dfsoft/config/addtranslation',[ConfigController::class, 'postAddtranslation']);
Route::post('dfsoft/config/savetranslation',[ConfigController::class, 'postSavetranslation']);
/* End  Config Routes */

//-------------------------------------------------------------------------
/* Start  Menu Routes */
Route::get('dfsoft/menu/',[MenuController::class, 'getIndex']);
Route::get('dfsoft/menu/index/{any?}',[MenuController::class, 'getIndex']);
Route::get('dfsoft/menu/destroy/{any?}',[MenuController::class, 'getDestroy']);
Route::get('dfsoft/menu/icon',[MenuController::class, 'getIcons']);

Route::post('dfsoft/menu/save',[MenuController::class, 'postSave']);
Route::post('dfsoft/menu/saveorder',[MenuController::class, 'postSaveorder']);
/* End  Config Routes */

//-------------------------------------------------------------------------
/* Start  Tables Routes */
Route::get('dfsoft/tables',[TablesController::class, 'index']);
Route::get('dfsoft/tables/tableconfig/{any}',[TablesController::class, 'getTableconfig']);
Route::get('dfsoft/tables/mysqleditor',[TablesController::class, 'getMysqleditor']);
Route::get('dfsoft/tables/tableconfig',[TablesController::class, 'getTableconfig']);
Route::get('dfsoft/tables/tablefieldedit/{any}',[TablesController::class, 'getTablefieldedit']);
Route::get('dfsoft/tables/tablefieldremove/{id?}/{id2?}',[TablesController::class, 'getTablefieldremove']);
// POST METHOD
Route::post('dfsoft/tables/tableremove',[TablesController::class, 'postTableremove']);
Route::post('dfsoft/tables/tableinfo/{any}',[TablesController::class, 'postTableinfo']);
Route::post('dfsoft/tables/mysqleditor',[TablesController::class, 'postMysqleditor']);
Route::post('dfsoft/tables/tablefieldsave/{any?}',[TablesController::class, 'postTablefieldsave']);
Route::post('dfsoft/tables/tables',[TablesController::class, 'postTables']);
/* End  Tables Routes */


//-------------------------------------------------------------------------
/* Start Logs Routes */
// -- Get Method --
// Route::get('dfsoft/rac',[RacController::class, 'getIndex']);
// Route::get('dfsoft/rac/show/{any}',[RacController::class, 'getShow']);
// Route::get('dfsoft/rac/update/{any?}',[RacController::class, 'getUpdate']);
// Route::get('dfsoft/rac/comboselect',[RacController::class, 'getComboselect']);
// Route::get('dfsoft/rac/download',[RacController::class, 'getDownload']);
// Route::get('dfsoft/rac/search',[RacController::class, 'getSearch']);

// -- Post Method --
// Route::post('dfsoft/rac/save',[RacController::class, 'postSave']);
// Route::post('dfsoft/rac/filter',[RacController::class, 'postFilter']);
// Route::post('dfsoft/rac/delete/{any?}',[RacController::class, 'postDelete']);
/* End  Tables Routes */

