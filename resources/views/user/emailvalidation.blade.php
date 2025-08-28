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
                    @if($row->email)
                    <h3>Te enviamos un correo electrónico para activar tu cuenta, por favor revisa tu mail y da clíc en la liga</h3>
                    @else
					{!! Form::open(array('url'=>'user/registeremail', 'class'=>'form-input-round recaptcha', 'id'=>'registerform', 'no-validate' => 'true')) !!}
						<p class="dfs-pr-50">Tu cuenta no tiene un correo asociado o no diste permisos para leerlo, te pedimos que registres un correo electrónico válido, y te enviaremos un código para activar la cuenta.</p>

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

						<div class="row">
							
							<div class="c2">
								<label for="signupemail" class="titulo dfs-pb-10">{{ Lang::get('loginregistration.regform_l_email') }}</label>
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

						<div>
							<button type="submit" id="register-email" class="btn btn-primary">{{ Lang::get('loginregistration.btn_continue') }}</button>
						</div>

					{!! Form::close() !!}
                    @endif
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