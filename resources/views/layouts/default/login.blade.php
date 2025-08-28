<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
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
		
		<title>{{ config('dfsoft.cnf_appname')  }}</title>
		
		<link href="{{ asset('css/layout.css') }}" rel="stylesheet" type="text/css">
		<link href="{{ asset('css/approca.css') }}" rel="stylesheet" type="text/css">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		
		<meta name="msapplication-TileColor" content="#22467a">
		<meta name="msapplication-TileImage" content="/img/icon-144x144.png">
		<meta name="theme-color" content="#e6e8ed">
		
		<meta name="author" content="https://dfsoft.mx">
		<meta name="description" content="{{ config('dfsoft.cnf_appdesc')  }}" data-react-helmet="true">
		<meta name="keywords" content="{{ config('dfsoft.cnf_metakey')  }}" data-react-helmet="true">
		<meta name="image" content="{{ asset('/img/thumbnail.png') }}" data-react-helmet="true">
		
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
	</head>
	<body class="login">
	@yield('content')
	</body>
</html>