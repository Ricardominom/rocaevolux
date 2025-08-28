@extends('layouts.app')
@section('content')

<div class="container">
    <div>
		<h1 class='page-title'> {{ $pageTitle }} <small>{{ $row->module_title }}</small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li><a href="{{ url('dfsoft/module') }}"> Módulos</a></li>
			<li class="active">Permisos </li>
			<li class="active">{{ $row->module_title }}</li>
		</ol>
	</div>

	<div class="content">
		@if(Session::has('message')) {{ Session::get('message') }} @endif
		@include('dfsoft.module.tab', array('active'=>'permission','type'=>$type))

		<div class="dfs-card dfs-clear">
			{!! Form::open(array('url'=>'dfsoft/module/savepermission/'.$module_name, 'class'=>'form-horizontal' ,'id'=>'fPermission')) !!}
					
				<h4 class='dfs-mt-0'> &rsaquo; {{ $row->module_title }} <small>: Permisos (Configura acceso por perfil) </small></h4>
				<div class="card-content">
					<table id="table">
						<thead>
							<tr>
								<th width="20">No</th>
								<th> Grupo / Perfil </th>
								@foreach($tasks as $item => $val)
								<th> {{ $val }} </th>
								@endforeach
							</tr>
						</thead>
						<tbody>	
							@foreach($access as $kg => $gp)
							<tr>
								<td width="20">{{ $kg }} <input type="hidden" name="group_id[]" value="{{ $gp['group_id'] }}" /></td>
								<td >{{ $gp['group_name'] }} </td>
								@foreach($tasks as $item => $val)
								<td >
									<input name="{{ $item }}[{{ $gp['group_id'] }}]" class="c{{$gp['group_id']}} minimal-red" type="checkbox" value="1" 
									@if($gp[$item] == 1) checked="checked" @endif />
								</td>
								@endforeach
							</tr>  
							@endforeach
						</tbody>
					</table>
					<code>
						<h5>Please Read !</h5>
						<ol> 
							<li> If you want users <strong>only</strong> able to access they own records , then <strong>Global</strong> must be <code>uncheck</code> </li>
							<li> When you using this feature , Database table must have <strong><code>entry_by</code></strong> field </li>
						</ol>
					</code>
					<button type="submit" class="btn btn-success"> Guardar cambios </button>
					<input name="module_id" type="hidden" id="module_id" value="{{ $row->module_id }}" />
				</div>
			{!! Form::close() !!}
		</div>
	</div>
</div>
@stop
@section('posjs')
<script>
	$(function(){
	
		$(".checkAll").click(function() {
			var cblist = $(this).attr('rel');
			var cblist = $(cblist);
			if($(this).is(":checked"))
			{				
				cblist.prop("checked", !cblist.is(":checked"));
			} else {	
				cblist.removeAttr("checked");
			}	
			
		});

	})
</script> 
@endsection