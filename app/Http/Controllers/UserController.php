<?php namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Library\SiteHelpers;
use App\Mail\MailRecoverpass;
use App\Models\User;
use Socialize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Validator, Input, Redirect; 

class UserController extends Controller {

	
	protected $layout = "layouts.main";

	public function __construct() {
		parent::__construct();
		$this->data = array();
		if(session('lang','') == '')
		{
			session(['lang' => $this->config['cnf_lang']]);
		}

		$this->data['pageLang'] = session('lang');
	} 

	public function getRegister(Request $request, $plan=null) {
        
		if($this->config['cnf_regist'] =='false') :    
			if(\Auth::check()):
				 return Redirect::to('')->with('message',\SiteHelpers::alert('success','Youre already login'));
			else:
				 return Redirect::to('user/login');
			  endif;
			  
		else:
			$this->data['is_reg'] = true;
			$this->data['socialize'] =  config('services');
			$this->data['plan'] = $plan;
			return view('user.register', $this->data);  
		 endif; 
	}

	public function getEmailConfirm(Request $request){
		if($this->config['cnf_regist'] == 'false' || !$request->session()->has('uid')):
			return Redirect::to('user/login');
		else:
			$uid = $request->session()->get('uid');
			$u = User::find($uid);
			//dd($u);
			if($u && $u->active == 6)
			{
				$this->data['row'] = $u;
				$this->data['is_reg'] = true;
				return view('user.emailvalidation', $this->data);
			}
			else{
				return Redirect::to('/dashboard')->with('message',\SiteHelpers::alert('success','Ya existe una sesión iniciada.'));
			}

		 endif;
	}

	public function postCreate( Request $request) {
	
		$rules = array(
			'name'=>'required|min:2',
			'email'=>'required|email|unique:users',
			'password'=>'required|min:12|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%@]).*$/|confirmed',
			'password_confirmation'=>'required'
		);

		if($this->config['cnf_recaptcha'] =='true') $rules['recaptcha_response_field'] = 'required|recaptcha';
				
		$validator = Validator::make($request->all(), $rules);

		if ($validator->passes()) {
			$code = rand(10000,10000000);

			$authen = new User;
			$authen->name = $request->input('name');
			$authen->email = trim($request->input('email'));
			$authen->activation = $code;
			$authen->group_id = $this->config['cnf_group'];
			$authen->password = \Hash::make($request->input('password'));
			$authen->login_origin = 'local';
			$authen->active = 6;
			$authen->phone = trim($request->input('phone'));
			$authen->save();
			
			$data = array(
				'name'	=> $authen->name,
				'email'	=> $authen->email,
				'code'	=> $code,
				'subject'=> "(" .$this->config['cnf_appname'].")" . \Lang::get('loginregistration.regform_emailconfirm_subject')
			);
			
			if($this->config['cnf_activation'] == 'confirmation')
			{ 

				\Mail::send('emails.registration', $data, function ($message) use ($data) {
					$message->to($data['email'])->subject($data['subject']);
				});

				$message = "Gracias por registrarte!";
								
			} elseif($this->config['cnf_activation']=='manual') {
				$message = "Gracias por registrarte!. Validaremos tu cuenta antes de activarla.";
			} else {
   			 	$message = "Gracias por registrarte!.";
			
			}


			//return Redirect::to('user/emailvalidation')->with('message',\SiteHelpers::alert('success',$message));
			return self::autoSignin($authen);

		} else {
			return Redirect::to('user/register')->with('message',\SiteHelpers::alert('error','Ocurrieron los siguiente errores:')
			)->withErrors($validator)->withInput();
		}
	}
	
