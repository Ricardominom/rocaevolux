@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li class="active"> {{ $pageTitle }} </li>
		</ol>
	</div>

	<div class="content">

		<ul class="dfs-tabs tools dfs-fl">
			@if($access['is_add'] == 1)
			<li><a href="{{ URL::to('collections/update') }}" title="{{ Lang::get('core.btn_create') }}"><span class="material-icons-outlined">add_circle_outline</span></a></li>
			<li><a href="{{ URL::to('collections/update') }}" title="Duplicate" class="duplicate"><span class="material-icons-outlined">difference</span></a></li>
			@endif
			@if($access['is_remove'] == 1)
			<li><a href="javascript://ajax" onclick="DfsoftDelete();" title="{{ Lang::get('core.btn_remove') }}"><span class="material-icons-outlined">remove_circle</span></a></li>
			@endif
			<li><a href="{{ url($pageModule) }}" title="{{ Lang::get('core.btn_clearsearch') }}" ><span class="material-icons-outlined">cleaning_services</span></a></li>
			<li><a href="#selectall" title="Select all" class="checkall"><span class="material-icons-outlined">done_all</span></a></li>
		</ul>


		@if(Session::get('gid') == 1)
		<ul class="dfs-tabs tools dfs-fr">
			@if($access['is_add'] == 1)
			<li><a href="{{ URL::to($pageModule .'/import?return='.$return) }}" onclick="DfsoftModal(this.href, 'Importar CSV'); return false;" title="Importar"><span class="material-icons-outlined">publish</span></a></li>
			@endif
			@if($access['is_excel'] ==1)
			<li><a href="{{ URL::to('collections/export/excel') }}" title="{{ Lang::get('core.btn_download') }}"><span class="material-icons-outlined">download</span></a></li>
			@endif
			<li><a href="{{ URL::to('dfsoft/module/config/'.$pageModule) }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif
		
		<div class='dfs-tabs'><input type="input" name="buscar" placeholder="search" id="buscar" value="{{ $filtros['search'] ?? '' }}" /></div>

		<div class="dfs-card dfs-clear">
			<div class="card-content">
				{!! Form::open(array('url'=>'collections/delete/', 'class'=>'form-horizontal' ,'id' =>'DfsoftTable' )) !!}
					<table>
						<thead>
							<tr>
								<th><input type="checkbox" class="checkall" /></th>
								@foreach ($tableGrid as $t) @if($t['view'] =='1')
								<th>{{ $t['label'] }}</th>
								@endif @endforeach
								<th>Estatus</th>
								<th class="dfs-txt-right">{{ Lang::get('core.btn_action') }}</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($rowData as $row)
								<tr>
									<td width="50"><input type="checkbox" class="ids" name="ids[]" value="{{ $row->collection_id }}" />  </td>
									@foreach ($tableGrid as $field) @if($field['view'] =='1')
									<td class='@if(in_array($field['field'], ['nombreComercial', 'contacto'])) wrap-col @endif @if(in_array($field['field'], ['nombreComercial', 'contacto'])) truncate @endif' title='{{ $row->{$field['field']} }}' @if($field['field']== 'title') style='min-width: 250px;' @endif>
										@if($access['is_edit'] ==1 && in_array($field['field'], ['product_name']))
										<a href="{{ URL::to('collections/update/'.$row->collection_id.'?return='.$return) }}" title="{{ Lang::get('core.btn_edit') }}">
										@endif
										{!! SiteHelpers::formatRows($row->{$field['field']},$field, $row) !!}
										@if($access['is_edit'] ==1 && in_array($field['field'], ['product_name']))
										</a>
										@endif
									</td>
									@endif @endforeach
									<td>
										{{ $row["status"] }}
									</td>
									<td class="dfs-txt-right">
										<ul class="dfs-tools">
											@if($access['is_detail'] ==1)
												<li><a href="{{ URL::to('collections/'.$row->product_slug)}}" target="_blank" title="{{ Lang::get('core.btn_view') }}"><span class="material-icons-outlined">visibility</span></a></li>
											@endif
											@if($access['is_edit'] ==1)
											<li><a href="{{ URL::to('collections/update/'.$row->collection_id.'?return='.$return) }}" title="{{ Lang::get('core.btn_edit') }}"><span class="material-icons-outlined">mode_edit_outline</span></a></li>
											@endif
										</ul>
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
					<input type="hidden" name="md" value="" />
				{!! Form::close() !!}
			</div>
		</div>
		@include('footer')
	</div>
</div>
@stop
@section('posjs')
<script>
$(function(){
	$('#buscar').on('keypress',function(e) {
		if(e.which == 13) {
			e.preventDefault();
			let _params = getUrlParams(window.location.href);
			_params.search = $(this).val();
			if($(this).val() == ''){
				delete(_params.search);
			}
			else{
				delete(_params.page);
			}
			let url = getUrlPath(window.location.href) + '?' + $.param(_params);
			window.location = url;
		}
	});

	$('.duplicate').on('click', function(e){
		e.preventDefault();
		let id = $('.ids:checked').first().val();
		let search = $('#buscar').val();
		if(search != ''){
			search = '&search=' + search;
		}
		else{
			search = '';
		}
		window.location = "{{ url('collections/update') }}?duplicate=" + id + search;
	});
});
</script>
@endsection