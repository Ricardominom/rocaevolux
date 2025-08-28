

{!! Form::open(array('url'=>'events/savepublic', 'class'=>'form-horizontal','files' => true , 'parsley-validate'=>'','novalidate'=>' ')) !!}
	@if(Session::has('messagetext'))
		{!! Session::get('messagetext') !!}
	@endif
	<ul class="parsley-error-list">
		@foreach($errors->all() as $error)
			<li>{{ $error }}</li>
		@endforeach
	</ul>

<div class="col-md-12"><div class="card-box shadow-upover">
						<fieldset><legend> Events</legend>
									
									  <div class="form-group  " >
										<label for="Event Id" class=" control-label col-md-4 text-left"> Event Id </label>
										<div class="col-md-6">
										  <input  type='text' name='event_id' id='event_id' value='{{ $row['event_id'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Event Name" class=" control-label col-md-4 text-left"> Event Name </label>
										<div class="col-md-6">
										  <input  type='text' name='event_name' id='event_name' value='{{ $row['event_name'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Event Image" class=" control-label col-md-4 text-left"> Event Image </label>
										<div class="col-md-6">
										  <input  type='text' name='event_image' id='event_image' value='{{ $row['event_image'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Event Date Location" class=" control-label col-md-4 text-left"> Event Date Location </label>
										<div class="col-md-6">
										  <input  type='text' name='event_date_location' id='event_date_location' value='{{ $row['event_date_location'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Event Text" class=" control-label col-md-4 text-left"> Event Text </label>
										<div class="col-md-6">
										  <textarea name='event_text' rows='5' id='event_text' class='form-control input-sm '  
				           >{{ $row['event_text'] ?? '' }}</textarea> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Meta Description" class=" control-label col-md-4 text-left"> Meta Description </label>
										<div class="col-md-6">
										  <input  type='text' name='meta_description' id='meta_description' value='{{ $row['meta_description'] ?? '' }}' 
						     class='form-control input-sm ' /> 
										 </div> 
										 <div class="col-md-2">
										 	
										 </div>
									  </div> 					
									  <div class="form-group  " >
										<label for="Meta Kewords" class=" control-label col-md-4 text-left"> Meta Kewords </label>
										<div class="col-md-6">
										  <input  type='text' name='meta_kewords' id='meta_kewords' value='{{ $row['meta_kewords'] ?? '' }}' 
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
