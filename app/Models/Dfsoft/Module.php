<?php namespace App\Models\Dfsoft;

use App\Models\Dfsoftmodel;
use Illuminate\Database\Eloquent\Model;

class Module extends Dfsoftmodel {

	protected $table 		= 'tb_module';
	protected $primaryKey 	= 'module_id';

	public function __construct() {
		parent::__construct();
	
			
				
	} 

}