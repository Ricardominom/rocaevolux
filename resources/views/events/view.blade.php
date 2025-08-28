@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('events?return='.$return) }}"> {{ $pageTitle }} </a></li>
			<li class="active"> Detalle </li>
		</ol>
	</div>

	<div class="content dfs-clear"> 

		<ul class="dfs-tabs tools dfs-fl">
			<li><a href="{{ url('events?return='.$return) }}" title="{{ Lang::get('core.btn_back') }}" ><span class="material-icons-outlined">arrow_back_ios</span></a> </li>
			@if($access['is_add'] == 1)
			<li><a href="{{ url('events/update/'.$id.'?return='.$return) }}" title="{{ Lang::get('core.btn_edit') }}" ><span class="material-icons-outlined">mode_edit_outline</span></a> </li>
			@endif
		</ul>

		@if(Session::get('gid') == 1)
		<ul class="dfs-tabs tools dfs-fr">
			<li><a href="{{ URL::to('dfsoft/module/config/'.$pageModule) }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif

		<div class="dfs-card dfs-clear">
			<div class="card-content">
				<table>
					<tr>
						<td>
							<label>Event Name</label>
							{{ $row->event_name }}
						</td>
					</tr>
				
					<tr>
						<td>@if(!empty($row->event_image)) <img src="{{ $row->event_image }}" alt="{{ $row->event_name }}" class="responsive" />@endif</td>
					</tr>
				
					<tr>
						<td>{!! $row->event_date_location !!} </td>
					</tr>
				
					<tr>
						<td>{!! $row->event_text !!} </td>
					</tr>
				</table>
				
			</div>
			
		</div>
	</div>
</div>
	  
@stop