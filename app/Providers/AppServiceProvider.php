<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
	/**
	 * Register any application services.
	 *
	 * @return void
	 */
	public function register()
	{
		//
	}

	/**
	 * Bootstrap any application services.
	 *
	 * @return void
	 */
	public function boot()
	{
		Paginator::useBootstrap();
		\Carbon\Carbon::setUTF8(true);
		$locale = config('app.locale');
		\Carbon\Carbon::setLocale($locale);
		setlocale(LC_TIME, $locale);
	}
}
