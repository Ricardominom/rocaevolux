@extends('layouts.app')
@section('content')

<div class="container">
    <div>
		<h1 class="page-title">Tu Perfil </h1>
        <!-- /.page title -->
        <!-- .breadcrumb -->
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li  class="active"> Perfil </li>
		</ol>
        <!-- /.breadcrumb -->
    </div>

	<div class="content">

		@include('user.stepper')

		<ul id='switch-tabs' class="dfs-tabs" >
			<li class="active"><a href="#info"> {{ Lang::get('core.personalinfo') }} </a></li>
			<li><a href="#pict">{{ Lang::get('core.profilepict') }} </a></li>
			<li><a href="#pass">{{ Lang::get('core.changepassword') }} </a></li>
		</ul>

		<div class="dfs-card dfs-clear ">
			<div class="tab-content">
				<div class="tab-pane active" id="info">
					{!! Form::open(array('url'=>'user/saveprofile/')) !!}

						<div class="form-g">
							<label for="name">{{ Lang::get('core.firstname') }} </label>
							<div class="field">
								<input name="name" type="text" id="name" class="form-control input-sm" required value="{{ $user->name }}" /> 
							</div> 
						</div>
						<div class="form-g">
							<label for="email">{{ Lang::get('core.email') }} </label>
							<div class="field">
							<input name="email" type="text" id="email" class="form-control input-sm" value="{{ $user->email }}" /> 
							</div> 
						</div>
						<div class="form-g">
							<label for="phone">Celular / Whatsapp de contacto para ventas:</label>
							<div class="field">
							<input name="phone" type="text" id="phone" class="form-control input-sm" value="{{ $user->phone }}" /> 
							</div> 
						</div>
						<div class="action-buttons dfs-pr-10 dfs-pv-10">
							<div class="field">
								<button class="btn btn-success" type="submit"> {{ Lang::get('core.sb_savechanges') }}</button>
							</div> 
						</div>
					{!! Form::close() !!}
				</div>

				<div class="tab-pane" id="pict">
					{!! Form::open(array('id' => 'forma-avatar', 'url'=>'user/saveprofile/','files' => true)) !!}
						<div class="form-g" >
							<label for="avatar"> Foto </label>
							<div class="field">
								<input type="file" name="avatar" id="avatar" />
								Máximo recomendado 500 x 500 px <br />
								@if( file_exists( './uploads/users/'.$user->avatar) && $user->avatar !='')
								<img src="{{  url('uploads/users').'/'.$user->avatar }} " border="0" width="60" />
								@endif
							</div>
						</div>
						<img id="output_resize" style="max-width:100%; display: none;" />
						<div class="dfs-flex dfs-v-center">
							<div id='preview_avatar' class="avatar_preview">@if($user->foto_original)<img src='{!! $user->foto_original !!}' style="max-width:100%" />@endif</div>
							<div id='result_avatar' class="avatar_preview">@if($user->avatar)<img src='{!! $user->avatar !!}' style="max-width:100%" />@endif</div>
						</div>
						<div class="action-buttons dfs-pr-10 dfs-pv-10">
							<div class="field">
								<button class="btn btn-success" type="button" id="button">Previsualizar</button>
								<button class="btn btn-success" type="submit"> {{ Lang::get('core.sb_savechanges') }}</button>
							</div> 
						</div>
					{!! Form::close() !!}
				</div>
				<div class="tab-pane" id="pass">
					{!! Form::open(array('url'=>'user/savepassword/')) !!}
						<div class="form-g">
							<label for="password"> {{ Lang::get('core.newpassword') }} </label>
							<div class="field">
							<input name="password" type="password" id="password" value="" /> 
							</div> 
						</div>  
						
						<div class="form-g">
							<label for="password_confirmation"> {{ Lang::get('core.conewpassword') }}  </label>
							<div class="field">
							<input name="password_confirmation" type="password" id="password_confirmation" value="" />  
							</div> 
						</div>    
						
						
						<div class="action-buttons dfs-pr-10 dfs-pv-10">
							<div class="field">
								<button class="btn btn-danger" type="submit"> {{ Lang::get('core.sb_savechanges') }} </button>
							</div>
						</div>
					{!! Form::close() !!}
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
@section('poscss')
<link rel="stylesheet" href="/js/plugins/cropperjs/cropper.min.css">
<style type="text/css">
	.avatar_preview{
		width: calc(50% - 10px);
		min-width: 325px;
		min-height: 325px;
		margin: 10px auto;
		display: inline-block;
		text-align: center;

	}
