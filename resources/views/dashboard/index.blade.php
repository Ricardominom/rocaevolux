@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'>Hello {{ session('fid') }}</h1>
	</div>

	<div class="content dfs-pb-50">

		<div class="dfs-flex dfs-h-left" id="box-config-usuario">
			<div class="dfs-card c1 dfs-pb-0">
				<div class="stepper-h">
					<a href="/core/pages" class="filled">
						<span class="material-icons-outlined complete">web</span>
						<p> Rocatile Canada pages</p>
						<span class="description">Manage and update the site pages</span>
					</a>
					<a href="/collections" class="filled">
						<span class="material-icons-outlined complete">collections</span>
						<p>Collections</p>
						<span class="description">Manage tiles collections pages</span>
					</a>
					<a href="/specialorderprogram" class="filled">
						<span class="material-icons-outlined complete">shopping_basket</span>
						<p>Special Order Program</p>
						<span class="description">Manage content of tiles in special order program</span>
					</a>
				</div>
			</div>
		</div>
		
		<div class="dfs-flex dfs-h-left">
			<div class="dfs-card c1 dfs-pb-0">
				<div class="stepper-h">
					<a href="/core/posts" class="filled">
						<span class="material-icons-outlined complete">newspaper</span>
						<p>News</p>
						<span class="description">Blog and news content</span>
					</a>
					<a href="/events" class="filled">
						<span class="material-icons-outlined complete">event</span>
						<p>Events</p>
						<span class="description">Manage tiles collections pages</span>
					</a>
					<a href="/catalogs" class="filled">
						<span class="material-icons-outlined complete">picture_as_pdf</span>
						<p>Catalgs PDF's</p>
						<span class="description">PDF's page catalogs</span>
					</a>
				</div>
			</div>
		</div>

	</div>
</div>
@stop
@section('posjs')
<script>
    $(function(){
        
    })
</script>
@endsection