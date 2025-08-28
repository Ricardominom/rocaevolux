@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('events?return='.$return) }}"> {{ $pageTitle }} </a></li>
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

			{!! Form::open(array('url'=>'events/save?return='.$return, 'class'=>'','files' => true)) !!}
				<div class="dfs-flex">
					<div class="c3">
						<fieldset>
							<legend> Event Info </legend>
							{!! Form::hidden('event_id', $row['event_id'] ?? '') !!}					
							<div class="form-g" >
								<label for="event_name" class=""> Event Name </label>
								<div class="col-md-6">
									<input type='text' name='event_name' id='event_name' value='{{ $row['event_name'] ?? '' }}' class='' /> 
								</div>
							</div>
							<div class="form-g" >
								<label for="event_image" class=""> Event Image </label>
								<div class="col-md-6">
									@if(isset($row['event_image']) && !empty($row['event_image']))
									<img src="{{ asset($row['event_image']) }}" width="300" height="auto" class=" responsive dfs-mb-20" />
									@endif
									<input type='file' name='event_image' id='event_image' class='inputfile' />
								</div>
							</div>
							<div class="form-g" >
								<label for="event_date" class=""> Event date order </label>
								<div class="col-md-6">
									<input type="date" name="event_date" id="event_date" value="{{ $row['event_date'] ?? '' }}" min="{!! date('Y-m-d', strtotime('-1 month')) !!}" />
								</div>
							</div>
							<div class="form-g" >
								<label for="meta_description" class=""> Meta Description </label>
								<div class="col-md-6">
									<textarea name='meta_description' rows='5' id='meta_description'>{{ $row['meta_description'] ?? '' }}</textarea>
								</div>
							</div>
							<div class="form-g" >
								<label for="meta_kewords" class=""> Meta Kewords </label>
								<div class="col-md-6">
									<textarea name='meta_kewords' rows='5' id='meta_kewords'>{{ $row['meta_kewords'] ?? '' }}</textarea>
								</div>
							</div>
							{!! Form::hidden('created_at', $row['created_at'] ?? '') !!}
							{!! Form::hidden('updated_at', $row['updated_at'] ?? '') !!}
						</fieldset>
					</div>
					<div class="item-grow1">
						<fieldset>
							<legend> Description</legend>
							<div class="form-g" >
								<label for="event_date_location" class=""> Event date and location </label>
								<div class="col-md-6">
									<textarea name='event_date_location' rows='5' id='editor' class='editor' >{{ $row['event_date_location'] ?? '' }}</textarea> 
								</div>
							</div>
							<div class="form-g" >
								<label for="Event Text" class=""> Event Note </label>
								<div class="col-md-6">
									<textarea name='event_text' rows='35' id='editor' class='editor' >{{ $row['event_text'] ?? '' }}</textarea> 
								</div>
							</div>
						</fieldset>
					</div>
				</div>
				<div class="action-buttons dfs-mt-30">
					<div class="field">
						<button type="submit" name="submit" class="btn btn-primary"> {{ Lang::get('core.sb_save') }}</button>
						<button type="button" onclick="location.href='{{ URL::to('events?return='.$return) }}'" class="btn btn-danger"> {{ Lang::get('core.sb_cancel') }} </button>
					</div>
				</div>
			{!! Form::close() !!}
		</div>
	</div>
</div>	
@stop
@section('posjs')
<script src="https://cdn.tiny.cloud/1/v0o4pemmofj4zn1nvdk7zt7b9zvb6si3rnwnjqsxa91q4818/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
<script type="text/javascript">
	tinymce.init({
		selector: '.editor',
		plugins: 'visualblocks fullscreen lists link image imagetools code',
		visualblocks_default_state: true,
		end_container_on_empty_block: true,
		content_style: 'body { font-size:12px }',
		content_css: '/css/layout.css,/css/site.css',
		relative_urls : false,
		remove_script_host : true,
		document_base_url : 'https://rocatileusa.dfsoft.mx/',
		allow_html_in_named_anchor: true,
		cleanup_on_startup: false,
		trim_span_elements: false,
		verify_html: false,
		cleanup: false,
		convert_urls: false,
		menubar: 'custom',
		toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | code fullscreen'
    });
</script>
@endsection