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
<section class="imagetop">
    <div class="top-content" style="background-image: url(/uploads/2021/09/Group-162395.webp);">
        <div class="container dfs-flex dfs-h-left dfs-v-center" style="height: 391px;">
            <div>
                <h1 class="dfs-txt-white">Roca Events</h1>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container dfs-pv-20">
        <ul class="breadcrumb">
            <li><a href="/">Home</a></li>
            <li>Roca Events</li>
        </ul>
    </div>
    <div class="container dfs-mb-40 dfs-flex dfs-h-between grid">
		@if($events)
		@foreach($events as $event)
        <div class="c3 dfs-card dfs-pv-0 dfs-ph-0 dfs-card-shadow">
			@if(isset($event->event_image) && !empty($event->event_image))
            <img src="{{ $event->event_image }}" alt="{{ $event->event_name }}" class="responsive" width="300" height="auto" />
			@endif
            <div class="dfs-card-content">
                <h3 class="dfs-mt-0">{{ $event->event_name }}</h3>
                <hr>
				@if(isset($event->event_date_location) && !empty($event->event_date_location))
                {!! $event->event_date_location !!}
                <hr>
				@endif
                <p>{!! SiteHelpers::createAbstract($event->event_text) !!}...</p>
                <a href="/roca-events/{!! $event->event_slug !!}" class="btn btn-light">READ MORE</a>
            </div>
        </div>
		@endforeach
		@else
		<p>No events found</p>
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