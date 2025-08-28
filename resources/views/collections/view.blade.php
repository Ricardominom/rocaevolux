@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('collections?return='.$return) }}"> {{ $pageTitle }} </a></li>
			<li class="active"> Detalle </li>
		</ol>
	</div>

	<div class="content dfs-clear"> 

		<ul class="dfs-tabs tools dfs-fl">
			<li><a href="{{ url('collections?return='.$return) }}" title="{{ Lang::get('core.btn_back') }}" ><span class="material-icons-outlined">arrow_back_ios</span></a> </li>
			@if($access['is_add'] == 1)
			<li><a href="{{ url('collections/update/'.$id.'?return='.$return) }}" title="{{ Lang::get('core.btn_edit') }}" ><span class="material-icons-outlined">mode_edit_outline</span></a> </li>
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
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Collection Id', (isset($fields['collection_id']['language'])? $fields['collection_id']['language'] : array())) }}</td>
						<td>{{ $row->collection_id}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Product Collection', (isset($fields['product_name']['language'])? $fields['product_name']['language'] : array())) }}</td>
						<td>{{ $row->product_name}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Product Slug', (isset($fields['product_slug']['language'])? $fields['product_slug']['language'] : array())) }}</td>
						<td>{{ $row->product_slug}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Product Photo', (isset($fields['product_photo']['language'])? $fields['product_photo']['language'] : array())) }}</td>
						<td>{{ $row->product_photo}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Product Slider', (isset($fields['product_slider']['language'])? $fields['product_slider']['language'] : array())) }}</td>
						<td>{{ $row->product_slider}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Product Info Content', (isset($fields['product_info_content']['language'])? $fields['product_info_content']['language'] : array())) }}</td>
						<td>{{ $row->product_info_content}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Tiles Catalog Title', (isset($fields['tiles_catalog_title']['language'])? $fields['tiles_catalog_title']['language'] : array())) }}</td>
						<td>{{ $row->tiles_catalog_title}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Tiles Catalog Content', (isset($fields['tiles_catalog_content']['language'])? $fields['tiles_catalog_content']['language'] : array())) }}</td>
						<td>{{ $row->tiles_catalog_content}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Tiles Catalog Cols', (isset($fields['tiles_catalog_cols']['language'])? $fields['tiles_catalog_cols']['language'] : array())) }}</td>
						<td>{{ $row->tiles_catalog_cols}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Tech Specs Title', (isset($fields['tech_specs_title']['language'])? $fields['tech_specs_title']['language'] : array())) }}</td>
						<td>{{ $row->tech_specs_title}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Tech Specs Content', (isset($fields['tech_specs_content']['language'])? $fields['tech_specs_content']['language'] : array())) }}</td>
						<td>{{ $row->tech_specs_content}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Project Title', (isset($fields['project_title']['language'])? $fields['project_title']['language'] : array())) }}</td>
						<td>{{ $row->project_title}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Projects Content', (isset($fields['projects_content']['language'])? $fields['projects_content']['language'] : array())) }}</td>
						<td>{{ $row->projects_content}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Brochure Sellsheet Title', (isset($fields['brochure_sellsheet_title']['language'])? $fields['brochure_sellsheet_title']['language'] : array())) }}</td>
						<td>{{ $row->brochure_sellsheet_title}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Brochure Sellsheet Content', (isset($fields['brochure_sellsheet_content']['language'])? $fields['brochure_sellsheet_content']['language'] : array())) }}</td>
						<td>{{ $row->brochure_sellsheet_content}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Video Title', (isset($fields['video_title']['language'])? $fields['video_title']['language'] : array())) }}</td>
						<td>{{ $row->video_title}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Video Content', (isset($fields['video_content']['language'])? $fields['video_content']['language'] : array())) }}</td>
						<td>{{ $row->video_content}} </td>
						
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