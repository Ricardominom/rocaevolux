@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('catalogs?return='.$return) }}"> {{ $pageTitle }} </a></li>
			<li class="active"> Detalle </li>
		</ol>
	</div>

	<div class="content dfs-clear"> 

		<ul class="dfs-tabs tools dfs-fl">
			<li><a href="{{ url('catalogs?return='.$return) }}" title="{{ Lang::get('core.btn_back') }}" ><span class="material-icons-outlined">arrow_back_ios</span></a> </li>
			@if($access['is_add'] == 1)
			<li><a href="{{ url('catalogs/update/'.$id.'?return='.$return) }}" title="{{ Lang::get('core.btn_edit') }}" ><span class="material-icons-outlined">mode_edit_outline</span></a> </li>
			@endif
		</ul>

		@if(Session::get('gid') == 1)
		<ul class="dfs-tabs tools dfs-fr">
			<li><a href="{{ URL::to('dfsoft/module/config/'.$pageModule) }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif

		<div class="dfs-card dfs-clear">
			<div class="card-content">
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Id', (isset($fields['catalog_id']['language'])? $fields['catalog_id']['language'] : array())) }}</td>
						<td>{{ $row->catalog_id}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Title', (isset($fields['catalog_title']['language'])? $fields['catalog_title']['language'] : array())) }}</td>
						<td>{{ $row->catalog_title}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Image', (isset($fields['catalog_image']['language'])? $fields['catalog_image']['language'] : array())) }}</td>
						<td>{{ $row->catalog_image}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog File', (isset($fields['catalog_file']['language'])? $fields['catalog_file']['language'] : array())) }}</td>
						<td>{{ $row->catalog_file}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Category', (isset($fields['catalog_category']['language'])? $fields['catalog_category']['language'] : array())) }}</td>
						<td>{{ $row->catalog_category}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Status', (isset($fields['catalog_status']['language'])? $fields['catalog_status']['language'] : array())) }}</td>
						<td>{{ $row->catalog_status}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Created At', (isset($fields['created_at']['language'])? $fields['created_at']['language'] : array())) }}</td>
						<td>{{ $row->created_at}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Updated At', (isset($fields['updated_at']['language'])? $fields['updated_at']['language'] : array())) }}</td>
						<td>{{ $row->updated_at}} </td>
						
					</tr>
				
			</div>
			
		</div>
	</div>
</div>
	  
@stop