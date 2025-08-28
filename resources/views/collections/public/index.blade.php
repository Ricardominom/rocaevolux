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
	<div class="top-content" style="background-image: url('{{ (isset($category[0]) && $category[0] == 'dune') ? '/uploads/2023/09/header_collections_dune.png.webp' : '/uploads/2025Canada/Home/AMB-AVALON-ARENA-60X120-web.jpg' }}');">
		<div class="container dfs-flex dfs-h-left dfs-v-center" style="height: 320px;">
			<div>
				<h1 class="dfs-txt-white">{{ (isset($category[0]) && $category[0] == 'dune') ? 'Dune' : '' }} Collections</h1>
			</div>
		</div>
	</div>
</section>

<section>
	<div class="category-menu">
		<div class="menu-container">
			<ul id="menu-colecciones">
				@if(isset($category[0]) && $category[0] == 'dune')
					<li><a href="/category/dune">All</a></li>
					<li><a href="/special-order/dune">Special Order</a></li>
				@else
					<li><a href="/category/all/">All</a></li>
					@foreach($cats as $cat)
					@if($cat['url'] != '/category/dune')
					<li><a href="{{ Url($cat['url']) }}">{{ $cat['menu_name'] }}</a>
						@if(!empty($cat['childs']))
						<ul>
							@foreach($cat['childs'] as $_cat)
							<li><a href="{{ Url($_cat['url']) }}">{{ $_cat['menu_name'] }}</a></li>
							@endforeach
						</ul>
						@endif
					</li>
						<!-- @if($cat['menu_name'] == 'Application')
						<li><a href="/evolux-main">Evolux-LVP</a></li>
						<li><a href="/slabs-main">XL Slabs</a></li>
						@endif -->
					@endif
					@endforeach
				@endif
			</ul>
		</div>
		<div id="subCats"></div>
	</div>
	<div id="breadcrumbsBox" class="container dfs-pv-20" style="position: relative;">
		<ul class="breadcrumb">
			<li><a href="/">Home</a></li>
			<li>@if(isset($category) && !empty($category)) <a href="/category/all">@endif Collections @if(isset($category) && !empty($category)) </a>@endif</li>
			@if(isset($category) && !empty($category))<li>@if(isset($subcategory) && !empty($subcategory)) <a href="/category/{{ $category[0] }}">@endif {{ $category[1] }} @if(isset($subcategory) && !empty($subcategory)) </a>@endif</li>@endif
			@if(isset($subcategory) && !empty($subcategory))<li> {{ $subcategory[1] }} </li>@endif
		</ul>
	</div>
	<div class="container dfs-mb-40 dfs-flex">
		<div id="filtersBox">
			<button type="button" class="close">×</button>
			<div style="min-width: 230px;">
				<span class="filterButton">Find the perfect tile <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" height="20px" viewBox="0 0 24 24" width="20px" fill="#000000" style="vertical-align: middle;"><g><path d="M0,0h24 M24,24H0" fill="none"/><path d="M7,6h10l-5.01,6.3L7,6z M4.25,5.61C6.27,8.2,10,13,10,13v6c0,0.55,0.45,1,1,1h2c0.55,0,1-0.45,1-1v-6 c0,0,3.72-4.8,5.74-7.39C20.25,4.95,19.78,4,18.95,4H5.04C4.21,4,3.74,4.95,4.25,5.61z"/><path d="M0,0h24v24H0V0z" fill="none"/></g></svg></span>
				<ul id="filters" class="list-nolist dfs-mt-30">
					@foreach($attributes as $attr)
					<li>
						<h4 class="dfs-mt-0">{{ $attr['menu_name'] }}</h4>
						<ul class="list-nolist dfs-ml-10">
							@foreach($attr['childs'] as $child)
							<li><label><input type="checkbox" value="{{ $child['url'] }}" name="attrs[]" style="width: auto;" @if(in_array($child['url'], $filters)) checked @endif/> {{ $child['menu_name'] }}</label></li>
							@endforeach
						</ul>
					</li>
					@endforeach
				</ul>
			</div>
		</div>
		<div class="item-grow1">
			<div id="collectionsList" class="dfs-flex dfs-h-left grid">
				@if($products)
					@foreach($products as $product)
					<div class="c3 dfs-card dfs-card-shadow dfs-pv-0 dfs-ph-0">
						@if(isset($product->product_photo) && !empty($product->product_photo))
						<a href="/collections/{!! $product->product_slug !!}">
						<img src="{{ $product->product_photo }}" alt="{{ $product->product_name }}" class="responsive" width="273" height="273" style="height: 273px;" />
						</a>
						@endif
						<div class="dfs-card-content">
							<h3 class="dfs-mt-0 dfs-txt-center"><a href="/collections/{!! $product->product_slug !!}">{{ $product->product_name }}</a></h3>
						</div>
					</div>
					@if(isset($subcategory) && !empty($subcategory))
						@if ($subcategory[0] !== "lithology")
							@if($product->product_name === "Vesta")
							<div class="c3 dfs-card dfs-card-shadow dfs-pv-0 dfs-ph-0">
								<a href="/slabs-main">
								<img src="/uploads/xlslabs.jpg" alt="XL Slabs" class="responsive" width="273" height="273" style="height: 273px;" />
								</a>
								<div class="dfs-card-content">
									<h3 class="dfs-mt-0 dfs-txt-center">
										<a href="/slabs-main">XL Slabs</a>
									</h3>
								</div>
							</div>
							@endif
						@endif
					@else
						@if($product->product_name === "Vesta")
						<div class="c3 dfs-card dfs-card-shadow dfs-pv-0 dfs-ph-0">
							<a href="/slabs-main">
							<img src="/uploads/xlslabs.jpg" alt="XL Slabs" class="responsive" width="273" height="273" style="height: 273px;" />
							</a>
							<div class="dfs-card-content">
								<h3 class="dfs-mt-0 dfs-txt-center">
									<a href="/slabs-main">XL Slabs</a>
								</h3>
							</div>
						</div>
						@endif
					@endif
					@endforeach
				@else
				<p>No products found</p>
				@endif
			</div>
		</div>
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