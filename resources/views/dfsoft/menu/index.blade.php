@extends('layouts.app')
@section('content')

<div class="container">

	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="#"> Dashboard</a></li>
			<li  class="active"> {{ $pageTitle }} </li>
		</ol>
	</div>

	<div class="content">

		<ul class="dfs-tabs">
			<li @if($active == 'site') class="active" @endif ><a href="{{ url('dfsoft/menu?pos=site')}}"> {{ Lang::get('core.tab_topmenu') }} </a></li>
			<li @if($active == 'cornernav') class="active" @endif><a href="{{ url('dfsoft/menu?pos=cornernav')}}"> {{ Lang::get('core.tab_cornernav') }}</a></li>
			<li @if($active == 'footer') class="active" @endif><a href="{{ url('dfsoft/menu?pos=footer')}}"> {{ Lang::get('core.tab_footer') }}</a></li>	
			<li @if($active == 'app') class="active" @endif><a href="{{ url('dfsoft/menu?pos=app')}}"> {{ Lang::get('core.tab_sidemenu') }}</a></li>	
		</ul>
		<div class="dfs-card dfs-clear dfs-flex">

			<div class="c2 dfs-pb-50">
				@if(config('dfsoft.cnf_multilang') == 1 && $active == 'top')
				@php
					$lang = SiteHelpers::langOption();
				@endphp
				<div>
					<select id="change-lang-menu">
						@foreach($lang as $l)
						<option value="{{ $l['folder'] }}" @if($l['folder'] == $menu_lang) selected @endif> {{ $l['name'] }}</option>
						@endforeach
					</select>
				</div>
				@endif
				
				<div id="list2" class="dd myadmin-dd-empty " style="min-height:350px; border: 1px solid #f4f4f4; border-radius: 10px; padding: 5px;">
					<ol class="dd-list">
						@foreach ($menus as $_menu)
							<li data-id="{{$_menu['menu_id']}}" class="dd-item dd3-item">
								<div class="dd-handle dd3-handle"><span class="material-icons-outlined">drag_handle</span></div><div class="dd3-content">{{$_menu['menu_name']}}
									<a href="{{ URL::to('dfsoft/menu/index/'.$_menu['menu_id'].'?pos='.$active.'&lang='.$menu_lang)}}" class='dfs-fr'><span class="material-icons-outlined">settings</span></a>
								</div>
								@if(isset($_menu['childs']) && count($_menu['childs']) > 0)
									<ol class="dd-list" style="">
										@foreach ($_menu['childs'] as $menu2)
										<li data-id="{{$menu2['menu_id']}}" class="dd-item dd3-item">
											<div class="dd-handle dd3-handle"><span class="material-icons-outlined">drag_handle</span></div><div class="dd3-content">{{$menu2['menu_name']}}
												<a href="{{ URL::to('dfsoft/menu/index/'.$menu2['menu_id'].'?pos='.$active.'&lang='.$menu_lang)}}" class='dfs-fr'><span class="material-icons-outlined">settings</span></a>
											</div>
											@if(isset($menu2['childs']) && count($menu2['childs']) > 0)
											<ol class="dd-list" style="">
												@foreach($menu2['childs'] as $menu3)
													<li data-id="{{$menu3['menu_id']}}" class="dd-item dd3-item">
														<div class="dd-handle dd3-handle"><span class="material-icons-outlined">drag_handle</span></div><div class="dd3-content">{{ $menu3['menu_name'] }}
															<a href="{{ URL::to('dfsoft/menu/index/'.$menu3['menu_id'].'?pos='.$active.'&lang='.$menu_lang)}}" class='dfs-fr'><span class="material-icons-outlined">settings</span></a>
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
				{!! Form::open(array('url'=>'dfsoft/menu/saveorder/?pos=' . request()->input('pos','top') . '&lang=' . $menu_lang, 'class'=>'form-horizontal','files' => true)) !!}	
					<input type="hidden" name="reorder" id="reorder" value="" />
					<div class="infobox infobox-danger fade in">
						<p> {{ Lang::get('core.t_tipsdrag') }} <br>
						{{ Lang::get('core.t_tipsnote') }} </p>
					</div>
		
					<button type="submit" class="btn btn-primary ">  {{ Lang::get('core.sb_reorder') }} </button>
				{!! Form::close() !!}
			</div>

			<div class="c2">
	
				{!! Form::open(array('url'=>'dfsoft/menu/save/', 'class'=>'form-horizontal','files' => true  , 'parsley-validate'=>'','novalidate'=>' ')) !!}
				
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
						<label for="menu_name">{{ Lang::get('core.fr_mtitle') }}  </label>
						<div class="field">
							{!! Form::text('menu_name', ($row['menu_name'] ?? ''), array('id' => 'menu_name', 'placeholder'=>'','required'=>'true')) !!}
						</div>
					</div>
					<div class="form-g" >
						<label> {{ Lang::get('core.fr_mtype') }}  </label>
						<div class="field menutype">
							<input type="radio" name="menu_type" id="menu_type_internal" value="internal" required="true" 
							@if(isset($row['menu_type']) && ($row['menu_type'] == 'internal' || $row['menu_type']== '')) checked="checked" @endif /> <label for='menu_type_internal'>{{ Lang::get('core.menu_opt_internal') }}</label>
					
							<input type="radio" name="menu_type" id="menu_type_external" value="external" required="true" 
							@if(isset($row['menu_type']) && $row['menu_type'] == 'external' ) checked="checked" @endif  /> <label for='menu_type_external'>{{ Lang::get('core.menu_opt_external') }}</label>
						</div> 
					</div> 	
				  			  					
					<div class="form-g ext-link" >
						<label for="url"> Url </label>
						<div class="field">
							{!! Form::text('url', ($row['url'] ?? ''), array('id' => 'url', 'placeholder'=>' Url Externa')) !!} 
						</div>
					</div> 	
								  					
					<div class="form-g int-link" >
						<label for="module" > {{ Lang::get('core.menu_module') }} </label>
						<div class="field">
					  		<select name='module' rows='5' id='module'>
								<option value=""> {{ Lang::get('core.menu_select_module_page') }} </option>
								<optgroup label="{{ Lang::get('core.menu_modules') }}">
								@foreach($modules as $mod)
									<option value="{{ $mod->module_name }}" @if(isset($row['module']) && $row['module'] == $mod->module_name ) selected="selected" @endif
									>{{ $mod->module_title}}</option>
								@endforeach
								</optgroup>
								<optgroup label="{{ Lang::get('core.menu_pages') }}">
								@foreach($pages as $page)
									<option value="{{ $page->alias}}" @if(isset($row['module']) && $row['module'] == $page->alias ) selected="selected" @endif
									>Pag: {{ $page->title}}</option>
								@endforeach
								</optgroup>
							</select>
						</div>
					</div>
					
					@if(!empty($active))
					<input type="hidden" name="position" value="{{ $active }}" />
					@else
					<div class="form-g" >
						<label> {{ Lang::get('core.fr_mposition') }}  </label>
						<div class="field">
							<input type="radio" name="position" id="position_sitio" value="site" required 
							@if(isset($row['position']) && ($row['position'] == 'site' || request()->input('pos') == 'site')) checked="checked" @endif /> <label for='position_sitio'>{{ Lang::get('core.tab_topmenu') }} </label>
							<input type="radio" name="position" id="position_app" value="app"  required 
							@if(isset($row['position']) && ($row['position']=='app' || request()->input('pos') == 'app')) checked="checked" @endif /> <label for='position_app'>{{ Lang::get('core.tab_sidemenu') }} </label>
						</div>
					</div>
					@endif
					
					<div class="form-g" >
						<label>{{ Lang::get('core.fr_miconclass') }}  </label>
						<div class="field">
							{!! Form::text('menu_icons', ($row['menu_icons'] ?? ''),array('class'=>'form-control input-sm', 'placeholder'=> Lang::get('core.fr_mexample') . ': emoji_people')) !!}
							<p> Iconos: 
							<a href="https://fonts.google.com/icons" target='_blank'> Material Icons </a>
						</div>
					</div>

					<div class="form-g" >
						<label> {{ Lang::get('core.fr_mactive') }}  </label>
						<div class="field">
							<input type="radio" name="active" id="active_1" value="1" @if(isset($row['active']) && $row['active'] == '1' ) checked="checked" @endif /> <label for='active_1'>{{ Lang::get('core.fr_mactive') }} </label>
							<input type="radio" name="active" id="active_2" value="0" @if(isset($row['active']) && $row['active'] == '0' ) checked="checked" @endif  /> <label for='active_2'>{{ Lang::get('core.fr_minactive') }} </label>
						</div>
					</div> 

					<div class="form-g">
						<label>{{ Lang::get('core.fr_maccess') }}<code>*</code></label>
						@php $pers = json_decode($row['access_data'], true); @endphp
						@foreach($groups as $group)
						<div class="field">
							@php $checked = (isset($pers[$group->group_id]) && $pers[$group->group_id]=='1') ? 'checked="checked"' : ''; @endphp
				  			<input type="checkbox" name="groups[{{ $group->group_id }}]" id="groups_{{$group->group_id}}" value="{{ $group->group_id }}" {!! $checked !!} class="minimal-red" />   
				  			<label for='groups_{{$group->group_id}}'> {{ $group->description }} </label>
						</div>
						@endforeach
					</div>

					<div class="form-g">
						<label>{{ Lang::get('core.fr_mpublic') }}</label>
						<div class="field">
							<input type='checkbox' name='allow_guest' id='allow_guest' @if(isset($row['allow_guest']) && $row['allow_guest'] == 1 ) checked  @endif value="1" /> <label for='allow_guest'> {{ Lang::get('core.menu_opt_yes') }} </lable>
						</div>
					</div>

					<input type="hidden" name="menu_lang" value="{{ $menu_lang }}">
					<div class="action-buttons">
						<div class="field">
							<button type="submit" class="btn btn-primary "> {{ Lang::get('core.sb_submit') }} </button>
							@if(isset($row['menu_id']) && $row['menu_id'] !='')
							<button type="button"onclick="DfsoftConfirmDelete('{{ url('dfsoft/menu/destroy/'.$row['menu_id'].'?pos='.$active . '&lang=' . $menu_lang)}}')" class="btn btn-danger"> {{ Lang::get('core.btn_remove') }} </button>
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

	$('.menutype input:radio').on('click', function() {
		val = $(this).val();
		mType(val);
	});
	
	mType('<?php echo $row['menu_type'];?>');

	$("#change-lang-menu").on("change", function (ev) {
		ev.preventDefault();
		let _lang = $(this).val();
		window.location = "/dfsoft/menu?pos=top&lang=" + _lang;
	})
});

function mType( val )
{
	if(val == 'external') {
		$('.ext-link').show();
		$('.int-link').hide();
	} else {
		$('.ext-link').hide();
		$('.int-link').show();
	}	
}
	
function update_out(selector, sel2){
	var out = $(selector).nestable('serialize');
	$(sel2).val(JSON.stringify(out));
}
</script>
@endsection