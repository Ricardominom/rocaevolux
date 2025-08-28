<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;

class Collectionsinattrs extends Dfsoftmodel  {
	
	protected $table = 'collections_in_attrs';
	protected $primaryKey = 'rel_id';
    public $timestamps = false;

	protected $fillable = ['collection_id','attr_path'];

	public function __construct() {
		parent::__construct();
	}
	
}