</style>
@endsection
@section('posjs')
<script src="{{ asset('js/useraccount.js') }}"></script>
<script src="/js/plugins/cropperjs/cropper.min.js"></script>
<script>

	var button = document.querySelector('#button');
	var result_avatar = document.querySelector('#result_avatar');
	var preview_avatar = document.querySelector('#preview_avatar');
	var input_avatar = document.querySelector('#avatar');
	var image_loader = document.querySelector("#output_resize");
	var canvas = null;
	var roundedImage = null;
	var croppable = false;
	var cropper = null;
	var image_avatar = null;
	var cropBoxData = {};
	var canvasData = {};

	$(function(){

		$("#switch-tabs").on('click', 'li a', function(e){
			e.preventDefault();
			let _tgt = $(this).attr('href');
			if(!$(this).closest('li').hasClass('active')){
				$('#switch-tabs li').removeClass('active');
				$('.tab-content .tab-pane').removeClass('active');
				$(this).closest('li').addClass('active');
				$(_tgt).addClass('active');
				if(_tgt == '#pict'){
					if(!cropper) startCropper();
				}
			}
		});

		$('#forma-avatar').on('submit', function(e){
			e.preventDefault();
			let forma = $(this);
			var form_data = {};
			let cropbox_data = JSON.stringify(cropper.getCropBoxData());
			let cropcanvas_data = JSON.stringify(cropper.getCanvasData());
			form_data.email = $('#email').val();
			form_data.foto_original = image_avatar.src;
			form_data.avatar = roundedImage.src;
			form_data.cropbox_data = cropbox_data;
			form_data.cropcanvas_data = cropcanvas_data;
			$.ajax({
				url: forma.attr('action'),
				data: form_data,
				method: forma.attr('method'),
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
				}
			})
			.done(function(res){
				//console.log(res);
				if(res.status = 'ok'){
					notyMessage(res.message);
				}
				else{
					notyMessageError(res.message);
				}
			});
		})

		@if($user->foto_original)
		image_avatar = document.querySelector('#preview_avatar img');
		@endif
		@if($user->cropbox_data)
		cropBoxData = {!! json_encode($user->cropbox_data) !!};
		canvasData = {!! json_encode($user->cropcanvas_data) !!};
		@endif

		// detectamos si la url trae el target de pict
		let _url = window.location.href;
		if(_url.indexOf('#pict')>0){
			$('#switch-tabs li:eq(1) a').trigger('click');
		}
	});

	function getRoundedCanvas(sourceCanvas) {
		var canvas = document.createElement('canvas');
		var context = canvas.getContext('2d');
		var width = sourceCanvas.width;
		var height = sourceCanvas.height;

		canvas.width = width;
		canvas.height = height;
		context.imageSmoothingEnabled = true;
		context.drawImage(sourceCanvas, 0, 0, width, height);
		context.globalCompositeOperation = 'destination-in';
		context.beginPath();
		context.arc(width / 2, height / 2, Math.min(width, height) / 2, 0, 2 * Math.PI, true);
		context.fill();
		return canvas;
	}
	
	function startCropper(){
		// if(cropper) cropper.destroy();
		cropper = new Cropper(image_avatar, {
			dragMode: 'move',
			aspectRatio: 1,
			autoCropArea: 0.6,
			restore: true,
			guides: true,
			center: false,
			highlight: false,
			cropBoxMovable: false,
			cropBoxResizable: false,
			toggleDragModeOnDblclick: false,
			data: cropBoxData,
			ready: function () {
				croppable = true;
				cropper.setCropBoxData(cropBoxData).setCanvasData(canvasData);
			},
		});
	}

	function resizeImage() {
		if(cropper) cropper.destroy();
		preview_avatar.innerHTML = '<img style="max-width:100%" />';
		
		
		var filesToUploads = input_avatar.files;
		var file = filesToUploads[0];
		if (file) {
			var reader = new FileReader();
			// Set the image for the FileReader
			reader.onload = function (e) {
				// Create your canvas
				canvas = document.createElement("canvas");
				var ctx = canvas.getContext("2d");
				ctx.drawImage(image_loader, 0, 0);

				var MAX_WIDTH = 500;
				var MAX_HEIGHT = 500;
				var width = image_loader.width;
				var height = image_loader.height;

				// Add the resizing logic
				if (width > height) {
					if (width > MAX_WIDTH) {
					height *= MAX_WIDTH / width;
					width = MAX_WIDTH;
					}
				} else {
					if (height > MAX_HEIGHT) {
					width *= MAX_HEIGHT / height;
					height = MAX_HEIGHT;
					}
				}

				//Specify the resizing result
				canvas.width = width;
				canvas.height = height;
				//var ctx = canvas.getContext("2d");
				ctx.drawImage(image_loader, 0, 0, width, height);

				dataurl = canvas.toDataURL(file.type);
				image_avatar = document.querySelector("#preview_avatar img");
				image_avatar.src = dataurl;
				
				startCropper();
			};
			reader.readAsDataURL(file);
		}
	}

	button.onclick = function () {
		var croppedCanvas;
		var roundedCanvas;
		//var roundedImage;

		if (!croppable) {
			return;
		}
		// Crop
		croppedCanvas = cropper.getCroppedCanvas();
		// Round
		roundedCanvas = getRoundedCanvas(croppedCanvas);
		// Show
		roundedImage = document.createElement('img');
		roundedImage.src = roundedCanvas.toDataURL()
		result_avatar.innerHTML = '';
		result_avatar.appendChild(roundedImage);
		console.log('info cropped Crop Box Data:', cropper.getCropBoxData());
		console.log('info cropped Canvas Data:', cropper.getCanvasData());
	};

	input_avatar.addEventListener('change', (e) => {
		const files = input_avatar.files[0];
		if (files) {
			const fileReader = new FileReader();
			fileReader.readAsDataURL(files);
			fileReader.addEventListener("load", function () {
				image_loader.src = this.result;
				resizeImage();
			});
		}
	});

</script>
@endsection