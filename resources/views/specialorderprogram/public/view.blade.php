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
	<div class="container dfs-mb-20">
		<h1 style="text-transform: uppercase;">{{ $row->product_name }}</h1>
	</div>

	@if(isset($row->product_slider) && !empty($row->product_slider))
	<div class="internal-swiper">
		<div class="swiper-slides swiper" dir="ltr" style="cursor: grab;">
			<div class="swiper-wrapper rocatileusa-slides">
				@foreach(json_decode($row->product_slider) as $slide)
				<div class="swiper-slide" data-swiper-slide-index="0" style="background-image: url('{{ $slide }}')"></div>
				@endforeach
			</div>
			@if(isset($row->product_slider) && count(json_decode($row->product_slider)) > 1)
			<div class="rocatileusa-swiper-button swiper-button-prev" role="button" tabindex="0" aria-label="Previous"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" fill="#ffffffcc"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg></div>
			<div class="rocatileusa-swiper-button swiper-button-next" role="button" tabindex="0" aria-label="Next"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" fill="#ffffffcc"><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg></div>
			@endif
		</div>
	</div>
	@endif
</section>


<section>
	<div class="container dfs-pt-20 dfs-pb-30">
		<ul class="breadcrumb dfs-mb-20">
			<li><a href="/">Home</a></li>
			<li><a href="/special-order">Special Order Program</a></li>
			<li>{{ $row->product_name }}</li>
		</ul>
		<h2>{{ $row->tiles_catalog_title }}</h2>
	</div>
	
	@if(isset($row->tiles_catalog_content) && count(json_decode($row->tiles_catalog_content)))
    <div class="container dfs-mb-40 dfs-flex grid dfs-h-left">
		@foreach(json_decode($row->tiles_catalog_content) as $tile)
		<div class="dfs-card-shadow c{{ $row->tiles_catalog_cols ?? '4' }}">
			<a href="{{ $tile->tile_product_photo }}" target="_blank" class="responsive"><img src="{{ $tile->tile_product_photo }}" class="responsive" width="300" height="auto" style="width: 100%; max-height:300px;" /></a>
			<div class="dfs-pl-20 dfs-pr-20">
				<h3 style="font-weight: 400;">{{ $tile->tile_product_name }}</h3>
				<p class="font-rocausa">{!! nl2br($tile->tile_product_desc) !!}</p>
			</div>
		</div>
		@endforeach
    </div>
	@endif

	@if($row->product_info_content)
	<div class="container dfs-mb-40">
		{!! $row->product_info_content !!}
	</div>
	@endif

	@if(isset($row->tech_specs_content) && count(json_decode($row->tech_specs_content)))
	<div class="container dfs-mb-40">
		<h4 class="link-underlined dfs-mb-30" style="text-transform: uppercase;">{{ $row->tech_specs_title }}</h4>
		@foreach(json_decode($row->tech_specs_content) as $spec)
		<div class="dfs-mb-10">
			<a href="{{ $spec->file_url }}" target="_blank" class="font-rocausa"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon dfs-mr-10" alt="icon pdf" style="vertical-align: middle"> <span style="vertical-align: middle; line-height: 27px; display: inline-block;">{{ $spec->file_title }}</span></a>
		</div>
		@endforeach
	</div>
	@endif

	@if(isset($row->brochure_sellsheet_content) && count(json_decode($row->brochure_sellsheet_content)))
	<div class="container dfs-mb-40">
		<h4 class="dfs-mb-30">{{ $row->brochure_sellsheet_title }}</h4>
		@foreach(json_decode($row->brochure_sellsheet_content) as $brochure)
		<div class="dfs-mb-10">
			<a href="{{ $brochure->file_url }}" target="_blank" class="font-rocausa"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon dfs-mr-10" alt="icon pdf" style="vertical-align: middle"> <span style="vertical-align: middle; line-height: 27px; display: inline-block;">{{ $brochure->file_title }}</span></a>
		</div>
		@endforeach
	</div>
	@endif

	@if($row->video_content && !empty($row->video_content))
	<div class="container dfs-mb-40">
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
	@if(isset($row->product_slider) && count(json_decode($row->product_slider)) > 1)
var slidesHome = $('.specialorder-slides .swiper-slide');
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
    },
    on : {
        init: function(swpr) {
          swpr.slides[0].querySelector('.swiper-slide-contents').style.display = 'block';
          swpr.slides[0].querySelector('.swiper-slide-contents').classList.add('show', 'fadeInUp');
        },
        beforeSlideChangeStart: function(swpr) {
          $('.specialorder-slides .swiper-slide-contents').hide();
        },
        slideChangeTransitionEnd: function(swpr) {
          $('.specialorder-slides .swiper-slide-contents').removeClass('show animated fadeInUp');
          slidesHome.eq(swpr.realIndex).find('.swiper-slide-contents').show();
          slidesHome.eq(swpr.realIndex).find('.swiper-slide-contents').addClass('animated fadeInUp');
        }
    }
});
@endif
	</script>
@endsection