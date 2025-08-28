@extends('layouts.app')
@section('content')
<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small>/ {{ $pageNote }}</small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li><a href="{{ url('core/posts') }}">  Noticias / Artículos </a></li>
			<li class="active">Todos</li>
		</ol>
	</div>


	<div class="content">

		<ul class="dfs-tabs tools dfs-fl">
			@if($access['is_add'] ==1)
			<li><a href="{{ URL::to('core/posts/update') }}" title="{{ Lang::get('core.btn_create') }}"><span class="material-icons-outlined">add_circle_outline</span></a></li>
			@endif
			@if($access['is_remove'] ==1)
			<li><a href="javascript://ajax"  onclick="DfsoftDelete();" title="{{ Lang::get('core.btn_remove') }}"><span class="material-icons-outlined">remove_circle</span></a></li>
			@endif
			<li><a href="#selectall" title="Select all" class="checkall"><span class="material-icons-outlined">done_all</span></a></li>
		</ul>

		<ul id='switch-tabs' class="dfs-tabs dfs-fl">
			<li class="active"><a href="#info" data-toggle="tab"><span class="material-icons-outlined">newspaper</span> Noticias </a></li>
			<li><a href="#config" data-toggle="tab"><span class="material-icons-outlined">settings</span> Configuración </a></li>
		</ul>

		@if(Session::get('gid') == 'superadmin')
		<ul class="dfs-tabs tools dfs-fr">
			@if($access['is_excel'] ==1)
			<li><a href="{{ URL::to('core/posts/download') }}" title="{{ Lang::get('core.btn_download') }}"><span class="material-icons-outlined">download</span></a></li>
			@endif
			<li><a href="{{ URL::to('dfsoft/module/config/posts') }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif
		
		<div class="dfs-card dfs-clear ">
			<div class="tab-content">
				<div class="tab-pane active" id="info">
					<div class="card-content">
						{!! Form::open(array('url'=>'core/posts/delete?return='.$return, 'class'=>'form-horizontal' ,'id' =>'DfsoftTable' )) !!}
							<table>
								<thead>
									<tr>
										<th><input type="checkbox" class="checkall" /></th>
										@foreach ($tableGrid as $t) @if($t['view'] =='1')
										<th>{{ $t['label'] }}</th>
										@endif @endforeach
										<th class="dfs-txt-right">{{ Lang::get('core.btn_action') }}</th>
									</tr>
								</thead>
								<tbody>
									@foreach ($rowData as $row)
										<tr>
											<td width="50"><input type="checkbox" class="ids" name="ids[]" value="{{ $row->pageID }}" />  </td>
											@foreach ($tableGrid as $field) @if($field['view'] =='1')
											<td class='@if($field['field']== 'title') wrap-col @elseif($field['field']=='alias') truncate @endif' title='{{ $row->{$field['field']} }}' @if($field['field']== 'title') style='min-width: 250px;' @endif>
												{!! SiteHelpers::formatRows($row->{$field['field']},$field, $row) !!}					 
											</td>
											@endif @endforeach
											<td class="dfs-txt-center">
												<ul class="dfs-tools">
													@if($access['is_edit'] ==1)
													<li><a href="{{ URL::to('core/posts/update/'.$row->pageID.'?return='.$return) }}" title="{{ Lang::get('core.btn_edit') }}"><span class="material-icons-outlined">mode_edit_outline</span></a></li>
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

				<div class="tab-pane" id="config">
					
					<div class="box-body">
						{!! Form::open(array('url'=>'core/posts/config', 'class'=>'form-horizontal' ,'id' =>'' )) !!}
							<h3>Configuración Noticias / Artículos</h3>
							<div class='dfs-flex'>
								<div class='c2'>
									<div class="form-g" >
										<div class="field">
											<input type="checkbox" name="commsys" id="commsys" value="1" @if($conpost['commsys'] ==1) checked @endif />
											<label for='commsys'> Permitir comentarios </label>
										</div>
									</div>
									<div class="form-g" >
										<div class="field">
											<input type="checkbox" name="commimage" id="commimage" value="1" @if($conpost['commimage'] ==1) checked @endif />
											<label for='commimage'> Mostrar las imagenes en los nota(s) </label>	
										</div>
									</div>
									<div class="form-g" >
										<div class="field">
											<input type="checkbox" name="commlatest" id="commlatest" value="1" @if($conpost['commlatest'] ==1) checked @endif />
											<label for='commlatest'> Mostrar los ultimos nota(s) </label>
										</div>
									</div>
				
									<div class="form-g" >
										<div class="field">
											<input type="checkbox" name="commpopular" id="commpopular" value="1" @if($conpost['commpopular'] ==1) checked @endif />
											<label for='commpopular'> Mostrar nota(s) mas populares </label>
										</div>
									</div>				  
				
									<div class="form-g" >
										<div class="field">
											<input type="checkbox" name="commshare" id="commshare" value="1" @if($conpost['commshare'] ==1) checked @endif />
											<label for='commshare'> Permitir compartir nota(s): </label>
										</div>
									</div>
								</div>
								<div class='c2'>
									<div class="form-g" >
										<label> Sharethis API KEY: </label>	
										<div class="field">
											<input type="text" name="commshareapi" value="{{ $conpost['commshareapi'] }}"  />
											Get your own API : <a href="https://www.sharethis.com/get-sharing-tools/" target="_blank"> https://www.sharethis.com/get-sharing-tools/ </a>
										</div>
									</div>
				
									<div class="form-g" >
										<label for='commperpage'> Nota(s) por página: </label>
										<div class="field">
											<input type="text" name="commperpage" id="commperpage" value="{{ $conpost['commperpage'] }}" />
										</div>
									</div>
									<div class="form-g" >
										<div class="field">
											<button type="submit" class="btn btn-primary"> Guardar Configuración </button>
										</div>
									</div>
								</div>
							</div>
						{!! Form::close() !!}
					</div>
				</div>
			</div>
		</div>

		@include('footer')

	</div>
</div>
@stop
@section('posjs')
<script>
	$(function(){
		$("#switch-tabs").on('click', 'li a', function(e){
			e.preventDefault();
			let _tgt = $(this).attr('href');
			if(!$(this).closest('li').hasClass('active')){
				$('#switch-tabs li').removeClass('active');
				$('.tab-content .tab-pane').removeClass('active');
				$(this).closest('li').addClass('active');
				$(_tgt).addClass('active');
				if(_tgt == '#config'){
					$('.table-footer').hide();
				}
				else{
					$('.table-footer').show();
				}
			}
		})
	})
</script>
@endsection