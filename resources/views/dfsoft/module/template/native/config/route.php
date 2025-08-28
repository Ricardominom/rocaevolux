<?php

$val .= "
// Start Routes for ".$row->module_name." 
Route::get('{$class}', [{$controller}::class, 'getIndex']);
Route::get('{$class}/show/{any?}', [{$controller}::class, 'getShow']);
Route::get('{$class}/update/{any?}', [{$controller}::class, 'getUpdate']);
Route::get('{$class}/comboselect', [{$controller}::class, 'getComboselect']);
Route::get('{$class}/download', [{$controller}::class, 'getDownload']);
Route::get('{$class}/search/{any?}', [{$controller}::class, 'getSearch']);
Route::get('{$class}/export/{any?}', [{$controller}::class, 'getExport']);
Route::get('{$class}/lookup/{id?}/{id2?}', [{$controller}::class, 'getLookup']);
Route::get('{$class}/data', [{$controller}::class, 'postData']);
Route::get('{$class}/import', [{$controller}::class, 'getImport']);
// -- Post Method --
Route::post('{$class}/data', [{$controller}::class, 'postData']);
Route::post('{$class}/save/{any?}', [{$controller}::class, 'postSave']);
Route::post('{$class}/copy', [{$controller}::class, 'postCopy']);
Route::post('{$class}/filter', [{$controller}::class, 'postFilter']);
Route::post('{$class}/delete/{any?}', [{$controller}::class, 'postDelete']);
Route::post('{$class}/import', [{$controller}::class, 'postImport']);
// End Routes for ".$row->module_name." 

";
?>