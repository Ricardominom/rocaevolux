<?php
namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Store;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Library\Markdown;
use App\Mail\MailContact;
use App\Models\Collections;
use App\Models\DemoRequests;
use App\Models\Newsletter;
use App\Models\Notification;
use App\Models\Informesreportes;
use App\Models\Contact;
use App\Models\Core\Pages;
use App\Models\Events;
use App\Models\Specialorderprogram;
use \Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Validator, Input, Redirect;

class HomeController extends Controller
{

	public function __construct()
	{
		parent::__construct();

		if (\Session::get('lang', '') == '') {
			\Session::put('lang', $this->config['cnf_lang']);
		}

		$this->data['pageLang'] = \Session::get('lang');
		if ($this->data['pageLang'] == 'mx')
			\App::setLocale('es_MX');
		else
			\App::setLocale('en_US');

	}

	/**
	 * Show the application dashboard to the user.
	 *
	 * @return Response
	 */

	public function index(Request $request)
	{

		if ($request->session()->get('lang', '') == '') {
			$request->session()->put('lang', $this->config['cnf_lang']);
		}

		$this->data['pageLang'] = $request->session()->get('lang');

		if ($this->config['cnf_front'] == 'false' && $request->segment(1) == ''):
			return Redirect::to('dashboard');
		endif;

		if (!$request->session()->has('useragent')) {
			$browser = get_browser(null, true);
			$useragent = strtolower($browser['browser']);
			$request->session()->put('useragent', $useragent);
		} else {
			$useragent = $request->session()->get('useragent');
		}
		$this->data['useragent'] = $useragent;

		$page = $request->segment(1);

		if ($page === 'stock-roca') {
			return redirect('/roca-stock');
		}

		if ($request->filled('s')) {
			$s = $request->input('s');
			$this->data['s'] = $s;

			$events = Events::select('event_id', 'event_name', 'event_image', 'event_date_location', 'event_slug', 'event_text')->where('event_name', 'like', '%' . $s . '%')->orWhere('event_text', 'like', '%' . $s . '%')->take(100)->get()->toArray();
			$special_orders = Specialorderprogram::where(function ($query) use ($s) {
				$query->where('product_name', 'like', '%' . $s . '%')
					->orWhere('product_category', 'like', '%' . $s . '%')
					->orWhere('tiles_catalog_content', 'like', '%' . $s . '%')
					->orWhere('product_info_content', 'like', '%' . $s . '%');
			})->where('product_category', '<>', 'ad')
				->where('status', 'published')
				->take(100)
				->get()
				->toArray();
			$collections = Collections::select('collection_id', 'product_photo', 'product_slug', 'product_name', 'tiles_catalog_title', 'product_info_content')->where(function ($query) use ($s) {
				$query->where('product_name', 'like', '%' . $s . '%')
				->orWhere('product_info_content', 'like', '%' . $s . '%')
				->orWhere('product_info_content2', 'like', '%' . $s . '%')
				->orWhere('tiles_catalog_content', 'like', '%' . $s . '%');
			})->where('status', 'published')
				->take(100)->get()->toArray();
			$pages = Pages::where('status', 'enable')->where(function($query) use($s){
				$query->where('title', 'like', '%' . $s . '%')->orWhere('note', 'like', '%' . $s . '%');
			})->take(100)->get()->toArray();
			$this->data['rows'] = array_merge($events, $special_orders, $collections, $pages);
			return view('web.searchresult', $this->data);
		}

		// agregamos los js y css necesarios para el slider
		$this->data['posjs'] = ['https://cdn.jsdelivr.net/npm/swiper@10.0.4/swiper-bundle.min.js'];
		$this->data['poscss'] = ['https://cdn.jsdelivr.net/npm/swiper@10.0.4/swiper-bundle.min.css'];

		if ($page != ''):

			$row = \DB::table('tb_pages')->where('alias', '=', $page)->where('status', '=', 'enable')->first();

			if (!$row) {
				return Redirect::to('')->with('message', \SiteHelpers::alert('error', \Lang::get('core.note_noexists')));
			} elseif ($row->pagetype == 'post') {
				return Redirect::to('/news/' . $row->alias);
			}

			$request->session()->put('lang', $row->lang);
			$this->data['pageLang'] = $row->lang;

			if ($this->data['pageLang'] == 'mx')
				\App::setLocale('es_MX');
			else
				\App::setLocale('en_US');

			$this->data['slug'] = $row->alias;
			$this->data['test'] = "Hola como estas";
			$this->data['pageTitle'] = ($row->title == 'Home') ? 'Te conecta con tus pacientes' : $row->title;
			$this->data['pageNote'] = \PostHelpers::processParams($row->note, $this->data);
			$this->data['pageMetakey'] = ($row->metakey != '' ? $row->metakey : $this->config['cnf_metakey']);
			$this->data['pageMetadesc'] = ($row->metadesc != '' ? $row->metadesc : $this->config['cnf_metadesc']);
			$this->data['breadcrumb'] = 'active';
			$this->data['title'] = $row->title;
			$this->data['subtitle'] = $row->subtitle;
			$this->data['image'] = $row->image;
			$this->data['content'] = \PostHelpers::formatContent($row->note);
			$this->data['filename'] = $row->filename;

			$this->data['slider'] = !empty($row->slider) ? json_decode($row->slider, true) : [];

			if (strpos($row->alias, 'home') !== false || strpos($row->alias, "inicio") !== false) {
				$this->data['posjs'][] = '/js/home.js';
			} else {
				$this->data['posjs'][] = '/js/slider.js';
			}

			/* if ($row->alias == 'contact-us' || $row->alias == "contactanos") {
				$recaptchakey = (strpos($request->getHost(), 'dfsoft.mx') !== false) ? '6LdX3AskAAAAANWwZKCh2O0232RJhLUej8DcWOml' : '6Lc-7x0oAAAAAPoNINEuGb9jaDi0sMhK9wVESGBM';
				$this->data['posjs'][] = '/js/contact.js';
				$this->data['posjs'][] = 'https://www.google.com/recaptcha/api.js?render=' . $recaptchakey;
				$this->data['posjs'][] = '/js/recaptcha.js?_t=20230920';
			} */

			$data = $this->data;

			if (file_exists(base_path() . '/resources/views/layouts/' . $this->config['cnf_theme'] . '/template/' . $row->filename . '.blade.php') && $row->filename != '') {
				$page_view = 'layouts.' . $this->config['cnf_theme'] . '.template.' . $row->filename;
			} else {
				$page_view = 'layouts.single';
			}

			if ($row->access != '') {
				$access = json_decode($row->access, true);
			} else {
				$access = array();
			}

			// If guest not allowed 
			if ($row->allow_guest != 1) {
				$group_id = \Session::get('gid');
				$isValid = (isset($access[$group_id]) && $access[$group_id] == 1 ? 1 : 0);
				if ($isValid == 0) {
					return Redirect::to('')->with('message', \SiteHelpers::alert('error', Lang::get('core.note_restric')));
				}
			}

			if ($row->template == 'backend')
				$data['pageNote'] = 'View';

			return view($page_view, $data);

		else:

			$row = \DB::table('tb_pages')->where('default', '1')->first();

			$this->data['slug'] = $row->alias ?? '';
			$this->data['pageTitle'] = $row->title ?? '';
			$this->data['test'] = "Hola como estas";

			$this->data['pageNote'] = \PostHelpers::processParams($row->note ?? '', $this->data);
			$this->data['breadcrumb'] = 'inactive';
			$this->data['pageMetakey'] = $row->metakey ?? '';
			$this->data['pageMetadesc'] = $row->metadesc ?? '';
			$this->data['filename'] = $row->filename ?? '';
			$this->data['content'] = \PostHelpers::formatContent($row->note ?? '');
			$this->data['slider'] = (isset($row->slider) && !empty($row->slider)) ? json_decode($row->slider, true) : [];

			if (isset($row->alias) && ($row->alias == 'home' || $row->alias == "inicio")) {
				$this->data['posjs'][] = '/js/home.js?_t=20230921';
			}
			$data = $this->data;

			$page_view = 'layouts.site';
			if (isset($row->filename) && file_exists(base_path() . '/resources/views/layouts/' . $this->config['cnf_theme'] . '/template/' . $row->filename . '.blade.php') && $row->filename != '') {
				$page_view = 'layouts.' . $this->config['cnf_theme'] . '.template.' . $row->filename;
			} else {
				$page_view = 'layouts.default.template.page';
			}

			return view($page_view, $data);

		endif;
	}

