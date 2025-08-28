 {!! Form::open(array('url'=>'dfsoft/module/dobuild/'.$module_name, 'class'=>'form-horizontal','id'=>'rebuildForm')) !!}
	<div class="text-center result"></div>
	<p class="text-center" style="font-weight: bold;">
		<b> Generar todo el código </b> <br />
		<span class="text-center"> <i class="icon-arrow-down3"></i> </span>
	</p>
	<div class="form-g">
		<div class="field">
			<a href="{{ url('dfsoft/module/rebuild/'.$module_id )}}" class="btn btn-danger" id="rebuild"> Regenerar todo el código </a> 
		</div>
	</div> 
	<hr />
	<p class="text-center " style="font-weight: bold;">
		<b>Ó Generar el código por separado</b> 
	</p>
	<h5> Backend View </h5>
	<hr />
	<div class="form-g">
		<label>Controladores </label>
		<div class="field">
			<input name="controller" type="checkbox" id="controller" value="1">
			<label for="controller">{{ ucwords($module) }}Controller.php</label>
	 	</div>
	</div>  

	<div class="form-g">
		<label>Modelo </label>
		<div class="field">
			<input name="model" type="checkbox" id="model" value="1">
			<label for='model'>{{ ucwords($module) }}.php Model</label>
		</div>
	</div>
  
	<div class="form-g">
		<label>Listado </label>
		<div class="field">
			<input name="grid" type="checkbox" id="grid" value="1">
			<label for="grid">index.blade.php  at <code>views/{{ $module }}/</code> folder</label>
		</div> 
	</div>  

	<div class="form-g">
		<label>Forma </label>
		<div class="field">
			<input name="form" type="checkbox" id="form" value="1" checked>
			<label class="">form.blade.php at <code>views/{{ $module }}/</code> folder </label>
		</div>
	</div>        
  
	<div class="form-g">
		<label>Detalle  </label>
		<div class="field">
			<input name="view" type="checkbox" id="view" value="1" checked>
			<label for="view">view.blade.php at <code>views/{{ $module }}/</code> folder </label>
			<input name="rebuild" type="hidden" id="rebuild" value="ok">
			<input name="module_id" type="hidden" id="module_id" value="{{ $module_id }}">
		</div> 
	</div>   
	<hr />
 	<h5> Vista publica</h5>
  	<hr />
  	<div class="form-g">
		<label>Lista Publica </label>
		<div class="field">
			<input name="frontgrid" type="checkbox" id="frontgrid" value="1" >
			<label for="frontgrid">index.blade.php at <code>views/{{ $module }}/public/</code> folder </label>
		</div>
	</div>

	<div class="form-g">
		<label>Detalle público </label>
		<div class="field">
			<input name="frontview" type="checkbox" id="frontview" value="1" >
			<label for='frontview'>view.blade.php at <code>views/{{ $module }}/public/</code> folder </label>
		</div>
	</div>

	<div class="form-g">
		<label>Forma publica </label>
		<div class="field">
			<input name="frontform" type="checkbox" id="frontform" value="1" >
			<label for="">form.blade.php at <code>views/{{ $module }}/public </code> folder </label>
		</div>
	</div> 


	<div class="action-buttons">
		<div class="field">
			<button type="submit" name="submit" id="submitRbld" class="btn btn-sm btn-danger"> Re-Build Now</button>
		</div>
	</div>       

 {!! Form::close() !!}
 <script type="text/javascript">
	$(function(){

		$('#rebuild').click(function () {
			var url = $(this).attr("href");
			$(this).html('<i class="icon-spinner7"></i> Processing .... ');
			$.get(url, function( data ) {
			  $( ".result" ).html( '<p class="alert alert-success">'+data.message+'</p>' );
			 $('#rebuild').html('<i class="icon-spinner7"></i>  Rebuild All Codes ');
			});
			return false;
		})
		/*
		$('input[type="checkbox"],input[type="radio"]').iCheck({
			checkboxClass: 'icheckbox_square-red',
			radioClass: 'iradio_square-red',
		});	
		*/

		$('#rebuildForm').submit(function(){
			var act = $(this).attr('action');
			 $('#submitRbld').html('<i class="icon-spinner7"></i> Processing .... ');
			$.post(act,$(this).serialize(),
				function(data){
					if(data.status=='success')
					{
						$.get(data.url, function( json ) {
							$( ".result" ).html( '<p class="alert alert-success">'+json.message+'</p>' );
							$('#submitRbld').html('<i class="icon-spinner7"></i>  Rebuild Now ');
							 alert(json.message)
						});	
					}
				  
				}, "json");
			return false;
		});
		
	})
 </script>

