<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;

class {model} extends Dfsoftmodel  {
	
	protected $table = '{table}';
	protected $primaryKey = '{key}';

	protected $fillable = [{fillable}];

	public function __construct() {
		parent::__construct();
	}
	
}
