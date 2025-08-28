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
@if(!empty($row->product_custom_header))
{!! $row->product_custom_header !!}
@else
<section>
	<div class="container dfs-mb-20">
		<h1 style="text-transform: uppercase;">{{ $row->product_name }}</h1>
	</div>

	<div class="internal-swiper">
		<div class="swiper-slides swiper" dir="ltr" style="cursor: grab;">
			<div class="swiper-wrapper rocatileusa-slides">
				@if(isset($slider) && !empty($slider))
				@foreach($slider as $slide)
				<div class="swiper-slide" data-swiper-slide-index="0" style="background-image: url('{{ $slide['bg'] }}'); background-position: {{ $slide['bgposition'] ?? '' }};">
					<div class="swiper-slide-inner">
						@if(isset($slide['content']) && !empty($slide['content']))
						<div id="slideContent" class="swiper-slide-content">{!! $slide['content'] ?? '' !!}</div>
						@endif
					</div>
					@if(isset($slide['video']) && !empty($slide['video']))
					<div class="video-background"><video src="{{ $slide['video'] }}" autoplay playsinline loop muted preload="metadata"></video></div>
					@endif
				</div>
				@endforeach
				@endif
			</div>
			@if(isset($slider) && !empty($slider) && count($slider) > 1)
			<div class="rocatileusa-swiper-button swiper-button-prev" role="button" tabindex="0" aria-label="Previous"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" fill="#ffffffcc"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg></div>
			<div class="rocatileusa-swiper-button swiper-button-next" role="button" tabindex="0" aria-label="Next"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" fill="#ffffffcc"><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg></div>
			@endif
		</div>
	</div>
</section>
@endif

<section class="font-rocausa">
	<div class="container dfs-pt-20 dfs-pb-0">
		<ul class="breadcrumb dfs-mb-20">
			<li><a href="/">Home</a></li>
			<li><a href="/category/all">Collections</a></li>
			<li>{{ $row->product_name }}</li>
		</ul>
		<h2>{{ $row->tiles_catalog_title }}</h2>
	</div>

