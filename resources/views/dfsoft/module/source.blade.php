 @extends('layouts.app')

@section('content')
<!-- N.R. jqueryFileTree fix -->
<script type="text/javascript" src="{{ asset('assets/plugins/bower_components/jquery.fileTree/jqueryFileTree.js') }}"></script>
<link href="{{ asset('assets/plugins/bower_components/jquery.fileTree/jqueryFileTree.css') }}" rel="stylesheet">
<!-- end -->


    <section class="content-header shadow-upover">
      <h1> Module <small>Configuration</small></h1>
      <ol class="breadcrumb">
        <li><a href="{{ url('dashboard') }}"> Home</a></li>
        <li><a href="{{ url('dfsoft/module') }}"> Module</a></li>
        <li class="active">Code Editor  </li>
         <li class="active">{{ $row->module_title }}</li>
      </ol>
    </section>

   <div class="content">

<div class="box box-primary">
 <div class="box-header with-border"> <h4> {{ $row->module_title }} <small> : Code Editor </small></h4></div>
	<div class="box-body ">	

 	<div class="ajaxLoading"></div>
 	@include('dfsoft.module.tab',array('active'=>'source'))
 		<div class="box">
 		<div class="box-header with-border"><h4> {{ $row->module_title }} <small> : Source Code Editor</small></h4> </div>
 		<div class="box-body">
	 		
	 			<div class="col-md-3">
				<div id="container_id"></div>

	 			</div>

	 			<div class="col-md-9" style="height: 600px;">
	 				<div style="padding:10px; background:#fff; min-height:300px; border:solid 1px #ddd;display:none;" class="result">
	 				{!! Form::open(array('url'=>'dfsoft/module/code/'.$module_name, 'class'=>'form-horizontal','id'=>'FormCode' )) !!}
	 					<b> File Location : </b> <span class="file_location text-danger"></span>  <hr />
	 					<div class="message"></div>
	 					<textarea id="content_html" name="content_html" class="form-control markItUp" rows="20"></textarea>
	 					<input type="hidden" name="path" class="path" value="" >
	 					<br />
	 					<button class="btn btn-primary"> Save Change(s) </button>
	 				{!! Form::close() !!}	

	 				</div>

	 			</div>
					
 		</div>
 		</div>

	</div>
</div></div>


<script type="text/javascript">
    $(document).ready( function() {
        $('#container_id').fileTree({
            root: '/{{ $module_name}}/',
            script: '{{ url("dfsoft/module/source/folder")}}',
            expandSpeed: 1000,
            collapseSpeed: 1000,
            multiFolder: false
        }, function(file) {
        	$('.ajaxLoading').show();	
        	$.get( "{{ url('dfsoft/module/code/'.$module_name)}}",{ path:file}, function( data ) {
        		$('#content_html').val(data.content);
        		$('.file_location').html(data.path);
        		$('.path').val(data.path);
				 $('.ajaxLoading').hide();	
				 $('.result').show();
			});
           
        });

		var form = $('#FormCode'); 
		form.parsley();
		form.submit(function(){
			
			if(form.parsley('isValid') == true){			
				var options = { 
					dataType:      'json', 
					beforeSubmit :  showRequest,
					success:       showResponse  
				}  
				$(this).ajaxSubmit(options); 
				return false;
							
			} else {
				return false;
			}		
		
		});        
    });



	

function showRequest()
{
	$('.ajaxLoading').show();		
}  
function showResponse(data)  {		
	
	if(data.status == 'success')
	{	
		$('.ajaxLoading').hide();
		$('.message').html(data.message);
					
	} else {
		//$('.message').html(data.message)	
		$('.ajaxLoading').hide();
		$('.message').html(data.message);
	}	
}	


</script>

@stop
            
                                <li >
                                    <h4> Base de Datos </h4>
                                    
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

        </div>
        <!-- .row -->




        <div class="row">
        	<div class="white-box">

      <div class="p-sm m-b unziped" style=" display:none; padding: 5px 5px 30px ; margin-bottom:10px;">
       {!! Form::open(array('url'=>'dfsoft/module/install/', 'class'=>'breadcrumb-search','files' => true , 'parsley-validate'=>'','novalidate'=>' ')) !!}
        <h3>Select File ( Module zip installer ) </h3>
        <p>  <input type="file" name="installer" required style="float:left;">  <button type="submit" class="btn btn-primary btn-sm" style="float:left;"  ><i class=" icon-arrow-up-circle "></i> Install</button></p>
        </form>
        <div class="clr" style="clear: both;"></div>
      </div>    


