@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('specialorderprogram?return='.$return) }}"> {{ $pageTitle }} </a></li>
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

			{!! Form::open(array('url'=>'specialorderprogram/save?return='.$return, 'class'=>'form-horizontal','files' => true)) !!}
				<div class="">
					<div class="card-box shadow-upover">
						<fieldset>
							<legend> Special Order Program</legend>
							<input type='hidden' name='program_id' id='program_id' value='{{ $row['program_id'] ?? '' }}' />
							<div class="dfs-flex">
								<div>
									<div class="dfs-card-shadow dfs-ml-20 dfs-mt-20" style="max-width: 264px; width: 264px;">
										<a href="/filemanager/getmodal" class="modal selPhotoProd selModalFilemanager dfs-flex dfs-v-center" data-dfs-title="Select an image" data-dfs-filemanager-success="selectFileProduct" style="min-height: 300px; background-repeat: no-repeat; background-size: cover; background-position: center; background-image: url({{ $row['product_photo'] ?? '' }})"><span>Upload or select your picture</span></a>
										<input  type='text' name='product_name' id='product_name' value='{{ $row['product_name'] ?? '' }}' placeholder="Product Name" /> 
										<input  type='hidden' name='product_photo' id='product_photo' value='{{ $row['product_photo'] ?? '' }}' /> 
										<div class="form-g  ">
											<div class="field">
												<input type="radio" name="status" value="published" class="minimal-red" @if((isset($row['status']) && $row['status'] == 'published') || !isset($row['status']) ) checked="checked" @endif> Published 
												<input type="radio" name="status" value="draft" class="minimal-red" @if(isset($row['status']) && $row['status']== 'draft') checked="checked" @endif> Draft 
											</div>
										</div>
									</div>
								</div>
								<div class="item-grow1">
									<label class="dfs-mb-10" style="display: block"><b>Categories</b></label>
									<ul class="list-nolist dfs-flex dfs-h-left">
										<li><label><input type="radio" name="product_category" value="all" @if(isset($row['product_category']) && $row['product_category'] == 'all') checked @endif style="vertical-align: text-bottom;" /> All</label></li>
										<li><label><input type="radio" name="product_category" value="dune" @if(isset($row['product_category']) && $row['product_category'] == 'dune') checked @endif style="vertical-align: text-bottom;" /> Dune</label></li>
										<li><label><input type="radio" name="product_category" value="ad" @if(isset($row['product_category']) && $row['product_category'] == 'ad') checked @endif style="vertical-align: text-bottom;" /> Architects & Designers</label></li>
									</ul>
								</div>
							</div>				
							
							<div class="form-g">
								<label>Detail slider</label>
								<div class="row bg-grey">
									<ul class="dfs-flex list-nolist list-inline" id="sliderPreview">
										@if(isset($row['product_slider']) && !empty($row['product_slider']))
											@foreach(json_decode($row['product_slider']) as $slider)
											<li style="background-image: url({{ $slider }});">
												<a href="#removeSlide" class="removeSlide dfs-fr"><span class="material-icons-outlined">highlight_off</span></a>
											</li>
											@endforeach
										@endif
									</ul>
									<a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager dfs-pt-40" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageSlider" style="min-height: 45px;"><span>Select slider image</span></a>
								</div>
								{!! Form::hidden('product_slider', $row['product_slider'] ?? '') !!}					
							</div>
							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='tiles_catalog_title' id='tiles_catalog_title' value='{{ $row['tiles_catalog_title'] ?? '' }}' placeholder="Tiles Catalog Title" /> 
								</div>
							</div>
							
							<div class="form-g">
								<div class="dfs-flex dfs-h-left dfs-v-center dfs-mb-20">
									<label>Tiles Catalog <a href="#addTile" class="addTile"><span class="material-icons-outlined">control_point</span></a></label>
									<div class="dfs-flex dfs-v-center dfs-h-left">
										<label><input type="radio" name="tiles_catalog_cols" id="tiles_catalogs_cols2" value="2" @if(isset($row['tiles_catalog_cols']) && $row['tiles_catalog_cols'] == '2') checked @endif/> <svg width="25" height="20">
											<g transform="translate(3,2)">
												<rect class="bar" x="0" width="3" y="0" height="15"></rect>
												<rect class="bar" x="5" width="3" y="0" height="14"></rect>
											</g>
										</svg></label>
										<label><input type="radio" name="tiles_catalog_cols" id="tiles_catalogs_cols3" value="3" @if(isset($row['tiles_catalog_cols']) && $row['tiles_catalog_cols'] == '3') checked @endif/> <svg width="25" height="20">
											<g transform="translate(3,2)">
												<rect class="bar" x="0" width="3" y="0" height="15"></rect>
												<rect class="bar" x="5" width="3" y="0" height="14"></rect>
												<rect class="bar" x="10" width="3" y="0" height="13"></rect>
											</g>
										</svg></label>
										<label><input type="radio" name="tiles_catalog_cols" id="tiles_catalogs_cols4" value="4" @if(empty($row['tiles_catalog_cols']) || is_null($row['tiles_catalog_cols']) || $row['tiles_catalog_cols'] == '4') checked @endif /> <svg width="25" height="20">
											<g transform="translate(3,2)">
												<rect class="bar" x="0" width="3" y="0" height="15"></rect>
												<rect class="bar" x="5" width="3" y="0" height="14"></rect>
												<rect class="bar" x="10" width="3" y="0" height="13"></rect>
												<rect class="bar" x="15" width="3" y="0" height="11"></rect>
											</g>
										</svg></label>
									</div>

								</div>
								<div class="listTiles dfs-flex grid dfs-h-left">
									@if(isset($row['tiles_catalog_content']) && !empty($row['tiles_catalog_content']))
										@foreach(json_decode($row['tiles_catalog_content']) as $tile)
										<div class="dfs-card-shadow c{{ $row['tiles_catalog_cols'] ?? '4' }}">
											<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeTile" class="removeTile"><span class="material-icons-outlined">highlight_off</span></a></div>
											<a href="/filemanager/getmodal" class="modal tilePhoto selModalFilemanager dfs-flex dfs-v-center" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageTileType">
												<img src="{{ $tile->tile_product_photo }}" width="auto" height="auto" class="responsive" style="width: 100%; height: auto; max-heght: 300px;" />
											</a>
											<input  type='text' name='tile_product_name[]' value='{{ $tile->tile_product_name }}' placeholder="Tile Name" />
											<textarea name="tile_product_desc[]" rows="3" placeholder="Tile Description">{{ $tile->tile_product_desc }}</textarea>
											<input  type='hidden' name='tile_product_photo[]' value='{{ $tile->tile_product_photo }}' />
										</div>
										@endforeach
									@else
										<div class="dfs-card-shadow c4">
											<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeTile" class="removeTile"><span class="material-icons-outlined">highlight_off</span></a></div>
											<a href="/filemanager/getmodal" class="modal tilePhoto selModalFilemanager dfs-flex dfs-v-center" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageTileType" style="min-height: 200px; background-repeat: no-repeat; background-size: cover; background-position: center;"><span>Upload or select tile image</span></a>
											<input  type='text' name='tile_product_name[]' value='' placeholder="Tile Name" />
											<textarea name="tile_product_desc[]" rows="3" placeholder="Tile Description"></textarea>
											<input  type='hidden' name='tile_product_photo[]' value='' />
										</div>
									@endif
								</div>
								{!! Form::hidden('tiles_catalog_content', $row['tiles_catalog_content'] ?? '') !!}					
							</div>
							<div class="form-g">
								<textarea name="product_info_content" id="product_info_content" rows="10" class="editor">{{ $row['product_info_content'] ?? '' }}</textarea>
							</div>
							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='tech_specs_title' id='tech_specs_title' value='{{ $row['tech_specs_title'] ?? 'Technical Specifications' }}' placeholder="Tech Specs Title" /> 
								</div>
								<label class="dfs-mv-10">Files list <a href="#addSpec" class="addFile" data-dfs-target="listSpecs"><span class="material-icons-outlined">control_point</span></a></label>
								<div id="listSpecs" class="linkList" data-dfs-field="tech_specs_content">
									@if(isset($row['tech_specs_content']) && !empty($row['tech_specs_content']))
										@foreach(json_decode($row['tech_specs_content']) as $file)
									<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
										<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
										<input  type='text' name='listSpecs_link_title[]' class="c3" value='{{ $file->file_title ?? '' }}' placeholder="Text or Title" />
										<span class="c3">{{ $file->file_url ?? '' }}</span>
										<input  type='hidden' name='listSpecs_link_url[]' value='{{ $file->file_url ?? '' }}' />
									</div>
										@endforeach
									@else
									<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
										<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
										<input  type='text' name='listSpecs_link_title[]' class="c3" value='' placeholder="Text or Title" />
										<span class="c3"></span>
										<input  type='hidden' name='listSpecs_link_url[]' value='' />
									</div>
									@endif
								</div>
								{!! Form::hidden('tech_specs_content', $row['tech_specs_content'] ?? '') !!}					
							</div>
							
							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='project_title' id='project_title' value='{{ $row['project_title'] ?? 'Projects' }}' placeholder="Project Title" /> 
								</div>
								<label>Projects showroom <a href="#addProject" class="addProject"><span class="material-icons-outlined">control_point</span></a></label>
								<div class="listProjects dfs-flex grid dfs-h-left">
									
								</div>
								{!! Form::hidden('projects_content', $row['projects_content'] ?? '') !!}					
							</div>
							
							<hr>
							<div class="form-g" >
								<div class="">
									<input type='text' name='brochure_sellsheet_title' id='brochure_sellsheet_title' value='{{ $row['brochure_sellsheet_title'] ?? 'Art Brochure & Sell Sheet' }}' placeholder="Brochure Sellsheet Title" /> 
								</div>
								<label class="dfs-mv-10">Files list <a href="#addSpec" class="addFile" data-dfs-target="listBrochureSell"><span class="material-icons-outlined">control_point</span></a></label>
								<div id="listBrochureSell" class="linkList" data-dfs-field="brochure_sellsheet_content">
									@if(isset($row['brochure_sellsheet_content']) && !empty($row['brochure_sellsheet_content']))
										@foreach(json_decode($row['brochure_sellsheet_content']) as $file)
										@if($file)
									<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
										<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
										<input  type='text' name='listBrochureSell_link_title[]' class="c3" value='{{ $file->file_title ?? '' }}' placeholder="Text or Title" />
										<span class="c3">{{ $file->file_url ?? '' }}</span>
										<input  type='hidden' name='listBrochureSell_link_url[]' value='{{ $file->file_url ?? '' }}' />
									</div>
										@endif
										@endforeach
									@else
									<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
										<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
										<input  type='text' name='listBrochureSell_link_title[]' class="c3" value='' placeholder="Text or Title" />
										<span class="c3"></span>
										<input  type='hidden' name='listBrochureSell_link_url[]' value='' />
									</div>
									@endif
								</div>
								{!! Form::hidden('brochure_sellsheet_content', $row['brochure_sellsheet_content'] ?? '') !!}					
							</div>
							
							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='video_title' id='video_title' value='{{ $row['video_title'] ?? 'Collection Video' }}' placeholder="Video Title" /> 
								</div>
								<ul id="toggleVideo" class="dfs-tabs">
									<li class="active"><a href="#video_selector"><span class="material-icons-outlined" style="vertical-align: middle">video_camera_front</span></a></li>
									<li><a href="#youtube_selector"><img src="/img/youtube-168-svgrepo-com.svg" width="17" height="17" style="vertical-align: middle" /></a></li>
								</ul>
								<div id="videoFields">
									<div id="video_selector" class="dfs-flex dfs-v-center dfs-h-left">
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select video file" data-dfs-filemanager-success="selectVideo"><span class="material-icons-outlined">video_call</span></a>
										<span>{!! (isset($row['video_content']) && strpos($row['video_content'], 'iframe') === false) ? $row['video_content'] : '' !!}</span>
									</div>
									<input id="youtube_selector" type='text' name='youtube_url' id='youtube_url' value='{!! (isset($row['video_content']) && strpos($row['video_content'], 'iframe')) ? $row['video_content'] : '' !!}' placeholder="Youtube Video URL" style="display: none;" />
								</div>
								{!! Form::hidden('video_content', $row['video_content'] ?? '') !!}
							</div>
							
						</fieldset>
					</div>
				</div>
			
				
				<div class="action-buttons dfs-mt-30">
					<div class="field">
						<button type="submit" name="submit" class="btn btn-primary"> {{ Lang::get('core.sb_save') }}</button>
						<button type="button" onclick="location.href='{{ URL::to('specialorderprogram?return='.$return) }}'" class="btn btn-danger"> {{ Lang::get('core.sb_cancel') }} </button>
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
var modalFileManagerSelectFile = null;
$(document).ready(function() { 
	
	$('form').on('click', 'a.selModalFilemanager', function(e){
		e.preventDefault();
		let _d = $(this).data();
		modalFileManagerSelectFile = window[_d.dfsFilemanagerSuccess];
	});

	// Actions slider
	$('#sliderPreview').on('click', 'a.removeSlide', function(e){
		e.preventDefault();
		$(this).parent().remove();
		updateSliderContent();
	})

	// Actions tiles list
	$('.addTile').on('click', function(e){
		e.preventDefault();
		let _nexIdx = $('.listTiles').children().length;
		let _div = `<div class="dfs-card-shadow c${listCols}">
						<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeTile" class="removeTile"><span class="material-icons-outlined">highlight_off</span></a></div>
						<a href="/filemanager/getmodal" class="modal tilePhoto selModalFilemanager dfs-flex dfs-v-center" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageTileType" style="min-height: 200px;"><span>Upload or select tile image</span></a>
						<input  type='text' name='tile_product_name[]' value='' placeholder="Tile Name" />
						<textarea name="tile_product_desc[]" rows="3" placeholder="Tile Description"></textarea>
						<input type='hidden' name='tile_product_photo[]' value='' />
					</div>`;
		$('.listTiles').append(_div);
		$('.listTiles').children().eq(_nexIdx).find(".modal").on("click", function(e){
			e.preventDefault();
			let _d = $(this).data();
			let _t = _d.dfsTitle;
			DfsoftModal($(this).prop('href'), _t, _d);
		});
	});

	$('.listTiles').on('click', 'a.tilePhoto', function(e){
		let _idx = $('.listTiles').children().index($(this).parent());
		//console.log($(this).parent());
		console.log('index', _idx);
		currTileIndex = _idx;
	});

	$('.listTiles').on('blur', 'input, textarea', function(e){
		updateTilesCatalogContent();
	});

	$('.listTiles').on('click', 'a.removeTile', function(e){
		e.preventDefault();
		$(this).parent().parent().remove();
		updateTilesCatalogContent();
	})

	// Actions files list -> tech specs, brochure, etc

	$('.addFile').on('click', function(e){
		e.preventDefault();
		let _d = $(this).data();
		let _nexIdx = $('#' + _d.dfsTarget).children().length;
		let _div = `<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
						<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
						<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
						<input  type='text' name='${_d.dfsTarget}_link_title[]' class="c3" value='' placeholder="Text or Title" />
						<span class="c3"></span>
						<input  type='hidden' name='${_d.dfsTarget}_link_url[]' value='' />
					</div>`;
		$('#' + _d.dfsTarget).append(_div);
		$('#' + _d.dfsTarget).children().eq(_nexIdx).find(".modal").on("click", function(e){
			e.preventDefault();
			let _d = $(this).data();
			let _t = _d.dfsTitle;
			DfsoftModal($(this).prop('href'), _t, _d);
		});
	});

	$('.linkList').on('click', 'a.modal', function(e){
		$('.linkList > *.selected').removeClass('selected');
		$(this).parent().addClass('selected');
	});

	$('.linkList').on('click', 'a.removeFile', function(e){
		e.preventDefault();
		$(this).parent().remove();
		updateFilesBoxContent();
	});

	$('.linkList').on('blur', 'input', function(e){
		updateFilesBoxContent();
	});

	// Actions projects list
	$('.addProject').on('click', function(e){
		e.preventDefault();
		let _nexIdx = $('.listProjects').children().length;
		let _div = `<div class="dfs-card-shadow c4">
						<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeProject" class="removeProject"><span class="material-icons-outlined">highlight_off</span></a></div>
						<a href="/filemanager/getmodal" class="modal projectPhoto dfs-flex dfs-v-center selModalFilemanager" data-dfs-title="Select an image" data-dfs-filemanager-success="selectProjectImage" style="min-height: 200px;"><span>Upload or select project image</span></a>
						<textarea name="project_desc[]" rows="3" placeholder="Project Description"></textarea>
						<input type='hidden' name='project_photo[]' value='' />
					</div>`;
		$('.listProjects').append(_div);
		$('.listProjects').children().eq(_nexIdx).find(".modal").on("click", function(e){
			e.preventDefault();
			let _d = $(this).data();
			let _t = _d.dfsTitle;
			DfsoftModal($(this).prop('href'), _t, _d);
		});
	});

	$('.listProjects').on('click', 'a.projectPhoto', function(e){
		let _idx = $('.listProjects').children().index($(this).parent());
		console.log('index', _idx);
		currProjIndex = _idx;
	});

	$('.listProjects').on('blur', 'textarea', function(e){
		updateProjectsBoxContent();
	});

	$('.listProjects').on('click', 'a.removeProject', function(e){
		e.preventDefault();
		$(this).parent().parent().remove();
	})

	// Actions video
	$('#toggleVideo li a').on('click', function(e){
		e.preventDefault();
		$('#toggleVideo li').removeClass('active');
		$(this).parent().addClass('active');

		$('#videoFields>*').hide();

		$($(this).attr('href')).show();
	});

	$('#videoFields').on('blur', 'input', function(e){
		if($('#youtube_selector').val() != ''){
			$('#video_selector > span').text('');
		}
		$('input[name="video_content"]').val($('#youtube_selector').val());
	});

	$('input[name="tiles_catalog_cols"]').on('change', function(e){
		updateColsFormat();
	});
	
});

