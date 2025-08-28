@extends('layouts.default.sitemaster')

@isset($pageTitle)
@section('pageTitle', $pageTitle)
@endisset

@isset($pageMetadesc)
@section('pageMetadesc', $pageMetadesc)
@endisset

@isset($pageMetakey)
@section('pageMetakey', $pageMetakey)
@endisset


@section('precss')
@isset($precss)
	@foreach($precss as $css)
	<link href="{{ $css }}" rel="stylesheet">
	@endforeach
@endisset
@endsection

@section('content')

<section id="registration">
	<div class="container">
		<div class="dfs-card dfs-card-shadow dfs-bg-alternate">
			<div class="dfs-flex">
				<div class="c2">
					{!! Form::open(array('url'=>'user/create', 'class'=>'form-input-round recaptcha', 'id'=>'registerform', 'no-validate' => 'true')) !!}
						<h3>{{ Lang::get('loginregistration.regform_title') }}</h3>
						<p>Entra con tu cuenta de Facebook o Google</p>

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

						@if($socialize['google']['client_id'] !='' || $socialize['facebook']['client_id'] !='')
						<div class="row">
							<div class="text-center dfs-mb-10">
								<div class="social">
									@if($socialize['facebook']['client_id'] !='') 
									<a href="{{ URL::to('/auth/redirect/facebook')}}" class="btn btn-social dfs-mt-10" title="Entrar con Facebook"><span>Entrar con </span><img src="/img/facebook_icon.png" width="24px" height="24px" alt="icono Facebook" /> </a> &nbsp;
									@endif
									@if($socialize['google']['client_id'] !='') 
									<a href="{{ URL::to('/auth/redirect/google')}}" class="btn btn-social dfs-mt-10" title="Entrar con Google"><span>Entrar con </span><img src="/img/google_icon.svg" width="24px" height="24px" alt="icono Google" /></a>
									@endif
								</div>
							</div>
						</div>
						@endif
						
						<p>O llena tus datos y sigue los pasos para completar tu registro.</p>

						<div class="row">
							<div class="c2">
								<label for="signupname" class="titulo">{{ Lang::get('loginregistration.regform_l_name') }}</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">
										<svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="user-astronaut" class="svg-inline--fa fa-user-astronaut fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
											<path fill="currentColor" d="M64 224h13.5c24.7 56.5 80.9 96 146.5 96s121.8-39.5 146.5-96H384c8.8 0 16-7.2 16-16v-96c0-8.8-7.2-16-16-16h-13.5C345.8 39.5 289.6 0 224 0S102.2 39.5 77.5 96H64c-8.8 0-16 7.2-16 16v96c0 8.8 7.2 16 16 16zm40-88c0-22.1 21.5-40 48-40h144c26.5 0 48 17.9 48 40v24c0 53-43 96-96 96h-48c-53 0-96-43-96-96v-24zm72 72l12-36 36-12-36-12-12-36-12 36-36 12 36 12 12 36zm151.6 113.4C297.7 340.7 262.2 352 224 352s-73.7-11.3-103.6-30.6C52.9 328.5 0 385 0 454.4v9.6c0 26.5 21.5 48 48 48h80v-64c0-17.7 14.3-32 32-32h128c17.7 0 32 14.3 32 32v64h80c26.5 0 48-21.5 48-48v-9.6c0-69.4-52.9-125.9-120.4-133zM272 448c-8.8 0-16 7.2-16 16s7.2 16 16 16 16-7.2 16-16-7.2-16-16-16zm-96 0c-8.8 0-16 7.2-16 16v48h32v-48c0-8.8-7.2-16-16-16z"></path>
										</svg>
										</span>
									</div>
									<input name="name" id="signupname" value="{{ old('name') }}" placeholder="{{ Lang::get('loginregistration.regform_placeholder_name') }}" type="text" class="form-control" required>
									<div class="invalid-feedback">
										Este campo es requerido
									</div>
								</div>
							</div>
							<div class="c2">
								<label for="signupemail" class="titulo">{{ Lang::get('loginregistration.regform_l_email') }}</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="envelope" class="svg-inline--fa fa-envelope fa-w-16 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
												<path fill="currentColor" d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path>
											</svg>
										</span>
									</div>
									<input name="email" id="signupemail" value="{{ old('email') }}" placeholder="{{ Lang::get('loginregistration.regform_placeholder_email') }}" type="email" class="form-control" required>
									<div class="invalid-feedback">
										Este campo es requerido y debe ser un email válido
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="c2">
								<label for="signuppassword" class="titulo">{{ Lang::get('loginregistration.regform_l_password') }}</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="lock" class="svg-inline--fa fa-lock fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
												<path fill="currentColor" d="M400 224h-24v-72C376 68.2 307.8 0 224 0S72 68.2 72 152v72H48c-26.5 0-48 21.5-48 48v192c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V272c0-26.5-21.5-48-48-48zm-104 0H152v-72c0-39.7 32.3-72 72-72s72 32.3 72 72v72z"></path>
											</svg>
										</span>
									</div>
									<input name="password" id="signuppassword" placeholder="{{ Lang::get('loginregistration.regform_placeholder_password') }}" type="password" class="form-control" required>
									<div class="invalid-feedback">
										Este campo es requerido
									</div>
								</div>
							</div>

							<div class="c2">
								<label for="signuprepassword" class="titulo">{{ Lang::get('loginregistration.regform_l_repassword') }}</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="lock" class="svg-inline--fa fa-lock fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
												<path fill="currentColor" d="M400 224h-24v-72C376 68.2 307.8 0 224 0S72 68.2 72 152v72H48c-26.5 0-48 21.5-48 48v192c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V272c0-26.5-21.5-48-48-48zm-104 0H152v-72c0-39.7 32.3-72 72-72s72 32.3 72 72v72z"></path>
											</svg>
										</span>
									</div>
									<input name="password_confirmation" id="signuprepassword" placeholder="{{ Lang::get('loginregistration.regform_placeholder_repassword') }}" type="password" class="form-control" required>
									<div class="invalid-feedback">
										La confirmación debe ser igual a la contraseña
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="c2">
								<label for="signupphone" class="titulo">{{ Lang::get('loginregistration.regform_l_phone') }}</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">
										<svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="mobile" class="svg-inline--fa fa-mobile fa-w-10 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
											<path fill="currentColor" d="M272 0H48C21.5 0 0 21.5 0 48v416c0 26.5 21.5 48 48 48h224c26.5 0 48-21.5 48-48V48c0-26.5-21.5-48-48-48zM160 480c-17.7 0-32-14.3-32-32s14.3-32 32-32 32 14.3 32 32-14.3 32-32 32z"></path>
										</svg>
										</span>
									</div>
									<input name="phone" id="signupphone" value="{{ old('phone') }}" placeholder="{{ Lang::get('loginregistration.regform_placeholder_phone') }}" type="tel" class="form-control" required>
									<div class="invalid-feedback">
										Este campo es requerido
									</div>
								</div>
							</div>
							<div class="c2">
								<label for="newsletter" class="titulo">{{ Lang::get('loginregistration.regform_newsletter') }}</label>
								<div class="input-group dfs-pt-10">
									<input name="newsletter" id="newsletter" value="si" type="checkbox" class="autowidth" @if(old('newsletter') == 'si') checked @endif />
									
									<label class="input-group-text" for="newsletter">{{ Lang::get('loginregistration.regform_placeholder_newsletter') }}</label>
									<div class="invalid-feedback">
										Este campo es requerido
									</div>
								</div>
							</div>
						</div>

						

						<div class="dfs-mt-20">
							<button class="btn btn-primary">{{ Lang::get('loginregistration.btn_continue') }}</button>
						</div>

					{!! Form::close() !!}
				</div>
				<div class="c2"></div>
			</div>
		</div>
	</div>
</section>
@endsection

@section('poscss')
@isset($poscss)
	@foreach($poscss as $css)
	<link href="{{ $css }}" rel="stylesheet">
	@endforeach
@endisset
@endsection

@section('posjs')
	<script src="/js/plugins/jquery/jquery-3.6.0.min.js"></script>
	<link href="/js/plugins/dfs-toast/dfs-toast-1.0.0.css" rel="stylesheet" />
	<script src="/js/plugins/dfs-toast/dfs-toast-1.0.0.js"></script>
	@php $recaptchakey = (strpos(request()->getHost(), 'dfsoft.mx') !== false) ? '6LdX3AskAAAAANWwZKCh2O0232RJhLUej8DcWOml' : '6Lc-7x0oAAAAAPoNINEuGb9jaDi0sMhK9wVESGBM'; @endphp
	<script src="https://www.google.com/recaptcha/api.js?render={{ $recaptchakey }}"></script>
	<script src="/js/register.js?_t=20230915"></script>
@isset($posjs)
	@foreach($posjs as $js)
	<script src="{{ $js }}"></script>
	@endforeach
@endisset
@endsection