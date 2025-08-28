@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('catalogs?return='.$return) }}"> {{ $pageTitle }} </a></li>
			<li class="active"> Editar / Crear </li>
		</ol>
	</div>

	<div class="content dfs-clear">

		<ul class="dfs-tabs tools dfs-fl">
			<li><a href="{{ url($pageModule.'?return='.$return) }}" title="{{ Lang::get('core.btn_back') }}" ><span class="material-icons-outlined">arrow_back_ios</span></a> </li>
		</ul>

		@if(Session::get('gid') == 1)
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

			{!! Form::open(array('url'=>'/catalogs/save?return='.$return,'files' => true)) !!}
				<div class="dfs-flex">
					<div class="c2">
						<fieldset>
							<legend> Catalog Info</legend>
							{!! Form::hidden('catalog_id', $row['catalog_id'] ?? '') !!}
							<div class="form-g">
								<label for="catalog_title" class=""> Catalog Title </label>
								<div class="col-md-6">
									<input type='text' name='catalog_title' id='catalog_title' value='{{ $row['catalog_title'] ?? '' }}' class='' /> 
								</div>
							</div>
							<div class="form-g">
								<label for="catalog_category" class=""> Catalog Category </label>
								<div class="col-md-6">
									<select name='catalog_category' rows='5' id='catalog_category' class='select2' >
										@foreach($categories as $cat) <option value="{{ $cat }}">{{ $cat }}</option> @endforeach
									</select> 
								</div> 
							</div> 					
							<div class="form-g">
								<label for="Catalog Status" class=""> Catalog Status </label>
								<div class="col-md-6">
									<label><input type='radio' name='catalog_status' value ='visible'  @if(isset($row['catalog_status']) && $row['catalog_status'] == 'visible') checked="checked" @endif class='minimal-red' > Visible </label>
									<label><input type='radio' name='catalog_status' value ='disabled'  @if(isset($row['catalog_status']) && $row['catalog_status'] == 'disabled') checked="checked" @endif class='minimal-red' > Disabled</label>
								</div> 
							</div>
						</fieldset>
					</div>
					<div class="c2">
						<fieldset>
							<legend> Catalog File</legend>
							<div class="form-g">
								<label for="catalog_image" class=""> Catalog Image </label>
								<div>
									@if(isset($row['catalog_image']) && !empty($row['catalog_image']))
									<img src="{{ asset($row['catalog_image']) }}" width="300" height="auto" class=" responsive dfs-mb-20" />
									@endif
									<input type='file' name='catalog_image' id='catalog_image' class='@if(isset($row['catalog_image']) && $row['catalog_image'] =='') class='required' @endif' /> 
								</div>
							</div> 					
							<div class="form-g">
								<label for="catalog_file" class=""> Catalog File </label>
								<div>
									<input type='file' name='catalog_file' id='catalog_file' class='inputfile  @if(isset($row['catalog_file']) && $row['catalog_file'] =='') class='required' @endif '  />
									@if(isset($row['catalog_file']) && !empty($row['catalog_file']))<a href="{{ $row['catalog_file'] }}" class="modal" data-dfs-title="File Preview" data-dfs-file-type="pdf" ><img src="/img/file-pdf-regular.svg" width="15" height="auto" alt="icon pdf" /> {{ $row['catalog_file'] ?? '' }}</a>@endif
								 <div>
							</div>
						</fieldset>
					</div>
				</div>
				
				<div class="action-buttons dfs-mt-30">
					<div class="field">
						<button type="submit" name="submit" class="btn btn-primary"> {{ Lang::get('core.sb_save') }}</button>
						<button type="button" onclick="location.href='{{ URL::to('catalogs?return='.$return) }}'" class="btn btn-danger"> {{ Lang::get('core.sb_cancel') }} </button>
					</div>
				</div>
			{!! Form::close() !!}
		</div>
	</div>
</div>	
@stop
@section('posjs')
<script type="text/javascript">
$(document).ready(function() { 
	
	
});
</script>
@endsection