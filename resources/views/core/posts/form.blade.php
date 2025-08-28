@extends('layouts.app')
@section('content')
<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small>{{ $pageNote }}</small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('core/posts') }}">  New </a></li>
			<li class="active">Edit / Update</li>
		</ol>
	</div>
	<div class="content">
		<div class="dfs-card dfs-clear ">
			@if(Session::has('message'))
				{{ Session::get('message') }}
			@endif
			<ul class="parsley-error-list">
				@foreach($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>	

			{!! Form::open(array('url'=>'core/posts/save?return='.$return, 'class'=>'dfs-flex','files' => true)) !!}
				<div class="item-grow1 dfs-ml-0">
					{!! Form::hidden('pagetype', 'post') !!}
					{!! Form::hidden('pageID', $row['pageID'] ?? '') !!}			

					<div class="form-g">
						<label>Title</label>
						{!! Form::text('title', $row['title'],array('class'=>'form-control', 'placeholder'=>'',   )) !!}
					</div>
					<div class="form-g">
						<label for="alias" class="dfs-fl">{!! url('news')!!}/</label>
						{!! Form::text('alias', $row['alias'], array('id' => 'alias','placeholder'=>'slug', 'style'=>'width:150px; display:inline-block;', 'class' => 'transparent')) !!}
					</div> 					
					<div class="form-g">
						<label>Content</label>							
						<textarea name='note' rows='25' id='note' class='editor'>{{ $row['note'] }}</textarea>
					</div>
					<div class="form-g">
						<label> Keywords</label>
						<textarea name='metakey' rows='3' id='metakey'>{{ $row['metakey'] }}</textarea> 						
					</div>	
					<div class="form-g">
						<label > Meta description</label>									
							<textarea name='metadesc' rows='5' id='metadesc' >{{ $row['metadesc'] }}</textarea> 						
					</div>
					<div class="form-g" >
						<label> Post Image:</label>
						<input type="file" name="image"></input> 	
						@if(!empty($row['image'])) <img src='{{ url($row['image']) }}' style='max-width: 450px; width: auto;' /> @endif
					</div>
				</div>

				<div class="c4">
					<div class="form-g">
						<label> Status:  </label>
						<div class="field">
							<input  type='radio' name='status' id='status_enabled' value="enable" required @if( $row['status'] =='enable') checked @endif />
							<label for='status_enabled'>Published</label>
							<input  type='radio' name='status' id='status_disabled' value="disable" required @if( $row['status'] =='disable') checked @endif />
							<label for='status_disabled'>Preview</label>
						</div>
					</div>
					<div class="form-g">
						<label for="ipt"> Post Date </label>								  
						<div class="input-group m-b" style="width:150px !important;">
							{!! Form::date('created', !empty($row['created']) ? date('Y-m-d', strtotime($row['created'])) : date('Y-m-d'), array()) !!}
						</div>				 						
					</div> 					

					<div class="form-g" >
						<label> Who can see this post? </label>
						@foreach($groups as $_kg => $group) 
						<div class="field">
							<input type='checkbox' name='group[]' id='group_{{ $_kg }}' value="{{ $group['id'] }}" @if(isset($row['access'][$group['id']]) && ($row['access'][$group['id']] == 1 or $group['id'] == '1')) checked @endif />
							<label for='group_{{ $_kg }}'>{{ $group['name'] }}</label>
						</div>
						@endforeach
											  
					</div>
 		
					<div class="form-g" >
						<label> Everyone can see this post?</label>
						<div class="field">
							<input  type='checkbox' name='allow_guest' id='allow_guest' @if($row['allow_guest'] ==1 ) checked  @endif value="1" />
							<label for='allow_guest'> Yes </label>
						</div>
					</div>		

					<div class="form-g" >
						<label for='labels'> Labels </label>									
						<textarea name='labels' rows='2' id='labels' class='form-control '>{{ $row['labels'] }}</textarea> 						
					</div>
					
				  	<div class="form-g">
						<button type="submit" name="submit" class="btn btn-primary" >Save</button>
						<button type="button" onclick="location.href='{{ URL::to('core/posts?return='.$return) }}'" class="btn btn-warning">Cancel</button>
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
		
	});

var modalFileManagerTinyMCE = null;
tinymce.init({
	selector: '#note',
	plugins: 'visualblocks fullscreen lists link image imagetools code table',
	visualblocks_default_state: true,
	end_container_on_empty_block: true,
	content_style: 'body { font-size:14px }',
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
	style_formats: [
		{title: 'Headers', items: [
			{title: 'Header 1', format: 'h1'},
			{title: 'Header 2', format: 'h2'},
			{title: 'Header 3', format: 'h3'},
			{title: 'Header 4', format: 'h4'},
			{title: 'Header 5', format: 'h5'},
			{title: 'Header 6', format: 'h6'}
		]},
		{title: 'Inline', items: [
			{title: 'Superscript', icon: 'superscript', format: 'superscript'},
			{title: 'Subscript', icon: 'subscript', format: 'subscript'},
			{title: 'Code', icon: 'code', format: 'code'},
			{title : 'Small text', inline : 'small'},
        	{title : 'Big text', inline : 'big'}
		]},
		{title: 'Blocks', items: [
			{title: 'Paragraph', format: 'p'},
			{title: 'Blockquote', format: 'blockquote'},
			{title: 'Div', format: 'div'},
			{title: 'Pre', format: 'pre'}
		]},
		{title: 'Alignment', items: [
			{title: 'Left', icon: 'alignleft', format: 'alignleft'},
			{title: 'Center', icon: 'aligncenter', format: 'aligncenter'},
			{title: 'Right', icon: 'alignright', format: 'alignright'},
			{title: 'Justify', icon: 'alignjustify', format: 'alignjustify'}
		]},
		{title: 'CSS', items: [
			{ title: 'Unstyled list', selector: 'ul,ol', classes: 'list-nolist' },
			{ title: 'Responsive', selector: 'img', classes: 'responsive' },
			{ title: 'Alternate bg', selector: 'table', classes: 'specs-table' },
			{ title: 'Font Roca', selector: 'p,span,h1,h2,h3,h4,h5,div', classes: 'font-rocausa, font-roca-light, font-heebo, font-questrial' }
		]}
 	],
	 fontsize_formats: '12pt 14pt 18pt 24pt 36pt 1rem 1.4rem 1.8rem 2.4rem 3.6rem',
	 block_formats: 'Paragraph=p;Header 1=h1;Header 2=h2;Header 3=h3,Header 4=h4,Header 5=h5',
	allow_html_in_named_anchor: true,
	cleanup_on_startup: false,
	trim_span_elements: false,
	verify_html: false,
	cleanup: false,
	convert_urls: false,
	menubar: 'custom',
	toolbar: 'insertfile undo redo | styleselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | table tabledelete | tableprops tablerowprops tablecellprops | code fullscreen'
});

function selectFileTinyMCE(filePath){
	console.log(filePath);
	$('.selPhotoProd').css('background-image', 'url(' + filePath + ')');
	$('#product_photo').val(filePath);
	$('.modal-header button').trigger('click');
	modalFileManagerTinyMCE(filePath, {});
}
</script>
@endsection