<?php

use App\Http\Controllers\Core\UsersController;
use App\Http\Controllers\Core\GroupsController;
use App\Http\Controllers\Core\PagesController;
use App\Http\Controllers\Core\PostsController;
use App\Http\Controllers\Core\LogsController;
use App\Http\Controllers\Core\FormsController;
use App\Http\Controllers\Core\ElfinderController;

//-------------------------------------------------------------------------
/* Start Users Routes */
// -- Get Method --
Route::get('core/users',[UsersController::class, 'getIndex']);
Route::get('core/users/show/{any}',[UsersController::class, 'getShow']);
Route::get('core/users/update/{any?}',[UsersController::class, 'getUpdate']);
Route::get('core/users/comboselect',[UsersController::class, 'getComboselect']);
Route::get('core/users/download',[UsersController::class, 'getDownload']);
Route::get('core/users/search',[UsersController::class, 'getSearch']);
Route::get('core/users/blast',[UsersController::class, 'getBlast']);
// -- Post Method --
Route::post('core/users/save',[UsersController::class, 'postSave']);
Route::post('core/users/filter',[UsersController::class, 'postFilter']);
Route::post('core/users/delete',[UsersController::class, 'postDelete']);
Route::post('core/users/doblast',[UsersController::class, 'postDoblast']);
/* End Users Routes */

//-------------------------------------------------------------------------
/* Start Groups Routes */
// -- Get Method --
Route::get('core/groups',[GroupsController::class, 'getIndex']);
Route::get('core/groups/show/{any}',[GroupsController::class, 'getShow']);
Route::get('core/groups/update/{any?}',[GroupsController::class, 'getUpdate']);
Route::get('core/groups/comboselect',[GroupsController::class, 'getComboselect']);
Route::get('core/groups/download',[GroupsController::class, 'getDownload']);
Route::get('core/groups/search',[GroupsController::class, 'getSearch']);
// -- Post Method --
Route::post('core/groups/save',[GroupsController::class, 'postSave']);
Route::post('core/groups/filter',[GroupsController::class, 'postFilter']);
Route::post('core/groups/delete',[GroupsController::class, 'postDelete']);
/* End Groups Routes */

//-------------------------------------------------------------------------
/* Start Pages Routes */
// -- Get Method --
Route::get('core/pages',[PagesController::class, 'getIndex']);
Route::get('core/pages/show/{any}',[PagesController::class, 'getShow']);
Route::get('core/pages/update/{any?}',[PagesController::class, 'getUpdate']);
Route::get('core/pages/comboselect',[PagesController::class, 'getComboselect']);
Route::get('core/pages/download',[PagesController::class, 'getDownload']);
Route::get('core/pages/search',[PagesController::class, 'getSearch']);
// -- Post Method --
Route::post('core/pages/save',[PagesController::class, 'postSave']);
Route::post('core/pages/filter',[PagesController::class, 'postFilter']);
Route::post('core/pages/delete',[PagesController::class, 'postDelete']);
/* End Pages Routes */

//-------------------------------------------------------------------------
/* Start Posts Routes */
// -- Get Method --
Route::get('core/posts',[PostsController::class, 'getIndex']);
Route::get('core/posts/show/{any}',[PostsController::class, 'getShow']);
Route::get('core/posts/update/{any?}',[PostsController::class, 'getUpdate']);
Route::get('core/posts/comboselect',[PostsController::class, 'getComboselect']);
Route::get('core/posts/download',[PostsController::class, 'getDownload']);
Route::get('core/posts/search',[PostsController::class, 'getSearch']);
// -- Post Method --
Route::post('core/posts/save',[PostsController::class, 'postSave']);
Route::post('core/posts/filter',[PostsController::class, 'postFilter']);
Route::post('core/posts/delete',[PostsController::class, 'postDelete']);
Route::post('core/posts/config',[PostsController::class, 'postConfig']);
/* End Posts Routes */

//-------------------------------------------------------------------------
/* Start Logs Routes */
// -- Get Method --
Route::get('core/logs',[LogsController::class, 'getIndex']);
Route::get('core/logs/show/{any}',[LogsController::class, 'getShow']);
Route::get('core/logs/update/{any?}',[LogsController::class, 'getUpdate']);
Route::get('core/logs/comboselect',[LogsController::class, 'getComboselect']);
Route::get('core/logs/download',[LogsController::class, 'getDownload']);
Route::get('core/logs/search',[LogsController::class, 'getSearch']);
// -- Post Method --
Route::post('core/logs/save',[LogsController::class, 'postSave']);
Route::post('core/logs/filter',[LogsController::class, 'postFilter']);
Route::post('core/logs/delete',[LogsController::class, 'postDelete']);
/* End Logs Routes */


//-------------------------------------------------------------------------
/* Start Logs Routes */
// -- Get Method --
Route::get('core/forms',[FormsController::class, 'getIndex']);
Route::get('core/forms/show/{any}',[FormsController::class, 'getShow']);
Route::get('core/forms/update/{any?}',[FormsController::class, 'getUpdate']);
Route::get('core/forms/comboselect',[FormsController::class, 'getComboselect']);
Route::get('core/forms/download',[FormsController::class, 'getDownload']);
Route::get('core/forms/search',[FormsController::class, 'getSearch']);
Route::get('core/forms/configuration/{any?}',[FormsController::class, 'getConfiguration']);
Route::get('core/forms/input/{any?}',[FormsController::class, 'getInput']);
Route::get('core/forms/field/{any?}',[FormsController::class, 'getField']);
Route::get('core/forms/removefield/{id?}/{id2?}',[FormsController::class, 'getRemovefield']);
Route::get('core/forms/rebuild/{id?}',[FormsController::class, 'getRebuild']);
Route::get('core/forms/docs',[FormsController::class, 'getDocs']);

// -- Post Method --
Route::post('core/forms/save',[FormsController::class, 'postSave']);
Route::post('core/forms/filter',[FormsController::class, 'postFilter']);
Route::post('core/forms/delete',[FormsController::class, 'postDelete']);
Route::post('core/forms/field/{any?}',[FormsController::class, 'postField']);
Route::post('core/forms/reorder/{any?}',[FormsController::class, 'postReorder']);
/* End  Tables Routes */



//-------------------------------------------------------------------------
/* Start Elfinder Routes */
// -- Get Method --
//Route::get('core/elfinder',[ElfinderController::class, 'getIndex']);
/* End  Elfinder Routes */

