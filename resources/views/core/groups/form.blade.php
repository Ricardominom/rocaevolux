@extends('layouts.app')
@section('content')
<div class="container">
    <div>
		<h1 class="page-title"> {{ Lang::get('core.m_groups') }} <small>{{ $pageNote }}</small></h1>
      	<ol class="breadcrumb">
        	<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
         	<li><a href="{{ url('core/groups') }}"> {{ Lang::get('core.m_groups') }}</a></li>
        	<li class="active">Editar</li>
      	</ol>
	</div>


	<div class="content">
		<div class="dfs-card dfs-clear">
			@if(Session::has('message'))
				{{ Session::get('message') }}
			@endif
			<ul class="parsley-error-list">
				@foreach($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
			
			<div class="dfs-flex">
				<div class="item-grow1">
				{!! Form::open(array('url'=>'core/groups/save?return='.$return, 'class'=>'form-horizontal','files' => true , 'parsley-validate'=>'','novalidate'=>' ')) !!}
					{!! Form::hidden('group_id', $row['group_id'] ?? '') !!} 					
					<div class="form-g" >
						<label for="name"> Name <span class="asterix"> * </span></label>
						<div class="field">
							{!! Form::text('name', $row['name'], array('id' => 'name', 'placeholder'=>'', 'required'=>'true'  )) !!} 
						</div>
					</div> 					
					<div class="form-g" >
						<label for="description"> Description </label>
						<div class="field">
							{!! Form::text('description', $row['description'], array('id' => 'description', 'placeholder'=>'', 'required'=>'true'  )) !!} 
						</div>
					</div> 					
					<div class="form-g" >
						<label for="level"> Level <span class="asterix"> * </span></label>
						<div class="field">
							{!! Form::text('level', $row['level'], array('id' => 'level', 'placeholder'=>'', 'required'=>'true'  )) !!} 
						</div>
					</div>
					<div class="action-buttons">
						<div class="field">
							<button type="submit" name="apply" class="btn btn-info" > {{ Lang::get('core.sb_apply') }}</button>
							<button type="submit" name="submit" class="btn btn-primary" > {{ Lang::get('core.sb_save') }}</button>
							<button type="button" onclick="location.href='{{ URL::to('core/groups?return='.$return) }}'" class="btn btn-error"> {{ Lang::get('core.sb_cancel') }} </button>
						</div>
					</div>
				{!! Form::close() !!}
				</div>
			</div>
		</div>

	</div>
</div>
@stop
@section('posjs')
   <script type="text/javascript">
	$(document).ready(function() {
		 
	});
	</script>
@endsection