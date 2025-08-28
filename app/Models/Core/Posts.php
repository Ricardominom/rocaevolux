<?php
namespace App\Models\Core;

use App\Models\Dfsoftmodel;
use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Posts extends Dfsoftmodel  {
	
	protected $table = 'tb_pages';
	protected $primaryKey = 'pageID';

	public function __construct() {
		parent::__construct();
		
	}

	public static function querySelect(  ){
		
		return " SELECT tb_pages.* FROM tb_pages  ";
	}	

	public static function queryWhere(  ){
		
		return " WHERE tb_pages.pageID IS NOT NULL ";
	}
	
	public static function queryGroup(){
		return ""; //" GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 18, 19, 20 ";
	}
	

}