	public function getLang(Request $request, $lang = 'en')
	{
		$request->session()->put('lang', $lang);
		return Redirect::to('/'); //Redirect::back();
	}

	public function getSkin($skin = 'defaulttheme')
	{
		\Session::put('themes', $skin);
		return Redirect::back();
	}

	public function postContact(Request $request)
	{

		$rules = array(
			'first-name' => 'required',
			'last-name' => 'required',
			'email' => 'required|email',
			'state' => 'required',
			'interest' => 'required',
		);
		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {
			$contact = new Contact;
			$contact->company = $request->input('company');
			$contact->first_name = $request->input('first-name');
			$contact->last_name = $request->input('last-name');
			$contact->email = $request->input('email');
			$contact->phone = $request->input('phone');
			$contact->street_address = $request->input('street-address');
			$contact->city = $request->input('city');
			$contact->state = $request->input('state');
			$contact->zc = $request->input('zc');
			$contact->interest = $request->input('interest');
			$contact->save();

			$data = [];
			$data['form'] = $request->all();
			$to = 'igilidueta@gmail.com';
			$subject = "(" . $this->config['cnf_appname'] . ") Contact Form";
			$data['subject'] = $subject;
			$mail = new MailContact($data);
			$sender = Mail::to($to);
			$sender->send($mail);

			return response()->json(array('status' => 'ok', 'message' => 'Thanks for contacting us, we will be in touch with you soon'));
		} else {
			return response()->json(array('status' => 'error', 'message' => 'This errors occurred', 'errors' => $validator->errors()));
		}
	}

