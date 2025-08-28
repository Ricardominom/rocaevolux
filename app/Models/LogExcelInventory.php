<?php

namespace App\Models;

class LogExcelInventory extends Dfsoftmodel  {
	
	protected $table = 'log_excel_inventory';
	protected $primaryKey = 'id_log';
    protected $fillable = ['key_inventory','record','status_record'];

	public function __construct() {
		parent::__construct();
		
	}
}