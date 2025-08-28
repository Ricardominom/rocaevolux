@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> Module <small>Configuration</small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Home</a></li>
			<li><a href="{{ url('dfsoft/module') }}"> Module</a></li>
			<li class="active">Form Design </li>
			<li class="active">{{ $row->module_title }}</li>
		</ol>
	</div>

	<div class="content">
	
		@if(Session::has('message')) {{ Session::get('message') }} @endif
		@include('dfsoft.module.tab',array('active'=>'form','type'=> 'addon'))

		<ul class="dfs-tabs dfs-fl dfs-ml-10">
			<li><a href="{{ URL::to('dfsoft/module/form/'.$module_name)}}">Configuración Forma </a></li>
			<li><a href="{{ URL::to('dfsoft/module/subform/'.$module_name)}}">Sub Forma </a></li>
			<li class="active" ><a href="{{ URL::to('dfsoft/module/formdesign/'.$module_name)}}">Distribución de la Forma</a></li>
		</ul>

		<div class="dfs-card dfs-clear">
			<h4 class='dfs-mt-0'> &rsaquo; {{ $row->module_title }} : Diseño de forma </small></h4>	
			<code>
				<p class="alert alert-success"> <strong>Tip!</strong> Arrastra los campos para reordenar y distribuir </p>
			</code>
 			{!! Form::open(array('url'=>'dfsoft/module/formdesign/'.$module_name,'id'=>'doReorder', 'class'=>'form-vertical','parsley-validate'=>'','novalidate'=>' ')) !!}
 
			<fieldset>
				<legend>Configuración</legend>
				<div class='dfs-flex'>
					<div class="form-g dfs-mt-0 dfs-mb-0">
						<label> Numero de bloques: </label>
						<div class='field'>
							<select class="form-control"  required name="column" style="width:200px;" onchange="location.href='?block='+this.value">
							<?php for($i=1 ; $i<5;$i++) {?>	
									<option value="<?php echo $i;?>" <?php if($form_column == $i) echo 'selected';?> ><?php echo $i;?> Block </option>	
							<?php  } ?>	
							</select>
						</div>
					</div>

					<div class="form-g dfs-mt-0 dfs-mb-0">
						<label> Display Form As: </label>
						<div class="field">
							<input type="radio" name="format" id="format_grid" value="grid" @if($format == 'grid') checked @endif /> <label for='format_grid'>Grid</label>
							<input type="radio" name="format" id="format_tab" value="tab" @if($format == 'tab') checked @endif /> <label for='format_tab'>Tab</label>
						</div>
					</div>

					<div class="form-g dfs-mt-0 dfs-mb-0">
						<label> Form Layout: </label>
						<div class="field">
							<input type="radio" name="display" id="display_h" value="horizontal" @if($display == 'horizontal') checked @endif /> <label for='display_h'>Normal</label>
							<input type="radio" name="display" id="display_v" value="vertical" @if($display == 'vertical') checked @endif /> <label for='display_v'>Vertical</label>
						</div>
					</div>
				</div>
				<div class="action-buttons">
					<input type="hidden" name="reordering" id="reordering" value="" />
					<input type="hidden" name="module_id" value="{{ $row->module_id }}" />
					<button type="button" class="btn btn-primary" id="saveLayout"> Guardar Layout </button>
				</div>
			</fieldset>
 
			<div style="margin-bottom:20px; clear:both; border-bottom:dashed 1px #ddd; padding:5px;"></div>
			
			<div id="FormLayout" class="dfs-flex dfs-h-between">
				@for($i=0; $i < $form_column; $i++)
				<div class="column left item-grow1">
					<div class="form-g">
						<label for="ipt" class=" "> Block Title <?php echo $i+1; ?></label>
						<input type="type" name="title[]" required placeholder="Titulo bloque" value="{{ $title[$i] ?? '' }}" />
					</div>  
					
					<ul class="sort-list dfs-dragdrop-list">
					<?php foreach($forms as $rows){
						if($rows['form_group'] == $i || ($i == 0 && empty($rows['form_group']) )) {
							echo '<li id="'.$rows['field'].'"> '.$rows['label'].' </li>';
						}
					}?>
					</ul>
				</div>
				@endfor
			</div>
		</div>
		{!! Form::close() !!}
	</div>
</div>
@stop
@section('posjs')
<script type='text/javascript' src='{{ asset('js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.js') }}?_t={{ time() }}'></script>
<link href="{{ asset('js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.css') }}?_t={{ time() }}" rel="stylesheet" type="text/css">
<script>
$(document).ready(function() {
	$('#saveLayout').click(function(){
		val = getItems('#FormLayout');
		//console.log(val);
		$('#reordering').val(val);
		$('#doReorder').submit();
	});
	
	$('.dfs-dragdrop-list').dfsDragdrop({});
});

function getItems(exampleNr)
{
	var columns = [];

	$(exampleNr + ' ul.sort-list').each(function(idx){
		let _elems = [];
		let _col = $(this);
		_col.children().each(function(_idx){
			_elems.push($(this).attr('id'));
		});
		columns.push(_elems.join(','));
	});

	return columns.join('|');
}


</script>
<style>




/*
	Example specifics
------------------------------------------------------------------- */

/* Layout */

/* Sortable items */
.column{
	border: 1px solid #eaeaea;
}
.sort-list {
	background-color: #fff; border: 1px solid #ddd;
	list-style: none;
	margin: 0;
	min-height: 60px;
	padding: 10px;
	height: calc(100% - 119px);
}
.sort-list li {
	background-color: #fafafa;
	border: 1px solid #ddd;
	display: block;
	margin-bottom: 5px;
	padding: 5px 20px;
}

/* Containment area */

#containment {
	background-color: #FFA;
	height: 230px;
}


/* Item placeholder (visual helper) */

.placeholder {
	background-color: #ddd;
	border: 1px dashed #666;
	height: 58px;
	margin-bottom: 5px;
}
</style>
@endsection