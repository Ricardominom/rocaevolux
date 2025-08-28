<?php

namespace App\Models;

class Inventory extends Dfsoftmodel  {
	
	public $timestamps = true;
	protected $table = 'inventory';
	protected $primaryKey = 'id_inventory';
    protected $fillable = ['id_product','id_warehouse','key_inventory','shade','caliber','pc_available','sqft_available','sqft_per_box','pcs_per_box','sqft_per_pallet','boxes_per_pallet','weight_per_pallet'];

	public function __construct() {
		parent::__construct();
	}
}