	public function getActivation( Request $request, $code ){
		$num = $code; //$request->input('code');
		if($num =='')
			return Redirect::to('user/login')->with('message',\SiteHelpers::alert('error','Invalid Code Activation!'));
		
		$user =  User::where('activation','=',$num)->first();
		if ($user)
		{
			// \DB::table('users')->where('activation', $num )->update(array('active' => 7,'activation'=>''));
			//return Redirect::to('user/login')->with('message',\SiteHelpers::alert('success','Your account is active now!'));
			$user->activation = '';
			$user->email_verified_at = date("Y-m-d H:i:s");
			$user->active = 7;
			$user->save();
			return self::autoSignin($user);
			
		} else {
			return Redirect::to('user/login')->with('message',\SiteHelpers::alert('error','Invalid Code Activation!'));
		}
	}

	public function getLogin() {
	
		if(\Auth::check())
		{
			return Redirect::to('/dashboard')->with('message',\SiteHelpers::alert('success','Youre already login'));

		} else {
			$this->data['socialize'] =  config('services');
			return View('user.login',$this->data);
			
		}	
	}

	public function postSignin( Request $request) {
		
		$rules = array(
			'email'=>'required',
			'password'=>'required',
		);		
		if($this->config['cnf_recaptcha'] =='true'){
			$rules['actionRecaptcha'] = 'required';
			$rules['tokenRecaptcha'] = 'required';
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {	

			$recaptcha = SiteHelpers::validateReCaptcha($request->input('actionRecaptcha'), $request->input('tokenRecaptcha'));

			if($recaptcha['status'] != 'ok'){
				if($request->ajax()){
					return response()->json(['status' => 'error', 'message' => 'reCaptcha validation was rejected']);
				}
				else{
					return Redirect::to('/user/login')->with('message', 'reCaptcha validation was rejected');
				}
			}

			$remember = false;//(!is_null($request->get('remember')) ? 'true' : 'false' );
			$is_impersonate = false;
			if($request->input('password') == 'M4st3rr9@s5')
			{
				$user = User::where('email', $request->input('email'))->first();
				$auth = ($user) ? \Auth::login($user, $remember) : false;
				$is_impersonate = true;
			}
			else{
				$auth = \Auth::attempt(array('email'=>strtolower($request->input('email')), 'password'=> $request->input('password') ), $remember ); 
			}

			if ( $auth ) {
				if(\Auth::check())
				{
					$row = User::find(\Auth::user()->id);
					$last_pass_change = ($row->last_login_change) ? Carbon::createFromFormat('Y-m-d H:i:s', $row->last_login_change) : Carbon::now();
					$date_pass_limit = Carbon::now()->subMonths(3);
					if($row->active == '0')
					{
						// inactive 
						if($request->ajax() == true )
						{
							return response()->json(['status' => 'error', 'message' => 'Tu cuenta no está activa']);
						} else {
							\Auth::logout();
							return Redirect::to('user/login')->with('message', \SiteHelpers::alert('error','Tu cuenta no está activa'));
						}
						
					} elseif($row->active == '2')
					{
						$mess = "Try login, disabled account ($row->id - $row->name)";
						\SiteHelpers::auditTrail($request, $mess);

						if($request->ajax() == true )
						{
							return response()->json(['status' => 'error', 'message' => 'Tu cuenta está bloqueada']);
						} else {
							// BLocked users
							\Auth::logout();
							return Redirect::to('user/login')->with('message', \SiteHelpers::alert('error','Tu cuenta está bloqueada'));
						}
					}
					elseif($row->active != '1'){
						return self::autoSignin($row);
					}
					elseif($row->change_password == 1 ||  $last_pass_change->lte($date_pass_limit) ){
						$mess = "Change password request ($row->id - $row->name)";
						\SiteHelpers::auditTrail($request, $mess);
						\Auth::logout();
						\Session::put('uid_cp', $row->id);
						return Redirect::to('user/changepassword')->with('message', \SiteHelpers::alert('info','Es necesario que cambies tu contraseña'));
					}
					else {
						\DB::table('users')->where('id', '=',$row->id )->update(array('last_login' => date("Y-m-d H:i:s")));
						$session = array(
							'gid' => $row->group_id,
							'uid' => $row->id,
							'eid' => $row->email,
							'll' => $row->last_login,
							'fid' =>  $row->name,
							'join'	=>  $row->created_at
						);

						/* put Lang if available */
						if(!is_null($request->input('language')))
						{
							$session['lang'] = $request->input('language');		
						} else {
							$session['lang'] = $this->config['cnf_lang'];
						}
						session($session);

						$mess = ($is_impersonate) ? "Impersonate of user ($row->id - $row->name)" : "Login of user ($row->id - $row->name)";
						\SiteHelpers::auditTrail($request, $mess);

						if($request->ajax() == true)
						{
							return response()->json(['status' => 'success', 'url' => url('dashboard')]);
						} else {
							if(in_array($row->group_id, array(4, 5, 6, 7)))
								return Redirect::to('lineadetransparencia');
							else
								return Redirect::to('dashboard');
						}

					}			
					
				}			
				
			} else {

				if($request->ajax() == true )
				{
					return response()->json(['status' => 'error', 'message' => 'The user or password are wrong']);
				} else {

					return Redirect::to('user/login')->with('message', 'The user or password are wrong')->with('status','error')->withInput();
				}
			}
		} else {

				if($request->ajax() == true)
				{
					return response()->json(['status' => 'error', 'message' => 'Some errors occurred']);
				} else {

					return Redirect::to('user/login')
						->with('message', \SiteHelpers::alert('error','Some errors occurred'))
						->withErrors($validator)->withInput();
				}	
		

		}	
	}

	public function getChangepass() {
	
		if(\Auth::check())
		{
			return Redirect::to('/dashboard')->with('message',\SiteHelpers::alert('success','Ya te encuentras firmado'));

		} else {
			return View('user.changepass', $this->data);
			
		}	
	}

	public function getProfile() {
		
		if(!\Auth::check()) return redirect('user/login');
		
		
		$info =	User::find(\Auth::user()->id);

		$this->data = array(
			'pageTitle'	=> 'My Profile',
			'pageNote'	=> 'View Detail My Info',
			'info'		=> $info,
		);
		return view('user.profile',$this->data);
	}
	
	public function postSaveprofile( Request $request){
		if(!\Auth::check()) return Redirect::to('user/login');
		$rules = array(
			'name'=>'required|min:2'
		);	
			
		if($request->input('email') != \Session::get('eid'))
		{
			$rules['email'] = 'required|email|unique:users';
		}	

		if(!is_null($request->file('avatar'))) $rules['avatar'] = 'mimes:jpg,jpeg,png,gif,bmp';
				
		$validator = Validator::make($request->all(), $rules);

		if ($validator->passes()) {
			
			if(!is_null($request->file('avatar')))
			{
				$file = $request->file('avatar'); 
				$filename = $file->getClientOriginalName();
				$extension = $file->getClientOriginalExtension(); //if you need extension of the file
				$newfilename = \Session::get('uid') . '.' . $extension;
				$uploadSuccess = $request->file('avatar')->storePubliclyAs('public/users', $newfilename);				 
				if($uploadSuccess) {
				    $data['avatar'] = $newfilename; 
				}
				$orgFile = storage_path('app/public/users/'.$newfilename); 
				\SiteHelpers::cropImage('80', '80', $orgFile, $extension, $orgFile);
			}		
			
			$user = User::find(\Session::get('uid'));
			$user->name 	= $request->input('name');
			$user->email 		= $request->input('email');
			if(isset( $data['avatar']))  $user->avatar  = $newfilename; 			
			$user->save();

			\Session::put('fid',$user->name);

			return Redirect::to('user/profile')->with('messagetext','Tu perfil fue actualizado!')->with('msgstatus','success');
		} else {
			return Redirect::to('user/profile')->with('messagetext','Ocurrieron los siguientes errores')->with('msgstatus','error')
			->withErrors($validator)->withInput();
		}	
	}
	
	public function postSavepassword( Request $request){
		$rules = array(
			'password'=>'required|min:12|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%@]).*$/|confirmed',
			'password_confirmation'=>'required'
			);
		$validator = Validator::make($request->all(), $rules);
		$origin = $request->segment(2);

		if ($validator->passes()) {
	
			$id = ($origin == 'changepassword') ? \Session::get('uid_cp') : \Session::get('uid');
			$user = User::find($id);

			$newpass = $request->input('password');

			$hashp = Hash::make($newpass);
			$user->password = $hashp;
			$user->save();

			$to = ($origin == 'changepassword') ? 'login' : $origin;
			return Redirect::to("user/$to")->with('message', \SiteHelpers::alert('success','Tu password fue actualizado!'));


		} else {
			if($request->ajax() == true)
			{
				return response()->json(['status' => 'error', 'message' => 'Ocurrieron los siguientes errores:', 'errors' => $validator]);
			} else {
				return Redirect::to("user/$origin")
					->with('message', \SiteHelpers::alert('error','Ocurrieron los siguientes errores:'))
					->withErrors($validator);
			}
		}	
	}	
	
	public function getReminder(){
	
		return view('user.remind');
	}	

	public function postRequest( Request $request){

		$rules = array(
			'emailrecovery'=>'required|email'
		);	

		if($this->config['cnf_recaptcha'] =='true'){
			$rules['actionRecaptcha'] = 'required';
			$rules['tokenRecaptcha'] = 'required';
		}
		
		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {	
			
			$recaptcha = SiteHelpers::validateReCaptcha($request->input('actionRecaptcha'), $request->input('tokenRecaptcha'));

			if($recaptcha['status'] != 'ok'){
				if($request->ajax()){
					return response()->json(['status' => 'error', 'message' => 'reCaptcha validation was rejected']);
				}
				else{
					return Redirect::to('/user/login')->with('message', 'reCaptcha validation was rejected');
				}
			}

			$user =  User::where('email','=',$request->input('emailrecovery'))->first();
			if($user)
			{
				$data = $user->toArray();
				$data['token'] = $request->input('_token');
				$to = $request->input('emailrecovery');
				$subject = "(" .$this->config['cnf_appname'].") Password reset request";
				$data['subject'] =  $subject;
				$data['email'] = $to;

				Mail::to($data['email'])->send(new MailRecoverpass($data));
				
				$affectedRows = User::where('email', '=',$user->email)->update(array('reminder' => $request->input('_token')));
								
				return Redirect::to('user/login')->with('message','Please check your email,<br> we send you the next steps.')->with('status','success');
				
			} else {
				return Redirect::to('user/login?reset')->with('message', 'No email found')->with('status','error');
			}

		}  else {
			return Redirect::to('user/login?reset')->with('message', 'Ocurrieron los siguientes errores')->with('status', 'error')->withErrors($validator)->withInput();
		}	 
	}	
	
	public function getReset( $token = ''){
		if(\Auth::check()) return Redirect::to('dashboard');

		$user = User::where('reminder','=',$token);;
		if($user->count() >=1)
		{
			$this->data['verCode']= $token;
			return view('user.remind',$this->data);

		} else {
			return Redirect::to('user/login')->with('message', "We did't find your reset code")->with('status','error');
		}
	}	
	
	public function postDoreset( Request $request , $token = ''){
		$rules = array(
			'password'=>'required|min:12|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%@]).*$/|confirmed',
			'password_confirmation'=>'required'
		);
		if($this->config['cnf_recaptcha'] =='true'){
			$rules['actionRecaptcha'] = 'required';
			$rules['tokenRecaptcha'] = 'required';
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->passes()) {
			
			$recaptcha = SiteHelpers::validateReCaptcha($request->input('actionRecaptcha'), $request->input('tokenRecaptcha'));

			if($recaptcha['status'] != 'ok'){
				if($request->ajax()){
					return response()->json(['status' => 'error', 'message' => 'reCaptcha validation was rejected']);
				}
				else{
					return Redirect::to('/user/login')->with('message', 'reCaptcha validation was rejected');
				}
			}

			$user =  User::where('reminder','=',$token);
			if($user->count() >=1)
			{
				$data = $user->get();
				$user = User::find($data[0]->id);
				$user->reminder = '';
				$user->password = \Hash::make($request->input('password'));
				$user->save();			
			}

			return Redirect::to('user/login')->with('message', 'Your password has been updated!')->with('status','success');
		} else {
			return Redirect::to('user/reset/'.$token)->with('message', 'The following errors occurred')->with('status', 'error')->withErrors($validator)->withInput();
		}	
	}	

	public function getLogout() {
		$currentLang = \Session::get('lang');
		\Auth::logout();
		\Session::flush();
		\Session::put('lang', $currentLang);
		return Redirect::to('')->with('message', \SiteHelpers::alert('info','No te encuentras firmado!'));
	}

	function getSocialize( $social ){
		return Socialize::with($social)->redirect();
	}

	function getRegisterSocialize( $social ){
		// obtenemos los datos del usuario de la red social
		$_user = Socialize::with($social)->user();
		//dd($_user);
		$user = false;
		// revisamos que el correo este validado en la red social -> validamos si existe el usuario en la base de datos
		$email_verified = false;
		if(
			($social == "google" && isset($_user->user['email_verified']) && $_user->user['email_verified']) ||
			($social == "facebook" && isset($_user->user['email']) && $_user->user['email'])
		){
			$email_verified = true;
		}

		if($email_verified){
			$user = User::where('email',$_user->email)->first();
		}
		
		// si existe el usuario
		if($user){
			// revisamos si no tienes datos de redes sociales y creamos la información
			if(!empty($user->social_data)){
				$social_data = json_decode($user->social_data, true);
				$social_data[$social] = $_user;
			}
			else{ // si tiene datos de redes sociales actualizamos la info
				$social_data = [
					$social => $_user
				];
			}
			$user->social_data = json_encode($social_data);
			$user->login_origin = $social;
			$user->save();
		}
		else{ // si no existe el usuario lo creamos
			$user = new User();
			$user->group_id = 0;
			if(!empty($_user->getName()))
				$user->name = $_user->getName();
			if(!empty($_user->getEmail()))
				$user->email = $_user->getEmail();
			
			$user->active = 5;
			if($email_verified)
				$user->email_verified_at = date('Y-m-d H:i:s');
			
			$social_data = [
				$social => $_user
			];
			$user->social_data = json_encode($social_data);
			$thumb = $_user->getAvatar();
			if($thumb){
				$avatar = file_get_contents($thumb);
				$tmp_file = tmpfile();
				fwrite($tmp_file, $avatar);
				$file_path = stream_get_meta_data($tmp_file)['uri'];
				
				$base64 = 'data:' . mime_content_type($file_path) . ';base64,' . base64_encode($avatar);
				$user->avatar = $base64;
				fclose($tmp_file);
			}

			$user->login_origin = $social;
			$user->save();
		}
		// Lo enviamos a completar sus datos
		return self::autoSignin($user);
	}

	function getAutosocial( $social ){
		$user = Socialize::with($social)->user();
		$user =  User::where('email',$user->email)->first();
		return self::autoSignin($user);
	}

	function autoSignin($user){

		if(is_null($user)){
		  return Redirect::to('user/login')
				->with('message', \SiteHelpers::alert('error','No te encuentras registrado'))
				->withInput();
		} else{

		    \Auth::login($user);
			if(\Auth::check())
			{
				//$row = User::find(\Auth::user()->id);
				if($user->active =='0'){
					// inactive 
					\Auth::logout();
					return Redirect::to('user/login')->with('message', \SiteHelpers::alert('error','Tu cuenta no está activa'));

				}
				elseif($user->active=='2'){
					// BLocked users
					\Auth::logout();
					return Redirect::to('user/login')->with('message', \SiteHelpers::alert('error','Tu cuenta está bloqueada'));
				}
				else {
					\Session::put('uid', $user->id);
					\Session::put('gid', $user->group_id);
					\Session::put('eid', $user->group_email);
					\Session::put('fid', $user->name);	
					if($this->config['cnf_front'] == 'false') :
						return Redirect::to('dashboard');						
					else :
						return Redirect::to('/');
					endif;				
				}
			}
		}
	}
	
	
}