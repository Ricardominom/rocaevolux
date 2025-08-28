<?php 
$cornernav = SiteHelpers::menus('cornernav', 1, $pageLang);
$menus = SiteHelpers::menus('site', 1, $pageLang);
$curr_pos = '';
$_path = Request::path();
$change_lang = ($pageLang == 'en') ? 'mx' : 'en';
?>

<header>
        <div class="container">
            <nav class="right-nav">
                <ul>
					@foreach($cornernav as $item)
					<li><a href="{!! ($item['menu_type'] == 'external') ? $item['url'] : url($item['module']) !!}">{{ $item['menu_name'] }}</a></li>
					@endforeach
					<!-- <li><a href="/newsletter-form" class="modal" data-dfsmodal-class="dark w-750" data-dfsmodal-title="Newsletter" data-dfsmodal-closecall="newsClosed">NEWSLETTER |</a></li> -->
                    <li><a href="#" class="searchField" title="search"><svg xmlns="http://www.w3.org/2000/svg" height="14px" viewBox="0 0 24 24" width="14px" fill="#f4f4f4" style="vertical-align:middle; margin-top: -2px;"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg></a></li>
                </ul>
				<input type="text" name="searchInput" class="searchInput" placeholder="Search" />
            </nav>
            <div id="menu-box">
                <div class="logo">
                    <a href="/"><img src="/img/logo.png" alt="Roca Tile Logo" width="81" height="39" /></a>
                </div>
                <div id="menu-container" class="item-grow1 dfs-txt-right">
					@php $userbrowser = get_browser(null, true); @endphp
					
                    <nav id="menu" @if(isset($userbrowser['device_type']) && strpos($userbrowser['device_type'], 'Mobile') !== false) style="display:none;" @else style="text-align:left; margin-left:25px;" @endif>
                        <ul>
						@foreach ($menus as $mk => $menu)
						@php
						$_blank = ($menu['menu_type'] =='external' && strpos($menu['url'], 'http') !== false) ? true : false;

						$_active1 = false;
						if($_path !== '/' && ($menu['url'] == $_path || Request::segment(1) == $menu['module'] || Request::segment(1) == str_replace("/","",$menu['url']))){
							$_active1 = true;
						}

						@endphp<li class="@if($_active1) active @endif">
						@if($menu['menu_type'] =='external' && $menu['url'] == "#")
							<span class="title">{{ $menu['menu_name'] }}</span>
						@else
							<a href="@if($menu['menu_type'] =='external'){!! URL::to($menu['url']) !!}@else{!! URL::to($menu['module']) !!}@endif" class="@if(isset($menu['childs']) && count($menu['childs']) > 0) has-submenu @endif" data-submenu-class="{{ $menu['menu_icons'] ?? '' }}" @if($_blank) target="_blank" @endif>{{ $menu['menu_name'] }}</a>
						@endif
						@if(isset($menu['childs']) && count($menu['childs']) > 0)
							<ul>
								@foreach($menu['childs'] as $mk2 => $menu2)
								@php
								$_blank = ($menu2['menu_type'] =='external' && strpos($menu2['url'], 'http') !== false) ? true : false;
								$_active2 = false;
								if($_path !== '/' && ($menu2['url'] == $_path || Request::segment(1) == $menu2['module'] || Request::segment(1) == str_replace("/","",$menu2['url']))){
									$_active2 = true;
									
								}
								@endphp
								<li class="@if($_active2) active @endif">
									@if($menu2['menu_type'] == 'external' && $menu2['url'] == "#")
									<span class="title">{{ $menu2['menu_name'] }}</span>
									@else
									<a href="@if($menu2['menu_type'] =='external'){!! URL::to($menu2['url']) !!}@else{!! URL::to($menu2['module']) !!}@endif" @if($_blank) target="_blank" @endif>{{ $menu2['menu_name'] }}</a>
									@endif
									@if(isset($menu2['childs']) && count($menu2['childs']) > 0)
									<ul>
										@foreach($menu2['childs'] as $mk3 => $menu3)
										@php
										$_blank = ($menu3['menu_type'] =='external' && strpos($menu3['url'], 'http') !== false) ? true : false;
										$_active3 = false;
										$_path = Request::path();
										if($_path !== '/' && ($menu3['url'] == $_path  || Request::segment(1) == $menu3['module'] || Request::segment(1) == str_replace("/","",$menu3['url']))){
											$_active3 = true;
										}
										@endphp
										<li class="@if($_active3) active @endif">
											<a href="@if($menu3['menu_type'] =='external'){!! URL::to($menu3['url']) !!}@else{!! URL::to($menu3['module']) !!}@endif" @if($_blank) target="_blank" @endif>{{ $menu3['menu_name'] }}</a></li>
										@endforeach
									</ul>
									@endif
								</li>
								@endforeach
							</ul>
						@endif
						</li>@endforeach
                        </ul>
                    </nav>

					<div id="submenuWeb" class="submenu" style="display: none;">
                        <div class="container dfs-flex dfs-h-between">
                        </div>
                    </div>
                </div>
            </div>
            <a href="#" class="menu_toggle btn" style="display: none;">
                <span></span>
                <span></span>
                <span></span>
            </a>
        </div>
    </header>