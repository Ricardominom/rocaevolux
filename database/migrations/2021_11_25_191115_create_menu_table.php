<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use MongoDB\BSON\ObjectID;

class CreateMenuTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('menu', function (Blueprint $table) {
			$table->id();
			$table->timestamps();
		});

		$menu = new stdClass();
		$menu->_id = new ObjectId();
		$menu->module = '';
		$menu->url = '#';
		$menu->menu_name = 'Administración Sitio';
		$menu->menu_type = 'external';
		$menu->ordering = 1;
		$menu->position = 'sidebar';
		$menu->menu_icons = 'icon-wrench';
		$menu->active = 1;
		$menu->access_data = ['superadmin' => 1, 'admin' => 0];
		$menu->allow_guest = 0;
		$menu->childs = array();
		$h1 = new stdClass();
		$h1->_id = new ObjectId();
		$h1->module = 'catalogosgenerales';
		$h1->url = '';
		$h1->menu_name = 'Catálogos Generales';
		$h1->menu_type = 'internal';
		$h1->ordering = 1;
		$h1->position = 'sidebar';
		$h1->menu_icons = 'fa fa-th-list';
		$h1->active = 1;
		$h1->access_data = ['superadmin' => 1, 'admin' => 0];
		$h1->allow_guest = 0;
		$menu->childs[] = $h1;

		DB::collection('menu')->insert(
			array(
				'menu_name' => 'admin_lateral',
				'position' => 'sidebar',
				'active' => 1,
				'menu_lang' => 'mx',
				'menu_tree' => [$menu]
			)
		);

		$padre = DB::collection('menu')->first();
												 
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('menu');
	}
}
