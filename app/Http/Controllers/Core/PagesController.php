<?php namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Core\Pages;
use App\Models\Core\Groups;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Validator, Input, Redirect ; 


class PagesController extends Controller {

	protected $layout = "layouts.main";
	protected $data = array();	
	public $module = 'pages';
	static $per_page	= '50';

	public function __construct()
	{
		
		parent::__construct();
		$this->model = new Pages();
		$this->info = $this->model->makeInfo( $this->module);
		$this->access = $this->model->validAccess($this->info['id']);
	
		$this->data = array(
			'pageTitle'	=> 	$this->info['title'],
			'pageNote'	=>  $this->info['note'],
			'pageModule'=> 'core/pages',
			'return'	=> self::returnUrl()
			
		);
	}

	public function getIndex( Request $request )
	{

		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));

		if($this->access['is_view'] ==0) 
			return Redirect::to('dashboard')
				->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
						
		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : 'pageID'); 
		$order = (!is_null($request->input('order')) ? $request->input('order') : 'asc');
		// End Filter sort and order for query 
		// Filter Search for query		
		$filter = (!is_null($request->input('search')) ? '': '');
		$filter .= " AND pagetype != 'post' OR pagetype IS NULL ";
		
		$page = $request->input('page', 1);
		$params = array(
			'page'		=> $page ,
			'limit'		=> (!is_null($request->input('rows')) ? filter_var($request->input('rows'),FILTER_VALIDATE_INT) : static::$per_page ) ,
			'sort'		=> $sort ,
			'order'		=> $order,
			'params'	=> $filter,
			'global'	=> (isset($this->access['is_global']) ? $this->access['is_global'] : 0 )
		);
		// Get Query 
		$results = $this->model->getRows( $params );		
		
		// Build pagination setting
		$page = $page >= 1 && filter_var($page, FILTER_VALIDATE_INT) !== false ? $page : 1;	
		$pagination = new Paginator($results['rows'], $results['total'], $params['limit']);	
		$pagination->setPath('pages');
		
		$this->data['rowData']		= $results['rows'];
		// Build Pagination 
		$this->data['pagination']	= $pagination;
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
		
		// Master detail link if any 
		$this->data['subgrid']	= (isset($this->info['config']['subgrid']) ? $this->info['config']['subgrid'] : array()); 
		// Render into template
		return view('core.pages.index',$this->data);
	}	

	function getUpdate(Request $request, $id = null)
	{

		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));	
		if($id =='')
		{
			if($this->access['is_add'] ==0 )
			return Redirect::to('dashboard')->with('messagetext',\Lang::get('core.note_restric'))->with('msgstatus','error');
		}	
		
		if($id !='')
		{
			if($this->access['is_edit'] ==0 )
			return Redirect::to('dashboard')->with('messagetext',\Lang::get('core.note_restric'))->with('msgstatus','error');
		}				
				
		$row = $this->model->find($id);
		if($row)
		{
			$this->data['row'] =  $row;
		} else {
			$this->data['row'] = $this->model->getColumnTable('tb_pages'); 
		}

		if($this->data['row']['access'] !='')
		{
			$access = json_decode($this->data['row']['access'],true)	;	
		} else {
			$access = array();
		}


		$path = base_path().'/resources/views/layouts/'.$this->config['cnf_theme'].'/info.json';
		$this->data['pagetemplate'] = json_decode(file_get_contents($path),true);

		$groups = Groups::all();
		$group = array();
		foreach($groups as $g) {
			$group_id = $g['group_id'];			
			$a = (isset($access[$group_id]) && $access[$group_id] ==1 ? 1 : 0);		
			$group[] = array('id'=>$g->group_id ,'name'=>$g->name,'access'=> $a); 			
		}		

		$this->data['groups'] = $group;			

		$this->data['id'] = $id;
		return view('core.pages.form',$this->data);
	}	

	public function getShow( $id = null)
	{

		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
			
		if($this->access['is_detail'] ==0) 
			return Redirect::to('dashboard')
				->with('messagetext', Lang::get('core.note_restric'))->with('msgstatus','error');
					
		$row = $this->model->getRow($id);
		if($row)
		{
			$this->data['row'] =  $row;
		} else {
			$this->data['row'] = $this->model->getColumnTable('tb_pages'); 
		}
		$this->data['id'] = $id;
		$this->data['access']		= $this->access;
		return view('core.pages.view',$this->data);	
	}	

	function postSave( Request $request, $id =0)
	{
		$rules = array(
				'title'=>'required',
				'filename'=>'required|alpha',
				'status'=>'required'
		);
		$validator = Validator::make($request->all(), $rules);	
		if ($validator->passes()) {
			$content = 	$request->input('content');
			$data = $request->all(); // $this->validatePost( $request );
			unset($data['_token']);
			$data['pagetype'] = 'page';

			// eliminamos los slideContent
			foreach ($data as $key => $value) {
				if(strpos($key, 'slideContent') !== false)
					unset($data[$key]);
			}

			if(!isset($data['alias']) || empty($data['alias']))
			{
				$id = $request->input('pageID', null);
				$data['alias'] = \SiteHelpers::slug($request->input('title'), date('y-m-d'), 'tb_pages', 'pageID', 'alias', $id);
			}

			if(isset($data['default']) && $data['default'] == 1)
			{
				// Update default homepage if checked
				Pages::where('default', '1')->where('lang', $request->input('lang'))->update(array('default'=>'0'));				
			}

			$groups = Groups::all();
			$access = array();
			foreach($groups as $group) {
				$access[$group->group_id]	= (isset($_POST['group_id'][$group->group_id]) ? '1' : '0');
			}
		 						
			$data['access'] = json_encode($access);
			$data['note'] = $request->note;
			
			$data['allow_guest'] = $request->input('allow_guest');
			$data['template'] = $request->input('template');	

			if($request->input('pageID') =='') {
				 $data['created'] = date('Y-m-d H:i:s');
			} else {
				 $data['updated'] = date('Y-m-d H:i:s');	
			}
			
			if($request->hasFile('image'))
			{
				if(Storage::exists('public/' . date('Y/m')) == false){
					Storage::makeDirectory('public/' . date('Y/m'));
				}
				$path = $request->file('image')->storePubliclyAs( 'public/' . date('Y/m'), $request->file('image')->getClientOriginalName());
				$data['image'] = 'uploads/' . date('Y/m/') . $request->file('image')->getClientOriginalName();
			} else {
				unset($data['image']);
			}

			//dd($data);

			$id = $this->model->insertRow($data, $request->input('pageID'));
			self::createRouters();

			// Clear cache
			$page = $request->input('alias');
			$_k1 = (isset($data['default']) && $data['default'] == 1) ? '_data_view_home_' . $request->input('lang') : '_data_view_page_' . $page;
			if(Cache::has($_k1))
				Cache::forget($_k1);
			$_k2 = (isset($data['default']) && $data['default'] == 1) ? '_row_view_home_' . $request->input('lang') : '_row_view_page_' . $page;
			if(Cache::has($_k2))
				Cache::forget($_k2);
			$_k3 = (isset($data['default']) && $data['default'] == 1) ? '_name_view_home_' . $request->input('lang') : '_name_view_page_' . $page;
			if(Cache::has($_k3))
				Cache::forget($_k3);

			if(!is_null($request->input('apply')) !='')
			{
				return Redirect::to('core/pages/update/'.$id )->with('messagetext',\Lang::get('core.note_success'))->with('msgstatus','success');
			} else {
				return Redirect::to('core/pages?return='.self::returnUrl())->with('messagetext',\Lang::get('core.note_success'))->with('msgstatus','success');	
			}	 
			
			
		} else {
			dd($validator->errors());
			//return Redirect::to('core/pages/update/'.$id)->with('messagetext',\Lang::get('core.note_error'))->with('msgstatus','error')->withErrors($validator)->withInput();
		}	
	
	}	

	public function postDelete( Request $request)
	{
		

		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_remove'] ==0) 
			return Redirect::to('dashboard')
				->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');
		// delete multipe rows 
		if(count($request->input('ids')) >=1)
		{
			
			$this->model->destroy($request->input('ids'));
			
			self::createRouters();
			return Redirect::to('core/pages')
        		->with('messagetext', \Lang::get('core.note_success_delete'))->with('msgstatus','success'); 
	
		} else {
			return Redirect::to('core/pages')
        		->with('messagetext','No Item Deleted')->with('msgstatus','error');				
		}

	}	

	function createRouters()
	{
		$rows = \DB::table('tb_pages')->where('pageID','!=','1')->get();
		$val  =	"<?php \n"; 
		$val .= "use Illuminate\Support\Facades\Route;\n";
		$val .= "use App\Http\Controllers\HomeController;\n";
		foreach($rows as $row)
		{
			
			$slug = $row->alias;
			$val .= "Route::get('{$slug}', [HomeController::class, 'index']);\n";		
		}

		$filename = base_path().'/routes/pages.php';
		$fp=fopen($filename,"w+"); 
		fwrite($fp,$val); 
		fclose($fp);	
		return true;	
		
	}				

}