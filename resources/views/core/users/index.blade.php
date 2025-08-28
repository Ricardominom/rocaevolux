@extends('layouts.app')
@section('content')
<div class="container">
	<div>
		<h1 class="page-title"> {{ Lang::get('core.m_users') }}</h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li><a href="{{ url('core/users') }}">  {{ Lang::get('core.m_users') }}</a></li>
			<li class="active">Todos</li>
		</ol>
	</div>

	<div class="content">

		<ul class="dfs-tabs tools dfs-fl">
			@if($access['is_add'] ==1)
			<li><a href="{{ URL::to('core/users/update') }}" title="{{ Lang::get('core.btn_create') }}"><span class="material-icons-outlined">add_circle_outline</span></a></li>
			@endif
			@if($access['is_remove'] ==1)
			<li><a href="javascript://ajax" onclick="DfsoftDelete();" title="{{ Lang::get('core.btn_remove') }}"><span class="material-icons-outlined">remove_circle</span></a></li>
			@endif
			<li><a href="#selectall" title="Select all" class="checkall"><span class="material-icons-outlined">done_all</span></a></li>
			<li><a href="#impersonate" title="Select all" class="impersonate"><span class="material-icons-outlined">supervisor_account</span></a></li>
		</ul>
		@if(Session::get('gid') == 'superadmin')
		<ul class="dfs-tabs tools dfs-fr">
			@if($access['is_excel'] ==1)
			<li><a href="{{ URL::to('core/users/download') }}" title="{{ Lang::get('core.btn_download') }}"><span class="material-icons-outlined">download</span></a></li>
			@endif
			<li><a href="{{ URL::to('dfsoft/module/config/users') }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif

		<div class="dfs-card dfs-clear">
			<div class="card-content">
			{!! Form::open(array('url'=>'core/users/delete/', 'class'=>'form-horizontal' ,'id' =>'DfsoftTable' )) !!}
			<table>
				<thead>
					<tr>
						<th><input type="checkbox" class="checkall" /></th>
						@foreach ($tableGrid as $t) @if($t['view'] =='1')
						<th>{{ $t['label'] }}</th>
						@endif @endforeach
						<th class="dfs-txt-right">{{ Lang::get('core.btn_action') }}</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($rowData as $row)
						<tr>
							<td width="50"><input type="checkbox" class="ids" name="ids[]" value="{{ $row->id }}" />  </td>
							@foreach ($tableGrid as $field) @if($field['view'] =='1')
							<td>
							@if($field['field'] == 'avatar')
							<?php if( file_exists( './uploads/users/'.$row->avatar) && $row->avatar !='') { ?>
							<a href="{{ asset('uploads/users').'/'.$row->avatar }}" class="previewImage">
								<img src="{{ URL::to('uploads/users').'/'.$row->avatar }} " border="0" width="40" class="img-circle" />
							</a>
							<?php  } else { ?> 
							<img alt="" src="https://www.gravatar.com/avatar/{{ md5($row->email) }}" width="40" class="img-circle" />
							<?php } ?>					 				 
							@elseif($field['field'] =='active')
								@if($row->active ==1)
								<lable class="label label-success">Activo</label>
								@elseif($row->active ==2)
								<lable class="label label-danger">Bloqueadp</label>
								@else
								<lable class="label label-warning">Inactivo</label>
								@endif
							@else	
								{!! SiteHelpers::formatRows($row->{$field['field']},$field ,$row ) !!}		
							@endif						 
							</td>
							@endif @endforeach
							<td class="dfs-txt-center">
								<ul class="dfs-tools">
									@if($access['is_edit'] ==1)
									<li><a href="{{ URL::to('core/users/update/'.$row->id.'?return='.$return) }}" title="{{ Lang::get('core.btn_edit') }}"><span class="material-icons-outlined">mode_edit_outline</span></a></li>
									@endif
								</ul>
							</td>
						</tr>
					@endforeach
				</tbody>
			</table>
			<input type="hidden" name="md" value="" />
			{!! Form::close() !!}
			</div>
		</div>
		@include('footer')
	</div>
</div>
@stop
@section('posjs')
<script>
$(document).ready(function(){
	$('.do-quick-search').click(function(){
		$('#DfsoftTable').attr('action','{{ URL::to("core/users/multisearch")}}');
		$('#DfsoftTable').submit();
	});

	$('.impersonate').on('click', function(e){
		e.preventDefault();
		let _id = $('input:checked').val();
		if(_id){
			//console.log('_id', _id);
			window.location = '/impersonate/' + _id;
		}
		else{
			notyMessageError('No has seleccionado un usuario');
		}
	})
});	
</script>
@endsection