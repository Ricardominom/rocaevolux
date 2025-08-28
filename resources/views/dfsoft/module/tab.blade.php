<ul class="dfs-tabs tools dfs-fl">
	<li><a href="{{ url('dfsoft/module')}}">All</a></li>
	<li @if($active == 'config') class="active" @endif><a href="{{ URL::to('dfsoft/module/config/'.$module_name)}}">Info</a></li>
	<li @if($active == 'table') class="active" @endif><a href="{{ URL::to('dfsoft/module/table/'.$module_name)}}">Lista</a></li>
	<li @if($active == 'form' or $active == 'subform') class="active" @endif><a href="{{ URL::to('dfsoft/module/form/'.$module_name)}}">Forma</a></li>
	@if($type != 'core')
	<li @if($active == 'sub') class="active" @endif><a href="{{ URL::to('dfsoft/module/sub/'.$module_name)}}">Master Detail</a></li>
	@endif
	<li @if($active == 'permission') class="active" @endif><a href="{{ URL::to('dfsoft/module/permission/'.$module_name)}}">Permisos</a></li>
	@if(!isset($type) || ($type != 'blank' && $type != 'core'))
	<li @if($active == 'rebuild') class="active" @endif ><a href="javascript://ajax" onclick="DfsoftModal('{{ URL::to('dfsoft/module/build/'.$module_name)}}','Regenerar el código')">Rebuild</a></li>
	@endif
</ul>

<div class='dfs-tabs dfs-fr'>
	<select name='changemodule' id='changemodule'>
		<option value=''> - Cambiar de Modulo - </option>
<?php $md = DB::table('tb_module')->get();
foreach($md as $m) { ?>
		<option value='{{ url('dfsoft/module/'.$active.'/'.$m->module_name)}}'> {{ $m->module_title }}</option><?php } ?>
	</select>
</div>