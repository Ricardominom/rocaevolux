<!doctype html>
<html lang="en" dir="ltr">
<head>
	<meta charset="utf-8">
	<meta name="csrf-token" content="{{ csrf_token() }}" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="apple-touch-icon" sizes="60x60" href="/img/icon-60x60.png">
	<link rel="apple-touch-icon" sizes="76x76" href="/img/icon-76x76.png">
	<link rel="apple-touch-icon" sizes="114x114" href="/img/icon-114x114.png">
	<link rel="apple-touch-icon" sizes="120x120" href="/img/icon-120x120.png">
	<link rel="apple-touch-icon" sizes="144x144" href="/img/icon-144x144.png">
	<link rel="apple-touch-icon" sizes="152x152" href="/img/icon-152x152.png">
	<link rel="apple-touch-icon" sizes="180x180" href="/img/icon-180x180.png">
	<link rel="icon" type="image/png" sizes="32x32" href="/img/icon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="/img/icon-96x96.png">
	<link rel="icon" type="image/png" sizes="192x192"  href="/img/icon-192x192.png">
	<link rel="dns-prefetch" href="https://www.googletagmanager.com/">
	<title>{{ Config::get('dfsoft.cnf_appname') }} | @yield('pageTitle', 'Inicio')</title>
	<!-- Al publicar en el style poner el contenidos de los archivos de estilos -->
	<style>
		
	</style>
	<link rel="preload" href="/css/fonts/heebo/Heebo-Regular.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/heebo/Heebo-Light.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/heebo/Heebo-Bold.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/heebo/Heebo-ExtraBold.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/roca_webfont/roca-regular-webfont.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/roca_webfont/roca-light-webfont.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/roca_webfont/roca-bold-webfont.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/questrial/Questrial-Regular.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/aeonis/AeonisLTPro-Black.ttf" as="font" type="font/woff" crossorigin="anonymous">
	<link rel="preload" href="/css/fonts/aeonis/AeonisLTPro-Condensed.ttf" as="font" type="font/woff" crossorigin="anonymous">

	<link href="/css/layout.css" as="style" rel="stylesheet" type="text/css">
	<link href="/css/site.css?_t=20240830.0001" as="style" rel="stylesheet" type="text/css">
	<meta name="msapplication-TileColor" content="#000">
	<meta name="msapplication-TileImage" content="/img/icon-144x144.png">
	<meta name="theme-color" content="#000">
@section('precss')
@show
	<meta name="description" content="@yield('pageMetadesc', 'Roca Tile Canada is a worldwide leader in manufacturing, distributing and marketing high-quality ceramic tiles. Contact us today for more information.')">
	<meta name="image" content="/img/thumbnail.png">
	<meta property="og:locale" content="en_US" />
	<meta property="og:url" content="https://rocatilecanada.com/">
	<meta property="og:type" content="website">
	<meta property="og:title" content="{{ Config::get('dfsoft.cnf_appname') }} | @yield('pageTitle', 'Inicio')">
	<meta property="og:description" content="@yield('pageMetadesc', 'Roca Tile Canada is a worldwide leader in manufacturing, distributing and marketing high-quality ceramic tiles. Contact us today for more information.')">
	<meta property="og:image" content="/img/thumbnail.png">
	<meta name="twitter:card" content="summary">
	<meta name="twitter:creator" content="">
	<meta name="twitter:site" content="https://rocatilecanada.com">
	<meta name="twitter:title" content="{{ Config::get('dfsoft.cnf_appname') }} | @yield('pageTitle', 'Inicio')">
	<meta name="twitter:description" content="@yield('pageMetadesc', 'Roca Tile Canada is a worldwide leader in manufacturing, distributing and marketing high-quality ceramic tiles. Contact us today for more information.')">
	<meta name="twitter:image:src" content="/img/thumbnail.png">
</head>
<body class="page scrollbar-styled {{ $useragent ?? '' }} {{ $slug ?? '' }}">
	
@include('layouts.default.sitenav')

@yield('content')

@include('layouts.default.sitefooter')
<!-- <script type="text/javascript" src="https://cdn.roomvo.com/static/scripts/b2b/rocatileusa.js" async=""></script> -->
<link href="/css/effects.css" as="style" rel="stylesheet" type="text/css">
<link href="/js/plugins/dfs-modal/dfs-modal-1.0.0.css?_t=20240501.7024" as="style" rel="stylesheet" type="text/css">
@section('poscss')
@show
<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<script defer type="text/javascript" src="/js/site.js?_t=20240501.7024"></script>
<script defer type="text/javascript" src="/js/plugins/dfs-modal/dfs-modal-1.0.0.js?_t=20240501.7024"></script>
@section('posjs')
@show
<!-- Google tag (gtag.js) -->
<script defer rel="dns-prefetch" src="https://www.googletagmanager.com/gtag/js?id=UA-81199634-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-81199634-1');
</script>
</body>
</html>