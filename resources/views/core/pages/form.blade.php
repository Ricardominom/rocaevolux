@extends('layouts.app')
@section('content')
<div class="container">
	<div>
		<h1 class='page-title'>{{ $pageTitle }}	<small>{{ $pageNote }}</small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li><a href="{{ url('core/pages') }}"> Pages </a></li>
			<li class="active">Edit</li>
		</ol>
	</div>

	<div class="content">
		<div class="dfs-card dfs-clear">
			@if(Session::has('message'))
				{{ Session::get('message') }}
			@endif
			
			@if(!empty($errors->all()))
			<ul class="parsley-error-list">
				@foreach($errors->all() as $error)
				<li>{{ $error }}</li>
				@endforeach
			</ul>
			@endif

		{!! Form::open(array('url'=>'core/pages/save', 'class'=>'dfs-flex','files' => true)) !!}
		<div class="item-grow1 dfs-ml-0">
			{!! Form::hidden('pageID', $row['pageID'] ?? '') !!}
			<div class="form-g" >
				<label for="title" > Title </label>
				{!! Form::text('title', $row['title'],array('class'=>'form-control input-sm', 'placeholder'=>'', 'required'=>'true', 'id' => 'title')) !!} 
			</div>
			<div class="form-g" >
				<label for="subtitle" > Subtitle </label>
				{!! Form::text('subtitle', $row['subtitle'], array('placeholder'=>'', 'id' => 'subtitle')) !!} 
			</div>
			<div class="form-g" >
				<label for="alias" class="dfs-fl">  {!! url('')!!}/  </label>
				{!! Form::text('alias', $row['alias'], array('id' => 'alias', 'placeholder'=>'slug', 'style'=>'width:auto; display:inline-block;', 'class' => 'transparent' )) !!} 
			</div>
			<div class="form-g sliderEditor">
				<label> Top Image / Slider &raquo; 
					<a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager dfs-mr-10" title="Select an image" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageSlider" style="min-height: 35px;">
						<span class="material-icons-outlined">add_photo_alternate</span>
					</a>
					<a href="/filemanager/getmodal" class="modal selVideoSlider selModalFilemanager dfs-mr-10" title="Select Video" data-dfs-title="Select Video" data-dfs-filemanager-success="selectVideoSlider" style="min-height: 35px;">
						<span class="material-icons-outlined">video_call</span>
					</a>
					<a href="#editcontent" class="editContent dfs-mr-10" title="Order" style="min-height: 35px;">
						<span class="material-icons-outlined">low_priority</span>
					</a>
				</label>
				<div class="bg-grey posRelative">
					<div class="positionSelector posAbsolute" style="display: none;">
						<a href="#alignTopLeft" data-align="top left" class="setPos posTL">&#8689;</a>
						<a href="#alignTopCenter" data-align="top center" class="setPos posTC">&UpArrowBar;</a>
						<a href="#alignTopRight" data-align="top right" class="setPos posTR flipH">&#8689;</a>

						<a href="#alignCenterLeft" data-align="center left" class="setPos posCL">&#8676;</a>
						<a href="#alignCenterCenter" data-align="center" class="setPos posCC">&#9746;</a>
						<a href="#alignCenterRight" data-align="center right" class="setPos posCR">&#8677;</a>

						<a href="#alignBottomLeft" data-align="bottom left" class="setPos posBL flipH">&#8690;</a>
						<a href="#alignBottomCenter" data-align="bottom center" class="setPos posBC">&DownArrowBar;</a>
						<a href="#alignBottomRight" data-align="bottom right" class="setPos posBR">&#8690;</a>
					</div>

					<div class="internal-swiper" style="width: 950px; max-width: 55vw;">
						<div class="swiper-slides swiper" dir="ltr" style="cursor: grab;">
							<div id="sliderPreview" class="swiper-wrapper rocatileusa-slides">
								@if(isset($row['slider']) && !empty($row['slider']))
								@foreach(json_decode($row['slider'], true) as $i => $slide)
								<div class="swiper-slide" data-swiper-slide-index="{{ $i }}" style="background-image: url('{{ $slide['bg'] ?? '' }}'); background-position: {{ $slide['bgposition'] ?? '' }};">

									@if(isset($slide['opacity']) && $slide['opacity'] > 0)
									@for($o = 0; $o < $slide['opacity']; $o++)
									<div class="rocatileusa-background-overlay"></div>
									@endfor		
									@endif

									<ul class="dfs-tabs tools">
										<li><a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager" title="Select an image" data-dfs-title="Select an image" data-dfs-filemanager-success="setBG"><span class="material-icons-outlined">image</span></a></li>
										<li><a href="/filemanager/getmodal" class="modal selVideoSlider selModalFilemanager" data-dfs-title="Select Video" data-dfs-filemanager-success="setVideo"><span class="material-icons-outlined">video_camera_front</span></a></li>
										<li><a href="#editcontent" class="editContent" title="Edit content"><span class="material-icons-outlined">edit_note</span></a></li>
										<li><a href="#addOpacity" class="addOpacity" title="Add opacity"><span class="material-icons-outlined">add</span></a> <span class="material-icons-outlined">contrast</span> <a href="#lessOpacity" class="lessOpacity" title="Less opacity"><span class="material-icons-outlined">remove</span></a></li>
										<li><a href="#bgPosition" class="setPosition" title="Set BG position"><span class="material-icons-outlined">control_camera</span></a></li>
										<li><a href="#removeSlide" class="removeSlide"><span class="material-icons-outlined">highlight_off</span></a></li>
									</ul>
									
									<div class="swiper-slide-inner">
										<div id="slideContent_{{ $i }}" class="swiper-slide-content">{!! $slide['content'] ?? '' !!}</div>
									</div>
									@if(isset($slide['video']) && !empty($slide['video']))
									<div class="video-background"><video src="{{ $slide['video'] }}" autoplay playsinline loop muted preload="metadata"></video></div>
									@endif
								</div>
								@endforeach
								@else
								
								@endif
							</div>
							
							<div class="rocatileusa-swiper-button swiper-button-prev" role="button" tabindex="0" aria-label="Previous">&nbsp;</div>
							<div class="rocatileusa-swiper-button swiper-button-next" role="button" tabindex="0" aria-label="Next">&nbsp;</div>
							
						</div>
					</div>
					
				</div>
				{!! Form::hidden('slider', $row['slider'] ?? '') !!}

				<input type="hidden" name="image" id="image" />
			</div>
			<div class="form-g" >
				<div class="" style="background:#fff;">
					<textarea name='note' rows='35' id='note' class='form-control editor'>{{ $row['note'] }}</textarea> 
				</div>
			</div>
			<div class="form-g" >
				<label class=""> Meta keywords </label>
				<div class="" style="background:#fff;">
					<textarea name='metakey' rows='3' id='metakey' class='form-control markItUp'>{{ $row['metakey'] }}</textarea> 
				</div> 
			</div>

			<div class="form-g" >
				<label class=""> Meta description </label>
				<div class="" style="background:#fff;">
					<textarea name='metadesc' rows='7' id='metadesc' class='form-control markItUp'>{{ $row['metadesc'] }}</textarea> 
				</div> 
			</div>
		</div>
		 
		<div class="">
			@if(isset($versiones) && !empty($versiones))
			<div class="form-g">
				<select class="preview-version" id="post-version" style='width: calc(100% - 40px)'>
					<option value="">- selecciona una versión -</option>
					@foreach($versiones as $v)
					@php $f = (!empty($v->updated_at) && $v->updated_at > $v->created_at) ? $v->updated_at : $v->created_at; @endphp
					<option value="{{ $v->_id }}" @if($v->_id == $row['_id']) selected @endif>{{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $f)->isoFormat('D MMM YYYY - H:mm:ss') }}</option> @endforeach
				</select>
				&nbsp; <a href="#" id="btn-preview" class="btn btn-sm btn-circle" role="button" target="_blank"><span class="material-icons-outlined">published_with_changes</span></a>
			</div>
			@endif
			<div class="form-g" >
				@if(config('dfsoft.cnf_multilang') == 1)
				@php
					$lang = SiteHelpers::langOption();
				@endphp
					<label for="lang"> Lang </label>
					<select class="form-control input-sm" name="lang" id="lang">
						<option value=""> Seleciona un idioma </option>
						@foreach($lang as $l)
						<option value="{{ $l['folder'] }}" @if($row['lang'] == $l['folder']) selected @endif>{{ $l['name'] }}</option>
						@endforeach
					</select>
				@else
				<input type="hidden" name="lang" value="{{ config('dfsoft.cnf_lang') }}">
				@endif
			</div>
			<div class="form-g" >
				<label> Who can see this content? </label>
				@foreach($groups as $_kg => $group) 
				<div class="field">
					<input type='checkbox' name='group[]' id='group_{{ $_kg }}' value="{{ $group['id'] }}" @if($group['access'] == 1 or $group['id'] == 'superadmin') checked @endif />
					<label for='group_{{ $_kg }}'>{{ $group['name'] }}</label>
				</div>  
				@endforeach
			</div>
			<div class="form-g" >
				<label> Gest can see this content?</label>
				<div class="field">
					<input  type='checkbox' name='allow_guest' id='allow_guest' @if($row['allow_guest'] ==1 ) checked  @endif value="1" />
					<label for='allow_guest'> Cualquiera puede ver? </label>
				</div>
			</div>
			<div class="form-g" >
				<label> Status </label>
				<div class="field">
					<input  type='radio' name='status' id='status_pub' value="enable" required @if($row['status'] =='enable') checked @endif />
					<label for='status_pub'>Público </label>
					<input  type='radio' name='status' id='status_pre' value="preview" required @if($row['status'] =='preview') checked @endif />
					<label for='status_pre'>Preview </label>
				</div>
			</div>
			<div class="form-g" >
				<label> Template </label>
				<div class="field">
					<input  type='radio' name='template' id='template_front' value="frontend" required @if( $row['template'] =='frontend') checked @endif /> 
					<label for='template_front'> Frontend </label>
					<input  type='radio' name='template' id='template_back' value="backend" required @if( $row['template'] =='backend') checked @endif />
					<label for='template_back'> Backend </label>
				</div>
			</div>
			<div class="form-g" >
				<label>Homepage ? </label>
				<div class="field">
					<input type='checkbox' name='default' id='default' @if($row['default'] == 1 ) checked @endif value="1" />
					<label for='default'> Yes </label>
				</div>
			</div>
			<div class="form-g" >
				<label for="filename" > Page structure </label>
				<select class="form-control input-sm" name="filename" id="filename">
					<option value="page"> Select Template </option>
					@foreach($pagetemplate['template'] as $key=> $val)
					<option value="{{ $val }}" @if($row['filename'] == $val) selected @endif>{{ $key}}</option>
					@endforeach
				</select>
			</div>
			<div class="form-group">
				<!-- <button type="submit" class="btn btn-success " name="apply">  Apply </button> -->
				<button type="submit" class="btn btn-primary ">  Save </button>
				<a href="{{ url('core/pages')}}" class="btn btn-info"> Cancel </a>
			</div>
		</div>
		{!! Form::close() !!}
	</div>
