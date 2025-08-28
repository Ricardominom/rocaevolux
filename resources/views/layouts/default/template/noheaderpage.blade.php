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