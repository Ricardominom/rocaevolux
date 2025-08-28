 {!! Form::open(array('url'=>'dfsoft/config/addtranslation/', 'class'=>'form-horizontal ','parsley-validate'=>'','novalidate'=>' ')) !!}
 <div class="">
    <div class="form-g">
      <label for="name"> Nombre Idioma </label>
    	<div class="field">
    	<input name="name" type="text" id="name" class="form-control input-sm" value="" required="true" /> 
    	</div> 
    </div>   	
   
    <div class="form-g">
      <label for="folder"> Nombre Directorio </label>
  	<div class="field">
  	<input name="folder" type="text" id="folder" class="form-control input-sm" value="" required /> 
  	 </div> 
    </div>   	
    
     <div class="form-g">
      <label for="author"> Autor </label>
  	<div class="field">
  	<input name="author" type="text" id="author" class="form-control input-sm" value="" required /> 
  	 </div> 
    </div>   	
    
    <div class="form-g">
    	<div class="field">
    		<button type="submit" name="submit" class="btn btn-info"> Agregar </button>
    	</div> 
    </div>  
  </div> 	    
 
 {!! Form::close() !!}