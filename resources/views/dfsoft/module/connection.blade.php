<div class='dfs-p-20'>
{!! Form::open(array('url'=>'dfsoft/module/conn/'.$module_name, 'id'=>'conn_form','class'=>'form-vertical' ,'parsley-validate'=>'','novalidate'=>' ')) !!}
	<div id="result"></div>
<div class="padding-lg">

	<div class="form-group">	
		<label> Table </label>
		<select name="db" id="db" required ></select>	
	</div>	
	<div class="form-group">	
		<label> Key </label>
		<select name="key" id="key" required disabled="disabled"></select>	
	</div>	
	<div class="form-group">	
		<label> Display as </label>
			<br /><br />
			<select name="display[]"  class="ext " id="lookup_value1"  
			style="width:30%; padding:5px; border:solid 1px #ddd; "></select> 
		
			<select name="display[]"  class="ext " id="lookup_value2" 
			style="width:30%;  padding:5px; border:solid 1px #ddd;"></select> 
			
			<select name="display[]"  class="ext " id="lookup_value3"  
			style="width:30%;  padding:5px; border:solid 1px #ddd;"></select>

	</div>	
	<div class="form-group">
			<input type="hidden" name="module_id" value="{{ $row->_id }}" />
			<input type="hidden" name="field_id" value="{{ $field_id }}" />
			<input type="hidden" name="alias" value="{{ $alias }}" />
			<button type="submit" class="btn btn-primary" id="saveLayout"> Guardar </button>
	 </div>	 			 
</div>
{!! Form::close() !!}

</div>

<script>
$(document).ready(function(){
			
	$("#db").jCombo("{{ URL::to('dfsoft/module/combotable') }}",
	{ selected_value : "{{ $f['db'] }}" });

	
	<?php $display = explode("|", $f['display']); ?>

	$("#key").jCombo("{{ URL::to('dfsoft/module/combotablefield') }}?table=",
	{ selected_value : "{{ $f['key'] }}", parent: "#db", initial_text : ' Primary Key' });		
	$("#lookup_value1").jCombo("{{ URL::to('dfsoft/module/combotablefield') }}?table=",
	{ selected_value : "<?php echo (isset($display[0]) ? $display[0] : '');?>", parent: "#db",   initial_text : ' Display Text 1'});
	$("#lookup_value2").jCombo("{{ URL::to('dfsoft/module/combotablefield') }}?table=",
	{ selected_value : "<?php echo (isset($display[1]) ? $display[1] : '');?>", parent: "#db",   initial_text : ' Display Text 2'});
	$("#lookup_value3").jCombo("{{ URL::to('dfsoft/module/combotablefield') }}?table=",
	{ selected_value : "<?php echo (isset($display[2]) ? $display[2] : '');?>", parent: "#db",   initial_text : ' Display Text 3'});	
});	
</script>	


