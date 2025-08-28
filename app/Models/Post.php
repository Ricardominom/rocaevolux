<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Post extends Dfsoftmodel  {
	
	protected $table = 'tb_pages';
	protected $primaryKey = 'pageID';

	public $timestamps = false;

	public function __construct() {
		parent::__construct();
		
	}
}
