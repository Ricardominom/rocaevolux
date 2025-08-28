<!DOCTYPE html>
<html lang="es">
<head>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined">
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,500;0,700;0,900;1,100;1,300;1,500;1,700;1,900&display=swap" rel="stylesheet">
<script src="{{ asset('/js/plugins/jquery/jquery-3.6.0.min.js') }}"></script>
<link href="{{ asset('js/plugins/select2/css/select2.min.css') }}" rel="stylesheet" />
<script src="{{ asset('js/plugins/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('js/plugins/select2/js/i18n/es.js') }}"></script>
<script src="{{ asset('/js/build.js') }}?_t={{ time() }}"></script>
<link href="{{ asset('/css/layout.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('/css/approca.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('/css/filemanager.css') }}" rel="stylesheet">
<script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
</head>
<body class="app modal-content" style="background-color: #fff; padding: 10px 0px; overflow-y: auto;">
<div class="container">

	<div class="content">
		<section class="content-header shadow-upover">
			<form id="file_search_form" class="search_form"><input type="text" name="file_text_search" id="file_text_search" /><button type="submit"><i class="material-icons-outlined">search</i></button></form>
		</section>
		
	</div>

<div id="file-manager-content" class="">
<div class="dfs-flex dfs-h-between">
	<div class="col-center item-grow1">
		<h3 class="dfs-mt-0">Filter file types</h3>
		<div class="box-header quick-filters">
			<a href="/filemanager?tipo=folder" data-tipo="folder" class="filter-type @if(isset($filters_view['tipo']) && in_array('folder', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-folder"></i></a>
			<a href="/filemanager?tipo=video" data-tipo="video" class="filter-type @if(isset($filters_view['tipo']) && in_array('video', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-video"></i></a>
			<a href="/filemanager?tipo=audio" data-tipo="audio" class="filter-type @if(isset($filters_view['tipo']) && in_array('audio', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-audio"></i></a>
			<a href="/filemanager?tipo=file" data-tipo="file" class="filter-type @if(isset($filters_view['tipo']) && in_array('file', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-file"></i></a>
			<a href="/filemanager?tipo=image" data-tipo="image" class="filter-type @if(isset($filters_view['tipo']) && in_array('image', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-image"></i></a>
			<a href="/filemanager?tipo=zip" data-tipo="zip" class="filter-type @if(isset($filters_view['tipo']) && in_array('zip', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-zip"></i></a>
			<a href="/filemanager?tipo=adobe-acrobat" data-tipo="adobe-acrobat" class="filter-type @if(isset($filters_view['tipo']) && in_array('adobe-acrobat', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-adobe-acrobat"></i></a>
			<a href="/filemanager?tipo=microsoft-word" data-tipo="microsoft-word" class="filter-type @if(isset($filters_view['tipo']) && in_array('microsoft-word', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-microsoft-word"></i></a>
			<a href="/filemanager?tipo=microsoft-excel" data-tipo="microsoft-excel" class="filter-type @if(isset($filters_view['tipo']) && in_array('microsoft-excel', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-microsoft-excel"></i></a>
			<a href="/filemanager?tipo=microsoft-powerpoint" data-tipo="microsoft-powerpoint" class="filter-type @if(isset($filters_view['tipo']) && in_array('microsoft-powerpoint', $filters_view['tipo'])) active @endif"><i class="icon-filter icono-microsoft-powerpoint"></i></a>
		</div>

		<h3 class="dfs-mt-0">Files</h3>
		<div id="dir-breadcrumbs"></div>
		<div class="box-header">
			<ul class="dfs-tabs dfs-fl dfs-mt-0 dfs-mb-10">
				@if($access['is_add'] ==1)
				<li><a href="/filemanager/addforlder" class="tips btn btn-warning btn-circle btn-sm button-add-folder" title="Nueva carpeta"><i class="material-icons-outlined">folder</i></a></li>
				@endif
				@if($access['is_remove'] ==1)
				<li><a href="javascript://ajax"  onclick="DfsoftAjaxDelete();" class="tips btn btn-danger btn-sm btn-circle" title="{{ Lang::get('core.btn_remove') }}"><i class="material-icons-outlined">delete</i> </a></li>
				@endif
				<li><a href="/filemanager/updatefiles" class="tips btn btn-default btn-sm btn-circle button-update-dir" title="Actualizar listado" ><i class="material-icons-outlined">sync</i></a></li>
				<li><span id="div_folder_form">&nbsp; | &nbsp;</span><div id="new_folder_form" class="filters-group"><input type="text" name="new_folder_name" id="new_folder_name" class="form-control input-sm" style="display: inline-block;" placeholder="Nueva carpeta"/></div></li>
			</ul>
		</div>
		<div id="list-rows" class="files-list box-body dfs-clear">
		
		</div>
		<div id="ajax-pagination" class="dfs-mb-10 dfs-v-center">
			
		</div>
	</div>
	<div class="dfs-fr dfs-card shadow-upover c4" style="max-width: 320px;">
		<div id="buttons-side">
			<a href="#" class="toogle-button btn-side-upload active">Upload</a>
			<a href="#" class="toogle-button btn-side-activity">Activity</a>
			<a href="#" class="toogle-button btn-side-preview">Preview</a>
		</div>
		<div id="side-right-content">
			
		</div>
	</div>
	
