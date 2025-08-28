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
    <div class="top-content" style="background-image: url('{{ $topbg ?? '/uploads/2022/12/Special-order.webp'}}');">
        <div class="container dfs-flex dfs-h-left dfs-v-center" style="height: 320px;">
            <div>
                <h1 class="dfs-txt-white">{{ $title }}</h1>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container dfs-pv-20">
        <ul class="breadcrumb">
            <li><a href="/">Home</a></li>
            <li>Special Order Program</li>
        </ul>
    </div>
    <div class="container dfs-mb-40 dfs-flex dfs-h-left grid">
		@if($products)
		@foreach($products as $product)
        <div class="c4 dfs-card dfs-pv-0 dfs-ph-0 dfs-card-shadow">
			@if(isset($product->product_photo) && !empty($product->product_photo))
			<a href="/special-order/{!! $product->product_slug !!}">
            <img src="{{ $product->product_photo }}" alt="{{ $product->product_name }}" class="responsive" width="300" height="300" style="height: 300px;" />
			</a>
			@endif
            <div class="dfs-card-content">
                <h3 class="dfs-mt-0 dfs-txt-center"><a href="/special-order/{!! $product->product_slug !!}">{{ $product->product_name }}</a></h3>
            </div>
        </div>
		@endforeach
		@else
		<p>No products found</p>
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