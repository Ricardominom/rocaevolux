<?php
use App\Http\Controllers\FilemanagerController;

// rutas del manejador de archivos
Route::get('/filemanager/pagination', [FilemanagerController::class, 'getPagination']);
Route::get('/filemanager/updatefilesdb', [FilemanagerController::class, 'updateFilesDB']);
Route::get('/filemanager/activity', [FilemanagerController::class, 'getLastActivity']);
Route::get('/filemanager/file/detail', [FilemanagerController::class, 'getFileDetail']);
Route::get('/filemanager/file/exist', [FilemanagerController::class, 'getFileExists']);
Route::post('/filemanager/file', [FilemanagerController::class, 'postUpdateFile']);
Route::post('/filemanager/file/replace', [FilemanagerController::class, 'postReplaceFile']);
Route::post('/filemanager/file/delete', [FilemanagerController::class, 'postDeleteFileDir']);
Route::post('/filemanager/addfolder', [FilemanagerController::class, 'postCreateDir']);
Route::get('/filemanager/getmodal', [FilemanagerController::class, 'getModalFilemanager']);
Route::get('/filemanager/gettinymce', [FilemanagerController::class, 'getTinyMCEFilemanager']);
Route::get('/filemanager/convertwebp/{fk}', [FilemanagerController::class, 'createWebP']);