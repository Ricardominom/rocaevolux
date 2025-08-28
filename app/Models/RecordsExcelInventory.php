<?php

namespace App\Models;

class RecordsExcelInventory extends Dfsoftmodel  {
	
	protected $table = 'records_excel_inventory';
	protected $primaryKey = 'id_record';
    protected $fillable = ['key_inventory','record'];

	public function __construct() {
		parent::__construct();
		
	}
}