</section>
<section class="font-rocausa">

	@if(isset($row->product_custom_header) && !empty($row->product_custom_header) && isset($slider) && !empty($slider))
	<div class="dfs-pb-30">
		<div class="internal-swiper">
			<div class="swiper-slides swiper" dir="ltr" style="cursor: grab;">
				<div class="swiper-wrapper rocatileusa-slides">
					@if(isset($slider) && !empty($slider))
					@foreach($slider as $slide)
					<div class="swiper-slide" data-swiper-slide-index="0" style="background-image: url('{{ $slide['bg'] }}'); background-position: {{ $slide['bgposition'] ?? '' }};">
						<div class="swiper-slide-inner">
							@if(isset($slide['content']) && !empty($slide['content']))
							<div id="slideContent" class="swiper-slide-content">{!! $slide['content'] ?? '' !!}</div>
							@endif
						</div>
						@if(isset($slide['video']) && !empty($slide['video']))
						<div class="video-background"><video src="{{ $slide['video'] }}" autoplay playsinline loop muted preload="metadata"></video></div>
						@endif
					</div>
					@endforeach
					@endif
				</div>
				@if(isset($slider) && !empty($slider) && count($slider) > 1)
				<div class="rocatileusa-swiper-button swiper-button-prev" role="button" tabindex="0" aria-label="Previous"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" fill="#ffffffcc"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg></div>
				<div class="rocatileusa-swiper-button swiper-button-next" role="button" tabindex="0" aria-label="Next"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" fill="#ffffffcc"><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg></div>
				@endif
			</div>
		</div>
	</div>
	@endif

	@if($row->product_info_content)
	<div class="container dfs-mb-40">
		{!! $row->product_info_content !!}
	</div>
	@endif
	
    <div class="container dfs-mb-40 dfs-flex grid dfs-h-left tiles_list">
		@if(!empty(json_decode($row->tiles_catalog_content)) && count(json_decode($row->tiles_catalog_content)))
		@foreach(json_decode($row->tiles_catalog_content) as $tile)
		<div class="@if((isset($tile->tile_product_photo) && !empty($tile->tile_product_photo)) && (isset($tile->tile_product_name) && !empty($tile->tile_product_name)))dfs-card-shadow @endif c{{ $row->tiles_catalog_cols ?? '4' }}">
			<a href="{{ $tile->tile_product_photo }}" target="_blank" class="responsive modal" data-dfsmodal-class="imagemodal"><img src="{{ $tile->tile_product_photo }}" class="responsive" width="300" height="auto" style="width: 100%; @if(isset($tile->tile_product_height)) height: {{ $tile->tile_product_height }}; @else min-height: 100px; max-height: 300px; @endif" /></a>
			<div class="dfs-pl-20 dfs-pr-20 dfs-pb-20">
				<h3 style="font-weight: 400;">{{ $tile->tile_product_name }}</h3>
				<p class="font-rocausa">{!! nl2br($tile->tile_product_desc) !!}</p>
			</div>
		</div>
		@endforeach
		@endif
    </div>

	@if($row->product_info_content2)
	<div class="container dfs-mb-40">
		{!! $row->product_info_content2 !!}
	</div>
	@endif

	@if(!empty(json_decode($row->tech_specs_content)) && count(json_decode($row->tech_specs_content)))
	@php $techSpecs = json_decode($row->tech_specs_content); $typeRec = (isset($techSpecs[0]->file_rtype) && $techSpecs[0]->file_rtype) ? $techSpecs[0]->file_rtype : 'tile'; @endphp
	<div class="container dfs-mb-40">
		<h4 class="link-underlined dfs-mb-30" style="text-transform: uppercase;">{{ $row->tech_specs_title }}</h4>
		@if(count($techSpecs))
		<table class="specs-table">
			<thead>
				<tr>
					<td>Title</td>
					<td>{{ ($typeRec == 'lvt') ? 'Wear Layer' : 'DCOF' }}</td>
					<td>{{ ($typeRec == 'lvt') ? 'Thickness' : 'Tile Thickness' }}</td>
					<td>Download</td>
				</tr>
			</thead>
			<tbody>
				@foreach($techSpecs as $spec)
				<tr>
					<td>{{ $spec->file_title }}</td>
					<td>{{ $spec->file_dcof }}</td>
					<td>{{ $spec->file_thickness }}</td>
					<td><a href="{{ $spec->file_url }}" target="_blank"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon dfs-mr-10" alt="icon pdf" style="vertical-align: middle"></a></td>
				</tr>
				@endforeach
			</tbody>
		</table>
		@endif
	</div>
	@endif

	@if(!empty(json_decode($row->brochure_sellsheet_content)) && count(json_decode($row->brochure_sellsheet_content)))
	<div class="container dfs-pt-20 dfs-mb-40">
		<h4 class="dfs-mb-30 heading-title dfs-fontweight-400">{{ $row->brochure_sellsheet_title }}</h4>
		@foreach(json_decode($row->brochure_sellsheet_content) as $brochure)
		<div class="dfs-mb-10">
			<a href="{{ $brochure->file_url }}" target="_blank" class="font-rocausa"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon dfs-mr-10" alt="icon pdf" style="vertical-align: middle"> <span style="vertical-align: middle; line-height: 27px; display: inline-block;">{{ $brochure->file_title }}</span></a>
		</div>
		@endforeach
	</div>
	@endif

	@if(!empty(json_decode($row->projects_content)) && count(json_decode($row->projects_content)))
	<div class="container dfs-pt-20 dfs-mb-40 dfs-clear projects_list">
		<h4 class="dfs-mb-10 link-underlined" style="text-transform: uppercase;">{{ $row->project_title }}</h4>
		<div class="galery">
			@foreach(json_decode($row->projects_content) as $project)
			<div class="galery-container">
				<a href="{{ $project->project_photo }}" target="_blank" class="font-rocausa dfs-v-center"><span>{{ $project->project_desc }}</span></a>
				<img src="{{ $project->project_photo }}" alt="Image {{ $project->project_desc }}" width="auto" height="190" />
			</div>
			@endforeach

		</div>
	</div>
	<div class="dfs-clear"></div>
	@endif

	@if(!empty(json_decode($row->roomscenes_content)) && count(json_decode($row->roomscenes_content)))
	<div class="container dfs-pt-20 dfs-mb-40 dfs-clear projects_list">
		<h4 class="dfs-mb-10 link-underlined" style="text-transform: uppercase;">{{ $row->roomscenes_title }}</h4>
		<div class="galery">
			@foreach(json_decode($row->roomscenes_content) as $room)
			<div class="galery-container">
				<a href="{{ $room->room_photo }}" target="_blank" class="font-rocausa dfs-v-center"><span>{{ $room->room_desc }}</span></a>
				<img src="{{ $room->room_photo }}" alt="Image {{ $room->room_desc }}" width="auto" height="190" />
			</div>
			@endforeach

		</div>
	</div>
	<div class="dfs-clear"></div>
	@endif

	@if($row->video_content && !empty($row->video_content))
	<div class="container dfs-pt-30 dfs-mb-40">
		<h4 class="link-underlined dfs-mb-30" style="text-transform: uppercase;">{{ $row->video_title }}</h4>
		
		<div class="dfs-mb-10">
			@if(strpos($row->video_content, 'iframe') !== false)
			{!! $row->video_content !!}
			@else
			<video width="100%" controls>
				<source src="{{ $row->video_content }}" type="video/mp4">
				Your browser does not support HTML video.
			</video>
			@endif	
		</div>
		
	</div>
	@endif

</section>
<!-- <script type="text/javascript" src="https://cdn.roomvo.com/static/scripts/b2b/rocatileusa.js" async=""></script> -->

@if(!empty($row->product_custom_footer))
{!! $row->product_custom_footer !!}
@endif
@endsection

@section('poscss')
@isset($poscss)
    @foreach($poscss as $css)
    <link href="{{ $css }}" rel="stylesheet">
    @endforeach
@endisset
@endsection

@section('posjs')
<link href="https://cdn.jsdelivr.net/npm/swiper@10.2.0/swiper-bundle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/swiper@10.2.0/swiper-bundle.min.js"></script>
@isset($posjs)
    @foreach($posjs as $js)
    <script defer src="{{ $js }}"></script>
    @endforeach
@endisset
	<script type="text/javascript">
	@if(isset($slider) && !empty($slider) && count($slider) > 1)
var slidesHome = $('.swiper-slides .swiper-slide');
const swiperHome = new Swiper('.swiper-slides', {
    speed: 500,
    loop: true,
    autoplay: {
        delay: 10000,
        pauseOnMouseEnter: true,
    },
    loop: true,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    }
});
@endif
	</script>
@endsection