</div>

</div>
@stop
@section('posjs')
<link href="https://cdn.jsdelivr.net/npm/swiper@10.2.0/swiper-bundle.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/swiper@10.2.0/swiper-bundle.min.js"></script>
<link href="{{ asset('js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.css') }}" rel="stylesheet" />
<script src="{{ asset('js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.js') }}"></script>
<script src="https://cdn.tiny.cloud/1/v0o4pemmofj4zn1nvdk7zt7b9zvb6si3rnwnjqsxa91q4818/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
<script>
	const d = new Date();
	var modalFileManagerSelectFile = null;
	var tinyConfInline = {
		selector: '#slideContent',
		plugins: 'link',
		menubar: false,
		visualblocks_default_state: true,
		end_container_on_empty_block: true,
		content_style: 'body { font-size:12px }',
		relative_urls : false,
		remove_script_host : true,
		document_base_url : 'https://rocatileusa.dfsoft.mx/',
		allow_html_in_named_anchor: true,
		cleanup_on_startup: false,
		trim_span_elements: false,
		verify_html: false,
		cleanup: false,
		convert_urls: false,
		inline: true,
		toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | outdent indent | link',
		style_formats: [
			{title: 'Headers', items: [
				{title: 'Header 1', format: 'h1'},
				{title: 'Header 2', format: 'h2'},
				{title: 'Header 3', format: 'h3'},
			]},
			{title: 'Inline', items: [
				{title: 'Superscript', icon: 'superscript', format: 'superscript'},
				{title: 'Subscript', icon: 'subscript', format: 'subscript'},
				{title : 'Small text', inline : 'small'},
				{title : 'Big text', inline : 'big'}
			]},
			{title: 'Blocks', items: [
				{title: 'Paragraph', format: 'p'},
				{title: 'Blockquote', format: 'blockquote'}
			]},
			{title: 'Alignment', items: [
				{title: 'Left', icon: 'alignleft', format: 'alignleft'},
				{title: 'Center', icon: 'aligncenter', format: 'aligncenter'},
				{title: 'Right', icon: 'alignright', format: 'alignright'},
				{title: 'Justify', icon: 'alignjustify', format: 'alignjustify'}
			]},
			{title: 'CSS', items: [
				{ title: 'Button', selector: 'a', classes: 'btn' }
			]}
		],
		init_instance_callback: function(editor) {
			editor.on('blur', function(e) {
				updateSliderInput();
			});
		}
    };

	var slidesHome = $('.swiper-slides .swiper-slide');
	const swiperHome = new Swiper('.swiper-slides', {
		speed: 500,
		loop: true,
		autoplay: false,
		loop: true,
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		}
	});

	$(function(){
		$("#post-version").on("change", function(e){
			e.preventDefault();
			let _id = $(this).val();
			if(_id){
				$("#btn-preview").prop("disabled", false);
				$("#btn-preview").attr('href', '/core/pages/show/' + _id);
			}
			else{
				$("#btn-preview").prop("disabled", true);
				$("#btn-preview").attr('href', '/');
			}
		});

		$('form').on('click', 'a.selModalFilemanager', function(e){
			e.preventDefault();
			let _d = $(this).data();
			console.log('_d', _d);
			modalFileManagerSelectFile = window[_d.dfsFilemanagerSuccess];
		});

		// Actions slider
		$('#sliderPreview').on('click', 'a.removeSlide', function(e){
			e.preventDefault();
			$(this).closest('.swiper-slide').remove();
			swiperHome.update();
			updateSliderInput();
		})

		/* $('#sliderPreview').dfsDragdrop({
			onComplete: function(){
				updateSliderInput();
			}
		}); */

		$('.setPos').on('click', function(e){
			e.preventDefault();
			let _align = $(this).data('align');
			setPosition(_align);
		});

		$('#sliderPreview').on('click', 'a.setPosition', function(e){
			e.preventDefault();
			$('.positionSelector').toggle();
		});

		$('#sliderPreview').on('click', 'a.editContent', function(e){
			e.preventDefault();
			editContent();
		});

		$('#sliderPreview').on('click', 'a.addOpacity', function(e){
			e.preventDefault();
			addOpacity();
		});

		$('#sliderPreview').on('click', 'a.lessOpacity', function(e){
			e.preventDefault();
			lessOpacity();
		});
	});

	tinymce.init({
		selector: '#note',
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

	// function when select file from filemanager to set slider images
function selectImageSlider(filePath){
	console.log(filePath);
	let _idx = swiperHome.slides.length;

	let _tools = '<ul class="dfs-tabs tools">';
		_tools += '<li><a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager" title="Select an image" data-dfs-title="Select an image" data-dfs-filemanager-success="setBG"><span class="material-icons-outlined">image</span></a></li>';
		_tools += '<li><a href="/filemanager/getmodal" class="modal selVideoSlider selModalFilemanager" data-dfs-title="Select Video" data-dfs-filemanager-success="setVideo"><span class="material-icons-outlined">video_camera_front</span></a></li>';
		_tools += '<li><a href="#editcontent" class="editContent" title="Edit content"><span class="material-icons-outlined">edit_note</span></a></li>';
		_tools += '<li><a href="#addOpacity" class="addOpacity" title="Add opacity"><span class="material-icons-outlined">add</span></a> <span class="material-icons-outlined">contrast</span> <a href="#lessOpacity" class="lessOpacity" title="Less opacity"><span class="material-icons-outlined">remove</span></a></li>';
		_tools += '<li><a href="#bgPosition" class="setPosition" title="Set BG position"><span class="material-icons-outlined">control_camera</span></a></li>';
		_tools += '<li><a href="#removeSlide" class="removeSlide"><span class="material-icons-outlined">highlight_off</span></a></li></ul>';
	//$('#sliderPreview').append('<div style="background-image:url(' + filePath + ');"><a href="#removeSlide" class="removeSlide dfs-fr"><span class="material-icons-outlined">highlight_off</span></a><div class="swiper-slide-inner"><div id="' + _id + '" class="swiper-slide-content"><h2>Titulo</h2><p>Contenido</p></div></div></div>');
	swiperHome.appendSlide(`<div class="swiper-slide" data-swiper-slide-index="${_idx}" style="background-image:url('${filePath}');">${_tools}<div class="swiper-slide-inner"></div></div>`);
	//swiperHome.enable();
	swiperHome.init();
	swiperHome.slideTo(_idx, 0, false);
	$('.modal-header button').trigger('click');
	updateSliderInput();

	/* $('#sliderPreview').dfsDragdrop({
		onComplete: function(){
			updateSliderInput();
		}
	}); */
}

function selectVideoSlider(filePath){
	console.log(filePath);
	let _idx = swiperHome.slides.length;

	let _tools = '<ul class="dfs-tabs tools">';
		_tools += '<li><a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager" title="Select an image" data-dfs-title="Select an image" data-dfs-filemanager-success="setBG"><span class="material-icons-outlined">image</span></a></li>';
		_tools += '<li><a href="/filemanager/getmodal" class="modal selVideoSlider selModalFilemanager" data-dfs-title="Select Video" data-dfs-filemanager-success="setVideo"><span class="material-icons-outlined">video_camera_front</span></a></li>';
		_tools += '<li><a href="#editcontent" class="editContent" title="Edit content"><span class="material-icons-outlined">edit_note</span></a></li>';
		_tools += '<li><a href="#addOpacity" class="addOpacity" title="Add opacity"><span class="material-icons-outlined">add</span></a> <span class="material-icons-outlined">contrast</span> <a href="#lessOpacity" class="lessOpacity" title="Less opacity"><span class="material-icons-outlined">remove</span></a></li>';
		_tools += '<li><a href="#bgPosition" class="setPosition" title="Set BG position"><span class="material-icons-outlined">control_camera</span></a></li>';
		_tools += '<li><a href="#removeSlide" class="removeSlide"><span class="material-icons-outlined">highlight_off</span></a></li></ul>';
	swiperHome.appendSlide(`<div class="swiper-slide" data-swiper-slide-index="${_idx}">${_tools}<div class="swiper-slide-inner"></div><div class="video-background"><video src="${filePath}" autoplay playsinline loop muted preload="metadata"></video></div></div>`);
	//swiperHome.enable();
	swiperHome.init();
	swiperHome.slideTo(_idx, 0, false);
	$('.modal-header button').trigger('click');
	updateSliderInput();

	/* $('#sliderPreview').dfsDragdrop({
		onComplete: function(){
			updateSliderInput();
		}
	}); */
}

function editContent(){
	let _id = 'slideContent' + Math.floor(Math.random() * 1000);
	let _slides = swiperHome.slides;
	let _content = $('.swiper-slide-active').find('.swiper-slide-content');
	console.log('_content', _content.length);
	if(_slides.length == 1){
		let _id_1 = $('.swiper-slides .swiper-slide .swiper-slide-inner > div').attr('id');
		if(!_id_1){
			$('.swiper-slides .swiper-slide').find('.swiper-slide-inner').html(`<div id="${_id}" class="swiper-slide-content"><h2>Title</h2><p>Content</p></div>`);
		}
		else{
			_id = _id_1;
		}
	}
	else if(_content.length <= 0){
		$('.swiper-slide-active').find('.swiper-slide-inner').html(`<div id="${_id}" class="swiper-slide-content"><h2>Title</h2><p>Content</p></div>`);
	}
	else{
		_id = _content.attr('id');
	}
	console.log(_id);
	tinyConfInline.selector = '#' + _id;
	tinymce.init(tinyConfInline);
}

function updateSliderInput(){
	let sliderArray = [];
	$('#sliderPreview .swiper-slide').each(function(){
		let _slide = {};
		let _img = $(this).css('background-image');
		_img = _img.replace('url(','').replace(')','').replace(/\"/gi, "").replace('https://rocatileusa.dfsoft.mx','');
		_slide.bg = _img;
		_slide.bgposition = $(this).css('background-position');
		if(_slide.bgposition == undefined){
			_slide.bgposition = 'center center';
		}
		_slide.opacity = $(this).find('.rocatileusa-background-overlay').length;
		_slide.content = ($(this).find('.swiper-slide-content').length) ? $(this).find('.swiper-slide-content').html() : '';
		_slide.video = '';
		if($(this).find('.video-background').length){
			_slide.video = $(this).find('.video-background video').attr('src');
		}
		sliderArray.push(_slide);
	});
	console.log('sliderArray', sliderArray);
	$('input[name="slider"]').val(JSON.stringify(sliderArray));
}

function addOpacity(){
	let _slide = $('.swiper-slide-active');
	_slide.prepend('<div class="rocatileusa-background-overlay"></div>');
	updateSliderInput();
}

function lessOpacity(){
	let _slide = $('.swiper-slide-active');
	if(_slide.find('.rocatileusa-background-overlay').length){
		_slide.find('.rocatileusa-background-overlay').first().remove();
	}
	updateSliderInput();
}

function setPosition(_align){
	let _slide = $('.swiper-slide-active');
	_slide.css('background-position', _align);
	updateSliderInput();
}

function setBG(_img){
	let _slide = $('.swiper-slide-active');
	_slide.css('background-image', 'url(' + _img + ')');
	updateSliderInput();
	$('.modal-header button').trigger('click');
}

function setVideo(_path){
	let _slide = $('.swiper-slide-active');
	if(_slide.find('.video-background').length){
		_slide.find('.video-background').remove();
	}
	//_slide.css('background-image', 'url(' + _path + ')');
	_slide.append('<div class="video-background"><video src="' + _path + '" autoplay playsinline loop muted preload="metadata"></video></div>');
	updateSliderInput();
	$('.modal-header button').trigger('click');
}
</script>
@endsection