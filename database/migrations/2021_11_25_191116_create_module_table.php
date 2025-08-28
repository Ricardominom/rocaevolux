<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class CreateModuleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('module', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        $module_Files = Storage::files('modules');
        //dd($module_Files);
        foreach($module_Files as $k => $f){
            $mod_file = Storage::get($f);
            $mod = json_decode($mod_file, true);
            DB::collection('module')->insert($mod);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('module');
    }
}
