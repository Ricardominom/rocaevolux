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
        <div class="dfs-card dfs-clear">
        {!! Form::open(array('url'=>'store/update', 'class'=>'dfs-flex','files' => false)) !!}
		<div class="item-grow1 dfs-ml-0">
            {!! Form::hidden('pageID', $store['id_warehouse']) !!}
			<div class="form-g" >
				<label for="code_whs" > Code Warehouse </label>
				{!! Form::text('code_whs', $store['code_whs'],array('class'=>'form-control input-sm', 'placeholder'=>'', 'required'=>'true', 'id' => 'code_whs')) !!} 
			</div>
			<div class="form-g" >
				<label for="name" > Warehouse </label>
				{!! Form::text('name', $store['name'],array('class'=>'form-control input-sm', 'placeholder'=>'', 'required'=>'true', 'id' => 'name')) !!} 
			</div>
			<div class="form-g" >
				<label for="address" > Address </label>
				{!! Form::text('address', $store['address'], array('placeholder'=>'', 'id' => 'address')) !!} 
			</div>
			<div class="form-g" >
				<label for="city" > City </label>
				{!! Form::text('city', $store['city'], array('placeholder'=>'', 'id' => 'city')) !!} 
			</div>
			<div class="form-g" >
				<label for="state" > State </label>
				{!! Form::text('state', $store['state'], array('placeholder'=>'', 'id' => 'state')) !!} 
			</div>
			<div class="form-g" >
				<label for="abbr_state" > Abbr State </label>
				{!! Form::text('abbr_state', $store['abbr_state'], array('placeholder'=>'', 'id' => 'abbr_state')) !!} 
			</div>
			<div class="form-g" >
				<label for="zip_code" > Zip Code </label>
				{!! Form::text('zip_code', $store['zip_code'], array('placeholder'=>'', 'id' => 'zip_code')) !!} 
			</div>
			<div class="form-g" >
				<label for="phone" > Phone </label>
				{!! Form::text('phone', $store['phone'], array('placeholder'=>'', 'id' => 'phone')) !!} 
			</div>
			<div class="form-g" >
				<label for="note" > Note </label>
				{!! Form::text('note', $store['note'], array('placeholder'=>'', 'id' => 'note')) !!} 
			</div>
			
			<div class="form-group">
				<button type="submit" class="btn btn-primary ">  Update </button>
				<a href="{{ url('store')}}" class="btn btn-info"> Cancel </a>
			</div>
		</div>
		{!! Form::close() !!}
        </div>
	</div>
</div>
@stop