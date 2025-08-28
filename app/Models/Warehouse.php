<?php

namespace App\Models;

class Warehouse extends Dfsoftmodel  {
	
	protected $table = 'warehouse';
	protected $primaryKey = 'id_warehouse';
    protected $fillable = ['code_whs', 'name','address','city','state','abbr_state','zip_code','phone','note'];

	public function __construct() {
		parent::__construct();
		
	}
}