<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ config('dfsoft.cnf_appname') }}</title>
	<link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
	<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/icon-32x32.png') }}">	
	<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('img/icon-96x96.png') }}">
	<link rel="apple-touch-icon" sizes="60x60" href="{{ asset('img/icon-60x60.png') }}">
	<link rel="apple-touch-icon" sizes="76x76" href="{{ asset('img/icon-76x76.png') }}">
	<link rel="apple-touch-icon" sizes="114x114" href="{{ asset('img/icon-114x114.png') }}">
	<link rel="apple-touch-icon" sizes="120x120" href="{{ asset('img/icon-120x120.png') }}">
	<link rel="apple-touch-icon" sizes="144x144" href="{{ asset('img/icon-144x144.png') }}">
	<link rel="apple-touch-icon" sizes="152x152" href="{{ asset('img/icon-152x152.png') }}">
	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/icon-180x180.png') }}">
	<link rel="icon" type="image/png" sizes="192x192"  href="{{ asset('img/icon-192x192.png') }}">
	<meta name="author" content="https://dfsoft.mx">
	<meta name="description" content="{{ config('dfsoft.cnf_appdesc')  }}" data-react-helmet="true">
	<meta name="keywords" content="{{ config('dfsoft.cnf_metakey')  }}" data-react-helmet="true">
	<meta name="image" content="{{ asset('/img/thumbnail.png') }}" data-react-helmet="true">
	
	<!-- <link href="{{ asset('js/plugins/bootstrap-5.1.3/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css"> -->
	<link href="{{ asset('css/layout.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('css/approca.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('css/navigationapp.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('css/queries.css') }}?_t={{ time() }}" rel="stylesheet" type="text/css">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,500;0,700;0,900;1,100;1,300;1,500;1,700;1,900&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined">
	@section('precss')
	@show
	<meta name="msapplication-TileColor" content="#22467a">
	<meta name="msapplication-TileImage" content="/img/icon-144x144.png">
	<meta name="theme-color" content="#e6e8ed">

	<!-- Facebook -->
	<meta property="og:url" content="https://dfsoft.mx" data-react-helmet="true">
	<meta property="og:type" content="website" data-react-helmet="true">
	<meta property="og:title" content="{{ config('dfsoft.cnf_appname')  }}" data-react-helmet="true">
	<meta property="og:description" content="{{ config('dfsoft.cnf_appdesc')  }}" data-react-helmet="true">
	<meta property="og:image" content="{{ asset('/img/thumbnail.png') }}" data-react-helmet="true">
	
	<!-- Twitter -->
	<meta name="twitter:card" content="summary" data-react-helmet="true">
	<meta name="twitter:creator" content="" data-react-helmet="true">
	<meta name="twitter:site" content="@dfsoftmx" data-react-helmet="true">
	<meta name="twitter:title" content="{{ config('dfsoft.cnf_appname')  }}" data-react-helmet="true">
	<meta name="twitter:description" content="{{ config('dfsoft.cnf_appdesc')  }}" data-react-helmet="true">
	<meta name="twitter:image:src" content="{{ asset('/img/thumbnail.png') }}" data-react-helmet="true">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-0VVBR07WJD"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'G-0VVBR07WJD');
	</script>
	<?php SiteHelpers::loadAssets() ?>
</head>


<body class="app">
	<!-- Preloader -->
	<div class="preloader">
	<svg width="38" height="38" viewBox="0 0 38 38" xmlns="http://www.w3.org/2000/svg" stroke="#0398fc">
		<g fill="none" fill-rule="evenodd">
			<g transform="translate(1 1)" stroke-width="2">
				<circle stroke-opacity=".5" cx="18" cy="18" r="18"/>
				<path d="M36 18c0-9.94-8.06-18-18-18">
					<animateTransform attributeName="transform" type="rotate" from="0 18 18" to="360 18 18" dur="1s" repeatCount="indefinite"/>
				</path>
			</g>
		</g>
	</svg>
	</div>

	<div class="dfs-flex">
		@include('layouts.leftnav')
		<section class="item-grow1 root scrollbar-styled">
			@yield('content')
		</section>
	</div>

	<div class="modal fade" id="dfsoft-modal" tabindex="-1" role="dialog" style="display:none;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header bg-default">
					<button type="button " class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title">Modal title</h4>
				</div>
				<div class="modal-body" id="dfsoft-modal-content">
				</div>

			</div>
		</div>
	</div>
	<footer></footer>

	<!-- <script type="text/javascript" src="https://cdn.roomvo.com/static/scripts/b2b/rocatileusa.js" async=""></script> -->

<link href="{{ asset('css/effects.css') }}?_t={{ time() }}" rel="stylesheet" type="text/css">
<script src="{{ asset('js/effects.js') }}"></script>
<script src="{{ asset('js/plugins/jquery/jquery-3.6.0.min.js') }}"></script>
<!-- <script src="{{ asset('js/plugins/bootstrap-5.1.3/js/bootstrap.bundle.min.js') }}"></script> -->
<link href="{{ asset('js/plugins/select2/css/select2.min.css') }}" rel="stylesheet" />
<script src="{{ asset('js/plugins/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('js/plugins/select2/js/i18n/es.js') }}"></script>
<!-- Toast plugin-->
<link href="{{ asset('js/plugins/dfs-toast/dfs-toast-1.0.0.css') }}" rel="stylesheet" />
<script src="{{ asset('js/plugins/dfs-toast/dfs-toast-1.0.0.js') }}"></script>
<script src="{{ asset('js/build.js') }}?_t={{ time() }}"></script>
{{ SiteHelpers::showNotification() }}
@section('posjs')
@show
@section('poscss')
@show
</body>
</html>