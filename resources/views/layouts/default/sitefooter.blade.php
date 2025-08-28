<?php 
$cornernav = SiteHelpers::menus('cornernav', 1, $pageLang);
$footermenu = SiteHelpers::menus('footer', 1, $pageLang);
$curr_pos = '';
$_path = Request::path();
$change_lang = ($pageLang == 'en') ? 'mx' : 'en';
?>

<footer>
    <div class="container">
        <nav class="right-nav">
            <ul>
                @foreach($cornernav as $item)
                @php $_blank = ($item['menu_type'] =='external' && strpos($item['url'], 'http') !== false) ? true : false; @endphp
                <li><a href="{!! ($item['menu_type'] == 'external') ? $item['url'] : url($item['module']) !!}" @if($_blank) target="_blank" @endif>{{ $item['menu_name'] }}</a></li>
                @endforeach
                <!-- <li><a href="/newsletter-form" class="newsletter modal" data-dfsmodal-class="dark w-750" data-dfsmodal-title="Newsletter" data-dfsmodal-closecall="newsClosed">NEWSLETTER |</a></li> -->
                <li><a href="#" class="searchField" title="search"><svg xmlns="http://www.w3.org/2000/svg" height="14px" viewBox="0 0 24 24" width="14px" fill="#8f8c8c" style="vertical-align:middle; margin-top: -2px;"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg></a></li>
            </ul>
            <input type="text" name="searchInput" class="searchInput" placeholder="Search" />
        </nav>
        <div id="footermenu-box" class="dfs-flex dfs-v-center">
            <div class="logo">
                <a href="/"><img src="/img/logo.png" loading="lazy" alt="Roca Tile Logo" width="75" height="auto" /></a>
                <a href="https://grupolamosa.com/home/lang/en" target="_blank" class="dfs-ml-10"><img src="/img/logo-grupo-lamosa.png" loading="lazy" alt="Grupo Lamosa Logo" width="81" height="39" /></a>
            </div>
            <div id="footer-menu" class="item-grow1 dfs-txt-right">
                <nav>
                    <ul>
                        @foreach ($footermenu as $mk => $menu)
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
                            <a href="@if($menu['menu_type'] =='external'){!! URL::to($menu['url']) !!}@else{!! URL::to($menu['module']) !!}@endif" @if($_blank) target="_blank" @endif>{{ $menu['menu_name'] }}</a>
                        @endif
                        @if(isset($menu['childs']) && count($menu['childs']) > 0)
                            <ul class="submenu">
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
            </div>
        </div>
        <div class="dfs-flex dfs-h-between">
            <p class="dfs-txt-light"><small>Copyright 2025 Roca Tile Canada<br>All Rights Reserved</small></p>
            <div class="socialbtns">
                <a class="" href="https://www.pinterest.com/rocatileusa/_saved/" target="_blank" title="Pinterest">
                    <svg fill="#ffffff" height="18px" width="18px" version="1.1" id="pint_c1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 480.666 480.666" xml:space="preserve">
                        <g id="pinterest_icon">
                            <g>
                                <path d="M240.35,0.008C107.612,0.008,0,107.605,0,240.31c0,98.431,59.168,182.967,143.867,220.133
                                    c-0.717-16.795-0.157-36.918,4.145-55.17c4.646-19.522,30.957-130.976,30.957-130.976s-7.669-15.345-7.669-38.009
                                    c0-35.623,20.637-62.215,46.323-62.215c21.885,0,32.421,16.429,32.421,36.076c0,21.962-13.996,54.85-21.198,85.283
                                    c-6.016,25.5,12.781,46.301,37.907,46.301c45.545,0,76.221-58.506,76.221-127.781c0-52.66-35.478-92.087-100.006-92.087
                                    c-72.916,0-118.305,54.359-118.305,115.077c0,20.949,6.142,35.702,15.837,47.127c4.428,5.268,5.051,7.388,3.43,13.405
                                    c-1.154,4.427-3.773,15.072-4.895,19.28c-1.592,6.096-6.516,8.262-12.033,6.033c-33.573-13.733-49.192-50.471-49.192-91.814
                                    c0-68.279,57.578-150.125,171.736-150.125c91.773,0,152.189,66.377,152.189,137.654c0,94.277-52.434,164.723-129.713,164.723
                                    c-25.937,0-50.346-14.045-58.701-29.975c0,0-13.965,55.389-16.894,66.065c-5.113,18.517-15.089,37.058-24.193,51.491
                                    c21.605,6.375,44.454,9.85,68.116,9.85c132.736,0,240.316-107.595,240.316-240.348C480.666,107.605,373.086,0.008,240.35,0.008z"
                                    />
                            </g>
                        </g>
                    </svg>
                </a>
                <a class="" href="https://www.instagram.com/rocatileusa/?hl=en" target="_blank" title="Instagram">
                    <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12C6 15.3137 8.68629 18 12 18ZM12 16C14.2091 16 16 14.2091 16 12C16 9.79086 14.2091 8 12 8C9.79086 8 8 9.79086 8 12C8 14.2091 9.79086 16 12 16Z" fill="#fff"/>
                        <path d="M18 5C17.4477 5 17 5.44772 17 6C17 6.55228 17.4477 7 18 7C18.5523 7 19 6.55228 19 6C19 5.44772 18.5523 5 18 5Z" fill="#fff"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.65396 4.27606C1 5.55953 1 7.23969 1 10.6V13.4C1 16.7603 1 18.4405 1.65396 19.7239C2.2292 20.8529 3.14708 21.7708 4.27606 22.346C5.55953 23 7.23969 23 10.6 23H13.4C16.7603 23 18.4405 23 19.7239 22.346C20.8529 21.7708 21.7708 20.8529 22.346 19.7239C23 18.4405 23 16.7603 23 13.4V10.6C23 7.23969 23 5.55953 22.346 4.27606C21.7708 3.14708 20.8529 2.2292 19.7239 1.65396C18.4405 1 16.7603 1 13.4 1H10.6C7.23969 1 5.55953 1 4.27606 1.65396C3.14708 2.2292 2.2292 3.14708 1.65396 4.27606ZM13.4 3H10.6C8.88684 3 7.72225 3.00156 6.82208 3.0751C5.94524 3.14674 5.49684 3.27659 5.18404 3.43597C4.43139 3.81947 3.81947 4.43139 3.43597 5.18404C3.27659 5.49684 3.14674 5.94524 3.0751 6.82208C3.00156 7.72225 3 8.88684 3 10.6V13.4C3 15.1132 3.00156 16.2777 3.0751 17.1779C3.14674 18.0548 3.27659 18.5032 3.43597 18.816C3.81947 19.5686 4.43139 20.1805 5.18404 20.564C5.49684 20.7234 5.94524 20.8533 6.82208 20.9249C7.72225 20.9984 8.88684 21 10.6 21H13.4C15.1132 21 16.2777 20.9984 17.1779 20.9249C18.0548 20.8533 18.5032 20.7234 18.816 20.564C19.5686 20.1805 20.1805 19.5686 20.564 18.816C20.7234 18.5032 20.8533 18.0548 20.9249 17.1779C20.9984 16.2777 21 15.1132 21 13.4V10.6C21 8.88684 20.9984 7.72225 20.9249 6.82208C20.8533 5.94524 20.7234 5.49684 20.564 5.18404C20.1805 4.43139 19.5686 3.81947 18.816 3.43597C18.5032 3.27659 18.0548 3.14674 17.1779 3.0751C16.2777 3.00156 15.1132 3 13.4 3Z" fill="#fff"/>
                    </svg>
                </a>
                <a class="" href="https://www.facebook.com/rocatileusa/" target="_blank" title="Facebook">
                    <svg fill="#fff" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2.03998C6.5 2.03998 2 6.52998 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.84998C10.44 7.33998 11.93 5.95998 14.22 5.95998C15.31 5.95998 16.45 6.14998 16.45 6.14998V8.61998H15.19C13.95 8.61998 13.56 9.38998 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96C15.9164 21.5878 18.0622 20.3855 19.6099 18.57C21.1576 16.7546 22.0054 14.4456 22 12.06C22 6.52998 17.5 2.03998 12 2.03998Z"/>
                    </svg>
                </a>
                <a class="" href="https://www.youtube.com/channel/UC6eInE7cFySX65SeuIqa5Zw" target="_blank" title="Youtube">
                    <svg width="18px" height="18px" viewBox="0 -3 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g id="Dribbble-Light-Preview" transform="translate(-300.000000, -7442.000000)" fill="#ffffff">
                                <g id="icons" transform="translate(56.000000, 160.000000)">
                                    <path d="M251.988432,7291.58588 L251.988432,7285.97425 C253.980638,7286.91168 255.523602,7287.8172 257.348463,7288.79353 C255.843351,7289.62824 253.980638,7290.56468 251.988432,7291.58588 M263.090998,7283.18289 C262.747343,7282.73013 262.161634,7282.37809 261.538073,7282.26141 C259.705243,7281.91336 248.270974,7281.91237 246.439141,7282.26141 C245.939097,7282.35515 245.493839,7282.58153 245.111335,7282.93357 C243.49964,7284.42947 244.004664,7292.45151 244.393145,7293.75096 C244.556505,7294.31342 244.767679,7294.71931 245.033639,7294.98558 C245.376298,7295.33761 245.845463,7295.57995 246.384355,7295.68865 C247.893451,7296.0008 255.668037,7296.17532 261.506198,7295.73552 C262.044094,7295.64178 262.520231,7295.39147 262.895762,7295.02447 C264.385932,7293.53455 264.28433,7285.06174 263.090998,7283.18289"></path>
                                </g>
                            </g>
                        </g>
                    </svg>
                </a>
            </div>
            <p class="dfs-txt-right dfs-txt-light dfs-pr-10"><small>3909 Nashua Dr - Unit 4<br>Mississauga ON L4V1R3</small></p>
        </div>
    </div>
</footer>