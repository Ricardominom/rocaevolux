<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Catalogosgenerales extends Dfsoftmodel  {
	
	protected $table = 'gt_catalogos_generales';
	protected $primaryKey = 'idopt';
	public $timestamps = false;	

	public function __construct() {
		parent::__construct();
		
	}

	public static function querySelect(  ){
		
		return "  SELECT gt_catalogos_generales.* FROM gt_catalogos_generales  ";
	}	

	public static function queryWhere(  ){
		
		return "  WHERE gt_catalogos_generales.idopt IS NOT NULL AND gt_catalogos_generales.tipo != 'grupos_opciones' ";
	}
	
	public static function queryGroup(){
		return "  ";
	}
	

}
