<?php

namespace App\Models;

class Product extends Dfsoftmodel  {
	
	protected $table = 'product';
	protected $primaryKey = 'id_product';
    protected $fillable = ['sku','series','color', 'size', 'description'];

	public function __construct() {
		parent::__construct();
		
	}
}
