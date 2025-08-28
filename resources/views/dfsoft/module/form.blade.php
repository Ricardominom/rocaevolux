@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small>{{ $row->module_title }}</small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li><a href="{{ url('dfsoft/module') }}"> Módulos</a></li>
			<li class="active">Forma </li>
			<li class="active">{{ $row->module_title }}</li>
		</ol>
	</div>

	<div class="content">
		@if(Session::has('message')) {{ Session::get('message') }} @endif
		@include('dfsoft.module.tab',array('active'=>'form','type'=>$type))

		<ul class="dfs-tabs dfs-fl dfs-ml-10">
			<li class="active" ><a href="{{ URL::to('dfsoft/module/form/'.$module_name)}}">Configuración Forma </a></li>
			<li><a href="{{ URL::to('dfsoft/module/subform/'.$module_name)}}">Sub Forma </a></li>
			<li><a href="{{ URL::to('dfsoft/module/formdesign/'.$module_name)}}">Distribución de la Forma</a></li>
		</ul>

		<div class="dfs-card dfs-clear">
			{!! Form::open(array('url'=>'dfsoft/module/saveform/'.$module_name, 'class'=>'form-horizontal','id'=>'fForm')) !!}
				<h4 class='dfs-mt-0'> &rsaquo; {{ $row->module_title }} <small>: Editor de Forma ( Configuración ) </small></h4>
				<div class="card-content">
					<table id="table">
						<thead>
							<tr>
								<th>No</th>
								<th>Campo</th>
								<th width="70"> Restring</th>
								<th>Titulo </th>
								<th>Tipo </th>
								<th><span class="material-icons-outlined">visibility</span></th>								
								<th>Requerido</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>	
						<?php usort($forms, "SiteHelpers::_sort"); ?>
						<?php $i=0; foreach($forms as $rows){
							$id = ++$i;
						?>
							<tr id='r_{{ $rows['field'] }}'>
								<td class="index">{{ $id }}</td>
								<td>{{ $rows['field'] }}</td>
								<td>
									<input type="text" name="limited[{{ $id }}]" value="{{ $rows['limited'] ?? '' }}" />
								</td>
								<td>
									<input type="text" name="label[{{ $id }}]" value="{{ $rows['label'] }}" />
								</td>
								<td>
									{{ $rows['type'] }} <input type="hidden" name="type[{{ $id }}]" value="{{ $rows['type'] }}" />
								</td>
								<td>
									<input type="checkbox" name="view[{{ $id }}]" value="1"  class="minimal-red" @if($rows['view'] == 1) checked="checked" @endif />
								</td>
								<td>
									<select name="required[{{ $id }}]" id="required" style="width:150px;" >
										<option value="0" @if($rows['required'] == 1) selected="selected" @endif>NA</option>
										@foreach($reqType as $item=>$val)
										<option value="{{ $item }}" @if($rows['required'] == $item) selected="selected" @endif>{{ $val }}</option>@endforeach
									</select>
								</td>
								<td>
									<a href="javascript:void(0)" class="editForm" role="button"  
									onclick="DfsoftModal('{{ URL::to('dfsoft/module/editform/'.$row->module_id.'?field='.$rows['field'].'&alias='.$rows['alias']) }}','Editar Campo: {{ $rows['field'] }}')">
									<span class="material-icons-outlined">tune</span></a>
			
									<input type="hidden" name="alias[{{ $id }}]" value="{{ $rows['alias'] }}" />
									<input type="hidden" name="field[{{ $id }}]" value="{{ $rows['field'] }}" />	
									<input type="hidden" name="form_group[{{ $id }}]" value="{{ $rows['form_group'] }}" />	
									<input type="hidden" name="sortlist[{{ $id }}]" class="reorder" value="{{ $rows['sortlist'] }}" />		
									<input type="hidden" name="opt_type[{{ $id }}]" value="{{ $rows['option']['opt_type'] }}" />
									<input type="hidden" name="lookup_query[{{ $id }}]" value="{{ $rows['option']['lookup_query'] }}" />
									<input type="hidden" name="lookup_table[{{ $id }}]" value="{{ $rows['option']['lookup_table'] }}" />
									<input type="hidden" name="lookup_key[{{ $id }}]" value="{{ $rows['option']['lookup_key'] }}" />
									<input type="hidden" name="lookup_value[{{ $id }}]" value="{{ $rows['option']['lookup_value'] }}" />
									<input type="hidden" name="is_dependency[{{ $id }}]" value="{{ $rows['option']['is_dependency'] }}" />
									<input type="hidden" name="lookup_dependency_key[{{ $id }}]" value="{{ $rows['option']['lookup_dependency_key'] }}" />
									<input type="hidden" name="path_to_upload[{{ $id }}]" value="{{ $rows['option']['path_to_upload'] }}" />
									<input type="hidden" name="upload_type[{{ $id }}]" value="{{ $rows['option']['upload_type'] }}" />
									<input type="hidden" name="resize_width[{{ $id }}]" value="{{ $rows['option']['resize_width'] ?? '' }}" />
									<input type="hidden" name="resize_height[{{ $id }}]" value="{{ $rows['option']['resize_height'] ?? '' }}" />
									<input type="hidden" name="extend_class[{{ $id }}]" value="{{ $rows['option']['resize_height'] ?? '' }}" />
									<input type="hidden" name="tooltip[{{ $id }}]" value="{{ $rows['option']['tooltip'] ?? '' }}" />
									<input type="hidden" name="attribute[{{ $id }}]" value="{{ $rows['option']['attribute'] ?? '' }}" />
									<input type="hidden" name="extend_class[{{ $id }}]" value="{{ $rows['option']['extend_class'] ?? '' }}" />
									<input type="hidden" name="select_multiple[{{ $id }}]" value="{{ $rows['option']['select_multiple'] ?? '' }}" />
									<input type="hidden" name="image_multiple[{{ $id }}]" value="{{ $rows['option']['image_multiple'] ?? '' }}" />
								</td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
				</div>

				<button type="submit" class="dfs-fr"> Guardar Cambios </button>
				<input type="hidden" name="module_id" value="{{ $row->module_id }}" />
				<div class='dfs-clear'></div>
			{!! Form::close() !!}
		</div>
	</div>
</div>
@stop
@section('posjs')
<script type='text/javascript' src='{{ asset('js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.js') }}?_t={{ time() }}'></script>
<link href="{{ asset('js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.css') }}?_t={{ time() }}" rel="stylesheet" type="text/css">
<script>
	$(function(){
		$('#table tbody').dfsDragdrop({onComplete: reorderRows});
	})

function reorderRows(){
	$('tbody tr').each(function(_idx){
		let _id = _idx + 1;
		let _tr = $(this);
		_tr.find('.index').text(_id);
		_tr.find('.reorder').val(_id);
	})
}

</script>
@endsection