<?php
namespace App\Http\Controllers;

use App\Models\Specialorderprogram;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Validator, Input, Redirect;


class SpecialorderprogramController extends Controller
{

	protected $layout = "layouts.main";
	protected $data = array();
	public $module = 'specialorderprogram';
	static $per_page = '10';

	public function __construct()
	{
		parent::__construct();
		$this->model = new Specialorderprogram();

		$this->info = $this->model->makeInfo($this->module);
		$this->access = array();

		$this->data = array(
			'pageTitle' => $this->info['title'],
			'pageNote' => $this->info['note'],
			'pageModule' => 'specialorderprogram',
			'return' => self::returnUrl()
		);

	}

	public function getIndex(Request $request)
	{
		// Make Sure users Logged 
		if (!\Auth::check() || empty($request->session()->get('uid'))) {
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext', 'You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if ($this->access['is_view'] == 0) {
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus', 'error');
		}

		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : 'program_id');
		$order = (!is_null($request->input('order')) ? $request->input('order') : 'asc');
		// End Filter sort and order for query 
		// Filter Search for query		
		$filter = '';
		$filtros = [];

		$page = $request->input('page', 1);
		$params = array(
			'page' => $page,
			'limit' => (!is_null($request->input('rows')) ? filter_var($request->input('rows'), FILTER_VALIDATE_INT) : static::$per_page),
			'sort' => $sort,
			'order' => $order,
			'params' => $filter,
			'global' => (isset($this->access['is_global']) ? $this->access['is_global'] : 0)
		);

		$page = $page >= 1 && filter_var($page, FILTER_VALIDATE_INT) !== false ? $page : 1;

		// Get Query
		$q = Specialorderprogram::select('*');
		// establecemos el orden
		$q->orderBy($params['sort'], $params['order']);
		// si tiene palabra para buscar filtramos por la palabra
		if ($request->has('search')) {
			$filtros['search'] = $request->input('search');
			$q->where(function ($qry) use ($filtros) {
				return $qry->where('product_name', 'LIKE', '%' . $filtros['search'] . '%')
					->orWhere('product_slug', 'like', '%' . $filtros['search'] . '%');
			});
		}

		// Get Query 
		$results = $q->paginate($params['limit']);

		// Build pagination setting
		$results->setPath('specialorderprogram');

		$this->data['rowData'] = $results;
		// Build Pagination 
		$this->data['pagination'] = $results;
		// Build pager number and append current param GET
		$this->data['pager'] = $this->injectPaginate();
		// Row grid Number 
		$this->data['i'] = ($page * $params['limit']) - $params['limit'];
		// Grid Configuration 
		$this->data['tableGrid'] = $this->info['config']['grid'];
		$this->data['tableForm'] = $this->info['config']['forms'];
		$this->data['colspan'] = \SiteHelpers::viewColSpan($this->info['config']['grid']);
		// Group users permission
		$this->data['access'] = $this->access;
		// Detail from master if any
		$this->data['fields'] = \SiteHelpers::fieldLang($this->info['config']['grid']);
		// Master detail link if any 
		$this->data['subgrid'] = (isset($this->info['config']['subgrid']) ? $this->info['config']['subgrid'] : array());

		$this->data['insort'] = $sort;
		$this->data['inorder'] = $order;
		$this->data['filtros'] = $filtros;

		// Render into template
		return view('specialorderprogram.index', $this->data);
	}

