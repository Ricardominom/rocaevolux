<?php
$sidebar = SiteHelpers::menus('app', 1, 'en');
$MenuActive =  (Request::segment(1) !='' ? Request::segment(1) : 'no');
$mType = (isset($menuType) && !empty($menuType)) ? $menuType : 'app';
$gid = session('gid');
?>

<nav id="app-menu" class="on">
	<a class="logo" href="/dashboard">@if(config('dfsoft.cnf_logo') =='' && !file_exists(public_path().'/assets/plugins/images/'.config('dfsoft.cnf_logo')))
		<img src="/img/logo_fondo_bco.png" width="130" height="44" />
		@else
		<img src="{{ asset('assets/plugins/images/')}}/{{ config('dfsoft.cnf_logo') }}" width="130" height="44" alt="Inicio" />
		@endif</a>
				
	<div class="menu-tools">
		<a href="#" class="menu-toggle @if($mType != 'admin') hide @endif"><span class="material-icons-outlined">menu</span></a>
		@if($gid == 1)
		<a href="#" class="menu-settings @if($mType == 'admin') hide @endif"><span class="material-icons-outlined">settings</span></a>
		@endif
	</div>
	<div class="account-head">
		<a href='{{ url('user/profile') }}' class="truncate">{!! SiteHelpers::avatar( 24 ) !!} {{ session('fid') }}</a>
		<a href='{{ url('user/logout') }}' class="dfs-fr"><i class="material-icons-outlined">logout</i></a>
	</div>
	<ul id="side-menu" class="scrollbar-styled" @if($mType == 'admin') style="display:none;" @endif>
		<li class="on">
			<ul>
				<li><a href='{{ url('user/logout') }}'><span class="material-icons-outlined">logout</span> Exit</a></li>
				<li><a href="/"><span class="material-icons-outlined">open_in_browser</span> Goto website</a></li>
				<li><a href="/dashboard"><span class="material-icons-outlined">dashboard</span> Dashboard</a></li>
				@if($gid <= 10)
				<li><a href="/core/users"><span class="material-icons-outlined">face</span> Users</a></li>
				@endif
			</ul>
		</li>
		@foreach ($sidebar as $menu)
			@if($menu['module'] =='separator')
			<li class="divider">
				@if(config('dfsoft.cnf_multilang') ==1 && isset($menu['menu_lang']['title'][Session::get('lang')]))
				{{ $menu['menu_lang']['title'][Session::get('lang')] }}
				@else
				{{$menu['menu_name']}}
				@endif
			</li>
			@else
			<li class="on">
				<a @if($menu['menu_type'] =='external')href="{{ $menu['url'] }}" @else href="{{ URL::to($menu['module'])}}" @endif >
					@if(!empty($menu['menu_icons']))<span class="material-icons-outlined">{{$menu['menu_icons']}}</span>@endif
					@if(config('dfsoft.cnf_multilang') == 1 && isset($menu['menu_lang']['title'][Session::get('lang')])){{ $menu['menu_lang']['title'][Session::get('lang')] }}@else{{$menu['menu_name']}}@endif
				</a>
				<!--- LEVEL II -->
				@if(isset($menu['childs']) && count($menu['childs']) > 0 )
				<ul>
				@foreach ($menu['childs'] as $menu2)
					<li @if($MenuActive == $menu2['module']) class="active" @endif >
						<a @if($menu2['menu_type'] =='external') href="{{ $menu2['url'] }}" @else href="{!! URL::to($menu2['module']) !!}" @endif>
							@if(!empty($menu2['menu_icons']))<span class="material-icons-outlined">{{$menu2['menu_icons']}}</span>@endif
								@if(config('dfsoft.cnf_multilang') ==1 && isset($menu2['menu_lang']['title'][Session::get('lang')])){{ $menu2['menu_lang']['title'][Session::get('lang')] }}@else{{$menu2['menu_name']}}@endif
						</a>
					</li>
				@endforeach 
				</ul>
				@endif 
				<!-- END LEVEL II -->
			</li>
			@endif 
		@endforeach
	</ul>

	<ul id="settings-menu" class="scrollbar-styled" @if($mType != 'admin') style="display:none;" @endif>
		@if( Auth::user() != null && (Auth::user()->group_id == 1 or Auth::user()->group_id == 'admin' ) )
		@if(Auth::user()->group_id == 1 )
		<li class="on"><a href="#">{{ Lang::get('core.mt_controlpanel') }}</a>
			<ul>
				<li><a href="{{ url('dfsoft/config')}}"><span class="material-icons-outlined">desktop_windows</span> {{ Lang::get('core.tab_siteinfo') }}</a> </li> 
				<li><a href="{{ url('dfsoft/config/security')}}"><span class="material-icons-outlined">policy</span> {{ Lang::get('core.tab_loginsecurity') }}</a> </li> 
				<li><a href="{{ url('dfsoft/config/translation')}}"><span class="material-icons-outlined">translate</span> {{ Lang::get('core.tab_translation') }}</a> </li>  
				<li> <a href="{{ url('dfsoft/config/clearlog')}}" class="clearCache"><span class="material-icons-outlined">cached</span> {{ Lang::get('core.m_clearcache') }} </a> </li>

			</ul>
		</li>
		@endif
		@if(Auth::user()->group_id == 1 or Auth::user()->group_id == 'admin' )
		<li class="on"><a href="#">{{ Lang::get('core.mt_administrator') }}</a>
			<ul>
				<li ><a href="{{ url('core/users')}}"><span class="material-icons-outlined">face</span>	{{ Lang::get('core.m_users') }} </a> </li> 
				<li ><a href="{{ url('core/groups')}}"><span class="material-icons-outlined">admin_panel_settings</span> {{ Lang::get('core.m_groups') }}</a> </li>
				<li><a href="{{ url('core/pages')}}"><span class="material-icons-outlined">content_copy</span> {{ Lang::get('core.m_pagecms') }}</a></li>
				<li ><a href="{{ url('core/posts')}}"><span class="material-icons-outlined">newspaper</span> {{ Lang::get('core.m_postcms') }} </a></li>
				<li><a href="{{ url('core/logs')}}"><span class="material-icons-outlined">polymer</span> {{ Lang::get('core.m_logs') }} </a></li>
			</ul>
		</li>
		@endif
			@if(Auth::user()->group_id == 1  )
		<li class="on"><a href="#">{{ Lang::get('core.mt_superadmin') }}</a>
			<ul>
				<li><a href="{{ url('dfsoft/module')}}"><span class="material-icons-outlined">code</span> {{ Lang::get('core.m_codebuilder') }}</a></li>
				<li><a href="{{ url('dfsoft/menu')}}"><span class="material-icons-outlined">menu_open</span> {{ Lang::get('core.m_menu') }}</a></li>
				<li><a href="{{ url('core/forms')}}"><span class="material-icons-outlined">dynamic_form</span> {{ Lang::get('core.m_formbuilder') }}</a></li>
				<li ><a href="{{ url('dfsoft/rac')}}"><span class="material-icons-outlined">api</span> RestAPI Generator </a></li>
				
			</ul>
		</li>   

		<li class="on"><a href="#">{{ Lang::get('core.mt_utility') }}</a>
			<ul>
				<li><a href="{{ url('filemanager')}}"><span class="material-icons-outlined">create_new_folder</span> File Manager</a></li>
			</ul>
		</li>        
		@endif
		@endif
	</ul>
