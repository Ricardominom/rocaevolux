<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;

class Catalogs extends Dfsoftmodel  {
	
	protected $table = 'catalogs';
	protected $primaryKey = 'catalog_id';

	protected $fillable = ['catalog_id','catalog_title','catalog_image','catalog_file','catalog_category','catalog_status','created_at','updated_at'];

	public function __construct() {
		parent::__construct();
	}
	
}
