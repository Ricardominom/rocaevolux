<br>
<a href="{{ URL($public_url) }}" target="_blank" class="dfs-fr"><i class="material-icons-outlined">open_in_new</i></a>
<h3>Archivo</h3>
<hr>
<div class="preview-file">
@if(isset($previewType))
	@if($previewType == 'image')
	<img src="{{ $public_url }}" />
	@elseif($previewType == 'video')
	<video width="320" height="240" controls>
		<source src="{{ $public_url }}" type="video/{{ $fileinfo->extension }}">
		<i class="icon-filter icono-{{ $row->tipo }}"></i>
	</video>
	@elseif($previewType == 'audio')
	<audio controls muted>
		<source src="{{ $public_url }}" type="audio/{{ $fileinfo->extension }}">
		<i class="icon-filter icono-{{ $row->tipo }}"></i>
	</audio>
	@elseif($previewType == 'adobe-acrobat')
	<object data="{{ $public_url }}#zoom=20" width="100%" height="240">
	<i class="icon-filter icono-{{ $row->tipo }}"></i>
	</object>
	@elseif($previewType == 'microsoft-word' || $previewType == 'microsoft-excel' || $previewType == 'microsoft-powerpoint')
	<iframe src='https://view.officeapps.live.com/op/embed.aspx?src={{ URL($public_url) }}' width='100%' height='240' frameborder='0'></iframe>
	@endif
@else
<i class="icon-filter icono-{{ $row->tipo }}"></i>
@endif
</div>
<br><b class="file-name">{{ $row->nombre_archivo }}</b>
<p>Size: {{ $file_weight }} @if(isset($file_w_h) && $file_w_h)<small>({{ $file_w_h[0] . ' x ' . $file_w_h[1] }})</small>@endif</p>
<small style="word-wrap: break-word;">{{ URL($public_url) }} <br> 
	<a href="{{ $public_url }}" class="selectFile" target="_blank"><span class="material-icons-outlined">check_box</span></a>
	@if($row->tipo == 'image' && $fileinfo->extension != 'webp')<a href="/filemanager/convertwebp/{{ $row->id_archivo }}" class="createWebP"><span class="material-icons-outlined">image</span> WebP</a></small>@endif
	<br>
<hr>
<h4>Replace file</h4>
<div id="dpz-replace" class="dpz-files">
	if you want to replace this file, drag and drop the new file here
</div>


<script>
	_params = getUrlParams(window.location.href);
	$("div#dpz-replace").dropzone({
		url: "/filemanager/file/replace",
		paramName: 'archivo',
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		init: function(){
			let dzr = this;

			dzr.on("sending", function(file, xhr, formData) {
				formData.append("rfk", {{ $row->id_archivo }});
			});

			dzr.on("success", function(file, r){
				// eliminamos el archivo subido de la lista
				notyMessage(r.message);
				setTimeout(unlistFile, 2000, file);
			});

			dzr.on('error', function(file, e) {
				notyMessageError(e.message);
			});

			let unlistFile = function(file){
				dzr.removeFile(file);
			}
		}
	});
</script>