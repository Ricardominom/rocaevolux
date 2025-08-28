@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard')}}"> Dashboard </a></li>
			<li  class="active"> {{ $pageTitle }} </li>
		</ol>
	</div>

	<div class="content">

		@if(Session::get('gid') == 'superadmin')
		<ul class="dfs-tabs tools dfs-fr">
			@if($access['is_excel'] ==1)
			<li><a href="{{ URL::to('{class}/export/excel') }}" title="{{ Lang::get('core.btn_download') }}"><span class="material-icons-outlined">download</span></a></li>
			@endif
			<li><a href="{{ URL::to('dfsoft/module/config/''.$pageModule) }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif
		<div class="dfs-card dfs-clear">
			<div class="card-content">
	 		{!! Form::open(array('url'=>'{class}/delete/', 'class'=>'form-horizontal' ,'id' =>'DfsoftTable' )) !!}
				<table>
					<thead>
						<tr>
							@foreach ($tableGrid as $t)
								@if($t['view'] == '1')
									<th>{{ $t['label'] }}</th>
								@endif
							@endforeach
						</tr>
					</thead>

					<tbody>
						@foreach ($rowData as $row)<tr>
							@foreach ($tableGrid as $field)
							@if($field['view'] =='1')
							@php $limited = isset($field['limited']) ? $field['limited'] :''; @endphp
							@if(SiteHelpers::filterColumn($limited))
							<td>
							{!! SiteHelpers::formatRows($row->{$field['field']},$field ,$row ) !!}
							</td>
							@endif
							@endif
							@endforeach
						</tr>@endforeach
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