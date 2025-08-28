<?php namespace App\Http\Controllers;

use App\Models\Events;
use Beta\Microsoft\Graph\Model\Event;
use Beta\Microsoft\Graph\Model\Site;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Validator, Input, Redirect ; 


class EventsController extends Controller {

	protected $layout = "layouts.main";
	protected $data = array();	
	public $module = 'events';
	static $per_page	= '10';

	public function __construct()
	{
		parent::__construct();
		$this->model = new Events();
		
		$this->info = $this->model->makeInfo($this->module);
		$this->access = array();
	
		$this->data = array(
			'pageTitle'	=> 	$this->info['title'],
			'pageNote'	=>  $this->info['note'],
			'pageModule'=> 'events',
			'return'	=> self::returnUrl()
		);
		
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

		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : 'event_id'); 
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
		$q = Events::select('*');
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
		$results->setPath('events');
		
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
		return view('events.index', $this->data);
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
				
		$row = Events::find($id);
		if($row){
			$this->data['row'] =  $row;
		} else {
			$this->data['row'] = []; 
		}
		$this->data['fields'] =  \SiteHelpers::fieldLang($this->info['config']['forms']);
		
		$this->data['id'] = $id;
		return view('events.form',$this->data);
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
		
		$row = Events::find($id);
		if($row)
		{
			$this->data['row'] =  $row;
			$this->data['id'] = $id;
			$this->data['access']		= $this->access;
			$this->data['subgrid']	= (isset($this->info['config']['subgrid']) ? $this->info['config']['subgrid'] : array()); 
			$this->data['fields'] =  \SiteHelpers::fieldLang($this->info['config']['grid']);
			return view('events.view',$this->data);
		} else {
			return Redirect::to('events')->with('messagetext','Record Not Found !')->with('msgstatus','error');
		}
	}

	function postSave( Request $request)
	{
		// Make Sure users Logged 
		if(!\Auth::check() || empty($request->session()->get('gid'))){
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');
		}

		$rules = $this->validateForm();
		unset($rules['event_image']);
		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {
			
			$event = Events::find($request->input('event_id'));
			if(! $event){
				$event = new Events;
			}
			$event->event_name = $request->input('event_name');
			$event->event_date_location = $request->input('event_date_location');
			$event->event_date = $request->input('event_date');
			$event->event_text = $request->input('event_text');
			$event->meta_description = $request->input('meta_description');
			$event->meta_keywords = $request->input('meta_keywords');

			if(empty($event->event_slug)){
				$event->event_slug = \SiteHelpers::slug($request->input('event_name'), $event->event_date, 'events', 'event_id', 'event_slug', $event->event_id);
			}

			$event->save();

			if($request->hasFile('event_image')){
				$file = $request->file('event_image');
				$path = $file->storeAs('events/' . $event->event_id, $file->getClientOriginalName(), 'public');
				$event->event_image = '/uploads/'. $path;
				$event->save();
			}
			
			$id = $event->event_id;
			
			$return = 'events?return='.self::returnUrl();

			// Insert logs into database
			if($request->input('event_id') =='')
			{
				\SiteHelpers::auditTrail( $request , 'New Event with ID '.$id.' Has been Inserted !');
			} else {
				\SiteHelpers::auditTrail($request ,'Event with ID '.$id.' Has been Updated !');
			}

			return Redirect::to($return)->with('messagetext',\Lang::get('core.note_success'))->with('msgstatus','success');
			
		} else {

			return Redirect::to('events/update/'. $request->input('event_id'))->with('messagetext',\Lang::get('core.note_error'))->with('msgstatus','error')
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
			Events::destroy($request->input('ids'));
			
			\SiteHelpers::auditTrail( $request , "ID : ".implode(",",$request->input('ids'))."  , Has Been Removed Successfull");
			// redirect
			return Redirect::to('events')->with('messagetext', \Lang::get('core.note_success_delete'))->with('msgstatus','success'); 
		} else {
			return Redirect::to('events')->with('messagetext','No Item Deleted')->with('msgstatus','error');
		}
	}

	public function getListPublic(Request $request)
	{
		$request->session()->put('lang', 'en');
		$this->data['pageLang'] = 'en';

		if($this->data['pageLang'] == 'mx')
			\App::setLocale('es_MX');
		else
			\App::setLocale('en_US');
			
		$this->data['slug'] = 'roca-events';
		$this->data['pageTitle'] = 'Decoration and design events';
		$this->data['pageMetakey'] = 'roca, events, decoration, design, interior, construction, trends, calendar';
		$this->data['pageMetadesc'] = 'Enter and know the Roca events calendar, events related to design, interior decoration, trends, construction and more, do not miss them!';
		$this->data['breadcrumb'] = 'active';
		$this->data['title'] = 'Roca Events';
		
		$events = Events::where('event_status', 'visible')->orderBy('event_date', 'desc')->paginate(10);
		$this->data['events'] = $events;
		return view('events.public.index', $this->data);
	}

	public function getViewPublic(Request $request, $eventslug)
	{
		$request->session()->put('lang', 'en');
		$this->data['pageLang'] = 'en';

		if($this->data['pageLang'] == 'mx')
			\App::setLocale('es_MX');
		else
			\App::setLocale('en_US');
			
		$event = Events::where('event_slug', $eventslug)->where('event_status', 'visible')->first();
		if(! $event){
			return redirect('roca-events');
		}

		$this->data['event'] = $event;
		$this->data['slug'] = $event->event_slug;
		$this->data['pageTitle'] = $event->event_name;
		$this->data['pageMetakey'] = (!empty($event->meta_keywords)) ? $event->meta_keywords : 'roca, events, decoration, design, interior, construction, trends, calendar';
		$this->data['pageMetadesc'] = (!empty($event->meta_description)) ? $event->meta_description : 'Enter and know the Roca events calendar, events related to design, interior decoration, trends, construction and more, do not miss them!';
		$this->data['breadcrumb'] = 'active';
		
		//$events = Events::where('event_status', 'visible')->orderBy('event_date', 'desc')->paginate(10);
		//$this->data['events'] = $events;
		return view('events.public.view', $this->data);
	}
}