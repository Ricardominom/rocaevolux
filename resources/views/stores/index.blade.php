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
			<li><a href="{{ URL::to('store/show') }}" title="{{ Lang::get('core.btn_create') }}"><span class="material-icons-outlined">add_circle_outline</span></a></li>
		</ul>

        <div class="dfs-card dfs-clear">
            @if(Session::has('message'))
                {{ Session::get('message') }}
            @endif

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Warehouse</th>
                            <th>Address</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Abbr</th>
                            <th>Zip Code</th>
                            <th>Phone</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stores as $store)
                            <tr>
                                <td>{{ $store->code_whs }}</td>
                                <td>{{ $store->name }}</td>
                                <td>{{ $store->address }}</td>
                                <td>{{ $store->city }}</td>
                                <td>{{ $store->state }}</td>
                                <td>{{ $store->abbr_state }}</td>
                                <td>{{ $store->zip_code }}</td>
                                <td>{{ $store->phone }}</td>
                                <td><a href="{{ URL::to('store/edit/'.$store->id_warehouse) }}" title="{{ Lang::get('core.btn_create') }}"><span class="material-icons-outlined">edit</span></a></td>
                                <td><a href="{{ URL::to('store/remove/'.$store->id_warehouse) }}" title="{{ Lang::get('core.btn_remove') }}"><span class="material-icons-outlined">delete</span></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
	</div>
</div>
@stop