	public function postRequestDemo(Request $request)
	{
		$rules = array(
			'email_demo' => 'required|email'
		);
		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {
			$demorequest = DemoRequests::firstOrNew(['email_for_demo' => $request->input('email_demo')]);
			$demorequest->email_for_demo = $request->input('email_demo');
			$demorequest->save();

			Mail::send('emails.requestdemo', (array) $demorequest, function ($message) use ($demorequest) {
				$message->to($demorequest->email_for_demo)->subject("Solicitud de demostración Clinix");
			});

			$not = new Notification;
			$not->url = config("app.url") . '/demos/show/' . $demorequest->id_demo;
			$not->userid = 1;
			$not->title = "Solicitud de Demo";
			$not->note = "Se solicitó un nuevo demo para el correo " . $request->input('email_demo');
			$not->save();

			return response()->json(array('status' => 'ok', 'message' => 'Gracias por contactarnos pronto estaremos en contacto contigo'));
		} else {
			return response()->json(array('status' => 'error', 'message' => $validator->errors()));
		}
	}

	public function postSubscribeNewsletter(Request $request)
	{
		$rules = array(
			'email_register_newsletter' => 'required|email'
		);
		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {
			$newsletter = Newsletter::firstOrNew(['email' => $request->input('email_register_newsletter')]);
			$newsletter->email = $request->input('email_register_newsletter');
			$newsletter->save();

			Mail::send('emails.requestdemo', (array) $newsletter, function ($message) use ($newsletter) {
				$message->to($newsletter->email)->subject("Solicitud de demostración Clinix");
			});

			$not = new Notification;
			$not->url = config("app.url") . '/newsletter/show/' . $newsletter->id;
			$not->userid = 1;
			$not->title = "Nuevo registro en newsletter";
			$not->note = "El correo " . $request->input('email_register_newsletter') . " se registro en el newsletter";
			$not->save();

			return response()->json(array('status' => 'ok', 'message' => 'Tu correo se registró de forma correcta.'));
		} else {
			return response()->json(array('status' => 'error', 'message' => $validator->errors()));
		}
	}

