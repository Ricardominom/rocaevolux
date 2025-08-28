@extends('layouts.app')
@section('content')

<div class="container">

	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small> Attributes administration </small></h1>
		<ol class="breadcrumb">
			<li><a href="#"> Dashboard</a></li>
            <li><a href="/collections"> Collections </a></li>
			<li  class="active"> Attributes </li>
		</ol>
	</div>

	<div class="content">

		<div class="dfs-card dfs-clear dfs-flex">

			<div class="c2 dfs-pb-50">
				
				<div id="list2" class="dd myadmin-dd-empty " style="min-height:350px; border: 1px solid #f4f4f4; border-radius: 10px; padding: 5px;">
					<ol class="dd-list">
						@foreach ($menus as $_menu)
							<li data-id="{{$_menu['menu_id']}}" class="dd-item dd3-item">
								<div class="dd-handle dd3-handle"><span class="material-icons-outlined">drag_handle</span></div><div class="dd3-content">{{$_menu['menu_name']}}
									<a href="{{ URL::to('/collections/attrs/'.$_menu['menu_id'])}}" class='dfs-fr'><span class="material-icons-outlined">settings</span></a>
								</div>
								@if(isset($_menu['childs']) && count($_menu['childs']) > 0)
									<ol class="dd-list" style="">
										@foreach ($_menu['childs'] as $menu2)
										<li data-id="{{$menu2['menu_id']}}" class="dd-item dd3-item">
											<div class="dd-handle dd3-handle"><span class="material-icons-outlined">drag_handle</span></div><div class="dd3-content">{{$menu2['menu_name']}}
												<a href="{{ URL::to('/collections/attrs/'.$menu2['menu_id'])}}" class='dfs-fr'><span class="material-icons-outlined">settings</span></a>
											</div>
											@if(isset($menu2['childs']) && count($menu2['childs']) > 0)
											<ol class="dd-list" style="">
												@foreach($menu2['childs'] as $menu3)
													<li data-id="{{$menu3['menu_id']}}" class="dd-item dd3-item">
														<div class="dd-handle dd3-handle"><span class="material-icons-outlined">drag_handle</span></div><div class="dd3-content">{{ $menu3['menu_name'] }}
															<a href="{{ URL::to('/collections/attrs/'.$menu3['menu_id'])}}" class='dfs-fr'><span class="material-icons-outlined">settings</span></a>
														</div>
													</li>	
												@endforeach
											</ol>
											@endif
										</li>							
										@endforeach
									</ol>
								@endif
							</li>
						@endforeach			  
					</ol>
				</div>
				{!! Form::open(array('url'=>'/collections/attrs/saveorder?pos=attrs_collections&lang=' . $menu_lang, 'class'=>'form-horizontal','files' => true)) !!}	
					<input type="hidden" name="reorder" id="reorder" value="" />
					<div class="infobox infobox-danger fade in">
						<p> Drag and drop to reorder attributes </p>
					</div>
		
					<button type="submit" class="btn btn-primary "> Update Order </button>
				{!! Form::close() !!}
			</div>

			<div class="c2">
	
				{!! Form::open(array('url'=>'/collections/attrs')) !!}
				
					<input type="hidden" name="menu_id" id="menu_id" value="{{ $row['menu_id'] ?? '' }}" />	

					@if($errors->all())
					<div class="form-g">
		 				<ul class="parsley-error-list">
						@foreach($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
						</ul>
					</div>
					@endif
				
					{!! Form::hidden('parent_id', ($row['parent_id'] ?? '')) !!}
					
					<div class="form-g">
						<label for="menu_name">Attribute Name</label>
						@if(isset($row['menu_icons']) && $row['menu_icons'] == 'option')
						<div class="text">
							{{ $attr_name ?? '' }}
							<input type="hidden" name="menu_name" value="{{ $row['menu_name'] ?? '' }}">
						</div>
						@else
						<div class="field">
							{!! Form::text('menu_name', ($row['menu_name'] ?? ''), array('id' => 'menu_name', 'placeholder'=>'','required'=>'true')) !!}
						</div>
						@endif
					</div>
					@if(!isset($row['menu_icons']) || $row['menu_icons'] != 'attribute')
                    <div class="form-g">
						<label for="options">Attribute options</label>
						<div class="field">
                            <textarea name="options" id="options" rows="5" required>{!! (!empty($row['menu_name'])) ? $row['menu_name'] : '' !!}</textarea>
						</div>
					</div>
					@else
                    <input type="hidden" name="options" value="" />
					@endif
                    <input type="hidden" name="menu_lang" value="{{ $menu_lang }}" />
                    <input type="hidden" name="menu_type" value="external" />
                    <input type="hidden" name="position" value="attrs_collections" />
                    <input type="hidden" name="module" value="collections" />
                    <input type="hidden" name="active" value="1" />
                    <input type="hidden" name="allow_guest" value="1" />
                    <input type="hidden" name="menu_icons" value="" />
                    

					<input type="hidden" name="menu_lang" value="{{ $menu_lang }}">
					<div class="action-buttons">
						<div class="field">
							<button type="submit" class="btn btn-primary "> {{ Lang::get('core.sb_submit') }} </button>
                            <button type="button" onclick="javascript: window.location = '/collections/attrs';" class="btn btn-primary "> Cancel </button>
							@if(isset($row['menu_id']) && $row['menu_id'] !='')
							<button type="button" onclick="DfsoftConfirmDelete('{{ url('/collections/attrs/delete/'.$row['menu_id'])}}')" class="btn btn-danger"> {{ Lang::get('core.btn_remove') }} </button>
							@endif	
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>

	</div>
</div>
@stop

@section('posjs')
<script type="text/javascript" src="{{ asset('js/plugins/nestable/jquery.nestable.js') }}"></script>
<link href="{{ asset('js/plugins/nestable/nestable.css') }}" rel="stylesheet" type="text/css" />
<script>
$(document).ready(function(){

	$('.dd').nestable();
	update_out('#list2',"#reorder");
	$('#list2').on('change', function() {
		var out = $('#list2').nestable('serialize');
		$('#reorder').val(JSON.stringify(out));

	});

	$('.ext-link').hide();

});
	
function update_out(selector, sel2){
	var out = $(selector).nestable('serialize');
	$(sel2).val(JSON.stringify(out));
}
</script>
@endsection