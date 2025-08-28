<?php namespace App\Models;

use Illuminate\Auth\Authenticatable;

class Contact extends Dfsoftmodel  {
	
	protected $table = 'contact';
	protected $primaryKey = 'contact_id';

	protected $fillable = ['contact_id','company','first_name','last_name','email','phone','street_address','city','state','zc','interest','created_at','updated_at'];

	public function __construct() {
		parent::__construct();
	}
	
}
