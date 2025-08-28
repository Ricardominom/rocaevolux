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

@if(!empty($slider))

<section class="imagetop">
	<div class="page-swiper">
	<div class="page-slides swiper" dir="ltr" style="cursor: grab;">
	<div class="swiper-wrapper rocatileusa-slides">
	
@foreach($slider as $i => $slide)
<div class="swiper-slide" data-swiper-slide-index="{{ $i }}" style="background-image: url('{{ $slide['bg'] ?? '' }}'); background-position: {{ $slide['bgposition'] ?? '' }};">

	@if(isset($slide['opacity']) && $slide['opacity'] > 0)
	@for($i = 0; $i < $slide['opacity']; $i++)
	<div class="rocatileusa-background-overlay"></div>
	@endfor		
	@endif
	
	<div class="swiper-slide-inner"><div id="slideContent_{{ $i }}" class="swiper-slide-contents">{!! $slide['content'] ?? '' !!}</div></div>
	@if(isset($slide['video']) && !empty($slide['video']))
	<div class="video-background"><video src="{{ $slide['video'] }}" autoplay playsinline loop muted preload="metadata"></video></div>
	@endif
</div>
@endforeach
	</div>
	</div>
	<div class="rocatileusa-swiper-button swiper-button-prev" role="button" aria-label="Previous" tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 320 512" fill="#ffffffcc"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"></path></svg></div>
	<div class="rocatileusa-swiper-button swiper-button-next" role="button" aria-label="Next" tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 320 512" fill="#ffffffcc"><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"></path></svg></div>
	<span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
	</div>
</section>
@else
<section class="imagetop">
    <div class="top-content" style="background-image: url('/{{ $image ?? '' }}');">
        <div class="container dfs-flex dfs-h-left dfs-v-center">
            <div>
            <h1 class="@if(!empty($image)) dfs-txt-white @endif rocatileusa-slide-heading">{{ $title ?? '' }}</h1>
            @if(!empty($subtitle))<p class="dfs-txt-white">{{ $subtitle ?? '' }}</p>@endif
            </div>
        </div>
    </div>
</section>
@endif

{!! $content !!}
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