<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;

class Collections extends Dfsoftmodel  {
	
	protected $table = 'collections';
	protected $primaryKey = 'collection_id';

	protected $fillable = ['collection_id','product_name','product_slug','product_custom_header','product_photo','product_slider','product_info_content','tiles_catalog_title','tiles_catalog_content','product_info_content2','tiles_catalog_cols','tech_specs_title','tech_specs_content','project_title','projects_content','brochure_sellsheet_title','brochure_sellsheet_content','video_title','video_content','created_at','updated_at','product_custom_footer'];

	public function __construct() {
		parent::__construct();
	}
	
}
