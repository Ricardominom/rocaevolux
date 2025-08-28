<?php
namespace App\Models\Core;

use App\Models\Dfsoftmodel;
use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Users extends Dfsoftmodel {
	
	protected $table = 'users';
	protected $primaryKey = 'id';

	public function __construct() {
		parent::__construct();
		
	}

	public static function querySelect(  ){
		
		return " SELECT  users.*, tb_groups.name as group_name FROM users LEFT JOIN tb_groups ON tb_groups.group_id = users.group_id";
	}	

	public static function queryWhere(  ){
		$where = " WHERE users.id !='' ";
		if(Session('gid') == 4) $where .= " AND users.group_id IN (4,5,6,7) ";
		return $where;
	}
	
	public static function queryGroup(){
		return "      ";
	}
	

}
