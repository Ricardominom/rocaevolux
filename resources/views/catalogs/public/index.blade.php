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
	<div class="top-content" style="background-image: url(/uploads/2021/08/CC-Mosaics-Black-2x2-Hexagon-Matte.webp);">
		<div class="container dfs-flex dfs-h-left dfs-v-center" style="height: 264px;">
			<div>
				<h1 class="dfs-txt-white">Catalogs</h1>
			</div>
		</div>
	</div>
</section>

<section>
	<div class="container dfs-pv-20">
		<ul class="breadcrumb">
			<li><a href="/">Home</a></li>
			<li>Catalogs</li>
		</ul>
	</div>
	<div class="container dfs-mb-40 ">
		@if($categories)
		@foreach($categories as $catName => $cat)
		@if(count($cat) > 0)
		<div class="border-bottom dfs-mb-30 dfs-mt-50">
			{{ $catName }}
		</div>
		<div class="dfs-flex dfs-h-left grid">

			@foreach($cat as $catalog)
			<div class="c3 dfs-card dfs-pv-0 dfs-ph-0 dfs-card-shadow">
				@if(isset($catalog->catalog_image) && !empty($catalog->catalog_image))
				<div class="img animation-grow">
					<img src="{{ $catalog->catalog_image }}" alt="{{ $catalog->catalog_title }}" class="responsive" width="300" height="auto" />
				</div>
				@endif
				<div class="dfs-card-content dfs-ph-30">
					<p>{!! $catalog->catalog_title !!}</p>
					<a href="{!! $catalog->catalog_file !!}" target="_blank" class=""><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /> &nbsp;<span style="vertical-align: middle; line-height: 27px; display: inline-block;">Download PDF</span></a>
				</div>
			</div>
			@endforeach

		</div>
		@endif
		@endforeach
		@else
		<p>No catalogs found</p>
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