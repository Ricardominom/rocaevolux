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
		  <li  class="active"> Seguridad </li>
		</ol>
        <!-- /.breadcrumb -->
    </div>

    <div class="content">
		@include('dfsoft.config.tab')
		
        <div class="dfs-card">
		{!! Form::open(array('url'=>'dfsoft/config/login/', 'class'=>'form-horizontal')) !!}
			<div class="dfs-flex">
				<div class="c2">
					<div class="form-g">
						<label>  {{ Lang::get('core.fr_emailsys') }}  </label>	
						<div class="field">
								<div class="">
									<input type="radio" name="CNF_MAIL" value="phpmail" @if(config('dfsoft.cnf_mail') =='phpmail') checked @endif class="minimal-red"  /> 
									<label>PHP MAIL System</label>
								</div>
								<div class="">
									<input type="radio" name="CNF_MAIL" value="swift"   @if(config('dfsoft.cnf_mail') =='swift') checked @endif class="minimal-red"  /> 
									<label>SWIFT Mail ( Required Configuration )</label>
								</div>			
						</div>
					</div>					
		  
					<div class="form-g">
						<label for="CNF_GROUP"> {{ Lang::get('core.fr_registrationdefault') }}  </label>	
						<div class="field">
							<select class="select2" name="CNF_GROUP" id="CNF_GROUP">
								@foreach($groups as $group)
								<option value="{{ $group->name }}"
								@if(config('dfsoft.cnf_group') == $group->name ) selected @endif
								>{{ $group->description }}</option>
								@endforeach
							</select>
						</div>
					</div> 

					<div class="form-g">
						<label>{{ Lang::get('core.fr_registration') }} </label>	
						<div class="field" >
							<div class=" radio-success">
								<div class="">
								<input type="radio" name="CNF_ACTIVATION" value="auto" @if(config('dfsoft.cnf_activation') =='auto') checked @endif  class="minimal-red"  /> 
								<label>{{ Lang::get('core.fr_registrationauto') }}</label>
								</div>
								
								<div class=" ">
									<input type="radio" name="CNF_ACTIVATION" value="manual" @if(config('dfsoft.cnf_activation') =='manual') checked @endif   class="minimal-red" /> 
									<label>{{ Lang::get('core.fr_registrationmanual') }}</label>
								</div>
								<div class=" ">
									<input type="radio" name="CNF_ACTIVATION" value="confirmation" @if(config('dfsoft.cnf_activation') =='confirmation') checked @endif  class="minimal-red"  />
									<label>{{ Lang::get('core.fr_registrationemail') }}</label>
								</div>
							</div>
						</div>
					</div> 
				  
					<div class="form-g">
						<label> {{ Lang::get('core.fr_allowregistration') }} </label>	
						<div class="field">
								<input type="checkbox" name="CNF_REGIST" id="CNF_REGIST" value="true"  @if(config('dfsoft.cnf_regist') =='true') checked @endif class="minimal-red"  /> 
								<label for="CNF_REGIST">{{ Lang::get('core.fr_enable') }}</label>
						</div>
					</div>	
				
					<div class="form-g">
						<label> {{ Lang::get('core.fr_allowfrontend') }} </label>	
						<div class="field">
								<input type="checkbox" name="CNF_FRONT" id="CNF_FRONT" value="false" @if(config('dfsoft.cnf_front') =='true') checked @endif class="minimal-red"  /> 
								<label for="CNF_FRONT">{{ Lang::get('core.fr_enable') }}</label>
						</div>
					</div>		
			
					<div class="form-g">
						<label> Captcha </label>	
						<div class="field">
							<input type="checkbox" name="CNF_RECAPTCHA" id="CNF_RECAPTCHA" value="false" @if(config('dfsoft.cnf_recaptcha') =='true') checked @endif class="minimal-red"  /> 
							<label for="CNF_RECAPTCHA">{{ Lang::get('core.fr_enable') }}</label>
						</div>
					</div>
		 		</div>
				<div class="c2">
					<div class="form-g">
						<label for="CNF_RESTRICIP"> {{ Lang::get('core.fr_restrictip') }} </label>	
						<p><small><i>
							{{ Lang::get('core.fr_restrictipsmall') }}  <br />
							{{ Lang::get('core.fr_restrictipexam') }} : <code> 192.116.134 , 194.111.606.21 </code>
						</i></small></p>
						<textarea rows="5" name="CNF_RESTRICIP" id="CNF_RESTRICIP">{{ config('dfsoft.cnf_restrictip') }}</textarea>
					</div>
					
					<div class="form-g">
						<label for="CNF_ALLOWIP"> {{ Lang::get('core.fr_allowip') }} </label>	
						<p><small><i>
							{{ Lang::get('core.fr_allowipsmall') }}  <br />
							{{ Lang::get('core.fr_allowipexam') }} : <code> 192.116.134 , 194.111.606.21 </code>
						</i></small></p>							
						<textarea rows="5" name="CNF_ALLOWIP" id="CNF_ALLOWIP">{{ config('dfsoft.cnf_allowip') }}</textarea>
					</div>
					<p> {{ Lang::get('core.fr_ipnote') }} </p>
				</div>
			</div>
			<div class="action-buttons">
				<div class="field">
					<button class="btn btn-primary" type="submit"> {{ Lang::get('core.sb_savechanges') }}</button>
				</div>
			</div>
		{!! Form::close() !!}
	 	</div>
    </div>


</div>
@stop