var listCols = 4;
function updateColsFormat(){
	let _cols = $('input[name="tiles_catalog_cols"]:checked').val();
	console.log('cols', _cols);
	listCols = _cols;
	$('.listTiles>div').removeClass('c1 c2 c3 c4');
	$('.listTiles>div').addClass('c' + _cols);
}

var modalFileManagerTinyMCE = null;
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
	file_picker_callback : function(callback, value, meta) {
		// Provide file and text for the link dialog
		if (meta.filetype == 'file') {
			modalFileManagerTinyMCE = callback;
			// callback('mypage.html', {text: 'My text'});
		}

		// Provide image and alt text for the image dialog
		if (meta.filetype == 'image') {
			modalFileManagerTinyMCE = callback;
			// callback('myimage.jpg', {alt: 'My alt text'});
		}

		// Provide alternative source and posted for the media dialog
		if (meta.filetype == 'media') {
			modalFileManagerTinyMCE = callback;
			// callback('movie.mp4', {source2: 'alt.ogg', poster: 'image.jpg'});
		}

		var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
		var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

		var fmURL = '/filemanager/gettinymce?field=' + meta.fieldname;

		tinyMCE.activeEditor.windowManager.openUrl({
			url : fmURL,
			title : 'Select File',
			width : x * 0.8,
			height : y * 0.8,
			resizable : "yes",
			close_previous : "no",
			onMessage: (api, message) => {
				api.close();
				console.log('message', message);
				if(message.mceAction == 'setUrl')
				callback(message.url);
			}
		});
	},
	allow_html_in_named_anchor: true,
	cleanup_on_startup: false,
	trim_span_elements: false,
	verify_html: false,
	cleanup: false,
	convert_urls: false,
	menubar: 'custom',
	toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | code fullscreen'
});

