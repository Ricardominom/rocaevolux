@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('{class}?return='.$return) }}"> {{ $pageTitle }} </a></li>
			<li class="active"> Editar / Crear </li>
		</ol>
	</div>

	<div class="content dfs-clear">

		<ul class="dfs-tabs tools dfs-fl">
			<li><a href="{{ url($pageModule.'?return='.$return) }}" title="{{ Lang::get('core.btn_back') }}" ><span class="material-icons-outlined">arrow_back_ios</span></a> </li>
		</ul>

		@if(Session::get('gid') == 1)
		<ul class="dfs-tabs tools dfs-fr">
			<li><a href="{{ URL::to('dfsoft/module/config/'.$pageModule) }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif

		<div class="dfs-card dfs-clear">
			@if(!empty($errors->all()))
			<ul class="parsley-error-list">
				@foreach($errors->all() as $error)
				<li>{{ $error }}</li>
				@endforeach
			</ul>
			@endif

			{!! Form::open(array('url'=>'{class}/save?return='.$return, 'class'=>'form-{form_display}','files' => true)) !!}
				{form_entry}
				{masterdetailform}
				<div class="action-buttons dfs-mt-30">
					<div class="field">
						<button type="submit" name="apply" class="btn btn-success"> {{ Lang::get('core.sb_apply') }}</button>
						<button type="submit" name="submit" class="btn btn-primary"> {{ Lang::get('core.sb_save') }}</button>
						<button type="button" onclick="location.href='{{ URL::to('{class}?return='.$return) }}'" class="btn btn-danger"> {{ Lang::get('core.sb_cancel') }} </button>
					</div>
				</div>
			{!! Form::close() !!}
		</div>
	</div>
</div>	
@stop
@section('posjs')
<script type="text/javascript">
$(document).ready(function() { 
	{masterdetailjs}
	{form_javascript}
});
</script>
@endsection