@extends('layouts.default.login')
@section('content')

<section class="@if(strpos($_SERVER['HTTP_USER_AGENT'], 'Firefox') !== false) firefox @endif">
	<div class="container dfs-flex dfs-v-center dfs-h-left">
		<div class="login-content dfs-card">
			<div class="logo dfs-txt-center"><a href="/"><img src="/img/logo.png" alt="TribuMarket" width="120" height="120" /></a></div>

				@if($socialize['google']['client_id'] !='' || $socialize['facebook']['client_id'] !='')
				<div class="dfs-txt-center dfs-mt-10">
					@if($socialize['facebook']['client_id'] !='') 
					<a href="{{ URL::to('/auth/redirect/facebook')}}" class="btn btn-social dfs-mt-10" title="Entrar con Facebook"><span>Entrar con </span><img src="/img/facebook_icon.png" width="24px" height="24px" alt="icono Facebook" /> </a>
					@endif
					@if($socialize['google']['client_id'] !='')
					<a href="{{ URL::to('/auth/redirect/google')}}" class="btn btn-social dfs-mt-10" title="Entrar con Google"><span>Entrar con </span><img src="/img/google_icon.svg" width="24px" height="24px" alt="icono Google" /></a>
					@endif
				</div>
				@endif

			{!! Form::open(array('id' => 'login-form', 'url'=> 'user/signin', 'class'=>'form-login recaptcha','autocomplete'=>'off')) !!} 

				<div class="messages dfs-mv-10 {{ session('status') ?? '' }}">
					@if(Session::has('message') || !empty($errors->all()))
						{!! session('message') ? session('message') . '<br>' : '' !!}
						<ul class="list-nolist">
							@foreach($errors->all() as $error)
							<li>{{ $error }}</li>
							@endforeach
						</ul>
					@endif
				</div>
				<div class="form-g dfs-mt-30">
					<label>Email <sup>*</sup></label>
					<input type="email" id="login-email" name="email" placeholder="{{ Lang::get('core.email') }}" value="{{ old('email') }}" class="top-field" autocomplete="false" required/>
				</div>
				<div class="form-g">
					<label>Password<sup class="error">*</sup></label>
					<input type="password" id="login-password" name="password" placeholder="{{ Lang::get('core.password') }}" class="bottom-field" autocomplete="false" required/>
				</div>

				<div class="form-g dfs-txt-center dfs-mt-30">
					<button type="submit" class="full btn btn-light">Login</button>
				</div>
				<div class="form-g dfs-mt-30 dfs-txt-center">
					<a href="#forgetpassword" class="forgetpassword">Forgot your password?</a>
				</div>				

				@if(config('dfsoft.cnf_regist') =='true')
				<div class="form-g">
					<div class="dfs-mt-40 dfs-txt-center">
						<p>Don't have an account? &nbsp;<a href="{{ url('user/register') }}" class="text-primary m-l-5"><b> Create an account </b></a></p>
					</div>
				</div>
				@endif


			{{ Form::close() }}

			{!! Form::open(array('url'=> 'user/request', 'class'=>'form-input-round recaptcha dfs-mt-20','id' => 'recover-form', 'autocomplete'=>'off', 'style' => 'display:none;')) !!} 
			
				<div class="form-g ">
					<div class="col-xs-12">
						<h3 class="titulo dfs-txt-center">Change your password</h3>
						<p class="dfs-txt-center">Enter your email and you will receive instructions.</p>
					</div>
				</div>
				<div class="form-g ">
					<input type="email" name="emailrecovery" id="emailrecovery" placeholder="Write your email" autocomplete="false" required />
				</div>
				<div class="form-g dfs-txt-center dfs-mt-30">
				<a href="#regresar" class="showlogin">Back</a> &nbsp; <button class="full btn btn-light" type="submit">Continue</button>
				</div>
			{{ Form::close() }}

		</div>
	</div>
</section>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined">

<link href="{{ asset('css/queries.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('css/effects.css') }}" rel="stylesheet" type="text/css">
<script src="{{ asset('js/effects.js') }}"></script>
<script src="{{ asset('js/plugins/jquery/jquery-3.6.0.min.js') }}"></script>
<link href="{{ asset('js/plugins/dfs-toast/dfs-toast-1.0.0.css') }}" rel="stylesheet" type="text/css">
<script src="{{ asset('js/plugins/dfs-toast/dfs-toast-1.0.0.js') }}"></script>
@php $recaptchakey = (strpos(request()->getHost(), 'dfsoft.mx') !== false) ? '6LdX3AskAAAAANWwZKCh2O0232RJhLUej8DcWOml' : '6Lc-7x0oAAAAAPoNINEuGb9jaDi0sMhK9wVESGBM'; @endphp
<script src="https://www.google.com/recaptcha/api.js?render={{ $recaptchakey }}"></script>
<script src="/js/login.js?_t=20230915"></script>
{{ SiteHelpers::showNotification() }} 
@stop