function selectFileTinyMCE(filePath){
	console.log(filePath);
	$('.selPhotoProd').css('background-image', 'url(' + filePath + ')');
	$('#product_photo').val(filePath);
	$('.modal-header button').trigger('click');
	modalFileManagerTinyMCE(filePath, {});
}

// function when select file from filemanager to set tile image
function selectFileProduct(filePath){
	console.log(filePath);
	$('.selPhotoProd').css('background-image', 'url(' + filePath + ')');
	$('#product_photo').val(filePath);
	$('.modal-header button').trigger('click');
}

// function when select file from filemanager to set slider images
function selectImageSlider(filePath){
	console.log(filePath);
	$('#sliderPreview').append('<li><a href="#removeSlide" class="removeSlide dfs-fr"><span class="material-icons-outlined">highlight_off</span></a><img src="' + filePath + '" width="120" height="auto" /></li>');
	$('.modal-header button').trigger('click');
	updateSliderContent();
}

function updateSliderContent(){
	let sliderArray = [];
	$('#sliderPreview').children().each(function(){
		sliderArray.push($(this).children('img').attr('src'));
	});
	$('input[name="product_slider"]').val(JSON.stringify(sliderArray));
	console.log('sliderArray', sliderArray);
}

// function when select file from filemanager to set tiles type images
var currTileIndex = 0;
function selectImageTileType(filePath){
	console.log(filePath, currTileIndex);
	let _currTile = $('.listTiles>div').eq(currTileIndex);
	_currTile.children('.tilePhoto').html('<img src="' + filePath + '" class="responsive" width="auto" height="auto" style="width: 100%; height: auto; max-heght: 300px;" />');
	_currTile.children('input[name="tile_product_photo[]"]').val(filePath);
	$('.modal-header button').trigger('click');
	updateTilesCatalogContent();
}

