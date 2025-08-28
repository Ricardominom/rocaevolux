<?php
use App\Http\Controllers\UserController;
use Laravel\Socialite\Facades\Socialite;

// Redirect google, facebook, microsoft
Route::get('/auth/redirect/{driver}', function ($driver) {
    return Socialite::driver($driver)->redirect();
});

// Response google, facebook, microsoft
Route::get('user/socialize/{any?}', [UserController::class, 'getRegisterSocialize']);

// cierre de sesion de microsoft
Route::post('user/closesession/{any?}', [UserController::class, 'postCloseSession']);
Route::get('user/closesession/{any?}', [UserController::class, 'postCloseSession']);
