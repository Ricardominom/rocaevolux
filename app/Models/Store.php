<?php

namespace App\Models;

class Store extends Dfsoftmodel  {
	
	protected $table = 'store';
	protected $primaryKey = 'id_store';
    protected $fillable = ['name','address','city','state','abbr_state','zip_code','phone','note'];

	public function __construct() {
		parent::__construct();
		
	}
}