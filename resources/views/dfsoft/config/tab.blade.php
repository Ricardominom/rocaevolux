<?php

$tabs = array(
		'' 		        => ''. Lang::get('core.tab_siteinfo'),
		'security'		=> ' '. Lang::get('core.tab_loginsecurity') ,
		'translation'	=>' '.Lang::get('core.tab_translation'),
		'clearlog'		=>' '. Lang::get('core.m_clearcache')
	);

?>
<ul class="dfs-tabs">
@foreach($tabs as $key=>$val)
	<li class="@if($key == $active) active @endif"><a href="{{ URL::to('dfsoft/config/'.$key)}}" class="@if($key == 'clearlog') clearCache @endif">{!! $val !!} </a></li>
@endforeach
</ul>