	function postProccess(Request $request, $formID)
	{
		//$row = $this->model->find($formID);
		$sql = \DB::table('tb_forms')->where('formID', $formID)->get();
		if (count($sql) <= 0)
			return Redirect::back()->with('message', \SiteHelpers::alert('error', 'Form not Found !'));

		$row = $sql[0];
		$configuration = json_decode($row->configuration, true);

		$rules = \FormHelpers::validateForm($configuration);

		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {
			$data = \FormHelpers::validatePost($request, $configuration);

			if ($row->method == 'table') {

				\DB::table($row->tablename)->insert($data);
				if ($row->redirect != '') {
					echo '<script> window.location.href= "' . $row->redirect . '" </script>';
				} else {
					return Redirect::back()->with('message', \SiteHelpers::alert('success', $row->success));
				}


			} else {
				// Send all input into specific email address

				$message = '';
				foreach ($configuration as $conf) {
					$message .= '
						<b>' . $conf['label'] . '</b> : ' . $request->input($conf['field']) . ' <br />
					';
				}

				$data = array('email' => $row->email, 'name' => $row->name);
				$data['messages'] = $message;


				//return view('core.forms.templateforms', $data); 				
				\Mail::send('core.forms.templateforms', $data, function ($m) use ($data) {
					$m->to($data['email'])->subject('Submited Form :  ' . $data['name']);
				});

				if ($row->redirect != '') {
					echo '<script> window.location.href= "' . $row->redirect . '" </script>';
				} else {

					return Redirect::back()->with('message', \SiteHelpers::alert('success', $row->success));
				}


			}


		} else {

			//Redirect::back();
			return Redirect::back()->with('message', \SiteHelpers::alert('error', 'The following errors occurred'))
				->withErrors($validator)->withInput();

		}

	}

	public function previewView(Request $request, $view)
	{
		return view($view, $request->all());
	}

	public function getNewsletterForm(Request $request)
	{
		return view('web.newsletter');
	}

	public function stockRocaNew(Request $request)
	{
		if ($request->session()->get('lang', '') == '') {
			$request->session()->put('lang', $this->config['cnf_lang']);
		}

		$this->data['pageLang'] = $request->session()->get('lang');

		$page = "stock-roca";//$request->segment(1);

		// agregamos los js y css necesarios para el slider
		$this->data['posjs'] = ['https://cdn.jsdelivr.net/npm/swiper@10.0.4/swiper-bundle.min.js'];
		$this->data['poscss'] = ['https://cdn.jsdelivr.net/npm/swiper@10.0.4/swiper-bundle.min.css'];

		if ($page != ''):

			$row = \DB::table('tb_pages')->where('alias', '=', $page)->where('status', '=', 'enable')->first();

			if (!$row) {
				return Redirect::to('')->with('message', \SiteHelpers::alert('error', \Lang::get('core.note_noexists')));
			} elseif ($row->pagetype == 'post') {
				return Redirect::to('/news/' . $row->alias);
			}

			$request->session()->put('lang', $row->lang);
			$this->data['pageLang'] = $row->lang;

			if ($this->data['pageLang'] == 'mx')
				\App::setLocale('es_MX');
			else
				\App::setLocale('en_US');

			$this->data['slug'] = $row->alias;
			$this->data['test'] = "Hola como estas";
			$this->data['pageTitle'] = ($row->title == 'Home') ? 'Te conecta con tus pacientes' : $row->title;
			$this->data['pageNote'] = \PostHelpers::processParams($row->note, $this->data);
			$this->data['pageMetakey'] = ($row->metakey != '' ? $row->metakey : $this->config['cnf_metakey']);
			$this->data['pageMetadesc'] = ($row->metadesc != '' ? $row->metadesc : $this->config['cnf_metadesc']);
			$this->data['breadcrumb'] = 'active';
			$this->data['title'] = $row->title;
			$this->data['subtitle'] = $row->subtitle;
			$this->data['image'] = $row->image;
			$this->data['content'] = \PostHelpers::formatContent($row->note);
			$this->data['filename'] = $row->filename;

			$this->data['slider'] = !empty($row->slider) ? json_decode($row->slider, true) : [];

			if (strpos($row->alias, 'home') !== false || strpos($row->alias, "inicio") !== false) {
				$this->data['posjs'][] = '/js/home.js';
			} else {
				$this->data['posjs'][] = '/js/slider.js';
			}

			/* if ($row->alias == 'contact-us' || $row->alias == "contactanos") {
				$recaptchakey = (strpos($request->getHost(), 'dfsoft.mx') !== false) ? '6LdX3AskAAAAANWwZKCh2O0232RJhLUej8DcWOml' : '6Lc-7x0oAAAAAPoNINEuGb9jaDi0sMhK9wVESGBM';
				$this->data['posjs'][] = '/js/contact.js';
				$this->data['posjs'][] = 'https://www.google.com/recaptcha/api.js?render=' . $recaptchakey;
				$this->data['posjs'][] = '/js/recaptcha.js?_t=20230920';
			} */

			$data = $this->data;

			if ($row->access != '') {
				$access = json_decode($row->access, true);
			} else {
				$access = array();
			}

			// If guest not allowed 
			if ($row->allow_guest != 1) {
				$group_id = \Session::get('gid');
				$isValid = (isset($access[$group_id]) && $access[$group_id] == 1 ? 1 : 0);
				if ($isValid == 0) {
					return Redirect::to('')->with('message', \SiteHelpers::alert('error', Lang::get('core.note_restric')));
				}
			}

			if ($row->template == 'backend')
				$data['pageNote'] = 'View';

			$data['stores'] = Warehouse::where('active', '=', 1)->get();

			return view('stock.index', $data);
		endif;
	}