</div>
</div>
</div>

<link href="{{ asset('/js/plugins/ajax-link/ajax-link.css') }}" rel="stylesheet">
<script type="text/javascript" src="{{ asset('/js/plugins/ajax-link/ajax-link.js') }}"></script>
<link href="{{ asset('/js/plugins/dfs-toast/dfs-toast-1.0.0.css') }}" rel="stylesheet">
<script type="text/javascript" src="{{ asset('/js/plugins/dfs-toast/dfs-toast-1.0.0.js') }}"></script>
<script>
var curr_det = 0;
// precargamos los parametros de la url
var _params = getUrlParams(window.location.href);
//console.log(typeof _params);

$(function(){

	$('#file_text_search').focus();
	
	$(".link-ajax").ajaxLink({
		config:{
			dfslinkTarget: '#list-rows',
			dfslinkMaintainurl: true,
			dfslinkAddHistory: false
		},
		onComplete: function(){
			let _params = getUrlParams(window.location.href);
			let _url = '/filemanager/pagination?';
			$("#ajax-pagination").load(_url + $.param(_params));
		}
    });

	$(".filter-type").on("click", function(e){
		e.preventDefault();
		$(this).toggleClass('active');
		_params = getUrlParams(window.location.href);
		updateBotonesFiltros();
		let tipos = getFilterTipo();
		if(!tipos){
			delete _params.tipo;
		}
		else{
			_params.tipo = tipos;
		}
		let __url = '/filemanager?' + $.param(_params);
		$("#list-rows").load(__url);
		$("#ajax-pagination").load('/filemanager/pagination?' + $.param(_params));
		history.pushState({}, "", getUrlPath(window.location.href) + '?' + $.param(_params));
	})

	$(".btn-side-upload").on("click", function(e){
		e.preventDefault();
		showUpload();
	});
	$(".btn-side-preview").on("click", function(e){
		e.preventDefault();
		console.log(curr_det);
		if(curr_det > 0){
			showFileDetail();
		}
	});

	$('#file-manager-content').on('click', 'a.folder-link, .list-dirs a', function(){
		let _href = $(this).attr('href');
		//console.log(_href);
		$('a.folder-link.active, .list-dirs a.active').removeClass('active');
		$('a[href="' + _href + '"]').addClass('active');
	});

	$("#list-rows").on("click", ".row", function(e){
		e.preventDefault();
		if(!$(this).hasClass('row-header')){
			$("#list-rows .active").removeClass('active');
			$(this).addClass('active');
			if($(this).find(".file-detail-link").length){
				showFileDetail();
				$(".btn-side-preview").show();
				changeBtnSide('preview');
			}
			else{
				$(".btn-side-preview").hide();
				showUpload();
			}
		}
	})

	$("#list-rows").on("dblclick", ".row", function(e){
		e.preventDefault();
		if(!$(this).hasClass('row-header') && $(this).find(".folder-link").length){
			console.log("doble click");
			$(this).find(".folder-link").trigger("click");
		}
	})
	
	$("#list-rows").on("click", ".file-detail-link", function(e){
		e.preventDefault();
		if(!$(this).closest('div.row').hasClass('row-header')){
			$("#list-rows .active").removeClass('active');
			$(this).closest('div.row').addClass('active');
			$(".btn-side-preview").show();
			changeBtnSide('preview');
			showFileDetail();
		}
	})

	$('.button-add-folder').on("click", function(e){
		e.preventDefault();
		$("#new_folder_name").val("");
		$("#div_folder_form").toggle();
		$("#new_folder_form").toggle();
		$("#new_folder_name").focus();
	})
	$("#new_folder_name").keydown(function(event){
		var keycode = (event.keyCode ? event.keyCode : event.which);
		if(keycode == 13){
			createFolder();
		}
	})
	
	$('.button-update-dir').on("click", function(e){
		e.preventDefault();
		_params = getUrlParams(window.location.href);
		$.ajax({
			url: '/filemanager/updatefilesdb?fk=' + _params.fk + '&sl=false',
			method: 'get'
		})
		.done(function(r){
			if(r.status == 'ok'){
				notyMessage(r.message);
				let _params = getUrlParams(window.location.href);
				$("#list-rows").load('/filemanager?' + $.param(_params));
				$("#ajax-pagination").load('/filemanager/pagination?' + $.param(_params));
			}
			else{
				notyMessageError(r.message);
			}
		})
		.fail(function(e){
			notyMessageError(e.message);
		});
	})
	$("#div_folder_form").hide();
	$("#new_folder_form").hide();

	// cuando hacemos submit
	$("#file_search_form").on("submit", function(e){
		e.preventDefault();
		_params = getUrlParams(window.location.href);
		_params.page = 1;
		_params.p = $("#file_text_search").val().trim();
		let __url = '/filemanager?' + $.param(_params);
		$("#list-rows").load(__url);
		$("#ajax-pagination").load('/filemanager/pagination?' + $.param(_params));
		history.pushState({}, "", getUrlPath(window.location.href) + '?' + $.param(_params));
	});

	// cargamos inicialmente el listado y la paginacion
	$("#list-rows").load('/filemanager?' + $.param(_params));
	$("#ajax-pagination").load('/filemanager/pagination?' + $.param(_params));
	$(".btn-side-preview").hide();
	$(".btn-side-activity").hide();

    $("#file-manager-content").on('click', 'a.selectFile', function(e){
        e.preventDefault();
        console.log('selectFile Clicked');
        window.parent.postMessage({
            mceAction: 'setUrl',
            url: $(this).attr('href')
        }, '*');
    });

	$("#file-manager-content").on('click', 'a.createWebP', function(e){
        e.preventDefault();
        $.ajax({
			url: $(this).attr('href'),
			method: 'get'
		})
		.done(function(r){
			if(r.status == 'ok'){
				notyMessage(r.message);
				$("#side-right-content").load('/filemanager/file/detail?fk=' + r.fid);
				changeBtnSide('detail');
				$(".btn-side-preview").show();
				changeBtnSide('preview');
			}
			else{
				notyMessageError(r.message);
			}
		})
		.fail(function(e){
			notyMessageError(e.message);
		});
    });

	console.log(_params);
	for (const key in _params) {
		if (Object.hasOwnProperty.call(_params, key)) {
			const element = _params[key];
			if(key == 'tipo'){
				let tipos = element.split('|');
				tipos.forEach(function(tipo){
					$(".filter-type[data-tipo='" + tipo + "']").addClass("active");
				});
			}
			else if(key == 'p' && element != ''){
				$("#file_text_search").val(element);
				$("#file_text_search").focus(function(){
					$(this).select();
				});
			}
		}
	}

	setTimeout(function(){
        showUpload();
    }, 1000);
	updateBotonesFiltros();
});

