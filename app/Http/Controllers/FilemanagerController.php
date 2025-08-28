<?php namespace App\Http\Controllers;

use App\Models\Filemanager;
use Facade\FlareClient\Stacktrace\File;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Buglinjo\LaravelWebp\Facades\Webp;
use Validator, Input, Redirect, finfo ; 


class FilemanagerController extends Controller {

	protected $layout = "layouts.main";
	protected $data = array();	
	public $module = 'filemanager';
	static $per_page	= '10';

	public function __construct()
	{
		parent::__construct();
		$this->model = new Filemanager();
		
		$this->info = $this->model->makeInfo( $this->module);
		$this->access = array();

		$this->root_path = storage_path() . '/app/public';
	
		$this->data = array(
			'pageTitle'	=> 	$this->info['title'],
			'pageNote'	=>  $this->info['note'],
			'pageModule'=> 'filemanager',
			'return'	=> self::returnUrl()
		);
	}

	public function getIndex( Request $request )
	{
		// Make Sure users Logged 
		if(!\Auth::check() || !session('uid')) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_view'] ==0) 
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : 'id_archivo'); 
		$order = (!is_null($request->input('order')) ? $request->input('order') : 'asc');
		// End Filter sort and order for query 
		
		// si estamos en la pagina 1 de un directorio actualizamos el listado de archivos
		$currentFileDir = ($request->input('fk', 0)) ? Filemanager::find($request->input('fk', 0)) : [];
		if($request->input('page', 1) == 1 && $currentFileDir && $currentFileDir->tipo == 'folder'){
			$this->updateFilesDB($request);
		}

		$pBuscar = $request->input('p');
		if(strpos($pBuscar, 'https://') !== false){
			$pBuscar = str_replace('https://rocatileusa.com/wp-content/uploads/', '', $pBuscar);
			$pp = explode('/', $pBuscar);
			$palabra = array_pop($pp);
			$dirname = array_pop($pp);
			$endir = '/home/rocatileusa/public_html/storage/app/public/' . implode('/', $pp);
			$dirObj = Filemanager::where('endir', $endir)->where('nombre_archivo', $dirname)->first();
			//dd($dirObj);
			$fk = $dirObj->id_archivo;
			$request->merge(['fk' => $fk, 'p' => $palabra]);
		}

		// Filter Search for query		
		$filter = $this->buildFilters($request);

		$filters_view = [];
		if ($request->filled('tipo')) {
			$filters_view['tipo'] = explode('|', $request->input('tipo'));
		}
		if ($request->filled('p')) {
			$filters_view['p'] = $request->input('p');
		}
		$this->data['filters_view'] = $filters_view;
		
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
		$results = $this->model->getRows( $params, session('uid'));				
		
		// Build pagination setting
		$page = $page >= 1 && filter_var($page, FILTER_VALIDATE_INT) !== false ? $page : 1;	
		$pagination = new Paginator($results['rows'], $results['total'], $params['limit']);	
		$pagination->setPath('filemanager');
		
		$this->data['rowData']		= $results['rows'];
		// Build Pagination 
		$this->data['pagination']	= $pagination;
		// Build pager number and append current param GET
		$this->data['pager'] 		= $this->injectPaginate();	
		// Row grid Number 
		$this->data['i']			= ($page * $params['limit'])- $params['limit']; 	
		// Group users permission
		$this->data['access']		= $this->access;

		$this->data['insort']	= $sort;
		$this->data['inorder']	= $order;

		$this->data['base_path'] = $this->root_path;
		$this->data['folders_base'] = $this->getFoldersBase();
		$this->data['dir_breadcrums'] = $this->dirsBreadcrumbs($request->input('fk', 0));
				
