<?php namespace App\Models\Dfsoft;

use App\Models\Dfsoftmodel;

class Menu extends Dfsoftmodel {

	protected $table 		= 'tb_menu';
	protected $primaryKey 	= 'menu_id';
	public $timestamps 		= false;
	protected $fillable 	= array('menu_id','parent_id','module','url','menu_name', 'menu_type', 'rol_id', 'deep', 'ordering', 'position', 'menu_icons', 'active', 'allow_guest', 'access_data', 'menu_lang');

	public function __construct() {
		parent::__construct();
	}

}