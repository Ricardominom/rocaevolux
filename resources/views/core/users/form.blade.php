@extends('layouts.app')
@section('content')
<div class="container">
	<div>
		<h1 class="page-title">
			{{ Lang::get('core.m_users') }}
			<small>{{ $pageNote }}</small>
		</h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li><a href="{{ url('core/users') }}"> {{ Lang::get('core.m_users') }} </a></li>
			<li class="active">Actualizar</li>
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
			{!! Form::open(array('url'=>'core/users/save?return='.$return, 'files' => true , 'autocomplete' => 'off' )) !!}
				<div class="dfs-flex">
					<div class="c2">
						{!! Form::hidden('id', $id) !!}
						<div class="form-g" >
							<label for="name"> Nombre Completo <span class="asterix"> * </span></label>
							<div class="field">
								{!! Form::text('name', $row['name'], array('class'=>'form-control input-sm', 'placeholder'=>'', 'required'=>'true', 'autocomplete' => 'off' )) !!} 
							</div> 
						</div>
						<div class="form-g" >
							<label for="Email"> Email <span class="asterix"> * </span></label>
							<div class="field">
								{!! Form::text('email', $row['email'],array('class'=>'form-control input-sm', 'placeholder'=>'', 'required'=>'true', 'parsley-type'=>'email', 'autocomplete' => 'off' )) !!} 
							</div>
						</div>
						<div class="form-g" >
							<label for="group_id"> Perfil / Grupo <span class="asterix"> * </span></label>
							<div class="field">
								<select name='group_id' rows='5' id='group_id' required autocomplete="off">
									<option value="">- Selecciona un perfil -</option>
									@foreach($groups as $g)
									@if($g->group_id >= session('gid'))
									<option value="{{ $g->group_id }}" @if($row['group_id'] == $g->group_id) selected @endif>{{ $g->description }}</option>
									@endif
									@endforeach
								</select> 
							</div>
						</div>
						<div class="form-g" >
							<label for="Status"> Estatus <span class="asterix"> * </span></label>
							<div class="field">
								<input type='radio' name='active' id='active_act' value ='1' required @if($row['active'] == '1') checked="checked" @endif class="minimal-red" > <label for='active_act'>Activo</label>
								<input type='radio' name='active' id='active_inact' value ='0' required @if($row['active'] == '0') checked="checked" @endif class="minimal-red" > <label for='active_inact'>Inactivo</label>
								<input type='radio' name='active' id='active_block' value ='2' required @if($row['active'] == '2') checked="checked" @endif class="minimal-red" > <label for='active_block'>Bloqueado</label>
							</div>
						</div>
					</div>
				
					<div class="c2">
						<div class="form-g">
							<label for="ipt" > </label>
							<div class="col-md-8">
								@if($id !='')
								{{ Lang::get('core.notepassword') }}
								@else
								Create Password
								@endif
							</div>
						</div>

						<div class="form-g">
							<label for="password"> {{ Lang::get('core.newpassword') }} </label>
							<div class="field">
								<input name="password" type="password" id="password" value="" @if($row['id'] =='') required @endif autocomplete="off"/>
							</div>
						</div>
			
						<div class="form-g">
							<label for="password_confirmation"> {{ Lang::get('core.conewpassword') }} </label>
							<div class="field">
								<input name="password_confirmation" type="password" id="password_confirmation" value="" @if($row['id'] =='') required @endif autocomplete="off"/>
							</div>
						</div>
					</div>
				</div>
				<div class="action-buttons">
					<div class="field">	
						<button type="submit" name="apply" class="btn btn-info" >{{ Lang::get('core.sb_apply') }}</button>
						<button type="submit" name="submit" class="btn btn-primary" >{{ Lang::get('core.sb_save') }}</button>
						<button type="button" class="btn btn-error" onclick="location.href='@if(!empty($return)) {{ URL::to($return) }} @else {{ URL::to('core/users') }} @endif'"> {{ Lang::get('core.sb_cancel') }} </button>
					</div>
				</div>
			{!! Form::close() !!}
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