<html lang="en" dir="ltr" data-react-helmet="lang,dir">
	<head>
		<meta charset="utf-8">
		<link rel="icon" href="/favicon.ico">
		<link rel="apple-touch-icon" href="/logo192.png">
		<link rel="manifest" href="/manifest.json">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		<meta name="theme-color" content="#000000">
		<meta name="description" content="Te conecta con tus pacientes" data-react-helmet="true">
		<meta property="og:title" content="Clinix">
		<meta property="image" content="/images/thumbnail.png">
		<meta property="og:image" content="/images/thumbnail.png">
		<title>Clinix | @if(isset($is_reg) && $is_reg) {{ Lang::get('loginregistration.reg_title') }} @else {{ Lang::get('loginregistration.login_title') }} @endif</title>
		<link href="/css/login.css" rel="stylesheet">
		<meta name="image" content="https://clinx.mx/images/thumbnail.png" data-react-helmet="true">
		<meta property="og:title" content="Clinix | Login" data-react-helmet="true">
		<meta property="og:url" content="https://clinx.mx" data-react-helmet="true">
		<meta property="og:type" content="website" data-react-helmet="true">
		<meta property="og:description" content="Te conecta con tus pacientes" data-react-helmet="true">
		<meta property="og:image" content="/images/thumbnail.png" data-react-helmet="true">
		<meta name="twitter:card" content="summary" data-react-helmet="true">
		<meta name="twitter:creator" content="Clinix.mx" data-react-helmet="true">
		<meta name="twitter:site" content="https://twitter.com/" data-react-helmet="true">
		<meta name="twitter:description" content="Te conecta con tus pacientes" data-react-helmet="true">
		<meta name="twitter:image:src" content="/images/thumbnail.png" data-react-helmet="true">
		<meta name="twitter:title" content="Clinix | Login" data-react-helmet="true">
		<meta name="csrf-token" content="{{ csrf_token() }}" />
	</head>
	<body data-new-gr-c-s-check-loaded="14.991.0" data-gr-ext-installed="">
	<div id="root">
		<main scroll="no" class="App">
			<nav class="nav_main  navbar navbar-expand-md navbar-dark fixed-top">
				<div class="container">
					<a href="/" class="navbar-brand">
						<img class="logo_nav animate__animated animate__fadeIn" src="/static/media/logo_nav.57241361.svg" alt="main clinix logo">
					</a>
					<button aria-label="Toggle navigation" type="button" class="navbar-toggler"><span class="navbar-toggler-icon"></span></button>
					
					<div class="collapse navbar-collapse">
					<ul class="ml-auto navbar-nav">
							<li class="underline_center nav-item">
								<a href="/#nosotros" to="/#nosotros" class="nav-link">{{ Lang::get('core.nav_whatisclinix') }}</a>
							</li>
							<li class="underline_center nav-item">
								<a href="/people-wellness" class="nav-link">{{ Lang::get('core.nav_people_wellness') }}</a>
							</li>
							<li class="underline_center nav-item">
								<a href="/planes" class="nav-link">{{ Lang::get('core.nav_price') }}</a>
							</li>
							<li class="underline_center nav-item">
								<a href="/#contacto" to="/#contacto" class="nav-link">{{ Lang::get('core.nav_contact') }}</a>
							</li>
							<li class="underline_center nav-item">
								<a href="/dashboard" to="/dashboard" class="nav-link">{{ Lang::get('core.nav_login') }}</a>
							</li>
						</ul>
					</div>
				</div>
			</nav>
			<div>
				<div>
					<div class="wrapper fadeTranslate-enter-done">
						<section class="login">
							<div class="container-fluid">
								<div class="pt-3 text-left row">
									<div class="p-5 col-12 col-md-7">
                                    	@yield('content')
									</div>
										
                                    <div class="p-0 col-12 col-md-5">
                                        <div id="carouselLogin" class="gallery_cont d-none d-md-block carousel slide" data-ride="carousel">
                                            <ol class="carousel-indicators">
                                                <li data-target="#carouselLogin" data-slide-to="0" class="active"></li>
                                                <li data-target="#carouselLogin" data-slide-to="1" class=""></li>
                                                <li data-target="#carouselLogin" data-slide-to="2" class=""></li>
                                            </ol>
                                            <div class="carousel-inner">
                                                <div class="carousel-item active">
                                                    <img class="d-block w-100" src="/images/login_slide_1.webp" alt="Invita a tus colegas">
                                                    <div class="carousel-caption d-none d-md-block">
                                                        <h3>Invita</h3>
                                                        <p>invita a tus colegas y gana un mes gratis por cada especialista inscrito.</p>
                                                    </div>
                                                </div>
                                                <div class="carousel-item">
                                                    <img class="d-block w-100" src="/images/login_slide_2.webp" alt="Descarga la App">
                                                    <div class="carousel-caption d-none d-md-block">
                                                        <h3>Baja la app</h3>
                                                        <p>Solicita a tus pacientes que descarguen la app para mantener una comunicación directa con ellos.</p>
                                                    </div>
                                                </div>
                                                <div class="carousel-item">
                                                    <img class="d-block w-100" src="/images/login_slide_3.webp" alt="Mantente cerca de tus pacientes">
                                                    <div class="carousel-caption d-none d-md-block">
                                                        <h3>Mantente cerca</h3>
                                                        <p>Envía tips a tus pacientes para mantenerse sano.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <a class="carousel-control-prev" data-target="#carouselLogin" role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a class="carousel-control-next" data-target="#carouselLogin" role="button" data-slide="next" style="cursor: pointer;">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>
                                        </div>
                                        <ul class="d-block d-md-none p-3 text-light list-group">
                                            <li class="list-group-item" style="background-image: url('/static/media/login_slide_1.ad477cf6.jpg');">
                                                <b>Invita</b> <br>invita a tus colegas y gana un mes gratis por cada especialista inscrito.
                                            </li>
                                            <li class="list-group-item" style="background-image: url('/static/media/login_slide_2.d13b3a1a.jpg');">
                                                <b>Baja la app</b> <br>Solicita a tus pacientes que descarguen la app para mantener una comunicación directa con ellos.
                                            </li>
                                            <li class="list-group-item" style="background-image: url('/static/media/login_slide_3.68c59a49.jpg');">
                                                <b>Mantente cerca</b> <br>Envía tips de salud bucal a tus clientes.
                                            </li>
                                        </ul>
                                    </div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</div>
		</main>
	</div>

	<!-- <script type="text/javascript" src="https://cdn.roomvo.com/static/scripts/b2b/rocatileusa.js" async=""></script> -->
	<link href="/static/css/2.ae85870d.chunk.css" rel="stylesheet">
	<link href="/static/css/main.3f9b7e6b.chunk.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="{{ asset('assets/plugins/bower_components/jquery.inputmask.min.js') }}"></script>
	<script src="/js/site.js"></script>
	<!-- Bootstrap Core JavaScript -->
	<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>
</html>nymous"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/bower_components/jquery.inputmask.min.js') }}"></script>
<script src="/js/site.js"></script>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>