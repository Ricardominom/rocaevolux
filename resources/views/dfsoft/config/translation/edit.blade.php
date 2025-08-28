@extends('layouts.app')
@section('content')
<div class="container">
	<div>
		<!-- .page title -->
		<h1 class="page-title">{{ $pageTitle }} <small> {{ $pageNote }} </small> </h1>
            <!-- /.page title -->
            <!-- .breadcrumb -->
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li><a href="{{ url('dfsoft/config') }}"> Configuración</a></li>
			<li  class="active"> Traducciones </li>
		</ol>
            <!-- /.breadcrumb -->
	</div>

	<div class="content">
		@include('dfsoft.config.tab',array('active'=>'translation'))
		
		<div class="dfs-card">
			<div class="c1">
				<ul class="dfs-tabs" >
				@foreach($files as $f)
					@if($f != "." and $f != ".." and $f != 'info.json')
					@php $f = str_replace('.php', '', $f); @endphp
					<li @if($file == $f) class="active" @endif  >
					<a href="{{ URL::to('dfsoft/config/translation?edit='.$lang.'&file='.$f)}}">{{ $f }} </a></li>
					@endif
				@endforeach
				</ul>
				<hr />
				{!! Form::open(array('url'=>'dfsoft/config/savetranslation/', 'class'=>'')) !!}
					<table class="table table-striped">
						<thead>
							<tr>
								<th style="max-width: 200px;"> Pharse </th>
								<th> Traducción </th>
							</tr>
						</thead>
						<tbody>
						@foreach($stringLang as $key => $val)
							@if($key != 'custom' && $key != 'attributes')
							@if(!is_array($val))
							<tr>	
								<td>{{ $key }}</td>
								<td>
									<input type="text" name="{{ $key }}" value="{{ $val }}" class="form-control input-sm" />
								</td>
							</tr>
							@else
								@foreach($val as $k => $v)
								<tr>
									<td>{{ $key }} - {{ $k }}</td>
									<td>
										<input type="text" name="{{ $key }}[{{ $k }}]" value="{{ $v }}" class="form-control  input-sm" />
									</td>
								</tr>
								@endforeach
							@endif
							@endif
						@endforeach
						</tbody>
						
					</table>
					<input type="hidden" name="lang" value="{{ $lang }}"  />
					<input type="hidden" name="file" value="{{ $file }}"  />
					<button type="submit" class="btn btn-info"> Save Translation</button>
				{!! Form::close() !!}
			</div>
		</div>
	</div>
</div>    
@endsection