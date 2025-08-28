<?php namespace App\Http\Controllers;

use App\Models\{controller};
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Validator, Input, Redirect ; 


class {controller}Controller extends Controller {

	protected $layout = "layouts.main";
	protected $data = array();	
	public $module = '{class}';
	static $per_page	= '{perpage}';

	public function __construct()
	{
		parent::__construct();
		$this->model = new {controller}();
		{masterdetailmodel}
		$this->info = $this->model->makeInfo($this->module);
		$this->access = array();
	
		$this->data = array(
			'pageTitle'	=> 	$this->info['title'],
			'pageNote'	=>  $this->info['note'],
			'pageModule'=> '{class}',
			'return'	=> self::returnUrl()
		);
		{masterdetailinfo}
	}

	public function getIndex( Request $request )
	{
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$this->access = $this->model->validAccess($this->info['id'], session('gid'));
		if($this->access['is_view'] ==0){
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		}

		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : '{key}'); 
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
		$q = {model}::select('*');
		// establecemos el orden
		$q->orderBy($params['sort'], $params['order']);
		// si tiene palabra para buscar filtramos por la palabra
		if($request->has('search')){
			$filtros['search'] = $request->input('search');
			$q->where(function ($qry) use($filtros) {
				return $qry->whereRaw(['codigo' => ['$regex' => $filtros['search'], '$options' => 'i']])
						->orWhereRaw(['nombre' => ['$regex' => $filtros['search'], '$options' => 'i']]);
			});
		}

		// Get Query 
		$results = $q->paginate($params['limit']);
		
		// Build pagination setting
		$results->setPath('{class}');
		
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
		return view('{class}.index', $this->data);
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
				
		$row = {model}::find($id);
		if($row){
			$this->data['row'] =  $row;
		} else {
			$this->data['row'] = []; 
		}
		$this->data['fields'] =  \SiteHelpers::fieldLang($this->info['config']['forms']);
		{masterdetailsubform}
		$this->data['id'] = $id;
		return view('{class}.form',$this->data);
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
		
		$row = {model}::find($id);
		if($row)
		{
			$this->data['row'] =  $row;
			$this->data['id'] = $id;
			$this->data['access']		= $this->access;
			$this->data['subgrid']	= (isset($this->info['config']['subgrid']) ? $this->info['config']['subgrid'] : array()); 
			$this->data['fields'] =  \SiteHelpers::fieldLang($this->info['config']['grid']);
			return view('{class}.view',$this->data);
		} else {
			return Redirect::to('{class}')->with('messagetext','Record Not Found !')->with('msgstatus','error');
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
				
			$id = {model}::updateOrCreate(['{key}' => $request->input('{key}')], $data);
			{masterdetailsave}
			if(!is_null($request->input('apply')))
			{
				$return = '{class}/update/'.$id.'?return='.self::returnUrl();
			} else {
				$return = '{class}?return='.self::returnUrl();
			}

			// Insert logs into database
			if($request->input('{key}') =='')
			{
				\SiteHelpers::auditTrail( $request , 'New Data with ID '.$id.' Has been Inserted !');
			} else {
				\SiteHelpers::auditTrail($request ,'Data with ID '.$id.' Has been Updated !');
			}

			return Redirect::to($return)->with('messagetext',\Lang::get('core.note_success'))->with('msgstatus','success');
			
		} else {

			return Redirect::to('{class}/update/'. $request->input('{key}'))->with('messagetext',\Lang::get('core.note_error'))->with('msgstatus','error')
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
			{model}::destroy($request->input('ids'));
			{masterdetaildelete}
			\SiteHelpers::auditTrail( $request , "ID : ".implode(",",$request->input('ids'))."  , Has Been Removed Successfull");
			// redirect
			return Redirect::to('{class}')->with('messagetext', \Lang::get('core.note_success_delete'))->with('msgstatus','success'); 
		} else {
			return Redirect::to('{class}')->with('messagetext','No Item Deleted')->with('msgstatus','error');
		}
	}

	/*
	public static function display( )
	{
		$mode  = isset($_GET['view']) ? 'view' : 'default';
		$model  = new {controller}();
		$info = $model::makeInfo('{class}');

		$data = array(
			'pageTitle'	=> 	$info['title'],
			'pageNote'	=>  $info['note']
		);

		if($mode == 'view'){
			$id = $_GET['view'];
			$row = $model::getRow($id);
			if($row){
				$data['row'] =  $row;
				$data['fields'] 		=  \SiteHelpers::fieldLang($info['config']['grid']);
				$data['id'] = $id;
				return view('{class}.public.view',$data);
			}
		}
		else {
			$page = isset($_GET['page']) ? $_GET['page'] : 1;
			$params = array(
				'page'		=> $page,
				'limit'		=>  (isset($_GET['rows']) ? filter_var($_GET['rows'],FILTER_VALIDATE_INT) : 10 ),
				'sort'		=> '{key}',
				'order'		=> 'asc',
				'params'	=> '',
				'global'	=> 1 
			);

			$result = $model::getRows( $params );
			$data['tableGrid'] 	= $info['config']['grid'];
			$data['rowData'] 	= $result['rows'];

			$page = $page >= 1 && filter_var($page, FILTER_VALIDATE_INT) !== false ? $page : 1;
			$pagination = new Paginator($result['rows'], $result['total'], $params['limit']);
			$pagination->setPath('');
			$data['i']			= ($page * $params['limit'])- $params['limit'];
			$data['pagination'] = $pagination;
			return view('{class}.public.index',$data);
		}
	}
	*/

	/*
	function postSavepublic( Request $request)
	{
		$rules = $this->validateForm();
		$validator = Validator::make($request->all(), $rules);	
		if ($validator->passes()) {
			$data = $this->validatePost(  $request );		
			{model}::updateOrCreate(['{key}' => $request->input('{key}')], $data);
			return  Redirect::back()->with('messagetext','<p class="alert alert-success">'.\Lang::get('core.note_success').'</p>')->with('msgstatus','success');
		}
		else {
			return  Redirect::back()->with('messagetext','<p class="alert alert-danger">'.\Lang::get('core.note_error').'</p>')->with('msgstatus','error')
						->withErrors($validator)->withInput();
		}
	}
	*/
}