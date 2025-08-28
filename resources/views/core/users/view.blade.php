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
			<li><a href="{{ url('core/users') }}">  {{ Lang::get('core.m_users') }} </a></li>
			<li class="active"> Detalle </li>
		</ol>
	</div>

<div class="content">

	<div class="box box-primary">
		<div class="box-header with-border"> 
			<div class="box-header-tools pull-left" >
				<a href="{{ url('core/users?return='.$return) }}" class="tips btn btn-sm btn-success btn-circle"  title="{{ Lang::get('core.btn_back') }}" ><i class="fa  fa-arrow-left"></i></a> 
			</div>
			<div class="box-header-tools pull-right" >
				@if(Session::get('gid') ==1)
				<a href="{{ URL::to('dfsoft/module/config/users') }}" class="tips btn btn-sm btn-success btn-circle" title=" {{ Lang::get('core.btn_config') }}" ><i class="fa  fa-ellipsis-v"></i></a>
				@endif 			
			</div>
		</div>

		<div class="box-body row">
			<div class="col-sm-12">
				<div class="card-box shadow-upover">
					<table class="table table-bordered" >
						<tbody>
							<tr>
								<td width='30%' class='label-view text-right'>Avatar</td>
								<td>
									<?php if( file_exists( './uploads/users/'.$row->avatar) && $row->avatar !='') { ?>
									<img src="{{ URL::to('uploads/users').'/'.$row->avatar }} " border="0" width="40" class="img-circle" />
									<?php  } else { ?> 
									<img alt="" src="https://www.gravatar.com/avatar/{{ md5($row->email) }}" width="40" class="img-circle" />
									<?php } ?>
								</td>
						
							</tr>
							<tr>
								<td width='30%' class='label-view text-right'>Group</td>
								<td>{{ SiteHelpers::gridDisplayView($row->group,'group','1:groups:name:description') }} </td>
							</tr>
							<tr>
								<td width='30%' class='label-view text-right'>Name</td>
								<td>{{ $row->name }} </td>
							</tr>
							<tr>
								<td width='30%' class='label-view text-right'>Email</td>
								<td>{{ $row->email }} </td>
							</tr>
							<tr>
								<td width='30%' class='label-view text-right'>Created At</td>
								<td>{{ $row->created_at }} </td>
							</tr>
							<tr>
								<td width='30%' class='label-view text-right'>Last Login</td>
								<td>{{ $row->last_login }} </td>
							</tr>
							<tr>
								<td width='30%' class='label-view text-right'>Updated At</td>
								<td>{{ $row->updated_at }} </td>
							</tr>
							<tr>
								<td width='30%' class='label-view text-right'>Active</td>
								<td>{!! ($row->active ==1 ? '<lable class="label label-success">Active</label>' : '<lable class="label label-danger">Inactive</label>')  !!} </td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>	  
@stop