	function getUpdate(Request $request, $id = null)
	{
		// Make Sure users Logged 
		if (!\Auth::check() || empty($request->session()->get('uid'))) {
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext', 'You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if ($id == '' && $this->access['is_add'] == 0) {
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus', 'error');
		}

		if ($id != '' && $this->access['is_edit'] == 0) {
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus', 'error');
		}

		$row = Specialorderprogram::find($id);
		if ($row) {
			$this->data['row'] = $row;
		} else {
			$this->data['row'] = [];
		}
		$this->data['fields'] = \SiteHelpers::fieldLang($this->info['config']['forms']);

		$this->data['id'] = $id;
		return view('specialorderprogram.form', $this->data);
	}

	public function getShow(Request $request, $id = null)
	{
		// Make Sure users Logged 
		if (!\Auth::check() || empty($request->session()->get('uid'))) {
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext', 'You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if ($this->access['is_detail'] == 0) {
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus', 'error');
		}

		$row = Specialorderprogram::find($id);
		if ($row) {
			$this->data['row'] = $row;
			$this->data['id'] = $id;
			$this->data['access'] = $this->access;
			$this->data['subgrid'] = (isset($this->info['config']['subgrid']) ? $this->info['config']['subgrid'] : array());
			$this->data['fields'] = \SiteHelpers::fieldLang($this->info['config']['grid']);
			return view('specialorderprogram.view', $this->data);
		} else {
			return Redirect::to('specialorderprogram')->with('messagetext', 'Record Not Found !')->with('msgstatus', 'error');
		}
	}

	function postSave(Request $request)
	{
		// Make Sure users Logged 
		if (!\Auth::check() || empty($request->session()->get('uid'))) {
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext', 'You are not login');
		}

		$rules = $this->validateForm();
		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {
			$data = $this->validatePost($request);

			$row = Specialorderprogram::find($request->input('program_id'));

			if (!$row) {
				$row = new Specialorderprogram;
			}

			if (empty($row->product_slug)) {
				$data['product_slug'] = \SiteHelpers::slug($request->input('product_name'), $row->created_at, 'special_order', 'program_id', 'product_slug', $row->program_id);
			}

			$row->status = $request->status;
			$row->fill($data);
			$row->save();


			$id = $row->program_id;

			if (!is_null($request->input('apply'))) {
				$return = 'specialorderprogram/update/' . $id . '?return=' . self::returnUrl();
			} else {
				$return = 'specialorderprogram?return=' . self::returnUrl();
			}

			// Insert logs into database
			if ($request->input('program_id') == '') {
				\SiteHelpers::auditTrail($request, 'New Data with ID ' . $id . ' Has been Inserted !');
			} else {
				\SiteHelpers::auditTrail($request, 'Data with ID ' . $id . ' Has been Updated !');
			}

			return Redirect::to($return)->with('messagetext', \Lang::get('core.note_success'))->with('msgstatus', 'success');

		} else {

			return Redirect::to('specialorderprogram/update/' . $request->input('program_id'))->with('messagetext', \Lang::get('core.note_error'))->with('msgstatus', 'error')
				->withErrors($validator)->withInput();
		}
	}

	public function postDelete(Request $request)
	{
		// Make Sure users Logged 
		if (!\Auth::check() || empty($request->session()->get('uid'))) {
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext', 'You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if ($this->access['is_remove'] == 0) {
			return Redirect::to('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus', 'error');
		}
		// delete multipe rows
		if (count($request->input('ids')) >= 1) {
			Specialorderprogram::destroy($request->input('ids'));

			\SiteHelpers::auditTrail($request, "ID : " . implode(",", $request->input('ids')) . "  , Has Been Removed Successfull");
			// redirect
			return Redirect::to('specialorderprogram')->with('messagetext', \Lang::get('core.note_success_delete'))->with('msgstatus', 'success');
		} else {
			return Redirect::to('specialorderprogram')->with('messagetext', 'No Item Deleted')->with('msgstatus', 'error');
		}
	}

	public function getListPublic(Request $request)
	{
		// no esta disponible special orders en canada lo redirigimos a las colecciones
		return redirect('/category/all');

		$request->session()->put('lang', 'en');
		$this->data['pageLang'] = 'en';

		if ($this->data['pageLang'] == 'mx')
			\App::setLocale('es_MX');
		else
			\App::setLocale('en_US');

		$cateslug = $request->segment(2);

		$this->data['title'] = 'Special Order Program';
		if ($cateslug != 'dune' && $cateslug != 'ad') {
			$cateslug = 'all';
		} else {
			if ($cateslug == 'ad') {
				$this->data['title'] = 'Exclusive A&D Collections';
			} else {
				$this->data['title'] = 'Dune Special Order Program';
			}
			$this->data['category'] = [$cateslug];
		}
		$this->data['slug'] = 'special-order';
		$this->data['pageTitle'] = 'Special Order | Ceramic Tiles Manufacturer';
		$this->data['pageMetakey'] = 'roca, special order program, decoration, design, interior, construction, trends, program';
		$this->data['pageMetadesc'] = 'Roca Tile Canada is a leader in manufacturing, distributing and marketing high-quality ceramic tiles. Click here for our tiles manufactured for special orders.';
		$this->data['breadcrumb'] = 'active';

		$defaultbg = '/uploads/2022/12/Special-order.webp';
		switch ($cateslug) {
			case 'dune':
				$defaultbg = '/uploads/2022/12/Dune-Special-order.webp';
				break;
			case 'ad':
				$defaultbg = '/uploads/2024/03/Slabs/RoomScenes/NeroMarquina/2023_ROCA_NERO_MARQUINA-web.jpg.webp';
				break;
			default:
				$defaultbg = '/uploads/2022/12/Special-order.webp';
				break;
		}
		$this->data['topbg'] = $defaultbg;
		$this->data['topbg'] .= '?_t=' . date('Ymd');

		$products = Specialorderprogram::orderBy('product_name', 'asc')->where('status', 'published')->where('product_category', $cateslug)->get();
		$this->data['products'] = $products;
		return view('specialorderprogram.public.index', $this->data);
	}

	public function getViewPublic(Request $request, $programslug)
	{
		// no esta disponible special orders en canada lo redirigimos a las colecciones
		return redirect('/category/all');

		
		$request->session()->put('lang', 'en');
		$this->data['pageLang'] = 'en';

		if ($this->data['pageLang'] == 'mx')
			\App::setLocale('es_MX');
		else
			\App::setLocale('en_US');

		$program = Specialorderprogram::where('product_slug', $programslug)->where('status', 'published')->first();
		if (!$program) {
			return redirect('special-order');
		}

		$this->data['row'] = $program;
		$this->data['slug'] = $program->product_slug;
		$this->data['pageTitle'] = $program->product_name;
		$this->data['pageMetakey'] = (!empty($program->meta_keywords)) ? $program->meta_keywords : 'roca, special order program, decoration, design, interior, construction, trends, program';
		$this->data['pageMetadesc'] = (!empty($program->meta_description)) ? $program->meta_description : 'Roca Tile Canada is a leader in manufacturing, distributing and marketing high-quality ceramic tiles. Click here for our tiles manufactured for special orders.';
		$this->data['breadcrumb'] = 'active';

		return view('specialorderprogram.public.view', $this->data);
	}
}