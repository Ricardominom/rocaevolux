@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('catalogosgenerales?return='.$return) }}"> {{ $pageTitle }} </a></li>
			<li class="active"> Editar / Crear </li>
		</ol>
	</div>

	<div class="content dfs-clear">

		<ul class="dfs-tabs tools dfs-fl">
			<li><a href="{{ url($pageModule.'?return='.$return) }}" title="{{ Lang::get('core.btn_back') }}" ><span class="material-icons-outlined">arrow_back_ios</span></a> </li>
		</ul>

		@if(Session::get('gid') == 'superadmin')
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

			{!! Form::open(array('url'=>'catalogosgenerales/save?return='.$return, 'class'=>'form-horizontal','id' => 'formCatalogo')) !!}
				<input type="hidden" name="_id" id="_id" value="{{ $row['_id'] ?? '' }}" />
				<div class="dfs-flex">
					<div class="c2">
						<fieldset>
							<legend>Catálogo</legend>
							<div class="form-g  " >
								<label for="nombreCatalogo"> Nombre </label>
								<div class="field">
									<input  type='text' name='nombreCatalogo' id='nombreCatalogo' value='{{ $row['nombreCatalogo'] ?? '' }}'   class='' />
								</div>
							</div>
						</fieldset>
					</div>
					<div class="c2">
						<fieldset>
							<legend>Opciones</legend>
							{!! Form::hidden('opciones', (isset($row['opciones'])) ? json_encode($row['opciones']) : '') !!}
							<div class="form-g  " >
								<label for="nombreOpcion"> Opción </label>
								<div class="field">
								<input  type='text' name='valorOpcion' id='valorOpcion' value='' placeholder="Valor" class='' style='display: inline-block; width: 40%' />
								<input  type='text' name='nombreOpcion' id='nombreOpcion' value='' placeholder="Texto Opción" class='' style='display: inline-block; width: 45%'/>
								</div>
							</div>
							<hr />
							<div id="list-opciones" style="height: calc(100vh - 480px); overflow-y: auto;" class="scrollbar-styled list-options"></div>
						</fieldset>
					</div>
				</div>
				
				<div class="action-buttons dfs-mt-30">
					<div class="field">
						<button type="submit" name="submit" class="btn btn-primary"> {{ Lang::get('core.sb_save') }}</button>
						<button type="button" onclick="location.href='{{ URL::to('catalogosgenerales?return='.$return) }}'" class="btn btn-danger"> {{ Lang::get('core.sb_cancel') }} </button>
					</div>
				</div>
			{!! Form::close() !!}
		</div>
	</div>
</div>	
@stop
@section('posjs')
<link href="/js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.css" rel="stylesheet"></link>
<script type="text/javascript" src="/js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.js"></script>
<script type="text/javascript">
var _opciones = [];
let _opcionid = '';
function initOpciones(){
	_valOpciones = $('input[name="opciones"]').val();
	if(_valOpciones){
		_opciones = JSON.parse(_valOpciones);
		buildList();
	}
}

function refreshList(){
	let _newOpciones = [];
	$('#list-opciones>*').each(function(idx){
		let _opt = $(this).children('span').text().trim();
		let _id = $(this).data('optionId');
		_newOpciones.push({id: _id, text: _opt});
	});
	_opciones = _newOpciones;
	buildList();
}

function buildList(){
	$('#list-opciones').html('');
	_key = 0;
	for (const _opt of _opciones) {
		++_key;
		let _elem = `<div class='dfs_dragdrop_elem' id='elem_dd_${_key}' draggable='true' data-option-id='${_opt.id}'><span>${_opt.text}</span> <a class='material-icons-outlined deletecat dfs-fr' href='#delete'>remove_circle_outline</a></div>`;
		$('#list-opciones').append(_elem);
	}

	$('#list-opciones').dfsDragdrop({});
}

$(document).ready(function() { 
	$('#formCatalogo').on('submit', function(e){
		e.preventDefault();
		if($('#nombreCatalogo').val()){
			if($('#valorOpcion').val() || $('#nombreOpcion').val()){
				_opcion = $('#nombreOpcion').val();
				_val = $('#valorOpcion').val();
				_val = (_val) ? _val : _opcion;
				if(_opcionid){
					$('#' + _opcionid).data('optionId', _val);
					$('#' + _opcionid + ' span').text(_opcion);
					refreshList();
				}
				else{
					_opciones.push({id: _val, text: _opcion});
				}
				$('input[name="opciones"]').val(JSON.stringify(_opciones));
			}
			else{
				refreshList();
				$('input[name="opciones"]').val(JSON.stringify(_opciones));
			}


			$.ajax({
				method: 'post',
				url: $(this).attr('action'),
				data: $(this).serialize(),
				headers:{
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			})
			.done(function(resp) {
				if(resp._id){
					$('#valorOpcion').val('');
					$('#nombreOpcion').val('');
					_opcionid = '';
					$('#_id').val(resp._id);
					notyMessage(resp.message);
					buildList();
				}
			})
			.fail(function(err){
				notyMessageError(err.message);
			});
		}
		else{
			notyMessageError('Por favor llena la información del catálogo');
		}
	});

	$('#list-opciones').on('dblclick', 'div.dfs_dragdrop_elem', function(e){
		//console.log(e.target.nodeName);
		if(e.target.nodeName.toLowerCase() == 'span'){
			_opcionid = e.target.parentNode.id;
		}
		else{
			_opcionid = e.target.id;
		}
		//console.log(_opcionid);
		if(_opcionid != ''){
			$('#nombreOpcion').val($('#' + _opcionid + ' span').text().trim());
			$('#valorOpcion').val($('#' + _opcionid).data('optionId'));
		}
	});

	$('#list-opciones').on('dblclick', 'a.deletecat', function(e){
		e.preventDefault();
		e.stopPropagation();
		if(confirm('¿Confirma que quieres borrar esta categoría?')){
			//console.log(e.target.parentNode.id);
			e.target.parentNode.remove();
			$('#formCatalogo').trigger('submit');
		}
	});

	initOpciones();
});

</script>
@endsection