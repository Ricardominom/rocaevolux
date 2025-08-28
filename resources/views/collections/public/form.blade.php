

{!! Form::open(array('url'=>'collections/savepublic', 'class'=>'form-horizontal','files' => true , 'parsley-validate'=>'','novalidate'=>' ')) !!}
	@if(Session::has('messagetext'))
		{!! Session::get('messagetext') !!}
	@endif
	<ul class="parsley-error-list">
		@foreach($errors->all() as $error)
			<li>{{ $error }}</li>
		@endforeach
	</ul>

<div class="col-md-12"><div class="card-box shadow-upover">
						<fieldset><legend> Collections</legend>
									
									  <div class="form-group  " >
										<label for="Collection Id" class=" control-label col-md-4 text-left"> Collection Id </label>
										<div class="col-md-6">
										  <input  type='text' name='collection_id' id='collection_id' value='{{ $row['collection_id'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Product Name" class=" control-label col-md-4 text-left"> Product Name </label>
										<div class="col-md-6">
										  <input  type='text' name='product_name' id='product_name' value='{{ $row['product_name'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Product Slug" class=" control-label col-md-4 text-left"> Product Slug </label>
										<div class="col-md-6">
										  <input  type='text' name='product_slug' id='product_slug' value='{{ $row['product_slug'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Product Photo" class=" control-label col-md-4 text-left"> Product Photo </label>
										<div class="col-md-6">
										  <input  type='text' name='product_photo' id='product_photo' value='{{ $row['product_photo'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Product Slider" class=" control-label col-md-4 text-left"> Product Slider </label>
										<div class="col-md-6">
										  <textarea name='product_slider' rows='5' id='product_slider' class='form-control input-sm '  
				           >{{ $row['product_slider'] ?? '' }}</textarea> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Product Info Content" class=" control-label col-md-4 text-left"> Product Info Content </label>
										<div class="col-md-6">
										  <textarea name='product_info_content' rows='5' id='product_info_content' class='form-control input-sm '  
				           >{{ $row['product_info_content'] ?? '' }}</textarea> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Tiles Catalog Title" class=" control-label col-md-4 text-left"> Tiles Catalog Title </label>
										<div class="col-md-6">
										  <input  type='text' name='tiles_catalog_title' id='tiles_catalog_title' value='{{ $row['tiles_catalog_title'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Tiles Catalog Content" class=" control-label col-md-4 text-left"> Tiles Catalog Content </label>
										<div class="col-md-6">
										  <textarea name='tiles_catalog_content' rows='5' id='tiles_catalog_content' class='form-control input-sm '  
				           >{{ $row['tiles_catalog_content'] ?? '' }}</textarea> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Tiles Catalog Cols" class=" control-label col-md-4 text-left"> Tiles Catalog Cols </label>
										<div class="col-md-6">
										  <input  type='text' name='tiles_catalog_cols' id='tiles_catalog_cols' value='{{ $row['tiles_catalog_cols'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Tech Specs Title" class=" control-label col-md-4 text-left"> Tech Specs Title </label>
										<div class="col-md-6">
										  <input  type='text' name='tech_specs_title' id='tech_specs_title' value='{{ $row['tech_specs_title'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Tech Specs Content" class=" control-label col-md-4 text-left"> Tech Specs Content </label>
										<div class="col-md-6">
										  <input  type='text' name='tech_specs_content' id='tech_specs_content' value='{{ $row['tech_specs_content'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Project Title" class=" control-label col-md-4 text-left"> Project Title </label>
										<div class="col-md-6">
										  <input  type='text' name='project_title' id='project_title' value='{{ $row['project_title'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Projects Content" class=" control-label col-md-4 text-left"> Projects Content </label>
										<div class="col-md-6">
										  <textarea name='projects_content' rows='5' id='projects_content' class='form-control input-sm '  
				           >{{ $row['projects_content'] ?? '' }}</textarea> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Brochure Sellsheet Title" class=" control-label col-md-4 text-left"> Brochure Sellsheet Title </label>
										<div class="col-md-6">
										  <input  type='text' name='brochure_sellsheet_title' id='brochure_sellsheet_title' value='{{ $row['brochure_sellsheet_title'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Brochure Sellsheet Content" class=" control-label col-md-4 text-left"> Brochure Sellsheet Content </label>
										<div class="col-md-6">
										  <input  type='text' name='brochure_sellsheet_content' id='brochure_sellsheet_content' value='{{ $row['brochure_sellsheet_content'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Video Title" class=" control-label col-md-4 text-left"> Video Title </label>
										<div class="col-md-6">
										  <input  type='text' name='video_title' id='video_title' value='{{ $row['video_title'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Video Content" class=" control-label col-md-4 text-left"> Video Content </label>
										<div class="col-md-6">
										  <input  type='text' name='video_content' id='video_content' value='{{ $row['video_content'] ?? '' }}' 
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