function updateBotonesFiltros(){
	let activos = $(".filter-type.active");
	if(activos.length==0){
		$(".filter-type").removeClass("off");
		$(".filter-type").addClass("on");
	}else{
		$(".filter-type").removeClass("on off");
		$(".filter-type").not(".active").addClass("off");
		activos.each(function(idx){
			$(this).addClass("on");
		});
	}
}
function getFilterTipo(){
	let activos = $(".filter-type.active");
	let tipos = [];
	if(activos.length>0){
		activos.each(function(idx){
			let _d = $(this).data();
			tipos.push(_d.tipo);
		});
	}

	return tipos.join('|');
}
function showFileDetail(){
	elem = $("#list-rows .active").find(".file-detail-link");
	let _d = elem.data();
	//if(curr_det != _d.fileKey){
		curr_det = _d.fileKey;
		$("#side-right-content").load('/filemanager/file/detail?fk=' + _d.fileKey);
		changeBtnSide('detail');
		console.log(_d);
	//}
}
function createFolder(){
	let _folder_name = $("#new_folder_name").val();
	let _params = getUrlParams(window.location.href);
	if(_folder_name.trim() != ''){
		$.ajax({
			url: '/filemanager/addfolder',
			method: 'post',
			data: {
				folder: _folder_name,
				fk: _params.fk
			},
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		})
		.done(function(r){
			if(r.status == 'ok'){
				notyMessage(r.message);
				let _params = getUrlParams(window.location.href);
				$("#list-rows").load('/filemanager?' + $.param(_params));
				$("#ajax-pagination").load('/filemanager/pagination?' + $.param(_params));
				$("#new_folder_name").val("");
				$("#div_folder_form").toggle();
				$("#new_folder_form").toggle();
			}
			else{
				notyMessageError(r.message);
			}
		})
		.fail(function(e){
			notyMessageError(e.message);
		});
	}
}

