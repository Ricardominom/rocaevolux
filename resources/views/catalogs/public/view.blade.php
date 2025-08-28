<div class="m-t" style="padding-top:25px;">	
    <div class="row m-b-lg animated fadeInDown delayp1 text-center">
        <h3> {{ $pageTitle }} <small> {{ $pageNote }} </small></h3>
        <hr />
    </div>
</div>
<div class="m-t">
	<div class="table-responsive" > 	

		<table class="table table-striped table-bordered" >
			<tbody>	
		
			
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Id', (isset($fields['catalog_id']['language'])? $fields['catalog_id']['language'] : array())) }}</td>
						<td>{{ $row->catalog_id}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Title', (isset($fields['catalog_title']['language'])? $fields['catalog_title']['language'] : array())) }}</td>
						<td>{{ $row->catalog_title}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Image', (isset($fields['catalog_image']['language'])? $fields['catalog_image']['language'] : array())) }}</td>
						<td>{{ $row->catalog_image}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog File', (isset($fields['catalog_file']['language'])? $fields['catalog_file']['language'] : array())) }}</td>
						<td>{{ $row->catalog_file}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Category', (isset($fields['catalog_category']['language'])? $fields['catalog_category']['language'] : array())) }}</td>
						<td>{{ $row->catalog_category}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Catalog Status', (isset($fields['catalog_status']['language'])? $fields['catalog_status']['language'] : array())) }}</td>
						<td>{{ $row->catalog_status}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Created At', (isset($fields['created_at']['language'])? $fields['created_at']['language'] : array())) }}</td>
						<td>{{ $row->created_at}} </td>
						
					</tr>
				
					<tr>
						<td width='30%' class='label-view text-right'>{{ SiteHelpers::activeLang('Updated At', (isset($fields['updated_at']['language'])? $fields['updated_at']['language'] : array())) }}</td>
						<td>{{ $row->updated_at}} </td>
						
					</tr>
						
					<tr>
						<td width='30%' class='label-view text-right'></td>
						<td> <a href="javascript:history.go(-1)" class="btn btn-primary"> Back To Grid <a> </td>
						
					</tr>
				
			</tbody>	
		</table>   

	 
	
	</div>
</div>	