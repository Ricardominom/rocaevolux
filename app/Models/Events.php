<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;

class Events extends Dfsoftmodel  {
	
	protected $table = 'events';
	protected $primaryKey = 'event_id';

	protected $fillable = ['event_id','event_name','event_image','event_date_location','event_text','meta_description','meta_kewords','created_at','updated_at'];

	public function __construct() {
		parent::__construct();
	}
	
}
