@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('{class}?return='.$return) }}"> {{ $pageTitle }} </a></li>
			<li class="active"> Detalle </li>
		</ol>
	</div>

	<div class="content dfs-clear"> 

		<ul class="dfs-tabs tools dfs-fl">
			<li><a href="{{ url('{class}?return='.$return) }}" title="{{ Lang::get('core.btn_back') }}" ><span class="material-icons-outlined">arrow_back_ios</span></a> </li>
			@if($access['is_add'] == 1)
			<li><a href="{{ url('{class}/update/'.$id.'?return='.$return) }}" title="{{ Lang::get('core.btn_edit') }}" ><span class="material-icons-outlined">mode_edit_outline</span></a> </li>
			@endif
		</ul>

		@if(Session::get('gid') == 1)
		<ul class="dfs-tabs tools dfs-fr">
			<li><a href="{{ URL::to('dfsoft/module/config/'.$pageModule) }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif

		<div class="dfs-card dfs-clear">
			<div class="card-content">
				{form_view}
			</div>
			{masterdetailview}
		</div>
	</div>
</div>
	  
@stop