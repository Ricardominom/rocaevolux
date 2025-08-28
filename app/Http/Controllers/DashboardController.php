<?php namespace App\Http\Controllers;

use App\Http\Controllers;
use App\Models\Commercialcontacts;
use App\Models\Jobapplications;
use App\Models\Privatefiles;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {

	public function __construct()
	{
		parent::__construct();
		
        $this->data = array(
            'pageTitle' =>  $this->config['cnf_appname'],
            'pageNote'  =>  'Welcome to Dashboard',
            
        );			
	}

	public function index( Request $request )
	{
		if(!Auth::check() || empty($request->session()->get('gid'))) return redirect('user/login')->with('message', 'No tienes una sesión activa')->with('status', 'error');
		
		$user = Auth::user();
		$this->data['user'] = $user;
		$this->data['dashboard'] = true;

		if(in_array($user->group_id, [1,10,12]) ){
			$this->data['comercial'] = []; // Commercialcontacts::orderBy('created_at', 'desc')->limit(5)->get();
		}
		if(in_array($user->group_id, [1,10,11]) ){
			$this->data['postulaciones'] = []; // DB::table('vw_job_applications')->orderBy('created_at', 'desc')->limit(10)->get();
		}


		//dd($user);

		if(in_array($user->group_id, [1,10,13])){
			$anios = []; // Privatefiles::select('year')->groupBy('year')->orderBy('year', 'desc')->get()->toArray();
			$privFiles = [];
			foreach($anios as $y){
				$privFiles[$y['year']] = []; // Privatefiles::where('year', $y['year'])->orderBy('created_at', 'desc')->get();
			}
			$this->data['privfiles'] = $privFiles;
			//dd($privFiles);
		}
		
		return view('dashboard.index', $this->data);
	}	

	public function getDashboard()
	{
		
	}


}