	public function getItemsInventoryByStore(Request $request)
	{
		try {
			$data = [];

			//$data['stores'] = Store::all();
			//$data['headers'] = json_encode($this->getHeadersInventory());
			$data['items'] = $this->getItemsInventory($request->warehouses);

			return response()->json($data, 201);
		} catch (\Throwable $th) {
			return response()->json($th->getMessage(), 500);
		}
	}

	private function getHeadersInventory()
	{
		return [
			["title" => 'Warehouse', "key" => 'name', "align" => 'start', "sortable" => "false"],
			["title" => 'Key', "key" => 'key_inventory', "align" => 'start', "sortable" => "false"],
			["title" => 'Sku', "key" => 'sku', "align" => 'start', "sortable" => "false"],
			["title" => 'Shade', "key" => 'shade', "align" => 'start', "sortable" => "false"],
			["title" => 'Caliber', "key" => 'caliber', "align" => 'start', "sortable" => "false"],
			["title" => 'PC Available', "key" => 'pc_available', "align" => 'start', "sortable" => "false"],
			["title" => 'SQFT Available', "key" => 'sqft_available', "align" => 'start', "sortable" => "false"],
			["title" => 'Series', "key" => 'series', "align" => 'start', "sortable" => "false"],
			["title" => 'Color', "key" => 'color', "align" => 'start', "sortable" => "false"],
			["title" => 'Size', "key" => 'size', "align" => 'start', "sortable" => "false"],
			["title" => 'Description', "key" => 'description', "align" => 'start', "sortable" => "false"],
			["title" => 'SQFT Per Box', "key" => 'sqft_per_box', "align" => 'start', "sortable" => "false"],
			["title" => 'Pcs Per Box', "key" => 'pcs_per_box', "align" => 'start', "sortable" => "false"],
			["title" => 'SQFT Per Pallet', "key" => 'sqft_per_pallet', "align" => 'start', "sortable" => "false"],
			["title" => 'Boxes Per Pallet', "key" => 'boxes_per_pallet', "align" => 'start', "sortable" => "false"],
			["title" => 'Weight Per Pallet', "key" => 'weight_per_pallet', "align" => 'start', "sortable" => "false"],
			["title" => 'WHS Code', "key" => 'whs_code', "align" => 'start', "sortable" => "false"],
		];
	}

	private function getItemsInventory($warehouses)
	{
		//$array = explode(",", $warehouses);

		$inventory = Inventory::leftJoin('product', 'inventory.id_product', 'product.id_product')
			->leftJoin('warehouse', 'warehouse.id_warehouse', 'inventory.id_warehouse')
			->selectRaw('warehouse.name, product.sku, product.series, product.color, product.size, product.description, inventory.shade, inventory.caliber, inventory.pc_available, inventory.sqft_available, inventory.sqft_per_box, inventory.pcs_per_box, inventory.sqft_per_pallet, inventory.boxes_per_pallet, inventory.weight_per_pallet, inventory.updated_at')
			->where('inventory.active', 1)
			->where('warehouse.active', 1);

		if ($warehouses > 0) { //(!in_array(0, $array)) {
			//$inventory->whereIn('warehouse.id_warehouse', $array);
			$inventory->where('warehouse.id_warehouse', $warehouses);
		}

		return $inventory->get();
	}
}