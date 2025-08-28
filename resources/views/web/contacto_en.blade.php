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
		<h1>Contact</h1>
	</div>
</section>

<section class="content contacto">
	<div id="content">
		<div class="container pt-30 pb-30 flex uk-flex-between">
			<div class="fz-0_9rem uk-width-1-4">
				<b class="text-green">Investors relations</b><br><br>
				<div class="accordion-q slim">
					<ul uk-accordion="" class="uk-accordion">
						<li><a class="uk-accordion-title" href="#"><span class="fz-1rem text-purple">SANTIAGO MONROY</span></a>
						<div class="uk-accordion-content" hidden=""><p>Qualitas’ IRO since March 2019. He has over seven years of experience in leadership finance roles in Mexico. He holds a bachelor’s degree in Economics from Universidad Iberoamericana and a master’s degree in Government & Public Policy from Universidad Panamericana (UP).</p></div>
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
						<div class="uk-accordion-content" hidden=""><p>Qualitas’ IR manager since 2021, with over 8 years of experience in IR & Private banking. She has been involved in best practices initiatives of corporate governance & ESG topics. She holds a bachelor’s degree from Escuela Bancaria & Comercial and she is currently coursing a master’s degree.</p></div>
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
						<div class="uk-accordion-content" hidden=""><p>Quálitas’ IR and financial planning analyst since 2020. She has committed to a deep analysis from the financial statements, estimates and capital allocation of the company. She’s an actuary graduated from Instituto Tecnológico Autónomo de México (ITAM).</p></div>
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
				<b class="text-green">Mailing subscription</b><br><br>
				<form id="form-contact" action="/contacto" method="post">
					<label for="nombre" class="text-purple">NAME</label><br>
					<input type="text" name="nombre" id="nombre" placeholder="Write your name" required><br>
					<label for="email" class="text-purple">E-MAIL</label><br>
					<input type="email" name="email" id="email" placeholder="Write your e-mail" required><br><br>
					<button type="submit" class="btn">REGISTER</button>
				</form>
			</div>
			<div class="vertical-line"></div>
			<div class="fz-0_9rem uk-width-1-4 bg-light-grey p-10">
				<b class="text-green fz-1_25rem">For claims contact us:</b><br><br>
				<a href="tel:8008002880" class="text-purple fz-1_75rem">800 800 2880 <br><small>(Option 1)</small></a><br><br>
				<hr class="line-grey">
				<br>
				<b class="text-green">Qualitas Contact</b><br><br>
				<a class="btn" href="https://www.qualitas.com.mx/web/qmx/inicio" target="_blank">VISIT WEBSITE</a>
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