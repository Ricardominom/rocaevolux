<div class="container" style="padding-top:25px;">	
    <div class="row m-b-lg animated fadeInDown delayp1 text-center">
        <h3> {{ $pageTitle }} <small> {{ $pageNote }} </small></h3>
        <hr />       
    </div>
</div>
<div class="container m-t">		
<div class="table-responsive">    
    <table class="table table-striped table-bordered">
        <thead>
			<tr>
				<th> No </th>
				@foreach ($tableGrid as $t)
					@if($t['view'] =='1')				
						<?php $limited = isset($t['limited']) ? $t['limited'] :''; ?>
						@if(SiteHelpers::filterColumn($limited ))
						
							<th>{{ $t['label'] }}</th>			
						@endif 
					@endif
				@endforeach
				<th>

				</th>
				
			  </tr>
        </thead>

        <tbody>        						
            @foreach ($rowData as $row)
                <tr>
				<td> {{ ++$i }}</td>									
				 @foreach ($tableGrid as $field)
					 @if($field['view'] =='1')
					 	<?php $limited = isset($field['limited']) ? $field['limited'] :''; ?>
					 	@if(SiteHelpers::filterColumn($limited ))
						 <td>					 
						 	{!! SiteHelpers::formatRows($row->{$field['field']},$field,$row) !!}						 
						 </td>
						@endif	
					 @endif					 
				 @endforeach
				 <td>
					<a href="?view={{ $row->{key} }}" oncl> <i class="fa fa-search"></i></a> 				
					
				</td>				 
                </tr>
				
            @endforeach
              
        </tbody>        

    </table>  
</div>  
<div class="text-center"> {!! $pagination->render() !!}</div>


</div> s " > {{ Lang::get('core.sb_apply') }}</button>
					<button type="submit" name="submit" class="btn btn-primary " > {{ Lang::get('core.sb_save') }}</button>
					<button type="button" onclick="location.href='{{ URL::to('{class}?return='.$return) }}' " class="btn btn-danger  ">  {{ Lang::get('core.sb_cancel') }} </button>
				</div>
			</div>
			<div style="clear:both"></div>
			{!! Form::close() !!}
		</div>

	</div>

</div>	
	 
<script type="text/javascript">
$(document).ready(function() { 
	{masterdetailjs}
	{form_javascript} 

	$('.removeMultiFiles').on('click',function(){
		var removeUrl = '{{ url("{class}/removefiles?file=")}}'+$(this).attr('url');
		$(this).parent().remove();
		$.get(removeUrl,function(response){});
		$(this).parent('div').empty();	
		return false;
	});		
	
});
</script>		 
@stop