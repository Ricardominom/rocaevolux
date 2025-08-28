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
    <div class="top-content" style="background-image: url(/uploads/2021/07/Mask-Group-96.png.webp);">
        <div class="container dfs-flex dfs-h-left dfs-v-center" style="height: 320px;">
            <div>
                <h1 class="dfs-txt-white">Blog & News</h1>
            </div>
        </div>
    </div>
</section>

<section class="news">
    <div class="container dfs-pv-20">
        <ul class="breadcrumb">
            <li><a href="/">Home</a></li>
            <li>Blog & News</li>
        </ul>
    </div>
    <div class="container dfs-mb-40 dfs-flex dfs-h-left grid">
		@if($rows)
		@foreach($rows as $row)
        <div class="c3 dfs-card dfs-pv-0 dfs-ph-0 dfs-card-shadow">
			@if(isset($row->image) && !empty($row->image))
			<a href="/news/{!! $row->alias !!}">
            <img src="{{ $row->image }}" alt="{{ $row->title }}" loading="lazy" class="responsive" width="300" height="200" style="height: 200px;" />
			</a>
			@endif
            <div class="dfs-card-content dfs-pt-0">
                <div class="dfs-txt-right dfs-mb-10">{{ date('d M, Y', strtotime($row->created)) }}</div>
                <h3 class="dfs-mt-0"><a href="/news/{!! $row->alias !!}">{{ $row->title }}</a></h3>
                <p>{!! SiteHelpers::createAbstract($row->note) !!} ...</p>
                <div class="dfs-txt-right"><a href="/news/{!! $row->alias !!}">Read more &#10095;</a></div>
            </div>
        </div>
		@endforeach
		@else
		<p>No news found</p>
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