</nav>

@if(false)
<!-- Left navbar-header -->
<div class="navbar-default sidebar" role="navigation">
	<div class="sidebar-nav slimscrollsidebar">
		<div class="sidebar-head">
			<h3><span class="fa-fw open-close"><i class="ti-menu hidden-xs"></i><i class="ti-close visible-xs"></i></span> <span class="hide-menu">Menú</span></h3>
		</div>
		<ul class="nav" id="side-menu">
		@foreach ($sidebar as $menu)
			@if($menu['module'] =='separator')
			<li class="divider">
				@if(config('dfsoft.cnf_multilang') ==1 && isset($menu['menu_lang']['title'][Session::get('lang')]))
				{{ $menu['menu_lang']['title'][Session::get('lang')] }}
				@else
				{{$menu['menu_name']}}
				@endif
			</li>
			@else
			<li class=" @if($MenuActive == $menu['module']) active @endif">
				<a @if($menu['menu_type'] =='external')href="{{ $menu['url'] }}" @else href="{{ URL::to($menu['module'])}}" @endif class="waves-effect" >
					<i class="{{$menu['menu_icons']}}"></i>
					<span class="hide-menu">
					@if(config('dfsoft.cnf_multilang') ==1 && isset($menu['menu_lang']['title'][Session::get('lang')])){{ $menu['menu_lang']['title'][Session::get('lang')] }}@else{{$menu['menu_name']}}@endif
					@if(isset($menu['childs']) && count($menu['childs']) > 0 )<span class="fa arrow"></span>@endif
					</span>
				</a>
				<!--- LEVEL II -->
				@if(isset($menu['childs']) && count($menu['childs']) > 0 )
				<ul class="nav nav-second-level ">
				@foreach ($menu['childs'] as $menu2)
					<li @if($MenuActive == $menu2['module']) class="active" @endif >
						<a @if($menu2['menu_type'] =='external') href="{{ $menu2['url']}}" @else href="{{ url($menu2['module'])}}" @endif class="waves-effect">
							<i class="{{$menu2['menu_icons']}}"></i>
							<span class="hide-menu">
							@if(config('dfsoft.cnf_multilang') ==1 && isset($menu2['menu_lang']['title'][Session::get('lang')])){{ $menu2['menu_lang']['title'][Session::get('lang')] }}@else{{$menu2['menu_name']}}@endif
							@if(isset($menu2['childs']) && count($menu2['childs']) > 0 )<span class="fa arrow"></span>@endif</span>
						</a>
						<!-- LEVEL III -->
						@if(isset($menu2['childs']) && count($menu2['childs']) > 0)
						<ul class="nav nav-third-level ">
						@foreach ($menu2['childs'] as $menu3)
							<li @if($MenuActive == $menu3['module']) class="active" @endif>
								<a @if($menu3['menu_type'] =='external') href="{{ $menu3['url']}}" @else href="{{ url($menu3['module'])}}" @endif class="waves-effect" >
									<i class="{{$menu3['menu_icons']}}"></i>
									<span class="hide-menu">
									@if(config('dfsoft.cnf_multilang') ==1 && isset($menu3['menu_lang']['title'][Session::get('lang')])){{ $menu3['menu_lang']['title'][Session::get('lang')] }}
									@else{{$menu3['menu_name']}}@endif
									@if(isset($menu3['childs']) && count($menu3['childs']) > 0 )<span class="fa arrow"></span>@endif
									</span>
								</a>
							</li> 
						@endforeach
						</ul>
						@endif 
						<!-- END LEVEL III -->
					</li>
				@endforeach 
				</ul>
				@endif 
				<!-- END LEVEL II -->
			</li>
			@endif 
		@endforeach
		</ul>
	</div>
</div>
<!-- Left navbar-header end -->
@endif