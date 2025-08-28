<?php namespace App\Http\Controllers;

use App\Library\SiteHelpers;
use App\Models\Collections;
use App\Models\Collectionsinattrs;
use App\Models\Collectionsincats;
use App\Models\Dfsoft\Menu;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Validator, Input, Redirect ; 


class CollectionsController extends Controller {

	protected $layout = "layouts.main";
	protected $data = array();	
	public $module = 'collections';
	static $per_page	= '10';

	public function __construct()
	{
		parent::__construct();
		$this->model = new Collections();
		
		$this->info = $this->model->makeInfo($this->module);
		$this->access = array();
	
		$this->data = array(
			'pageTitle'	=> 	$this->info['title'],
			'pageNote'	=>  $this->info['note'],
			'pageModule'=> 'collections',
			'return'	=> self::returnUrl()
		);
		
	}

	public function getIndex( Request $request )
	{
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('/category/all')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if($this->access['is_view'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : 'collection_id'); 
		$order = (!is_null($request->input('order')) ? $request->input('order') : 'asc');
		// End Filter sort and order for query 
		// Filter Search for query		
		$filter = '';
		$filtros = [];
		
		$page = $request->input('page', 1);
		$params = array(
			'page'		=> $page ,
			'limit'		=> (!is_null($request->input('rows')) ? filter_var($request->input('rows'),FILTER_VALIDATE_INT) : static::$per_page ) ,
			'sort'		=> $sort ,
			'order'		=> $order,
			'params'	=> $filter,
			'global'	=> (isset($this->access['is_global']) ? $this->access['is_global'] : 0 )
		);

		$page = $page >= 1 && filter_var($page, FILTER_VALIDATE_INT) !== false ? $page : 1;	

		// Get Query
		$q = Collections::select('*');
		// establecemos el orden
		$q->orderBy($params['sort'], $params['order']);
		// si tiene palabra para buscar filtramos por la palabra
		if($request->has('search')){
			$filtros['search'] = $request->input('search');
			$q->where(function ($qry) use($filtros) {
				return $qry->where('product_name', 'like', '%' . $filtros['search'] . '%')
						->orWhere('product_slug', 'like', '%' . $filtros['search'] . '%');
			});
		}

		// Get Query 
		$results = $q->paginate($params['limit']);
		
		// Build pagination setting
		$results->setPath('collections');
		
		$this->data['rowData']		= $results;
		// Build Pagination 
		$this->data['pagination']	= $results;
		// Build pager number and append current param GET
		$this->data['pager'] 		= $this->injectPaginate();	
		// Row grid Number 
		$this->data['i']			= ($page * $params['limit'])- $params['limit']; 
		// Grid Configuration 
		$this->data['tableGrid'] 	= $this->info['config']['grid'];
		$this->data['tableForm'] 	= $this->info['config']['forms'];
		$this->data['colspan'] 		= \SiteHelpers::viewColSpan($this->info['config']['grid']);		
		// Group users permission
		$this->data['access']		= $this->access;
		// Detail from master if any
		$this->data['fields'] =  \SiteHelpers::fieldLang($this->info['config']['grid']);
		// Master detail link if any 
		$this->data['subgrid']	= (isset($this->info['config']['subgrid']) ? $this->info['config']['subgrid'] : array()); 

		$this->data['insort']	= $sort;
		$this->data['inorder']	= $order;
		$this->data['filtros'] = $filtros;
				
		// Render into template
		return view('collections.index', $this->data);
	}

	function getUpdate(Request $request, $id = null)
	{
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if($id == '' && $this->access['is_add'] == 0)
		{
			return redirect('dashboard')->with('messagetext',\Lang::get('core.note_restric'))->with('msgstatus','error');
		}
		
		if($id != '' && $this->access['is_edit'] == 0)
		{
			return redirect('dashboard')->with('messagetext',\Lang::get('core.note_restric'))->with('msgstatus','error');
		}
		
		if(!$id && $request->filled('duplicate')){
			$row = Collections::find($request->input('duplicate'))->toArray();
			$row['collection_id'] = '';
			$row['product_slug'] = '';
		}
		else{
			$row = Collections::find($id);
		}

		$slider = [];
		if($row){
			$this->data['row'] =  $row;
			$slider = (!empty($row->product_slider)) ? json_decode($row->product_slider, true) : [];
			if(!empty($slider) && count($slider) > 0){
				foreach ($slider as $ks => $slide) {
					if(is_string($slide)){
						
						$slider[$ks] = [
							'bg' => $slide, 
							'bgposition' => 'center center', 
							'opacity' => 0,
							'content' => '',
							'video' => ''
						];
					}
				}
			}
		} else {
			$this->data['row'] = []; 
		}
		$this->data['fields'] =  \SiteHelpers::fieldLang($this->info['config']['forms']);

		$cats  = SiteHelpers::menus('categories', 1, 'en');
		$this->data['cats'] = $cats;
		$attrs  = SiteHelpers::menus('attrs_collections', 'all', 'en');
		//dd($attrs);
		$this->data['attributes'] = $attrs;
		$this->data['slider'] = $slider;
		$this->data['product_categories'] = ($row) ? $this->getCollectionCats($row['collection_id']) : [];
		$this->data['product_attributes'] = ($row) ? $this->getCollectionAttrs($row['collection_id']) : [];
		
		$this->data['id'] = $id;
		return view('collections.form',$this->data);
	}

	public function getShow( Request $request, $id = null)
	{
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if($this->access['is_detail'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}
		
		$row = Collections::find($id);
		if($row)
		{
			$this->data['row'] =  $row;
			$this->data['id'] = $id;
			$this->data['access']		= $this->access;
			$this->data['subgrid']	= (isset($this->info['config']['subgrid']) ? $this->info['config']['subgrid'] : array()); 
			$this->data['fields'] =  \SiteHelpers::fieldLang($this->info['config']['grid']);
			return view('collections.view',$this->data);
		} else {
			return Redirect::to('collections')->with('messagetext','Record Not Found !')->with('msgstatus','error');
		}
	}

	function postSave( Request $request)
	{
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$rules = $this->validateForm();
		$validator = Validator::make($request->all(), $rules);	
		if ($validator->passes()) {
			$data = $this->validatePost( $request );
			
			$row = Collections::find($request->input('collection_id'));

			if(! $row){
				$row = new Collections;
			}

			if(empty($row->product_slug)){
				$data['product_slug'] = \SiteHelpers::slug($request->input('product_name'), $row->created_at, 'collections', 'collection_id', 'product_slug', $row->collection_id);
			}

			$row->status = $request->status;
			$row->fill($data);
			$row->save();
			
			// actualizamos las categorias
			$this->updateCollectionCats($row->collection_id, $request->input('product_categories'));
			// dd($request->input('product_categories'));

			// actualizamos los atributos
			$this->updateCollectionAttrs($row->collection_id, $request->input('product_attributes'));

			$id = $row->collection_id;
			
			if(!is_null($request->input('apply')))
			{
				$return = 'collections/update/'.$id.'?return='.self::returnUrl();
			} else {
				$return = 'collections?return='.self::returnUrl();
			}

			// Insert logs into database
			if($request->input('collection_id') =='')
			{
				\SiteHelpers::auditTrail( $request , 'New Data with ID '.$id.' Has been Inserted !');
			} else {
				\SiteHelpers::auditTrail($request ,'Data with ID '.$id.' Has been Updated !');
			}

			return Redirect::to($return)->with('messagetext',\Lang::get('core.note_success'))->with('msgstatus','success');
			
		} else {

			return Redirect::to('collections/update/'. $request->input('collection_id'))->with('messagetext',\Lang::get('core.note_error'))->with('msgstatus','error')
			->withErrors($validator)->withInput();
		}
	}	

	public function postDelete( Request $request)
	{
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if($this->access['is_remove'] == 0){
			return Redirect::to('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}
		// delete multipe rows
		if(count($request->input('ids')) >=1)
		{
			Collections::destroy($request->input('ids'));
			
			\SiteHelpers::auditTrail( $request , "ID : ".implode(",",$request->input('ids'))."  , Has Been Removed Successfull");
			// redirect
			return Redirect::to('collections')->with('messagetext', \Lang::get('core.note_success_delete'))->with('msgstatus','success'); 
		} else {
			return Redirect::to('collections')->with('messagetext','No Item Deleted')->with('msgstatus','error');
		}
	}

	public function getCollectionCategories(Request $request, $id = null){
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if($this->access['is_view'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		$pos = 'categories';
		$row = [];
		if($id)
			$row = \DB::table('tb_menu')->where('menu_id', $id)->first();
			
		if($row)
		{
			$this->data['row'] =  (array) $row;
		} else {
			$this->data['row'] = array(
					'menu_id'	=> '',
					'parent_id'	=> '',
					'menu_name'	=> '',
					'menu_type'	=> '',
					'url'	=> '',
					'module'	=> '',
					'position'	=> '',
					'menu_icons'	=> '',
					'active'	=> '',
					'allow_guest'	=> '',
					'access_data'	=> '',
				);
		}
		$this->data['menu_lang'] = $request->input('lang', $this->config['cnf_lang']);
		$this->data['menus']		= \SiteHelpers::menus($pos, 'all', $this->data['menu_lang']);
		return view('collections.categories',$this->data);
	}

	function postSaveorder( Request $request, $id =0)
	{
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$gid = $request->session()->get('gid');
		$this->access = $this->model->validAccess($this->info['id'] , $gid);
		if($this->access['is_edit'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		$rules = array(
			'reorder'	=> 'required'
		);
		$validator = Validator::make($request->all(), $rules);	
		if ($validator->passes()) {
			$menus = json_decode($request->input('reorder'),true);

			
			$child = array();
			$a=0;
			foreach($menus as $m)
			{			
				if(isset($m['children']))
				{
					$b=0;
					foreach($m['children'] as $l)					
					{
						if(isset($l['children']))
						{
							$c=0;
							foreach($l['children'] as $l2)
							{
								$level3[] = $l2['id'];
								\DB::table('tb_menu')->where('menu_id','=',$l2['id'])
									->update(array('parent_id'=> $l['id'],'ordering'=>$c));
								$c++;	
							}		
						}
						\DB::table('tb_menu')->where('menu_id','=', $l['id'])
							->update(array('parent_id'=> $m['id'],'ordering'=>$b));	
						$b++;
					}							
				}
				\DB::table('tb_menu')->where('menu_id','=', $m['id'])
					->update(array('parent_id'=>'0','ordering'=>$a));
				$a++;		
			}

			return Redirect::to('/collections/categories/?lang=' . $request->input('lang', $this->config['cnf_lang']))
				->with('messagetext', 'Data Has Been Save Successfull')->with('msgstatus','success');
		} else {
			return Redirect::to('/collections/categories?lang=' . $request->input('lang', $this->config['cnf_lang']))
				->with('messagetext', 'The following errors occurred')->with('msgstatus','error');
		}
	}

	function postSaveCategory( Request $request, $id =0)
	{
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$gid = $request->session()->get('gid');
		$this->access = $this->model->validAccess($this->info['id'] , $gid);
		if($this->access['is_edit'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		$rules = array(
			'menu_name'	=> 'required',	
			'active'	=> 'required',	
			'menu_type'	=> 'required',
			'position'	=> 'required',	
		);
		$validator = Validator::make($request->all(), $rules);
		$pos = $request->input('position');
		$lang = $request->input('menu_lang', $this->config['cnf_lang']);

		if ($validator->passes()) {
			$data = $request->all();
			
			$data['menu_lang'] = $lang;
			
			$arr = array();
			$groups = \DB::table('tb_groups')->get();
			foreach($groups as $g){
				$arr[$g->group_id] = (isset($_POST['groups'][$g->group_id]) ? "1" : "0" );	
			}

			if(!$request->filled('menu_id')){
				$data['ordering'] = 0;
				$data['parent_id'] = 0;
			}

			$data['access_data'] = json_encode($arr);		
			$data['allow_guest'] = $request->input('allow_guest');
			
			$category = Menu::updateOrCreate(['menu_id' => $request->input('menu_id')], $data);
			
			return Redirect::to('/collections/categories')
				->with('messagetext', 'Data Has Been Save Successfull')->with('msgstatus','success');

		} else {
			return Redirect::to('/collections/categories')
				->with('messagetext', 'The following errors occurred')->with('msgstatus','error')->withErrors($validator)->withInput();
		}	
	
	}

	public function deleteCategory(Request $request, $id = 0){
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$gid = $request->session()->get('gid');
		$this->access = $this->model->validAccess($this->info['id'] , $gid);
		if($this->access['is_remove'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		\DB::table('tb_menu')->where('menu_id', $id)->delete();
		
		return Redirect::to('/collections/categories')->with('messagetext', 'La categoría se eliminóde forma correcta')->with('msgstatus','success');
	}

	public function getListPublic(Request $request, $categoryslug = 'all', $subcategory = null)
	{
		// si la categoria es dune lo mandamos a la lista general
		if(strtolower($categoryslug) == 'dune'){
			return redirect('/category/all');
		}


		$request->session()->put('lang', 'en');
		$this->data['pageLang'] = 'en';

		if($this->data['pageLang'] == 'mx')
			\App::setLocale('es_MX');
		else
			\App::setLocale('en_US');
			
		$this->data['slug'] = 'collections';
		$this->data['pageTitle'] = 'Collections | Ceramic Tiles Manufacturer';
		$this->data['pageMetakey'] = 'roca, products, collections, decoration, design, interior, construction, trends, program';
		$this->data['pageMetadesc'] = 'Roca Tile USA is a leader in manufacturing, distributing and marketing high-quality ceramic tiles. Click here for our tiles manufactured for special orders.';
		$this->data['breadcrumb'] = 'active';
		$this->data['title'] = 'Collections';
		
		$cats  = SiteHelpers::menus('categories', 1, $this->data['pageLang']);
		$this->data['cats'] = $cats;
		$products = DB::table('collections')->where("status", "published")->select('collections.product_slug', 'collections.product_photo', 'collections.product_name', 'collections.collection_id');
		$products->join('collections_in_cats', 'collections_in_cats.collection_id', '=', 'collections.collection_id');
		if($categoryslug == 'all'){
			$products->distinct()->where('collections_in_cats.category_path', '!=', '/category/dune');
		}
		else{
			//$products->join('collections_in_cats', 'collections_in_cats.collection_id', '=', 'collections.collection_id');
			$url = '/category/' . $categoryslug;
			$_c = DB::table('tb_menu')->where('position', 'categories')->where('url', $url)->first();
			// dd($_c);
			$this->data['category'] = [$categoryslug, $_c->menu_name];

			if($subcategory){
				$url .= '/' . $subcategory;
				$products->distinct()->where('collections_in_cats.category_path', 'like', $url);
				$_c = DB::table('tb_menu')->where('position', 'categories')->where('url', $url)->first();
				$this->data['subcategory'] = [$subcategory, $_c->menu_name];
			}
			else{
				$products->distinct()->where('collections_in_cats.category_path', 'like', $url . '%');
			}
		}

		$this->data['filters'] = [];
		if($request->filled('f')){

			$productsIds = [];
			$f = explode(',', $request->input('f'));
			$this->data['filters'] = $f;
			//$prods_in_filters = Collectionsinattrs::whereIn('attr_path', $f)->get();

			foreach ($f as $filtro) {
				$products->whereExists(function ($query) use ($filtro) {
					$query->select(DB::raw(1))
						->from('collections_in_attrs as ca')
						->whereColumn('ca.collection_id', 'collections.collection_id')
						->where('ca.attr_path', $filtro);
				});
			}

			// foreach ($prods_in_filters as $key => $row) {
			// 	$productsIds[] = $row->collection_id;
			// }
			// $products->whereIn('collections.collection_id', $productsIds);
		}
		$products->orderBy('collections.product_name', 'asc');
		$this->data['products'] = $products->get();

		$attrs  = SiteHelpers::menus('attrs_collections', 'all', 'en');
		$attrs = $this->filterAttrs($attrs);
		// if($request->session()->get('uid') == 1){
		// 	dd($attrs);
		// }
		$this->data['attributes'] = $attrs;

		if($request->filled('format') && $request->input('format') == 'json'){
			return response()->json($this->data['products']);
		}
		else{
			return view('collections.public.index', $this->data);
		}
	}

	public function getViewPublic(Request $request, $programslug)
	{
		$request->session()->put('lang', 'en');
		$this->data['pageLang'] = 'en';

		if($this->data['pageLang'] == 'mx')
			\App::setLocale('es_MX');
		else
			\App::setLocale('en_US');
			
		$program = Collections::where('product_slug', $programslug)->first();
		if(! $program){
			return redirect('collections');
		}

		$slider = (!empty($program->product_slider)) ? json_decode($program->product_slider, true) : [];
		if(!empty($slider) && count($slider) > 0){
			foreach ($slider as $ks => $slide) {
				if(is_string($slide)){
					
					$slider[$ks] = [
						'bg' => $slide, 
						'bgposition' => 'center center', 
						'opacity' => 0,
						'content' => '',
						'video' => ''
					];
				}
			}
		}

		//dd($slider);
		
		$this->data['row'] = $program;
		$this->data['slider'] = $slider;
		$this->data['slug'] = $program->product_slug;
		$this->data['pageTitle'] = $program->product_name;
		$this->data['pageMetakey'] = (!empty($program->meta_keywords)) ? $program->meta_keywords : 'roca, products, collections, decoration, design, interior, construction, trends, program';
		$this->data['pageMetadesc'] = (!empty($program->meta_description)) ? $program->meta_description : 'Roca Tile Canada is a leader in manufacturing, distributing and marketing high-quality ceramic tiles. Click here for our tiles manufactured for special orders.';
		$this->data['breadcrumb'] = 'active';
		
		return view('collections.public.view', $this->data);
	}

	private function getCollectionCats($collectionId){
		$cats = Collectionsincats::where('collection_id', $collectionId)->get();
		$resp = [];
		foreach ($cats as $key => $row) {
			$resp[] = $row->category_path;
		}

		return $resp;
	}

	private function updateCollectionCats($collectionId, $cats){
		$collectionInCats = Collectionsincats::where('collection_id', $collectionId)->get();
		$resp = [];
		$cats = ($cats) ? $cats : [];
		foreach ($collectionInCats as $kc => $row) {
			if(!in_array($row->category_path, $cats)){
				$row->delete();
			}
		}

		if($cats){
			foreach ($cats as $key => $cat) {
				$nuevo = true;
				foreach ($collectionInCats as $kc => $row) {
					if($row->category_path == $cat){
						$nuevo = false;
						break;
					}
				}
	
				if($nuevo){
					$collectionInCat = new Collectionsincats;
					$collectionInCat->collection_id = $collectionId;
					$collectionInCat->category_path = $cat;
					$collectionInCat->save();
				}
			}
		}

		return 'actualizados';
	}

	public function getCollectionAttributes(Request $request, $id = null){
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if($this->access['is_view'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		$pos = 'attrs_collections';
		$row = [];
		if($id)
			$row = \DB::table('tb_menu')->where('menu_id', $id)->first();
			
		$attr_name = '';
		$this->data['attr_name'] = $attr_name;
		if($row)
		{
			$this->data['row'] =  (array) $row;
			if($row->parent_id){
				$parent = Menu::find($row->parent_id);
				$attr_name = $parent->menu_name;
			}
			$this->data['attr_name'] = $attr_name;
		} else {
			$this->data['row'] = array(
					'menu_id'	=> '',
					'parent_id'	=> '',
					'menu_name'	=> '',
					'menu_type'	=> '',
					'url'	=> '',
					'module'	=> '',
					'position'	=> '',
					'menu_icons'	=> '',
					'active'	=> '',
					'allow_guest'	=> '',
					'access_data'	=> '',
				);
		}
		$this->data['menu_lang'] = $request->input('lang', $this->config['cnf_lang']);
		$this->data['menus']		= \SiteHelpers::menus($pos, 'all', $this->data['menu_lang']);
		return view('collections.attributes',$this->data);
	}

	function postAttributesSaveorder( Request $request, $id =0)
	{
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$gid = $request->session()->get('gid');
		$this->access = $this->model->validAccess($this->info['id'] , $gid);
		if($this->access['is_edit'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		$rules = array(
			'reorder'	=> 'required'
		);
		$validator = Validator::make($request->all(), $rules);	
		if ($validator->passes()) {
			$menus = json_decode($request->input('reorder'),true);

			
			$child = array();
			$a=0;
			foreach($menus as $m)
			{			
				if(isset($m['children']))
				{
					$b=0;
					foreach($m['children'] as $l)					
					{
						if(isset($l['children']))
						{
							$c=0;
							foreach($l['children'] as $l2)
							{
								$level3[] = $l2['id'];
								\DB::table('tb_menu')->where('menu_id','=',$l2['id'])
									->update(array('parent_id'=> $l['id'],'ordering'=>$c, 'menu_icons' => 'option'));
								$c++;	
							}		
						}
						\DB::table('tb_menu')->where('menu_id','=', $l['id'])
							->update(array('parent_id'=> $m['id'],'ordering'=>$b, 'menu_icons' => 'option'));	
						$b++;
					}							
				}
				\DB::table('tb_menu')->where('menu_id','=', $m['id'])
					->update(array('parent_id'=>'0','ordering'=>$a, 'menu_icons' => 'attribute'));
				$a++;		
			}

			return Redirect::to('/collections/attrs/?lang=' . $request->input('lang', $this->config['cnf_lang']))
				->with('messagetext', 'Data Has Been Save Successfull')->with('msgstatus','success');
		} else {
			return Redirect::to('/collections/categories?lang=' . $request->input('lang', $this->config['cnf_lang']))
				->with('messagetext', 'The following errors occurred')->with('msgstatus','error');
		}
	}

	function postSaveAttribute( Request $request, $id =0)
	{
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$gid = $request->session()->get('gid');
		$this->access = $this->model->validAccess($this->info['id'] , $gid);
		if($this->access['is_edit'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		$rules = array(
			'menu_name'	=> 'required',	
			'active'	=> 'required',	
			'menu_type'	=> 'required',
			'position'	=> 'required',	
		);

		if(!$request->filled('menu_id')){
			$rules['options'] = 'required';
		}

		$validator = Validator::make($request->all(), $rules);
		$pos = $request->input('position');
		$lang = $request->input('menu_lang', $this->config['cnf_lang']);

		if ($validator->passes()) {
			$data = $request->all();
			
			//$data['menu_lang'] = $lang;
			
			$arr = array();
			$groups = \DB::table('tb_groups')->get();
			foreach($groups as $g){
				$arr[$g->group_id] = (isset($_POST['groups'][$g->group_id]) ? "1" : "0" );	
			}

			// procesamos las opciones
			$opts = preg_split("/\r\n|\n|\r/", $request->input('options'));

			// si trae id, obtenemos el registro 
			$row = null;
			if($request->filled('menu_id')){
				$row = Menu::where('menu_id', $request->input('menu_id'))->first();
				
				// si no encotramos el registro enviamos un error que no se encontró el registro
				if(!$row){
					return Redirect::to('/collections/attrs')
						->with('messagetext', 'The record could not be found!')->with('msgstatus','error')->withErrors($validator)->withInput();
				}
			}


			// buscamos el atributo para definir el parent_id
			$attribute = Menu::where('position', $pos)->where('menu_name', $request->input('menu_name'))->where('menu_icons', 'attribute')->first();

			// si no existe el atributo y no hay registro, creamos el atributo
			if(!$attribute && !$row){
				$attribute = new Menu;
				$attribute->menu_lang = $lang;
				$attribute->ordering = 0;
				$attribute->parent_id = 0;
				$attribute->position = $pos;
				$attribute->module = $request->input('module');
				$attribute->allow_guest = 1;
				$attribute->active = 1;
				$attribute->access_data = json_encode($arr);
				$attribute->allow_guest = $request->input('allow_guest');
				$attribute->menu_name = trim($request->input('menu_name'));
				$attribute->menu_icons = 'attribute';
				$attribute->url = trim($request->input('menu_name'));
				$attribute->save();
			}
			elseif(!$attribute && $row){
				$attribute = Menu::find($row->parent_id);
			}

			// si existe el registro y es attributo, actualizamos el nombre del atributo
			if($row && $row->menu_icons == 'attribute'){
				$row->menu_name = trim($request->input('menu_name'));
				$row->url = trim($request->input('menu_name'));
				$row->save();
			}
			// si existe el registro y es option, actualizamos el nombre de la opción
			elseif($row && $row->menu_icons == 'option'){
				$opt = array_shift($opts);
				$row->menu_name = trim($opt);
				$row->url = trim($attribute->url) . ':' . trim($opt);
				$row->save();
			}
			// si no existe el registro lo creamos con la primera opción del attributo
			else{
				$opt = array_shift($opts);
				$row = new Menu;
				$row->menu_lang = $lang;
				$row->ordering = 0;
				$row->parent_id = $attribute->menu_id;
				$row->position = $pos;
				$row->module = $request->input('module');
				$row->allow_guest = 1;
				$row->active = 1;
				$row->access_data = json_encode($arr);
				$row->allow_guest = $request->input('allow_guest');
				$row->menu_name = trim($opt);
				$row->url = trim($attribute->url) . ':' . trim($opt);
				$row->menu_icons = 'option';
				$row->save();
			}

			foreach ($opts as $key => $opt) {
				if(!empty($opt)){
					$row = new Menu;
					$row->menu_lang = $lang;
					$row->ordering = $key + 1;
					$row->parent_id = $attribute->menu_id;
					$row->position = $pos;
					$row->module = $request->input('module');
					$row->allow_guest = 1;
					$row->active = 1;
					$row->access_data = json_encode($arr);
					$row->allow_guest = $request->input('allow_guest');
					$row->menu_name = trim($opt);
					$row->url = trim($attribute->url) . ':' . trim($opt);
					$row->menu_icons = 'option';
					$row->save();
				}
			}
			
			//$category = Menu::updateOrCreate(['menu_id' => $request->input('menu_id')], $data);
			
			return Redirect::to('/collections/attrs')
				->with('messagetext', 'Data Has Been Save Successfull')->with('msgstatus','success');

		} else {
			return Redirect::to('/collections/attrs')
				->with('messagetext', 'The following errors occurred')->with('msgstatus','error')->withErrors($validator)->withInput();
		}	
	
	}

	public function deleteAttribute(Request $request, $id = 0){
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$gid = $request->session()->get('gid');
		$this->access = $this->model->validAccess($this->info['id'] , $gid);
		if($this->access['is_remove'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		//dd($id);

		\DB::table('tb_menu')->where('menu_id', $id)->delete();
		
		return Redirect::to('/collections/attrs')->with('messagetext', 'The record has been deleted!')->with('msgstatus','success');
	}

	private function getCollectionAttrs($collectionId){
		$attrs = Collectionsinattrs::where('collection_id', $collectionId)->get();
		$resp = [];
		foreach ($attrs as $key => $row) {
			$resp[] = $row->attr_path;
		}

		return $resp;
	}

	private function updateCollectionAttrs($collectionId, $attrs){
		$collectionInAttrs = Collectionsinattrs::where('collection_id', $collectionId)->get();
		$resp = [];
		$attrs = ($attrs) ? $attrs : [];
		foreach ($collectionInAttrs as $kc => $row) {
			if(!in_array($row->attr_path, $attrs)){
				$row->delete();
			}
		}

		if($attrs){
			foreach ($attrs as $key => $attr) {
				$nuevo = true;
				foreach ($collectionInAttrs as $kc => $row) {
					if($row->attr_path == $attr){
						$nuevo = false;
						break;
					}
				}
	
				if($nuevo){
					$collectionInAttr = new Collectionsinattrs;
					$collectionInAttr->collection_id = $collectionId;
					$collectionInAttr->attr_path = $attr;
					$collectionInAttr->save();
				}
			}
		}

		return 'actualizados';
	}

	private function filterAttrs($attrs){
		$used_attrs = Collectionsinattrs::select('attr_path')->distinct('attr_path')->get()->toArray();
		// creamos el arreglo para filtrar los atributos
		$used = [];
		foreach ($used_attrs as $key => $row) {
			$used[] = $row['attr_path'];
		}

		foreach ($attrs as $ka => $attr) {
			$borrar = true;
			foreach ($attr['childs'] as $ko => $option) {
				if(in_array($option['url'], $used)){
					$borrar = false;
				}
				else{
					unset($attrs[$ka]['childs'][$ko]);
				}
			}
			
			if($borrar){
				unset($attrs[$ka]);
			}
		}
		return $attrs;
	}
}