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
<section class="news detail">
	<div class="dfs-bg-lightgrey">
		@if(isset($row->image) && !empty($row->image))
		<img src="{{ $row->image }}" alt="{{ $row->title }}" class="responsive" width="100%" height="auto" style="max-height: 60vh; height: 100%;" />
		@endif
		<div class="container dfs-pt-20 dfs-pb-50">
			<ul class="breadcrumb dfs-mb-20">
				<li><a href="/">Home</a></li>
				<li><a href="/news">Blog & News</a></li>
			</ul>
			<h1 class="dfs-txt-center">{{ $row->title }}</h1>
		</div>
	</div>
    <div class="container dfs-mb-40">
		<p>{!! $row->note !!}</p>
		@if(isset($row->created) && !empty($row->created))
		<hr>
		{!! date('d M, Y', strtotime($row->created)) !!}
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