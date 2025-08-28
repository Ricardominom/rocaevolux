@extends('layouts.app')
@section('content')
<div class="container">

	<div>
		<h1 class="page-title"> {{ $pageTitle }} </h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li class="active"><a href="{{ url('dfsoft/module') }}"> Módulos</a></li>
		</ol>
	</div>

	<div class="content">

		<ul class="dfs-tabs tools dfs-fl" >
			<li><a href="{{ url('dfsoft/module/create') }}" title="Crear un nuevo modulo"><span class="material-icons-outlined">add_circle_outline</span> Nuevo Módulo</a></li>
			<li><a href="#installmodule" id="installmodule" title="{{ Lang::get('core.btn_remove') }}"><span class="material-icons-outlined">backup</span> {{ Lang::get('core.fr_installmodule') }}</a></li>
			<li><a href="{{ url('dfsoft/module/package') }}" title="Exportar Modulo"><span class="material-icons-outlined">file_download</span> {{ Lang::get('core.btn_backup') }}</a></li>
		</ul>

		<div class="p-sm m-b unziped" style=" display:none; padding: 5px 5px 30px ; margin-bottom:10px;">
			{!! Form::open(array('url'=>'dfsoft/module/install/', 'class'=>'breadcrumb-search', 'files' => true , 'parsley-validate'=>'','novalidate'=>' ')) !!}
				<h3>Select File ( Module zip installer ) </h3>
				<p><input type="file" name="installer" required style="float:left;"><button type="submit" class="btn btn-primary btn-sm" style="float:left;"  ><i class=" icon-arrow-up-circle "></i> Instalar</button></p>
			{!! Form::close() !!}
			<div class="clr" style="clear: both;"></div>
		</div>

		<div class="dfs-card dfs-clear">
			<div class="card-content">
				@if(count($rowData) >=1)
				{!! Form::open(array('url' => 'dfsoft/module/package#', 'class' => 'form-horizontal' ,'ID' => 'DfsoftTable' )) !!}
					<table>
						<thead>
							<tr>
								<th>{{ Lang::get('core.th_acction') }}</th>
								<th><input type="checkbox" class="checkall" /></th>
								<th>{{ Lang::get('core.th_module') }}</th>
								<th>{{ Lang::get('core.th_type') }}</th>
								<th>{{ Lang::get('core.th_controller') }}</th>
								<th>{{ Lang::get('core.th_table') }}</th>
								<th>{{ Lang::get('core.th_creation_date') }}</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($rowData as $row)
							<tr>		
								<td>
									<ul class='list-nolist'>
										<li><a href="{{ URL::to('dfsoft/module/config/'.$row->module_name)}}"> &raquo; {{ Lang::get('core.btn_edit') }}</a></li>
										@if($row->module_type != 'core')
										<li><a href="{{ URL::to($row->module_name)}}"> &raquo; {{ Lang::get('core.btn_view') }} </a></li>
										<li><a href="{{ URL::to('dfsoft/module/duplicate/'.$row->module_id )}}" onclick="DfsoftModal(this.href,'Duplicate/Clone Module'); return false;" > &raquo; {{ Lang::get('core.btn_clone') }} </a></li>
										<li><a href="javascript://ajax" onclick="DfsoftConfirmDelete('{{ URL::to('dfsoft/module/destroy/'.$row->module_id)}}')"> &raquo; {{ Lang::get('core.btn_remove') }}</a></li>
										<li><a href="{{ URL::to('dfsoft/module/rebuild/'.$row->module_id )}}"> &raquo; {{ Lang::get('core.btn_rebuild') }}</a></li>
										@endif
									</ul>
								</td>
								<td>
								<input type="checkbox" class="ids" name="id[]" value="{{ $row->module_id }}" /> </td>
								<td>{{ $row->module_title }} </td>
								<td>{{ $row->module_type }} </td>
								<td>{{ $row->module_name }} </td>

								<td>{{ $row->module_db }} </td>
								<td>{{ $row->module_created }} </td>
							</tr>
							@endforeach	
						</tbody>		
					</table>
				{!! Form::close() !!}
				@else
				<p class="text-center" style="padding:50px 0;">{{ Lang::get('core.norecord') }} 
					<br /><br />
					<a href="{{ URL::to('dfsoft/module/create')}}" class="btn btn-success"> {{ Lang::get('core.fr_createmodule') }} </a>
 				</p>
				@endif
			</div>
		</div>
	</div>
</div>
@stop
@section('posjs')
	<script>
		$(function(){
			$('#installmodule').on('click', function(e){
				e.preventDefault();
				$('.unziped').toggle();
			});

			$('.post_url').click(function(e){
				e.preventDefault();
				if( ( $('.ids',$('#DfsoftTable')).is(':checked') )==false ){
					alert( $(this).attr('data-title') + " not selected");
					return false;
				}
				$('#DfsoftTable').attr({'action' : $(this).attr('href') }).submit();
			});
		});
	</script>
@endsection