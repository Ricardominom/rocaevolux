<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;

class Specialorderprogram extends Dfsoftmodel  {
	
	protected $table = 'special_order';
	protected $primaryKey = 'program_id';

	protected $fillable = ['program_id','product_name','product_slug','product_category','product_photo','product_slider','tiles_catalog_title','tiles_catalog_content','tiles_catalog_cols','product_info_content','tech_specs_title','tech_specs_content','project_title','projects_content','brochure_sellsheet_title','brochure_sellsheet_content','video_title','video_content','created_at','updated_at'];

	public function __construct() {
		parent::__construct();
	}
	
}
