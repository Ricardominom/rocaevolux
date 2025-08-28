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
@isset($precss)
    @foreach($precss as $css)
    <link href="{{ $css }}" rel="stylesheet">
    @endforeach
@endisset
@endsection

@section('content')
<section>
	<div class="dfs-bg-lightgrey">
		@if(isset($event->event_image) && !empty($event->event_image))
		<img src="{{ $event->event_image }}" alt="{{ $event->event_name }}" class="responsive" width="100%" height="auto" />
		@endif
		<div class="container dfs-pt-20 dfs-pb-50">
			<ul class="breadcrumb dfs-mb-20">
				<li><a href="/">Home</a></li>
				<li><a href="/roca-events">Roca Events</a></li>
				<li>{{ $event->event_name }}</li>
			</ul>
			<h1>{{ $event->event_name }}</h1>
		</div>
	</div>
    <div class="container dfs-mb-40">
		{!! $event->event_text !!}
		@if(isset($event->event_date_location) && !empty($event->event_date_location))
		<hr>
		{!! $event->event_date_location !!}
		@endif
    </div>
</section>
@endsection

@section('poscss')
@isset($poscss)
    @foreach($poscss as $css)
    <link href="{{ $css }}" rel="stylesheet">
    @endforeach
@endisset
@endsection

@section('posjs')
@isset($posjs)
    @foreach($posjs as $js)
    <script defer src="{{ $js }}"></script>
    @endforeach
@endisset
@endsection