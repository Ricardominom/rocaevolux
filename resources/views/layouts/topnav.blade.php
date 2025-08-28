<header>
	<div class="container dfs-flex dfs-h-right dfs-v-center">
		<a href="{{ url('') }}" class=""><span class="material-icons-outlined">public</span></a>
		<div class="account-head"><span class="name">Nombre Usuario</span> &nbsp;<span class="material-icons-outlined">account_circle</span></div>
	</div>
</header>


@if(false)
<!-- Top Navigation -->
<nav class="navbar navbar-default navbar-static-top m-b-0">
	<div class="navbar-header">
		<!-- Toggle icon for mobile view -->
		<div class="top-left-part">
			<!-- Logo -->
			<a class="logo" href="{{ url('dashboard') }}">
				<!-- Logo icon image, you can use font-icon also --><b>
				@if(config('dfsoft.cnf_logo') =='' && !file_exists(public_path().'/assets/plugins/images/'.config('dfsoft.cnf_logo')))
				<!--This is dark logo icon--><img src="{{ asset('')}}assets/plugins/images/admin-logo.png" alt="home" class="dark-logo" /><!--This is light logo icon--><img src="{{ asset('')}}assets/plugins/images/admin-logo-dark.png" alt="home" class="light-logo" />
				@endif
				</b>
			<span class="hidden-xs">
				
					@if(file_exists(public_path().'/assets/plugins/images/'.config('dfsoft.cnf_logo')) && config('dfsoft.cnf_logo') !='')
				<img src="{{ asset('assets/plugins/images/'.config('dfsoft.cnf_logo'))}}" alt="{{ config('dfsoft.cnf_appname') }}"  />
				@else
				<img src="{{ asset('assets/plugins/images/logo.png')}}" alt="{{ config('dfsoft.cnf_appname') }}"  />
				@endif 
			</span> 
				</a>
		</div>
		<!-- /Logo -->
		<!-- Search input and Toggle icon -->
		<ul class="nav navbar-top-links navbar-left">

			<li><a href="javascript:void(0)" class="open-close waves-effect waves-light visible-xs"><i class="ti-close ti-menu"></i></a></li>
			<li class="dropdown">
				<a class="dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#"> <i class="mdi mdi-bell-outline"></i>
					<div style="display: none;" class="notify"><span class="heartbit"></span><span class="point"></span></div>
				</a>
				<ul class="dropdown-menu mailbox animated bounceInDown ">
					<li>
						<div class="drop-title">Tienes (<b class="notif-alert">0</b>) nuevas notificaciones</div>
					</li>
					<div class="notification-menu">

					</div>
					<li>
						<a class="text-center" href="{{ url('notification') }}"> <strong>Ver todas las notificaciones</strong> <i class="fa fa-angle-right"></i> </a>
					</li>
				</ul>
				<!-- /.dropdown-messages -->
			</li>
			<!-- .Task dropdown -->
			
			<!-- .Megamenu -->
			@if( Auth::user() != null && (Auth::user()->group == 'superadmin' or Auth::user()->group == 'admin' ) )
			<li class="mega-dropdown"> <a class="dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#"><span class="hidden-xs"> {{ Lang::get('core.m_controlpanel') }} </span> <i class="icon-options-vertical"></i></a>
				<ul class="dropdown-menu mega-dropdown-menu animated bounceInDown">
						@if(Auth::user()->group == 'superadmin' )
					<li class="col-sm-3">
						<ul>
							<li class="dropdown-header"> {{ Lang::get('core.mt_controlpanel') }} </li>
							<li><a href="{{ url('dfsoft/config')}}"><i class="icon-screen-desktop"></i> {{ Lang::get('core.tab_siteinfo') }}</a> </li> 
							<!-- <li><a href="{{ url('dfsoft/config/email')}}"><i class="icon-link"></i> {{ Lang::get('core.tab_email') }}</a> </li> -->
							<li><a href="{{ url('dfsoft/config/security')}}"><i class="icon-lock"></i> {{ Lang::get('core.tab_loginsecurity') }}</a> </li> 
							<li><a href="{{ url('dfsoft/config/translation')}}"><i class="icon-map"></i> {{ Lang::get('core.tab_translation') }}</a> </li>  
							<li> <a href="{{ url('dfsoft/config/clearlog')}}" class="clearCache"><i class="icon-trash"></i> {{ Lang::get('core.m_clearcache') }} </a> </li>

						</ul>
					</li>
					@endif
					@if(Auth::user()->group == 'superadmin' or Auth::user()->group == 'admin' )
					<li class="col-sm-3">
						<ul>
							<li class="dropdown-header"> {{ Lang::get('core.mt_administrator') }} </li>
							<li ><a href="{{ url('core/users')}}"><i class="icon-user"></i> 
							{{ Lang::get('core.m_users') }} </a> </li> 
							<li ><a href="{{ url('core/groups')}}"><i class="icon-people"></i>  {{ Lang::get('core.m_groups') }}</a> </li>
							<!-- <li><a href="{{ url('core/users/blast')}}"><i class="icon-envelope"></i> {{ Lang::get('core.m_blastemail') }} </a></li> -->
							<!-- <li><a href="{{ url('core/pages')}}"><i class="icon-notebook"></i> {{ Lang::get('core.m_pagecms') }}</a></li> -->
							<!-- <li ><a href="{{ url('core/posts')}}"><i class="icon-docs"></i> {{ Lang::get('core.m_postcms') }} </a></li> -->
							<li><a href="{{ url('core/logs')}}"><i class="icon-clock"></i> {{ Lang::get('core.m_logs') }} </a></li>
						</ul>
					</li>
					@endif
						@if(Auth::user()->group == 'superadmin'  )
					<li class="col-sm-3">
						<ul>
							<li class="dropdown-header"> {{ Lang::get('core.mt_superadmin') }} </li> 
									
							<li><a href="{{ url('dfsoft/module')}}"><i class="icon-fire"></i> {{ Lang::get('core.m_codebuilder') }}</a>  </li>
							<li><a href="{{ url('dfsoft/menu')}}"><i class="icon-menu"></i> {{ Lang::get('core.m_menu') }}</a> </li>              
							<!-- <li><a href="{{ url('dfsoft/tables')}}"><i class="fa fa-database"></i> {{ Lang::get('core.m_database') }} </a> </li> -->
							<li> <a href="{{ url('dfsoft/code')}}"><i class="icon-note"></i> {{ Lang::get('core.m_sourceeditor') }}</a>  </li>
							<li><a href="{{ url('core/forms')}}"><i class="icon-list"></i> {{ Lang::get('core.m_formbuilder') }}</a> </li>
							<li ><a href="{{ url('dfsoft/rac')}}"><i class="icon-shuffle"></i> RestAPI Generator </a> </li>
							
						</ul>
					</li>   

					<li class="col-sm-3">
						<ul>
							<li class="dropdown-header"> {{ Lang::get('core.mt_utility') }} </li> 
							<li><a href="{{ url('filemanager')}}"><i class="icon-folder"></i>  File Manager </a>  </li>

						</ul>
					</li>        
					@endif 
				</ul>
			</li>
			@endif
			<!-- /.Megamenu -->
		</ul>
		<!-- This is the message dropdown -->
		<ul class="nav navbar-top-links navbar-right pull-right">
			<!-- /.Task dropdown -->
			<!-- /.dropdown -->
				@if(config('dfsoft.cnf_multilang') ==1)
			<li class="dropdown tasks-menu">
				<?php 
				$flag = session('lang');
				$langname = 'Español Latinoamerica'; 
				foreach(SiteHelpers::langOption() as $lang):
				if($lang['folder'] == session('lang') or $lang['folder'] == config('dfsoft.cnf_lang')) {
					$flag = $lang['folder'];
					$langname = $lang['name']; 
				}
				
				endforeach;?>
				<a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
				<img class="flag-lang" src="{{ asset('assets/plugins/images/flags/'.$flag.'.png') }}" width="16" height="12" alt="lang" /> {{ strtoupper($flag) }}
				<span class="hidden-xs">
					<i class="fa caret"></i>
				</span>
				</a>

				<ul class="dropdown-menu dropdown-menu-right icons-right">
				@foreach(SiteHelpers::langOption() as $lang)
					<li><a href="{{ URL::to('home/lang/'.$lang['folder'])}}"><img class="flag-lang" src="{{ asset('assets/plugins/images/flags/'. $lang['folder'].'.png')}}" width="16" height="11" alt="lang"  /> {{  $lang['name'] }}</a></li>
				@endforeach 
				</ul>

			</li> 
			@endif                    

			<li class="dropdown">
				<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#">  {!! SiteHelpers::avatar( 36 ) !!}<b class="hidden-xs">{{ Session::get('fid')}}</b><span class="caret"></span> </a>
				<ul class="dropdown-menu dropdown-user animated flipInY">
					<li>
						<div class="dw-user-box">
							<div class="u-img"> {!! SiteHelpers::avatar( 80 ) !!}</div>
							<div class="u-text"><h4>{{ Session::get('fid')}}</h4><p class="text-muted">{{ Session::get('eid')}}</p><a href="{{ url('user/profile')}}" class="btn btn-rounded btn-danger btn-sm">View Profile</a></div>
						</div>
					</li>
					<li role="separator" class="divider"></li>
					<li><a href="{{ url('user/profile')}}"><i class="ti-user"></i> Mi perfil</a></li>
					<li role="separator" class="divider"></li>
					<li><a href="#"><i class="ti-settings"></i> Configuracion de la cuenta</a></li>
					<li role="separator" class="divider"></li>
					<li><a href="{{ url('user/logout')}}"><i class="fa fa-power-off"></i> Salir</a></li>
				</ul>
				<!-- /.dropdown-user -->
			</li>
			<!-- /.dropdown -->
		</ul>
	</div>
	<!-- /.navbar-header -->
	<!-- /.navbar-top-links -->
	<!-- /.navbar-static-side -->
</nav>
<!-- End Top Navigation -->
@endif