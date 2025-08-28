@extends('layouts.default.sitemaster')

@isset($pageTitle)
@section('pageTitle', $pageTitle)
@endisset

@isset($pageMetadesc)
@section('pageMetadesc', $pageMetadesc)
@endisset

@isset($pageMetakey)
@section('pageMetakey', $pageMetakey)
@endisset

@section('precss')
@endsection

@section('content')
<section class="content-top">
	<div class="top-bg" style="background-image: url(/default/img/bg_quienessomos_1.jpg);">
		<h1>Contacto</h1>
	</div>
</section>

<section class="content contacto">
	<div id="content">
		<div class="container pt-30 pb-30 flex uk-flex-between">
			<div class="fz-0_9rem uk-width-1-4">
				<b class="text-green">Relación con inversionistas</b><br><br>
				<div class="accordion-q slim">
					<ul uk-accordion="" class="uk-accordion">
						<li><a class="uk-accordion-title" href="#"><span class="fz-1rem text-purple">SANTIAGO MONROY</span></a>
						<div class="uk-accordion-content" hidden=""><p>IRO de Quálitas desde marzo 2010, con más de 7 años de experiencia en posiciones de liderazgo y financieras en México. Licenciado en economía por la Universidad Iberoamericana y maestro en Gobierno y políticas públicas por la Universidad Panamericana (UP).</p></div>
						</li>
					</ul>
				</div>
				<p>
					<a href="mailto:smonroy@qualitas.com.mx">smonroy@qualitas.com.mx</a><br>
					<a href="tel:5515556056">+52 (55) 1555-6056</a>
				</p>
				<div class="accordion-q slim">
					<ul uk-accordion="" class="uk-accordion">
						<li><a class="uk-accordion-title" href="#"><span class="fz-1rem text-purple">ANDREA GONZÁLEZ</span></a>
						<div class="uk-accordion-content" hidden=""><p>Gerente de RI de Quálitas desde 2021, con más de 8 años de experiencia en RI y banca privada. Ha estado involucrada en la implementación de mejores prácticas de gobierno corporativo y ASG. Licenciada en finanzas por la Escuela Bancaria y Comercial y actualmente se encuentra cursando el grado de maestría.</p></div>
						</li>
					</ul>
				</div>
				<p>
					<a href="mailto:angonzalez@qualitas.com.mx">angonzalez@qualitas.com.mx</a><br>
					<a href="tel:5515556316">+52 (55) 1555-6316</a>
				</p>
				<div class="accordion-q slim">
					<ul uk-accordion="" class="uk-accordion">
						<li><a class="uk-accordion-title" href="#"><span class="fz-1rem text-purple">RAQUEL LEETOY</span></a>
						<div class="uk-accordion-content" hidden=""><p>Miembro del área de RI y análisis financiero en Quálitas desde el 2020. Ha desarrollado un análisis profundo de los estados financieros, proyecciones y uso de capital de la compañía. Graduada en Actuaría por parte del Instituto Tecnológico Autónomo de México (ITAM).</p></div>
						</li>
					</ul>
				</div>
				<p>
					<a href="mailto:rleetoy@qualitas.com.mx">rleetoy@qualitas.com.mx</a><br>
					<a href="tel:5515556313">+52 (55) 1555-6313</a>
				</p>
			</div>
			<div class="vertical-line"></div>
			<div class="fz-0_9rem uk-width-1-4">
				<b class="text-green">Subscripción a lista de distribución</b><br><br>
				<form id="form-contact" action="/contacto" method="post">
					<label for="nombre" class="text-purple">NOMBRE</label><br>
					<input type="text" name="nombre" id="nombre" placeholder="Escribe tu nombre" required><br>
					<label for="email" class="text-purple">CORREO</label><br>
					<input type="email" name="email" id="email" placeholder="Escribe tu correo electrónico" required><br><br>
					<button type="submit" class="btn">ACEPTAR</button>
				</form>
			</div>
			<div class="vertical-line"></div>
			<div class="fz-0_9rem uk-width-1-4 bg-light-grey p-10">
				<b class="text-green fz-1_25rem">Contáctanos en <br>caso de siniestro</b><br><br>
				<a href="tel:8008002880" class="text-purple fz-1_75rem">800 800 2880 <br><small>(Opción 1)</small></a><br><br>
				<hr class="line-grey">
				<br>
				<b class="text-green">Contacto Quálitas</b><br><br>
				<a class="btn" href="https://www.qualitas.com.mx/web/qmx/inicio" target="_blank">VISITAR</a>
			</div>
		</div>
	</div>
</section>
@endsection

@section('poscss')
@endsection

@section('posjs')
<script src="/default/js/contacto.js"></script>
@endsection
