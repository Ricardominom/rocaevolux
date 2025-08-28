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
 			{!! Form::open(array('url'=>'dfsoft/config/translation/', 'class'=>'')) !!}
				<div class="c1">
			<a href="{{ URL::to('dfsoft/config/addtranslation')}}" data-dfs-title="Agrega un Idioma" class="btn btn-success modal"><i class="fa fa-plus"></i> Agregar </a>  
			<hr />
			<div class="card-content">
			<table>
				<thead>
					<tr>
						<th> Nombre </th>
						<th> Directorio </th>
						<th> Autor </th>
						<th class='dfs-txt-right'> Acciones </th>
					</tr>
				</thead>
				<tbody>		
			
				@foreach(SiteHelpers::langOption() as $lang)
					<tr>
						<td>  {{  $lang['name'] }}   </td>
						<td> {{  $lang['folder'] }} </td>
						<td> {{  $lang['author'] }} </td>
					  	<td class="dfs-txt-right">
							<ul class="dfs-tools">
								<li>
									<a href="{{ URL::to('dfsoft/config/translation?edit='.$lang['folder'])}} " title="Editar"><span class="material-icons-outlined">mode_edit_outline</span></a>
								</li>
								@if($lang['folder'] != config('dfsoft.cnf_lang'))
								<li>
									<a href="{{ URL::to('dfsoft/config/removetranslation/'.$lang['folder'])}} " title="Eliminat"><span class="material-icons-outlined">delete_forever</span></a>
								</li>
								@endif
							</ul>
						</td>
					</tr>
				@endforeach
				
				</tbody>
			</table>
			</div>
		</div> 
		{!! Form::close() !!}
		
	 	</div>
    </div>

</div>
@endsection

@section('posjs')
<script>
	$(function(){
		$(".btn-del-lang").on("click", function(e){
			e.preventDefault();
			if(confirm('Confirma que deseas borrar este idioma')){
				window.location = $(this).prop('href');
			}
		});
	});
</script>
@endsection