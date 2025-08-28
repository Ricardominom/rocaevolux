

{!! Form::open(array('url'=>'catalogs/savepublic', 'class'=>'form-horizontal','files' => true , 'parsley-validate'=>'','novalidate'=>' ')) !!}
	@if(Session::has('messagetext'))
		{!! Session::get('messagetext') !!}
	@endif
	<ul class="parsley-error-list">
		@foreach($errors->all() as $error)
			<li>{{ $error }}</li>
		@endforeach
	</ul>

<div class="col-md-12"><div class="card-box shadow-upover">
						<fieldset><legend> Catalogs</legend>
									
									  <div class="form-group  " >
										<label for="Catalog Id" class=" control-label col-md-4 text-left"> Catalog Id </label>
										<div class="col-md-6">
										  <input  type='text' name='catalog_id' id='catalog_id' value='{{ $row['catalog_id'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Catalog Title" class=" control-label col-md-4 text-left"> Catalog Title </label>
										<div class="col-md-6">
										  <input  type='text' name='catalog_title' id='catalog_title' value='{{ $row['catalog_title'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Catalog Image" class=" control-label col-md-4 text-left"> Catalog Image </label>
										<div class="col-md-6">
										  <input  type='text' name='catalog_image' id='catalog_image' value='{{ $row['catalog_image'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Catalog File" class=" control-label col-md-4 text-left"> Catalog File </label>
										<div class="col-md-6">
										  <input  type='text' name='catalog_file' id='catalog_file' value='{{ $row['catalog_file'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Catalog Category" class=" control-label col-md-4 text-left"> Catalog Category </label>
										<div class="col-md-6">
										  <input  type='text' name='catalog_category' id='catalog_category' value='{{ $row['catalog_category'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Catalog Status" class=" control-label col-md-4 text-left"> Catalog Status </label>
										<div class="col-md-6">
										  <input  type='text' name='catalog_status' id='catalog_status' value='{{ $row['catalog_status'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Created At" class=" control-label col-md-4 text-left"> Created At </label>
										<div class="col-md-6">
										  <input  type='datetime' name='created_at' id='created_at' value='{{ $row['created_at'] ?? '' }}' 
					     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Updated At" class=" control-label col-md-4 text-left"> Updated At </label>
										<div class="col-md-6">
										  <input  type='datetime' name='updated_at' id='updated_at' value='{{ $row['updated_at'] ?? '' }}' 
					     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> </fieldset>
			</div></div>
			
	<div style="clear:both"></div>
	<div class="form-group">
		<label class="col-sm-4 text-right">&nbsp;</label>
		<div class="col-sm-8">	
			<button type="submit" name="apply" class="btn btn-info btn-sm" ><i class="fa  fa-check-circle"></i> {{ Lang::get('core.sb_apply') }}</button>
			<button type="submit" name="submit" class="btn btn-primary btn-sm" ><i class="fa  fa-save "></i> {{ Lang::get('core.sb_save') }}</button>
		</div>
	</div>
		 
{!! Form::close() !!}
		 
<script type="text/javascript">
$(document).ready(function() { 
	
	 

	$('.removeCurrentFiles').on('click',function(){
		var removeUrl = $(this).attr('href');
		$.get(removeUrl,function(response){});
		$(this).parent('div').empty();	
		return false;
	});		
	
});
</script>
