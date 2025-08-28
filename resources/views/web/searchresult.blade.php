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

<section class="news">
    <div class="container dfs-pv-40 dfs-flex dfs-h-left grid">
		@if($rows)
		@foreach($rows as $row)
        <div class="c3 dfs-card dfs-pv-0 dfs-ph-0 dfs-card-shadow">
            @if(isset($row['event_id']) && !empty($row['event_id']))
                @if(isset($row['event_image']) && !empty($row['event_image']))
                <img src="/uploads/{{ $row['event_image'] }}" alt="{{ $row['event_name'] }}" loading="lazy" class="responsive" width="300" height="auto" />
                @endif
                <div class="dfs-card-content">
                    <h3 class="dfs-mt-0">{!! $row['event_name'] !!}</h3>
                    <hr>
                    @if(isset($row['event_date_location']) && !empty($row['event_date_location']))
                    {!! $row['event_date_location'] !!}
                    <hr>
                    @endif
                    <p>{!! SiteHelpers::createAbstract($row['event_text']) !!}...</p>
                    <a href="/roca-events/{!! $row['event_slug'] !!}" class="btn btn-light">READ MORE</a>
                </div>
            @elseif(isset($row['collection_id']) && !empty($row['collection_id']))
                @if(isset($row['product_photo']) && !empty($row['product_photo']))
                <a href="/collections/{!! $row['product_slug'] !!}">
                <img src="{{ $row['product_photo'] }}" alt="{{ $row['product_name'] }}" loading="lazy" class="responsive" width="300" height="200" style="height: 200px;" />
                </a>
                @endif
                <div class="dfs-card-content">
                    <h3 class="dfs-mt-0 dfs-txt-center"><a href="/collections/{!! $row['product_slug'] !!}">{{ $row['product_name'] }}</a></h3>
                    <p>{!! (!empty($row['product_info_content'])) ? SiteHelpers::createAbstract($row['product_info_content']) : SiteHelpers::createAbstract($row['tiles_catalog_title']) !!} ...</p>
                </div>
            
            @elseif(isset($row['program_id']) && !empty($row['program_id']))

                @if(isset($row['product_photo']) && !empty($row['product_photo']))
                <a href="/special-order/{!! $row['product_slug'] !!}">
                <img src="{{ $row['product_photo'] }}" alt="{{ $row['product_name'] }}" loading="lazy" class="responsive" width="300" height="200" style="height: 200px;" />
                </a>
                @endif
                <div class="dfs-card-content">
                    <h3 class="dfs-mt-0 dfs-txt-center"><a href="/special-order/{!! $row['product_slug'] !!}">{{ $row['product_name'] }}</a></h3>
                    <p>{!! SiteHelpers::createAbstract($row['tiles_catalog_title']) !!} ...</p>
                </div>

            @elseif(isset($row['pageID']) && !empty($row['pageID']))
                @if(isset($row['image']) && !empty($row['image']))
                <a href="{!! ($row['pagetype'] == 'post') ? '/news/' : ''; !!}{!! $row['alias'] !!}">
                <img src="{{ $row['image'] }}" alt="{{ $row['title'] }}" loading="lazy" class="responsive" width="300" height="200" style="height: 200px;" />
                </a>
                @endif
                <div class="dfs-card-content dfs-pt-0">
                    <h3 class="dfs-mt-0"><a href="{!! ($row['pagetype'] == 'post') ? '/news/' : ''; !!}{!! $row['alias'] !!}">{!! $row['title'] !!}</a></h3>
                    @if($row['pagetype'] == 'post')<div class="dfs-txt-right dfs-mb-10">{{ date('d M, Y', strtotime($row['created'])) }}</div>@endif
                    <p>{!! SiteHelpers::createAbstract($row['note']) !!} ...</p>
                    <div class="dfs-txt-right"><a href="{!! ($row['pagetype'] == 'post') ? '/news/' : ''; !!}{!! $row['alias'] !!}">Read more &#10095;</a></div>
                </div>
            @endif
        </div>
		@endforeach
		@else
		<p>No results found</p>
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