function changeBtnSide(type){
	$("#buttons-side .active").removeClass("active");
	$(".btn-side-" + type).addClass('active');
}

var dzone = null;
function showUpload(){
	$("#side-right-content").html('<h4>Upload File</h4><div id="dpz-upload" class="dpz-files">Drag and drop your files here.</div>');
	//$("div#dpz-upload").addClass('dropzone');
	_params = getUrlParams(window.location.href);
	dzone = $("div#dpz-upload").dropzone({
		url: "/filemanager/file",
		autoProcessQueue: false,
		autoQueue: false,
		paramName: 'archivo',
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		init: function(){
			let dz = this;

			dz.on("sending", function(file, xhr, formData) {
				formData.append("fk", _params.fk);
			});
			
			dz.on("addedfiles", function(_files){
                let files = (typeof _files == 'File') ? _files : Array.from(_files);
                //console.log(files);
				files.forEach(file => {
					$.ajax({
						url: '/filemanager/file/exist?fk=' + _params.fk + '&filename=' + encodeURIComponent(file.name),
						method: 'get'
					})
					.done(function(r){
						if(r.exists == true){
							if(window.confirm('el archivo -' + file.name + '- ya existe en este directorio deseas remplazarlo?')){
								dz.enqueueFile(file);
								dz.processQueue();
							}
							else{
								dz.removeFile(file);
							}
						}
						else{
							dz.enqueueFile(file);
							dz.processQueue();
						}
					})
					.fail(function(e){
						notyMessageError(e.message);
						dz.removeFile(file);
					});
					
				});
				//console.log(files);
				dz.processQueue();
			});

			dz.on("complete", function(file){

				// eliminamos el archivo subido de la lista
				notyMessage(file.name + ' subió de forma correcta.');
				setTimeout(unlistFile, 2000, file);

				// si existen mas archivos procesamos la fila
				if(dz.getQueuedFiles().length > 0){
					dz.processQueue();
				}
			});

			dz.on("queuecomplete", function(){
				$("#list-rows").load('/filemanager?' + $.param(_params));
				$("#ajax-pagination").load('/filemanager/pagination?' + $.param(_params));
			});

			dz.on('error', function(file, e) {
				notyMessageError(file.name + ': ' + e.message);
			});

			let unlistFile = function(file){
				dz.removeFile(file);
			}
		}
	});
	
	changeBtnSide('upload');
}

function DfsoftAjaxDelete(){
	var total = $('input[class="ids"]:checkbox:checked').length;
	_params = getUrlParams(window.location.href);
	if(confirm('Confirma que deseas eliminar estos archivos ?'))
	{
		$.ajax({
			url: '/filemanager/file/delete',
			method: 'post',
			data: $("#DfsoftTable").serialize(),
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		})
		.done(function(r){
			r.status.forEach(function(stat, idx){
				if(stat == 'ok'){
					notyMessage(r.message[idx]);
				}
				else{
					notyMessageError(r.message[idx]);
				}
			})
			
			$("#list-rows").load('/filemanager?' + $.param(_params));
			$("#ajax-pagination").load('/filemanager/pagination?' + $.param(_params));
		})
		.fail(function(e){
			notyMessageError(e.message);
		});
	}	
}
</script>
</body>
</html>