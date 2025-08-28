@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1 class='page-title'> {{ $pageTitle }} <small>{{ $row->module_title }}</small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard</a></li>
			<li><a href="{{ url('dfsoft/module') }}"> Module</a></li>
			<li class="active">Config</li>
			<li class="active">{{ $row->module_title }}</li>
		</ol>
	</div>

  	<div class="content">
		@if(\Session::has('message'))
			{{ \Session::get('message') }}
		@endif
		@if($errors->all())
		<ul>
			@foreach($errors->all() as $error)
			<li>{{ $error }}</li>@endforeach
		</ul>
		@endif

		@include('dfsoft.module.tab', array('active'=>'config','type'=> $type))

		<div class="dfs-card dfs-clear">
			<h4 class='dfs-mt-0'>&rsaquo; {{ $row->module_title }} <small> : Información Básica</small></h4>
			<div class="dfs-flex">
				<div class="c2">
					{!! Form::open(array('url'=>'dfsoft/module/saveconfig/'.$module_name, 'class'=>'form-horizontal ','id'=>'configA' , 'parsley-validate'=>'','novalidate'=>' ')) !!}
						<input type='hidden' name='module_id' id='module_id'  value='{{ $row->module_id }}'/>
  						<fieldset>
							<legend> Información del Modulo </legend>
  							<div class="form-g">
    							<label for="module_title">{{ Lang::get('core.fr_modtitle') }} </label>
								<div class="field">
									<input type='text' name='module_title' id='module_title' required="true" value='{{ $row->module_title }}' />
								</div>
							</div>

							<div class="form-g">
								<label for="module_note">{{ Lang::get('core.fr_modnote') }}</label>
								<div class="field">
									<input type='text' name='module_note' id='module_note'  value='{{ $row->module_note }}'/>
								</div>
							</div>
		
							<div class="form-g">
								<label for="module_name">Class Controller </label>
								<div class="field">
									<input type='text' name='module_name' id='module_name' readonly="1" value='{{ $row->module_name }}' />
								</div>
							</div>
  
							<div class="form-g">
								<label for="module_db">Table Master</label>
								<div class="field">
									<input  type='text' name='module_db' id='module_db' readonly="1" required value='{{ $row->module_db}}' />
								</div>
							</div>
  
							<div class="form-g">
								<label for="module_author">Autor</label>
								<div class="field">
									<input type='text' name='module_author' id='module_author' value='{{ $row->module_author }}'  />
								</div>
							</div>  

							<div class="form-g">
								<label> ShortCode </label>
								<div class="field" >
									<b>Form Shortcode : </b><code><br /><?php echo "!!DfsoftHelpers|showForm|".$row->module_name."!!"; ?></code><br />
									<b>Table Shortcode : </b><br />
									<code><?php echo htmlentities('<php>');?> use \App\Http\Controllers\<?php echo ucwords($row->module_name).'Controller;';?> <br />
									<?php echo ' echo '.ucwords($row->module_name).'Controller::display();'. htmlentities('</php>') ; ?></code>
								</div>
							</div>
						
							<div class="action-buttons">
								<div class="field">
									<button type="submit" name="submit" class="btn btn-primary"> Actualizar </button>
								</div> 
							</div>
						</fieldset>
					{!! Form::close() !!}
				</div>

				@if($config->advance =='true') 
				<div class="c2">
 					@if($type !='report' && $type !='generic')
  					{!! Form::open(array('url'=>'dfsoft/module/savesetting/'.$module_name, 'class'=>'form-horizontal ' ,'id'=>'configB')) !!}
  						<input  type='hidden' name='module_id' id='module_id'  value='{{ $row->module_id }}' />
  						<fieldset class='dfs-mb-20'>
							<legend> Configuración del Modulo </legend>
							<div class="form-g">
								<label for="module_type"> Tipo Modulo </label>
								<div class="field">			
									<select name="module_type" id="module_type">
										<?php if($row->module_type  =='addon') $row->module_type ='native'; ?>
										@foreach($cruds as $crud)
											<option value="{{ $crud->type }}" 
											@if($crud->type == $row->module_type ) selected @endif
											>{{ $crud->name }} </option>@endforeach
									</select>
								</div>
							</div>

							<div class="form-g">
								<label for="orderby"> Orden Default </label>
								<div class="field">
									<select name="orderby" id="orderby" class='autowidth'>
										@foreach($tables as $t)
										@if($t['field'] != '_id')
										<option value="{{ $t['field'] }}" @if($setting['orderby'] ==$t['field']) selected="selected" @endif >{{ $t['label'] }}</option>
										@endif
										@endforeach
									</select>
									<select name="ordertype" class='autowidth'>
										<option value="asc" @if($setting['ordertype'] =='asc') selected="selected" @endif > Ascendente </option>
										<option value="desc" @if($setting['ordertype'] =='desc') selected="selected" @endif > Descendente </option>
									</select>
								</div> 
							</div>
	  
							<div class="form-g">
								<label for="perpage"> Registros </label>
								<div class="field">
									<select name="perpage" id="perpage" class='autowidth'>
										<?php $pages = array('10','20','30','50');
										foreach($pages as $page) {
										?>
										<option value="<?php echo $page;?>" @if($setting['perpage'] ==$page) selected="selected" @endif > <?php echo $page;?> </option>
										<?php } ?>
									</select> x Página	
								</div>
							</div>
						</fieldset>
						@if($config->setting->method =='true') 
  						<fieldset class='dfs-mb-20'>
							<legend> Configuración de la Vista / Forma </legend>
							<p> <i>You can switch this setting and applied to current module without have to rebuild </i></p>
							<div class="form-g">
								<label for="ipt"> Form Method </label>
								<div class="field">
									<label class="radio-inline">
									<input type="radio" value="native" name="form-method" class="minimal-red"
									@if($setting['form-method'] == 'native') checked="checked" @endif
									/> New Page 
									</label>
									<label class="radio-inline">
									<input type="radio" value="modal" name="form-method"  class="minimal-red" 
									@if($setting['form-method'] == 'modal') checked="checked" @endif 
									/> Modal
									</label>
								</div> 
							</div>

							<div class="form-g">
								<label for="ipt"> View  Method </label>
								<div class="field">
									<label class="radio-inline">
									<input type="radio" value="native" name="view-method" class="minimal-red" 
										@if($setting['view-method'] == 'native') checked="checked" @endif 
										/> New Page 
									</label>
									<label class="radio-inline">
									<input type="radio" value="modal" name="view-method" class="minimal-red"  
										@if($setting['view-method'] == 'modal') checked="checked" @endif 			
									/> Modal 
									</label>
									<label class="radio-inline">
									<input type="radio" value="expand" name="view-method" class="minimal-red"  
										@if($setting['view-method'] == 'expand') checked="checked" @endif 			
									/> Expand Grid
									</label>
								</div> 
							</div> 		  

							<div class="form-g" >
								<label for="ipt"> Inline add / edit row </label>
								<div class="col-md-8">
									<label class="checkbox-inline">
									<input type="checkbox" value="true" name="inline" class="minimal-red" 
									@if($setting['inline'] == 'true') checked="checked" @endif /> Yes Allowed 
									</label>
								</div>
							</div>
		   					<p class="alert alert-warning"> <strong> Important ! </strong> this setting only work with module where have <strong>Adavance </strong> Option</p>
						</fieldset>
						@endif

						<div class="action-buttons">
							<div class="field">
								<button type="submit" name="submit" class="btn btn-primary"> Actualizar Configuración </button>
							</div>
						</div>
					{!! Form::close() !!}
					@endif
				</div>
				@endif
			</div>
		</div>
	</div>
</div>
@stop

@section('posjs')
<script type="text/javascript">
	$(document).ready(function(){
		<?php echo \App\Library\DfsoftHelpers::sjForm('configA'); ?>
		<?php echo \App\Library\DfsoftHelpers::sjForm('configB'); ?>
	})
</script>
@endsection