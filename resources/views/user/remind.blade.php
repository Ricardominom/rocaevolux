@extends('layouts.default.login')

@section('content')
<section>
	<div class="container dfs-flex dfs-v-center dfs-h-left">
		<div class="login-content dfs-card">
			<div class="logo dfs-txt-center"><img src="/img/logo.png" alt="TribuMarket" width="120" height="120" /></div>

{!! Form::open(array('url' => 'user/doreset/'.$verCode, 'id' => 'recover-form', 'class'=>'form-input-round recaptcha')) !!}
	
	<h3 class="dfs-txt-center dfs-mv-20">{{ Lang::get('loginregistration.resetpassform_l_newpass') }}</h3>
	<br>
	<div class="messages c35-mb-10 {{ session('status') ?? '' }}">
		@if(Session::has('message') || !empty($errors->all()))
			{!! session('message') ? session('message') . '<br>' : '' !!}
			<ul class="list-nolist">
				@foreach($errors->all() as $error)
				<li>{{ $error }}</li>
				@endforeach
			</ul>
		@endif
	</div>
	<div class="form-g">
		<label for="signuppassword" class="">{{ Lang::get('loginregistration.regform_l_password') }}</label>
		<input name="password" id="signuppassword" placeholder="{{ Lang::get('loginregistration.regform_placeholder_password') }}" type="password" required>
	</div>

	<div class="form-g">
		<label for="signuprepassword" class="">{{ Lang::get('loginregistration.regform_l_repassword') }}</label>
		<input name="password_confirmation" id="signuprepassword" placeholder="{{ Lang::get('loginregistration.regform_placeholder_repassword') }}" type="password" required>
	</div>

	<div class="form-g dfs-flex dfs-v-center">
		<a href="{{ url('user/login') }}">{{ Lang::get('loginregistration.btn_login') }}</a>
		<button class="btn btn-light waves-effect waves-light" type="submit">{{ Lang::get('loginregistration.btn_continue') }}</button>
	</div>
	
{!! Form::close() !!}
	</div>
	</div>
</section>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined">

<link href="{{ asset('css/queries.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('css/effects.css') }}" rel="stylesheet" type="text/css">
<script src="{{ asset('js/effects.js') }}"></script>
<script src="{{ asset('js/plugins/jquery/jquery-3.6.0.min.js') }}"></script>
@php $recaptchakey = (strpos(request()->getHost(), 'dfsoft.mx') !== false) ? '6LdX3AskAAAAANWwZKCh2O0232RJhLUej8DcWOml' : '6Lc-7x0oAAAAAPoNINEuGb9jaDi0sMhK9wVESGBM'; @endphp
<script src="https://www.google.com/recaptcha/api.js?render={{ $recaptchakey }}"></script>
<script src="/js/login.js"></script>
{{ SiteHelpers::showNotification() }} 
@stop