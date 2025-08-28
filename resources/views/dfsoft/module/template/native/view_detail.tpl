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

			<div class="card-content" >
				<!-- Nav tabs -->
				<ul class="dfs-tabs dfs-switch-tabs" data-target-tabs='tabs-container-view'>
					<li class="active"><a href="#home"><b>{{ $pageTitle }} : </b> Detalle </a></li>
					@foreach($subgrid as $sub)
					<li><a href="#{{ str_replace(" ","_",$sub['title']) }}"><b>{{ $pageTitle }}</b> : {{ $sub['title'] }}</a></li>
					@endforeach
				</ul>

				<!-- Tab panes -->
				<div id='tabs-container-view' class="tab-content">
					<div role="tabpanel" class="tab-pane active" id="home">
						<table class="table table-striped table-bordered" >
							<tbody>	
								{form_view}
							</tbody>	
						</table>  
					</div>
					@foreach($subgrid as $sub)
					<div role="tabpanel" class="tab-pane" id="{{ str_replace(" ","_",$sub['title']) }}"></div>
					@endforeach
				</div>
			</div>
		</div>
	</div>
</div>
@stop
@section('posjs')
<script type="text/javascript">
	$(function(){
		<?php for($i=0 ; $i<count($subgrid); $i++)  :?>
			$('#{{ str_replace(" ","_",$subgrid[$i]['title']) }}').load('{{ url("{class}/lookup/".implode("-",$subgrid["$i"])."-".$id)}}')
		<?php endfor;?>
	})
</script>
@endsection