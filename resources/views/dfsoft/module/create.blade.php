@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class="page-title">{{ $pageTitle }}<small> {{ $pageNote }} </small> </h1>
		<!-- /.page title -->
		<!-- .breadcrumb -->
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('dfsoft/module') }}"> Módulos</a></li>
			<li class="active">Crear</li>
		</ol>
		<!-- /.breadcrumb -->
	</div>

	<div class="content">
		<ul class="parsley-error-list">
			@foreach($errors->all() as $error)
			<li>{{ $error }}</li>@endforeach
		</ul>

		<div class="dfs-card dfs-clear">
			{!! Form::open(array('url'=>'dfsoft/module/create/', 'class'=>'form-horizontal', 'parsley-validate'=>'','novalidate'=>'')) !!}

				<div class="form-g">
					<label for='module_title'> {{ Lang::get('core.fr_modtitle') }} </label>
					<div class="field">	
						{!! Form::text('module_title', null, array('class'=>'form-control input-sm', 'placeholder'=>'Titulo del modulo', 'required'=>'true', 'id' => 'module_title')) !!}
					</div>
				</div>
	
				<div class="form-g ">
					<label for='module_note'> {{ Lang::get('core.fr_modnote') }}  </label>
					<div class="field">	
						{!! Form::text('module_note', null, array('class'=>'form-control input-sm', 'placeholder'=>'Descripción', 'id' => 'module_note')) !!}
					</div>
				</div>

				<div class="form-g ">
					<label>Tipo:</label>
						@foreach($cruds as $kc => $crud)
						<div class="field">	
							<input type="radio" name="module_template" id="module_template_{{$kc}}" value="{{ $crud->type }}" checked="checked" />
							<label for='module_template_{{$kc}}'> {{ $crud->name }} </label>
							<small> {{ $crud->note }} </small>
						</div>
						@endforeach
				</div>

				<div class="form-g ">
					<label for='module_name'> Class Controller </label>
					<div class="field">	
						{!! Form::text('module_name', null, array('class'=>'form-control input-sm', 'placeholder'=>'Nombre del Modulo / Controlador', 'required'=>'true', 'id' => 'module_name')) !!}
					</div>
				</div>

				<div class="form-g">
					<label> {{ Lang::get('core.fr_modtable') }}  </label>
					<div class="field">	
						<select name="module_db" id="module_db" class="form-control input-sm" required>
							@foreach($tables as $table)
							<option value="{{ $table }}">{{ $table }}</option>
							@endforeach
						</select>
					</div>
				</div>
					
				<div class="form-g ">
					<label> Autor </label>
					<div class="field">	
						{!! Form::text('module_author', null, array('class'=>'form-control input-sm', 'placeholder'=>'Autor')) !!}
					</div>
				</div>

				<input type="hidden" name="creation" value="auto"/> 
		
				<div class="action-buttons">
					<div class="field">	
						<button type="submit" class="btn btn-primary "><i class="icon-checkmark-circle2"></i>  {{ Lang::get('core.sb_submit') }}</button>
						<a href="{{ url('dfsoft/module')}}" class="btn btn-warning"> <i class="icon-backward"></i> Cancel </a>
					</div>
				</div>

			{!! Form::close() !!}
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
	});
</script>
@stop
