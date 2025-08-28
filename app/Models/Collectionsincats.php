<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;

class Collectionsincats extends Dfsoftmodel  {
	
	protected $table = 'collections_in_cats';
	protected $primaryKey = 'rel_id';
    public $timestamps = false;

	protected $fillable = ['collection_id','category_path'];

	public function __construct() {
		parent::__construct();
	}
	
}
