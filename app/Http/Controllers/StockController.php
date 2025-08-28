<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StockController extends Controller
{
    public function __construct(){
		parent::__construct();

		if(\Session::get('lang','') == '')
		{
			\Session::put('lang', $this->config['cnf_lang']);
		}

		$this->data['pageLang'] = \Session::get('lang');
		if($this->data['pageLang'] == 'mx')
			\App::setLocale('es_MX');
		else
			\App::setLocale('en_US');

	}

	public function index( Request $request ){

		if($request->session()->get('lang','') == '')
		{
			$request->session()->put('lang', $this->config['cnf_lang']);
		}

		$this->data['pageLang'] = $request->session()->get('lang');

		if($this->config['cnf_front'] =='false' && $request->segment(1) =='' ) :
			return \Redirect::to('dashboard');
		endif;

		if(!$request->session()->has('useragent')){
			$browser = get_browser(null, true);
			$useragent = strtolower($browser['browser']);
			$request->session()->put('useragent', $useragent);
		}
		else{
			$useragent = $request->session()->get('useragent');
		}
		$this->data['useragent'] = $useragent;

		// agregamos los js y css necesarios para el slider
		$this->data['posjs'] = ['https://cdn.jsdelivr.net/npm/swiper@10.0.4/swiper-bundle.min.js'];
		$this->data['poscss'] = ['https://cdn.jsdelivr.net/npm/swiper@10.0.4/swiper-bundle.min.css'];

        return view('stock.index', $this->data);
	}
}
