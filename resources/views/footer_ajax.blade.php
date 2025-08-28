@if(!isset($only_pagination) || !$only_pagination)
<div class="table-footer">
<div class="row">
	<div class="col-sm-12 col-md-7 col-lg-6">
	<div class="table-actions" style=" padding: 10px 0">
	@php  
		$pages = array(5,10,20,30,50); 
		$orders = array('asc','desc');
    @endphp
	<select name="rows" class="select-alt ajax-select" >
		<option value=""> Registros </option>
		@foreach($pages as $p)
		<option value="{{ $p }}" 
		@if(isset($pager['rows']) && $pager['rows'] == $p) 
			selected="selected"
		@endif	
		>{{ $p }}</option>
		@endforeach
	</select>
	<select name="sort" class="select-alt ajax-select"  >
		<option value=""> {{ Lang::get('core.grid_sort') }} </option>	 
		@foreach($tableGrid as $field)
		@if($field['view'] =='1' && $field['sortable'] =='1') 
			<option value="{{ $field['field'] }}" 
			@if(isset($pager['sort']) && $pager['sort'] == $field['field']) 
				selected="selected"
			@endif	
			>{{ $field['label'] }}</option>
		@endif
		@endforeach
	</select>
	<select name="order" class="select-alt ajax-select">
		<option value=""> {{ Lang::get('core.grid_order') }}</option>
		@foreach($orders as $o)
		<option value="{{ $o }}"
		@if(isset($pager['order']) && $pager['order'] == $o)
			selected="selected"
		@endif	
		>{{ ucwords($o) }}</option>
		@endforeach
	</select>
	</div>					
	</div>
	<div id="ajax-pagination" class="col-sm-12 col-md-5 col-lg-6">
@endif
	<p class="pull-left" style=" padding: 15px 15px 0; vertical-align:baseline">
	Total: <b>{{ $pagination->total() }}.</b>
	</p>
	{!! $pagination->appends($pager)->links() !!}
@if(!isset($only_pagination) || !$only_pagination)
	</div>
</div>
</div>
@endif
<script>
$(function() {
	$("#ajax-pagination a").on("click", "a", function(e){
		$("#ajax-pagination a.active").removeClass("active");
		$(this).addClass("active");
	})
	createAjaxPagination();
})
function createAjaxPagination(){
	$("#ajax-pagination a").ajaxLink({
		config:{
			dfslinkTarget: '#list-rows',
			dfslinkMaintainurl: true
		},
		onComplete: function(){
			let _params = getUrlParams(window.location.href);
			let pag_url = '{{ $pagination->path() }}/pagination?';
			
			if(pag_url.substring(0,1) != '/') pag_url = '/' + pag_url;

			$("#ajax-pagination").load(pag_url + $.param(_params));
		}
	})
}
</script>