function updateTilesCatalogContent(){
	let tilesArray = [];
	$('.listTiles').children().each(function(){
		let _tile = $(this);
		let _tileIdx = _tile.index();
		let _tileName = _tile.find('input[name="tile_product_name[]"]').val();
		let _tileDesc = _tile.find('textarea[name="tile_product_desc[]"]').val();
		let _tilePhoto = _tile.find('input[name="tile_product_photo[]"]').val();
		tilesArray.push({
			'tile_product_name': _tileName,
			'tile_product_desc': _tileDesc,
			'tile_product_photo': _tilePhoto
		});
	});
	$('input[name="tiles_catalog_content"]').val(JSON.stringify(tilesArray));
	console.log('tilesArray', tilesArray);
}

// function when select file from filemanager to set files list
function selectFile(filePath){
	console.log(filePath);
	let _currFile = $('.linkList>div.selected');
	let _currContainer = _currFile.parent().attr('id');
	_currFile.children('input[name="' + _currContainer + '_link_url[]"]').val(filePath);
	_currFile.children('span').text(filePath);
	$('.modal-header button').trigger('click');
	updateFilesBoxContent();
}

function updateFilesBoxContent(){
	$('.linkList').each(function(){
		let filesArray = [];
		let _currContainer = $(this).attr('id');
		let _d = $(this).data();
		$(this).children().each(function(){
			let _file = $(this);
			let _fileIdx = _file.index();
			let _fileTitle = _file.find('input[name="' + _currContainer + '_link_title[]"]').val();
			let _fileUrl = _file.find('input[name="' + _currContainer + '_link_url[]"]').val();
			if(_fileTitle != '' || _fileUrl != ''){
				filesArray.push({
					'file_title': _fileTitle,
					'file_url': _fileUrl
				});
			}
		});

		$('input[name="' + _d.dfsField + '"]').val(JSON.stringify(filesArray));
		console.log(_currContainer + ' -> filesArray', filesArray);
	});
}

// function when select file from filemanager to set project images
var currProjIndex = 0;
function selectProjectImage(filePath){
	console.log(filePath);
	let _currProj = $('.listProjects>div').eq(currProjIndex);
	_currProj.children('.projectPhoto').html('<img src="' + filePath + '" class="responsive" width="auto" height="auto" />');
	_currProj.children('input[name="project_photo[]"]').val(filePath);
	$('.modal-header button').trigger('click');
	updateProjectsBoxContent();
}

function updateProjectsBoxContent(){
	projectsArray = [];
	$('.listProjects').children().each(function(){
		let _proj = $(this);
		let _projDesc = _proj.find('textarea[name="project_desc[]"]').val();
		let _projPhoto = _proj.find('input[name="project_photo[]"]').val();
		projectsArray.push({
			'project_desc': _projDesc,
			'project_photo': _projPhoto
		});
	});
	$('input[name="projects_content"]').val(JSON.stringify(projectsArray));
	console.log('projectsArray', projectsArray);
}

// function when select file from filemanager to set video
function selectVideo(filePath){
	$('input[name="video_content"]').val(filePath);
	$('#youtube_selector').val('');
	$('#video_selector > span').text(filePath);
	$('.modal-header button').trigger('click');
}
</script>
@endsection