		// Render into template
		if($request->ajax()){
			return view('filemanager.index_list', $this->data);
		}
		else{
			return view('filemanager.index',$this->data);
		}
	}

	public function getPagination( Request $request)
	{
		// Make Sure users Logged 
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','No cuentas con una sesión activa.');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_view'] ==0) 
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : $this->model->getKeyName()); 
		$order = (!is_null($request->input('order')) ? $request->input('order') : 'asc');

		// End Filter sort and order for query

		$pBuscar = $request->input('p');
		if(strpos($pBuscar, 'https://') !== false){
			$pBuscar = str_replace('https://rocatileusa.com/wp-content/uploads/', '', $pBuscar);
			$pp = explode('/', $pBuscar);
			$palabra = array_pop($pp);
			$dirname = array_pop($pp);
			$endir = '/home/rocatileusa/public_html/storage/app/public/' . implode('/', $pp);
			$dirObj = Filemanager::where('endir', $endir)->where('nombre_archivo', $dirname)->first();
			//dd($dirObj);
			$fk = $dirObj->id_archivo;
			$request->merge(['fk' => $fk, 'p' => $palabra]);
		}
		
		// Filter Search for query
		$filter = $this->buildFilters($request);
        
		$filters_view = [];
		if ($request->filled('tipo')) {
			$filters_view['tipo'] = $request->input('tipo');
		}
		if ($request->filled('p')) {
			$filters_view['p'] = $request->input('p');
		}
		$this->data['filters_view'] = $filters_view;
		
		$page = $request->input('page', 1);
		$params = array(
			'page'		=> $page,
			'limit'		=> (!is_null($request->input('rows')) ? filter_var($request->input('rows'), FILTER_VALIDATE_INT) : static::$per_page),
			'sort'		=> "`$sort`",
			'order'		=> $order,
			'params'	=> $filter,
			'global'	=> (isset($this->access['is_global']) ? $this->access['is_global'] : 0)
		);

		//dd($params);
		// Get Query 
		$results = $this->model->getRows($params, session('uid'));				
		
		// Build pagination setting
		$page = $page >= 1 && filter_var($page, FILTER_VALIDATE_INT) !== false ? $page : 1;	
		$pagination = new Paginator($results['rows'], $results['total'], $params['limit']);	

		$pagination->setPath('/filemanager');
		
		// Build Pagination
		$this->data['pagination']	= $pagination;
		// Build pager number and append current param GET
		$this->data['pager'] 		= $this->injectPaginate();	
		// Row grid Number 
		$this->data['i']			= ($page * $params['limit'])- $params['limit']; 
		$this->data['tableGrid'] 	= $this->info['config']['grid'];
		$this->data['insort']	= $sort ;
		$this->data['inorder']	= $order ;
		$this->data['only_pagination']	= true;
				
		// Render into template
		return view('footer_ajax', $this->data);
		
	}

	private function getFoldersBase(){
		$r = Filemanager::where('endir', $this->root_path)
				->where('tipo', 'folder')
				->get();
		return $r;
	}

	private function buildFilters(Request $request){
		$filter = "";
		$_p = $this->root_path;
		// primero aplicamos el filtro de la ruta a mostrar
		//dd($_p);
		if($request->filled('fk')){
			//$_p = $this->root_path;
			$pd = Filemanager::find($request->input('fk'));
			if($pd && $pd->tipo == 'folder'){
				$_p = $pd->endir . DIRECTORY_SEPARATOR . $pd->nombre_archivo;
			}

		}

		$_p = $this->sanitizeMysqlPath($_p);
		$filter .= " AND endir LIKE '$_p' ";

		// aplicamos el filtro del tipo
		if($request->filled('tipo')){
			$tipos = explode('|', $request->input('tipo'));
			$filter .= " AND ( ";
			$fo = '';
			foreach($tipos as $t){
				$fo .= (!empty($fo)) ? 'OR' : '';
				$fo .= " tipo LIKE '$t' ";
			}
			$filter .= "$fo) ";
		}

		// aplicamos el filtro de palabra de busqueda
		if($request->filled('p')){
			$p = $request->input('p');
			$filter .= " AND (nombre_archivo LIKE '%$p%' OR notas LIKE '%$p%') ";
		}

		//dd($filter);
		return $filter;
	}

	public function getFileDetail(Request $request){

		// Make Sure users Logged 
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_view'] ==0) 
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$row = [];

		$refer = $request->headers->get('referer');
		$referer = explode('/', $refer);
		//dd($referer);
		if($referer[3] != 'filemanager'){
			$this->data['selectable'] = true;
		}

		if($request->filled('fk')){
			$row = Filemanager::find($request->input('fk'));
			$this->data['row'] = $row;
			$this->data['fileinfo'] = json_decode($row->info);
			$this->data['public_url'] = $this->getPublicURL($row);
			$this->data['file_weight'] = $this->getFileWeight($row);
			if($row->tipo == 'image'){
				$this->data['file_w_h'] = $this->getFileWidthHeight($row);
			}
			$tp = $this->getTipoPreview($row);
			if($tp) $this->data['previewType'] = $tp;
		}

		if($request->filled('format') && $request->input('format') == 'json'){
			return response()->json($row);
		}
		else{
			return view('filemanager.detail', $this->data);
		}
	}

	public function postUpdateFile(Request $request){
		// Make Sure users Logged 
		if(!\Auth::check()) 
		return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_add'] ==0) 
		return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$path = '';
		$file = $request->file('archivo');
		$name = $file->getClientOriginalName();

		if($request->filled('fk')){
			$p = Filemanager::find($request->input('fk'));
			$i = json_decode($p->info, true);

			$ex = $this->existFile($request->input('fk'), $name);
			$path = ($p->tipo == 'folder') ? $i['basepath'] : $p->endir;
			$path = str_replace($this->root_path . DIRECTORY_SEPARATOR, '', $path);
		}
		
		$uploadSuccess = $file->storeAs($path, $name, 'public');
		if($uploadSuccess){
			$info = pathinfo($this->root_path . DIRECTORY_SEPARATOR . $path . DIRECTORY_SEPARATOR . $name);
			if(isset($ex['dbi']) && $ex['dbi']->count()){
				$_f = $ex['dbi'];
				$_f->updated_at = date('Y-m-d H:i:s', filemtime($this->root_path . DIRECTORY_SEPARATOR . $path . DIRECTORY_SEPARATOR . $name));
			}
			else{
				$_f = new Filemanager();
				$_f->nombre_archivo = $name;
				$_f->updated_at = date('Y-m-d H:i:s', filemtime($this->root_path . DIRECTORY_SEPARATOR . $path));
				$_f->tipo = $this->getTipoByInfo($info);
				$_f->endir = $this->root_path . DIRECTORY_SEPARATOR . $path;
			}
			
			$_f->info = json_encode($info);
			$_f->save();

			return response()->json(['status' => 'ok', 'message' => 'el archivo subió con éxito!']);
		}
		else{
			return response()->json(['status' => 'error', 'message' => 'ocurrio un problema al subir el archivo'], 501);
		}
	}

	public function postReplaceFile(Request $request){
		// Make Sure users Logged 
		if(!\Auth::check()) 
		return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_add'] ==0) 
		return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$path = '';
		$file = $request->file('archivo');
		$name = $file->getClientOriginalName();
		$extension = $file->getClientOriginalExtension();

		if($request->filled('rfk')){
			$rf = Filemanager::find($request->input('rfk'));
			$info = json_decode($rf->info, true);

			// si tienen distinta extensión paramos el replace y mandamos error
			if($extension !== $info['extension']){
				return response()->json(['status' => 'error', 'message' => 'solo se puede remplazar con un archivo del mismo tipo'], 502);
				exit();
			}

			$name = $info['basename'];
			$path = str_replace($this->root_path . DIRECTORY_SEPARATOR, '', $rf->endir);

			if(Storage::disk('public')->exists($path . DIRECTORY_SEPARATOR . $name)){
				Storage::disk('public')->delete($path . DIRECTORY_SEPARATOR . $name);
			}
			
			$uploadSuccess = $file->storeAs($path, $name, 'public');
			if($uploadSuccess){
				$info = pathinfo($this->root_path . DIRECTORY_SEPARATOR . $path . DIRECTORY_SEPARATOR . $name);

				$rf->updated_at = date('Y-m-d H:i:s', filemtime($this->root_path . DIRECTORY_SEPARATOR . $path . DIRECTORY_SEPARATOR . $name));
				$rf->info = json_encode($info);
				$rf->save();
	
				return response()->json(['status' => 'ok', 'message' => 'el archivo subió con éxito!']);
			}
			else{
				return response()->json(['status' => 'error', 'message' => 'no se pudo remplazar el archivo'], 502);
			}
		}
		else{
			return response()->json(['status' => 'error', 'message' => 'no se proporcionó un archivo a remplazar'], 501);
		}
	}

	public function postCreateDir(Request $request){
		// Make Sure users Logged 
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_add'] ==0) 
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$folder_name = $request->input('folder');

		$basePath = $this->root_path;
		$newdir = $basePath . DIRECTORY_SEPARATOR . $folder_name;
		//dd($newdir);
		if($request->filled('fk')){
			$p = Filemanager::find($request->input('fk'));
			
			if(!$p){
				return response()->json(['status' => 'error', 'message' => "the parent directory doesn't exists"]);
			}
			
			$i = json_decode($p->info, true);
			if(isset($i['basepath']) && !empty($i['basepath'])){
				$newdir = $i['basepath'] . DIRECTORY_SEPARATOR . $folder_name;
				$basePath = $i['basepath'];
			}
		}
		
		if(file_exists($newdir)){
			return response()->json(['status' => 'error', 'message' => 'the directory already exist!']);
		}
		elseif(mkdir($newdir, 0777, true)){
			$_f = new Filemanager();
			$_f->nombre_archivo = $folder_name;
			$_f->updated_at = date('Y-m-d H:i:s');
			$info = ['basepath' => $newdir];
			$_f->info = json_encode($info);
			$_f->tipo = 'folder';
			$_f->endir = $basePath;
			$_f->save();
			return response()->json(['status' => 'ok', 'message' => 'the directory was created!']);
		}
		else{
			return response()->json(['status' => 'error', 'message' => "the directory can't be created, please inform IT!"]);
		};

	}

	public function postDeleteFileDir(Request $request){
		// Make Sure users Logged 
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_remove'] ==0) 
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$path = '';

		if($request->filled('ids')){

			$status = [];
			$messages = [];
			foreach($request->input('ids') as $id){
				
				$delfile = $this->delFileDir($id);
				$status[] = $delfile['status'];
				$message[] = $delfile['message'];
			}
			return response()->json(['status' => $status, 'message' => $message]);
		}
		else{
			return response()->json(['status' => 'error', 'message' => 'no se proporcionaron archivos para borrar'], 501);
		}
	}

	public function delFileDir($id, $search_path = null){
		$rf = [];
		if($id > 0){
			$rf = Filemanager::find($id);
		}
		elseif(!empty($search_path) && file_exists($search_path)){
			$dp = explode(DIRECTORY_SEPARATOR, $search_path);
			$name = array_pop($dp);
			$path = implode(DIRECTORY_SEPARATOR, $dp);
			$rf = Filemanager::where('nombre_archivo', $name)->where('endir', $path)->first();
		}

		$tipo = 'file';
		$delfile = true;

		if($rf){
			$info = json_decode($rf->info, true);
			$tipo = $rf->tipo;
			$name = $rf->nombre_archivo;
			$path = str_replace($this->root_path, '', $rf->endir);
			$path = trim($path, '/\\');
		}

		if(Storage::disk('public')->exists($path . DIRECTORY_SEPARATOR . $name)){
			if($tipo == 'folder'){
				$delfile = Storage::disk('public')->deleteDirectory($path . DIRECTORY_SEPARATOR . $name);
			}
			else{
				$delfile = Storage::disk('public')->delete($path . DIRECTORY_SEPARATOR . $name);
			}
		}
		
		if($rf && $delfile){
			$rf->delete();
			$status = 'ok';
			
			if($tipo == 'folder'){
				$p1 = $info['basepath'];
				$p2 = $p1.DIRECTORY_SEPARATOR;
				
				Filemanager::where('endir', $p1)->orWhere('endir', 'LIKE', $p2.'%')->delete();
				$message = "el directorio $name se eliminó con éxito!";
			}
			else{
				$message = "el archivo $name se eliminó con éxito!";	
			}
		}
		elseif($delfile){
			$status = 'ok';
			$message = "el archivo $name se eliminó con éxito!";
		}
		else{
			$status = 'error';
			$message = "el archivo $name no pudó ser eliminado!";
		}

		return array('status' => $status, 'message' => $message);
	}

	public function getFileExists(Request $request){
		$e = $this->existFile($request->input('fk'), $request->input('filename'));
		$r = ['status' => 'ok'];
		$r['exists'] = $e['exists'];
		if(isset($e['dbi']) && $e['dbi']->count()){
			//dd($e['dbi']);
			$r['fid'] = $e['dbi']->id_archivo;
		}
		return response()->json($r);
	}

	private function existFile($fk, $filename){
		$path = $this->root_path;
		$exist = false;
		$resp = [];
		if(!empty($fk)){
			$d = Filemanager::find($fk);
			$info = json_decode($d->info, true);
			$path = ($d->tipo == 'folder') ? $info['basepath'] : $d->endir;
			//$path = $this->sanitizeMysqlPath($path);
			
			$f = Filemanager::where('nombre_archivo', $filename)->where('endir', $path)->get();

			if(!$f || $f->count() == 0){
				$exist = file_exists($path . DIRECTORY_SEPARATOR . $filename);
			}
			else{
				$resp['dbi'] = $f->first();
				$exist = true;
			}
		}

		$resp['exists'] = $exist;
		
		return $resp;
	}

	public function getLastActivity(Request $request){
	}

	public function updateFilesDB(Request $request){
		$path = null;
		if($request->filled('fk')){
			$f = Filemanager::find($request->input('fk'));
			if($f && $f->tipo == 'folder'){
				$i = json_decode($f->info);
				$path = $i->basepath;
			}
		}

		$single_level = true;
		if($request->filled('sl') && $request->input('sl') == 'false'){
			$single_level = false;
		}

		$arbol = $this->getListInDir($path, $single_level);
		//dd($arbol);
		$enDB = Filemanager::where('endir', $path)->count();

		if($arbol && count($arbol) !== $enDB){
			$count = $this->setFilesOnDB($arbol);
			return response()->json(["status" => 'ok', "message" => "se actualizaron $count archivos"]);
		}
		else{
			return response()->json(["status" => 'ok', "message" => "sin archivos por actualizar"]);
		}

	}

	public function getListInDir($path = null, $single_level = true){
		$pt = $this->root_path;

		// si trae directorio eliminamos la diagonal anterior o posterior si existen
		if(!is_null($path)){
			if(substr($path, 0, 1) == DIRECTORY_SEPARATOR){
				$path = substr($path, 1);
			}
			if(substr($path, -1) == DIRECTORY_SEPARATOR){
				$path = substr($path, 0, -1);
			}
			$pt = (strpos($path, ':\\') === false) ? DIRECTORY_SEPARATOR . $path : $path;
		}
		
		$resp = [];
		$list_in_path = scandir($pt);
		//dd($list_in_path);
		foreach($list_in_path as $f){
			if(!in_array($f,array(".","..",".DS_Store",".gitignore"))){
				if (is_dir($pt . DIRECTORY_SEPARATOR . $f)) {
					$resp[$f] = [];
					$resp[$f]['basepath'] = $pt . DIRECTORY_SEPARATOR . $f;
					$resp[$f]['dircontent'] = ($single_level) ? [] : $this->getListInDir($pt . DIRECTORY_SEPARATOR . $f, $single_level);
				}
				else{
					$resp[] = $pt . DIRECTORY_SEPARATOR . $f;
				}
			}
		}

		return $resp;
	}

	public function setFilesOnDB($files){
		$c = 0;
		if($files){
			foreach($files as $kf => $f){

				if(!is_array($f))
				{
					$info = pathinfo($f);
					$_f = Filemanager::where('nombre_archivo', $info['basename'])->where('endir', $info['dirname'])->first();
					if(!$_f){
						$_f = new Filemanager();
					}
					$_f->nombre_archivo = $info['basename'];
					$_f->updated_at = date('Y-m-d H:i:s', filemtime($info['dirname'] . DIRECTORY_SEPARATOR . $info['basename']));
					$_f->info = json_encode($info);
					$_f->tipo = $this->getTipoByInfo($info);
					$_f->endir = $info['dirname'];
					$_f->save();
					++$c;
				}
				else{
					$dp = explode(DIRECTORY_SEPARATOR, $f['basepath']);
					array_pop($dp);
					$_endir = implode(DIRECTORY_SEPARATOR, $dp);
					
					$_f = Filemanager::where('nombre_archivo', $kf)->where('endir', $_endir)->first();
					if(!$_f){
						$_f = new Filemanager();
					}
					$_f->nombre_archivo = $kf;
					$_f->updated_at = date('Y-m-d H:i:s');
					$info = ['basepath' => $f['basepath']];
					$_f->info = json_encode($info);
					$_f->tipo = 'folder';
					
					$_f->endir = $_endir;
					$_f->save();
					++$c;
					$r = $this->setFilesOnDB($f['dircontent']);
					$c = $c + $r;
				}
			}
		}
		return $c;
	}

	private function getTipoByInfo($info){
		$ext = (isset($info['extension'])) ? $info['extension'] : '';
		switch ($ext) {
			case 'avi':
			case 'mp4':
			case 'webm':
			case 'mkv':
			case 'mov':
			case 'wmv':
			case 'm4p':
			case 'mpg':
			case 'mpeg':
			case 'mp2':
			case 'm4v':
			case '3gp':
			case 'ogv':
			case '3g2':
				$tipo = 'video';
				break;
			case 'mp3':
			case 'wav':
			case 'wma':
			case 'aac':
			case 'ogg':
			case 'midi':
				$tipo = 'audio';
				break;
			case 'png':
			case 'jpg':
			case 'jpeg':
			case 'gif':
			case 'webp':
			case 'bmp':
			case 'tiff':
			case 'tif':
			case 'svg':
				$tipo = 'image';
				break;
			case 'zip':
			case 'tar':
			case '7z':
			case 'tar':
			case 'gz':
				$tipo = 'zip';
				break;
			case 'xls':
			case 'xlsx':
				$tipo = 'microsoft-excel';
				break;
			case 'doc':
			case 'docx':
				$tipo = 'microsoft-word';
				break;
			case 'ppt':
			case 'pptx':
				$tipo = 'microsoft-powerpoint';
				break;
			case 'pdf':
				$tipo = 'adobe-acrobat';
				break;
			default:
				$tipo = 'file';
				break;
		}
		return $tipo;
	}

	private function getTipoPreview($file){
		$info = json_decode($file->info, true);
		$ext = (isset($info['extension'])) ? $info['extension'] : '';
		$tipo = '';
		switch ($ext) {
			case 'mp4':
			case 'webm':
			case 'ogv':
			case 'm4p':
				$tipo = 'video';
				break;
			case 'mp3':
			case 'wav':
			case 'ogg':
			case 'midi':
				$tipo = 'audio';
				break;
			case 'png':
			case 'jpg':
			case 'jpeg':
			case 'gif':
			case 'webp':
			case 'bmp':
			case 'svg':
				$tipo = 'image';
				break;
			case 'xls':
			case 'xlsx':
				$tipo = 'microsoft-excel';
				break;
			case 'doc':
			case 'docx':
				$tipo = 'microsoft-word';
				break;
			case 'ppt':
			case 'pptx':
				$tipo = 'microsoft-powerpoint';
				break;
			case 'pdf':
				$tipo = 'adobe-acrobat';
				break;
		}
		return $tipo;
	}

	private function getFileWeight($file){
		$info = json_decode($file->info, true);
		$peso = filesize($info['dirname'] . DIRECTORY_SEPARATOR . $info['basename']);
		$label_peso = 'bytes';
		$gb_bites = 1048576000;
		if($peso >= $gb_bites){
			$peso = $peso / $gb_bites;
			$label_peso = 'Gb';
		}
		elseif($peso >= ($gb_bites/1000)){
			$peso = $peso / ($gb_bites/1000);
			$label_peso = 'Mb';
		}
		elseif($peso >= ($gb_bites/1000/1024)){
			$peso = $peso / ($gb_bites/1000/1024);
			$label_peso = 'Kb';
		}
		return number_format($peso, 2) . ' ' . $label_peso;
	}

	private function getFileWidthHeight($file){
		$info = json_decode($file->info, true);
		$w_h = getimagesize($info['dirname'] . DIRECTORY_SEPARATOR . $info['basename']);
		//dd($w_h);
		return $w_h;
	}

	private function getPublicURL($file){
		$info = json_decode($file->info, true);
		$path = '/uploads' . str_replace($this->root_path, '', $info['dirname']);
		$path = str_replace(DIRECTORY_SEPARATOR, '/', $path);
		$path .= '/' . $info['basename'];
		return $path;
	}

	private function dirsBreadcrumbs($dk){
		$bc = '';
		if($dk){
			$_key = '_bc_' . $dk;
			if(Cache::has($_key)){
				$bc = Cache::get($_key);
			}
			else{
				$final_dir = Filemanager::find($dk);
				if($final_dir){
					$bc = $this->buildBreadcrumb($final_dir, true);
				}
			}
		}
		return $bc;
	}

	private function buildBreadcrumb($d, $nolink = false){
		$bc = '';

		$_key = '_bc_' . $d->id_archivo;
		if(Cache::has($_key)){
			$bc = Cache::get($_key);
		}
		else{
			$_bc = ' &rsaquo; ';
			$_bc .= "<a href='/filemanager?fk=$d->id_archivo&page=1' class='folder-link'>";
			$_bc .= $d->nombre_archivo;
			$_bc .= "</a>";

			// buscamos si existe el padre y que sea distinto al directorio raiz
			if($d->endir != $this->root_path){
				$ppd = explode(DIRECTORY_SEPARATOR, $d->endir);
				$dn = array_pop($ppd);
				$pdn = implode(DIRECTORY_SEPARATOR, $ppd);
				//$pdn = $this->sanitizeMysqlPath($pdn);
				$parent = Filemanager::where('endir', $pdn)->where('nombre_archivo', $dn)->first();
				if($parent){
					//dd($parent);
					$bc = $this->buildBreadcrumb($parent) . $_bc;
				}
			}
			else{
				$bc = $_bc;
			}
			Cache::put($_key, $bc);
			//dd($d);
		}
		return $bc;
	}

	private function sanitizeMysqlPath($p){
		if(DIRECTORY_SEPARATOR == '\\'){
			$p = str_replace('\\','\\\\\\\\', $p);
		}

		return $p;
	}

	public function getModalFilemanager(Request $request){
		// Make Sure users Logged 

		static::$per_page = 10;
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_view'] ==0) 
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : 'id_archivo'); 
		$order = (!is_null($request->input('order')) ? $request->input('order') : 'asc');
		// End Filter sort and order for query 
		
		// si estamos en la pagina 1 de un directorio actualizamos el listado de archivos
		$currentFileDir = ($request->input('fk', 0)) ? Filemanager::find($request->input('fk', 0)) : [];
		/* if($request->input('page', 1) == 1 && $currentFileDir && $currentFileDir->tipo == 'folder'){
			$this->updateFilesDB($request);
		} */

		// Filter Search for query		
		$filter = $this->buildFilters($request);

		$filters_view = [];
		if ($request->filled('tipo')) {
			$filters_view['tipo'] = explode('|', $request->input('tipo'));
		}
		if ($request->filled('p')) {
			$filters_view['p'] = $request->input('p');
		}
		$this->data['filters_view'] = $filters_view;
		
		$page = $request->input('page', 1);
		$params = array(
			'page'		=> $page,
			'limit'		=> 10,
			'sort'		=> $sort,
			'order'		=> $order,
			'params'	=> $filter,
			'global'	=> (isset($this->access['is_global']) ? $this->access['is_global'] : 0 )
		);
		// Get Query 
		$results = $this->model->getRows( $params , session('uid') );				
		
		// Build pagination setting
		$page = $page >= 1 && filter_var($page, FILTER_VALIDATE_INT) !== false ? $page : 1;	
		$pagination = new Paginator($results['rows'], $results['total'], $params['limit']);	
		$pagination->setPath('filemanager');
		
		$this->data['rowData']		= $results['rows'];
		// Build Pagination 
		$this->data['pagination']	= $pagination;
		// Build pager number and append current param GET
		$this->data['pager'] 		= $this->injectPaginate();	
		// Row grid Number 
		$this->data['i']			= ($page * $params['limit'])- $params['limit']; 	
		// Group users permission
		$this->data['access']		= $this->access;

		$this->data['insort']	= $sort;
		$this->data['inorder']	= $order;

		$this->data['base_path'] = $this->root_path;
		$this->data['folders_base'] = $this->getFoldersBase();
		$this->data['dir_breadcrums'] = $this->dirsBreadcrumbs($request->input('fk', 0));
				
		// Render into template
		return view('filemanager.modal',$this->data);
	}

	public function getTinyMCEFilemanager(Request $request){
		// Make Sure users Logged 

		static::$per_page = 10;
		if(!\Auth::check()) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_view'] ==0) 
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$sort = (!is_null($request->input('sort')) ? $request->input('sort') : 'id_archivo'); 
		$order = (!is_null($request->input('order')) ? $request->input('order') : 'asc');
		// End Filter sort and order for query 
		
		// si estamos en la pagina 1 de un directorio actualizamos el listado de archivos
		$currentFileDir = ($request->input('fk', 0)) ? Filemanager::find($request->input('fk', 0)) : [];
		/* if($request->input('page', 1) == 1 && $currentFileDir && $currentFileDir->tipo == 'folder'){
			$this->updateFilesDB($request);
		} */

		// Filter Search for query		
		$filter = $this->buildFilters($request);

		$filters_view = [];
		if ($request->filled('tipo')) {
			$filters_view['tipo'] = explode('|', $request->input('tipo'));
		}
		if ($request->filled('p')) {
			$filters_view['p'] = $request->input('p');
		}
		$this->data['filters_view'] = $filters_view;
		
		$page = $request->input('page', 1);
		$params = array(
			'page'		=> $page,
			'limit'		=> 10,
			'sort'		=> $sort,
			'order'		=> $order,
			'params'	=> $filter,
			'global'	=> (isset($this->access['is_global']) ? $this->access['is_global'] : 0 )
		);
		// Get Query 
		$results = $this->model->getRows( $params , session('uid') );				
		
		// Build pagination setting
		$page = $page >= 1 && filter_var($page, FILTER_VALIDATE_INT) !== false ? $page : 1;	
		$pagination = new Paginator($results['rows'], $results['total'], $params['limit']);	
		$pagination->setPath('filemanager');
		
		$this->data['rowData']		= $results['rows'];
		// Build Pagination 
		$this->data['pagination']	= $pagination;
		// Build pager number and append current param GET
		$this->data['pager'] 		= $this->injectPaginate();	
		// Row grid Number 
		$this->data['i']			= ($page * $params['limit'])- $params['limit']; 	
		// Group users permission
		$this->data['access']		= $this->access;

		$this->data['insort']	= $sort;
		$this->data['inorder']	= $order;

		$this->data['base_path'] = $this->root_path;
		$this->data['folders_base'] = $this->getFoldersBase();
		$this->data['dir_breadcrums'] = $this->dirsBreadcrumbs($request->input('fk', 0));
				
		// Render into template
		return view('filemanager.tinymce',$this->data);
	}

	public function createWebP(Request $request, $fk){
		if(!\Auth::check() || !session('uid')) 
			return redirect('user/login')->with('msgstatus', 'error')->with('messagetext','You are not login');

		$this->access = $this->model->validAccess($this->info['id'] , session('gid'));
		if($this->access['is_add'] ==0) 
			return redirect('dashboard')->with('messagetext', \Lang::get('core.note_restric'))->with('msgstatus','error');

		$file = Filemanager::find($fk);
		if($file->tipo != 'image'){
			return response()->json(['status' => 'error', 'message' => 'el archivo no es una imagen'], 501);
		}
		else{
			$info = json_decode($file->info, true);
			$name = $file->nombre_archivo;
			$path = str_replace($this->root_path, '', $file->endir);
			$path = trim($path, '/\\');
	
			if(Storage::disk('public')->exists($path . DIRECTORY_SEPARATOR . $name)){
				$filename = $name . '.webp';
				$filepath = $path . DIRECTORY_SEPARATOR . $name;

				if(in_array($info['extension'], ['svg','webp'])){
					return response()->json(['status' => 'error', 'message' => 'no es un formato de imagen válido'], 200);
				}
				else{
					$_org_filePath = $this->root_path . DIRECTORY_SEPARATOR . $filepath;
					$finfo = new finfo(FILEINFO_MIME_TYPE);
					$original = new \Illuminate\Http\UploadedFile($_org_filePath, $name, $finfo->file($_org_filePath), filesize($_org_filePath), 0, false);
					$webp = Webp::make($original);
					$newPath = $webp->save( storage_path('app/public/' . $path . DIRECTORY_SEPARATOR . $filename ));
					if($newPath){
						$files = [];
						$files[] = storage_path('app/public/' . $path . DIRECTORY_SEPARATOR . $filename);
						$this->setFilesOnDB($files);
						$info = pathinfo($files[0]);
						$fileDB = Filemanager::where('nombre_archivo', $info['basename'])->where('endir', $info['dirname'])->first();
						return response()->json(['status' => 'ok', 'message' => 'el archivo webp se creó con éxito!', 'fid' => $fileDB->id_archivo]);
					}
					else{
						return response()->json(['status' => 'error', 'message' => 'ocurrio un problema al crear el archivo webp'], 200);
					}
				}
			}

		}
	}

}