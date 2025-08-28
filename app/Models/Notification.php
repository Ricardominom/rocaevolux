<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Notification extends Dfsoftmodel  {
	
	protected $table = 'notification';
	protected $primaryKey = '_id';
	public $timestamps = false;

	public function __construct() {
		parent::__construct();
		
	}

	public static function querySelect(  ){
		
		return "  SELECT tb_notification.* FROM tb_notification  ";
	}	

	public static function queryWhere(  ){
		
		return "  WHERE tb_notification.id IS NOT NULL ";
	}
	
	public static function queryGroup(){
		return "  ";
	}
	

}