<ul class="nav nav-tabs" style="margin-bottom:10px;">
<li @if($type =='addon') class="active" @endif><a href="{{ URL::to('dfsoft/module')}}"> {{ Lang::get('core.tab_installed') }}  </a></li>
<li @if($type =='core') class="active" @endif><a href="{{ URL::to('dfsoft/module?t=core')}}"> {{ Lang::get('core.tab_core') }}</a></li>
</ul>     

@if($type == 'core')

 <div class="infobox infobox-info fade in">
  <button type="button" class="close" data-dismiss="alert"> x </button>  
  <p>   Do not <b>Rebuild</b> or Change any Core Module </p>	
</div>	
 
@endif

<div class="table-responsive"  style="min-height:400px; padding-bottom: 200px;"> 


{!! Form::open(array('url'=>'dfsoft/module/package#', 'class'=>'form-horizontal' ,'ID' =>'DfsoftTable' )) !!}

@if(isset($rowData) && count($rowData) >=1) 
<table class="table table-hover  ">
	<thead>
	<tr>
		<th>Action</th>					
		<th><input type="checkbox" class="checkall" /></th>
		<th>Module</th>
        <th>Type</th>
		
		<th>Controller</th>
		<th>Database</th>
		<th>PRI</th>
		<th>Created</th>

	</tr>
	</thead>
<tbody>
@foreach ($rowData as $row)
	<tr>		
		<td>
		<div class="btn-group ">
		<button class="btn btn-success btn-sm  btn-outline dropdown-toggle" data-toggle="dropdown">
		<I class="ti-align-justify"></I> <span class="caret"></span>
		</button>
			<ul  class="dropdown-menu icons-right " style="z-index: 999999">
				@if($type != 'core')
				<li><a href="{{ URL::to($row->module_name)}}"> {{ Lang::get('core.btn_view') }} Module </a></li>
				<li><a href="{{ URL::to('dfsoft/module/duplicate/'.$row->_id)}}" onclick="DfsoftModal(this.href,'Duplicate/Clone Module'); return false;" > Duplicate/Clone </a></li>						
				@endif
				<li><a href="{{ URL::to('dfsoft/module/config/'.$row->module_name)}}"> {{ Lang::get('core.btn_edit') }}</a></li>	
				
				@if($type != 'core')
				<li><a href="javascript://ajax" onclick="DfsoftConfirmDelete('{{ URL::to('dfsoft/module/destroy/'.$row->_id)}}')"> {{ Lang::get('core.btn_remove') }}</a></li>
				<li class="divider"></li>
				<li><a href="{{ URL::to('dfsoft/module/rebuild/'.$row->_id)}}"> Rebuild All Codes</a></li>
				@endif
			</ul>
		</div>					
		</td>
		<td>
		 
		<input type="checkbox" class="ids" name="id[]" value="{{ $row->_id }}" /> </td>
		<td>{{ $row->module_title }} </td>
        <td>{{ $row->module_type }} </td>
		<td>{{ $row->module_name }} </td>

		<td>{{ $row->module_db }} </td>
		<td>{{ $row->module_db_key }} </td>
		<td>{{ $row->module_created }} </td>
	</tr>
@endforeach	
</tbody>		
</table>
{!! Form::close() !!}
</div>
@else

<p class="text-center" style="padding:50px 0;">{{ Lang::get('core.norecord') }} 
<br /><br />
<a href="{{ URL::to('dfsoft/module/create')}}" class="btn btn-success "><i class="fa fa-plus"></i> {{ Lang::get('core.fr_createmodule') }} </a>
 </p>	
@endif
</div>	

</div>
</div>

  <script language='javascript' >
  jQuery(document).ready(function($){
    $('.post_url').click(function(e){
      e.preventDefault();
      if( ( $('.ids',$('#DfsoftTable')).is(':checked') )==false ){
        alert( $(this).attr('data-title') + " not selected");
        return false;
      }
      $('#DfsoftTable').attr({'action' : $(this).attr('href') }).submit();
    });


  })
  </script>        





@stop