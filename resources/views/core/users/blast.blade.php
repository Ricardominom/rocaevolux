@extends('layouts.app')

@section('content')
<link href="{{ asset('assets/plugins/editor.summernote/summernote.css') }}" rel="stylesheet">
<section class="content-header shadow-upover">
  <h1>
    {{ $pageTitle }} 
    <small>{{ $pageNote }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{ url('dashboard') }}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"> {{ $pageTitle }}  </li>
  </ol>
</section>

<div class="content container-fluid">
  <div class="box box-primary ">
    
    @if(Session::has('message'))    
    {{ Session::get('message') }}
    @endif

    <div class="box-body row">
      <div class="col-sm-12">
				<div class="card-box shadow-upover">

          <!-- Start blast email -->
          {!! Form::open(array('url'=>'core/users/doblast/', 'class'=>'form-horizontal ')) !!}
            <div class="form-group" >
              <label for="ipt" class=" control-label col-md-3">  </label>
              <div class="col-md-12">
                <ul class="parsley-error-list">
                  @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                  @endforeach
                </ul>                
              </div> 
            </div>
		  
            <div class="col-sm-6">

              <div class="form-group">
                <label for="ipt" class="control-label col-md-3 text-right"> {{ Lang::get('core.fr_emailsubject') }} </label>
                <div class="col-md-9">
                  {!! Form::text('subject',null,array('class'=>'form-control input-sm', 'placeholder'=>'','required'=>'true')) !!}
                </div>
              </div>

              <div class="form-group">
                <label for="ipt" class=" control-label col-md-3 text-right"> {{ Lang::get('core.fr_emailsendto') }} </label>
                <div class="col-md-9">
                  @foreach($groups as $row)
                  <div class="checkbox checkbox-success">
                    <input type="checkbox"   name="groups[]" value="{{ $row->name }}" /> <label> {{ $row->name }}</label>
                  </div>
                  @endforeach
                </div>
              </div>

            </div>

            <div class="col-sm-6">

              <div class="form-group" >
                <label class=" control-label col-md-3 text-right"> Status </label>
                <div class="col-md-9">
                  <div class="radio radio-success">
                    <input type="radio" name="uStatus" value="all" required="true" > <label> All Status</label>
                  </div>
                  <div class="radio radio-success">
                    <input type="radio"  name="uStatus" value="1" required="true" > <label> Active </label>
                  </div>
                  <div class="radio radio-success">
                    <input type="radio"  name="uStatus" value="0" required="true" > <label> Unconfirmed</label>
                  </div>
                  <div class="radio radio-success">
                    <input type="radio"  name="uStatus" value="2" required="true" > <label> Blocked</label>
                  </div>
                </div>
              </div>

            </div>
            
            <div class="col-sm-12">

              <div class="form-group">
                <div style=" padding:10px;">
		              <label for="ipt" class=" control-label "> {{ Lang::get('core.fr_emailmessage') }} </label>
                  <textarea class="form-control editor" rows="10"   name="message"></textarea> 
		            </div>
                <p> {{ Lang::get('core.fr_emailtag') }} : </p>
                <small> [fullname] [email]  </small>
              </div>
          
              <div class="form-group" >
                <div class="col-md-12 text-right">
                  <button type="submit" name="submit" class="btn btn-primary">{{ Lang::get('core.sb_send') }} Mail </button>
                </div> 
              </div>

	          </div>
            <div style="clear:both"></div>	                   
          {!! Form::close() !!}
          <!-- / blast email -->

        </div>
      </div>
    </div>

  </div>
</div>
<style type="text/css" >
  .note-editable { min-height: 200px;}
</style>
@stop