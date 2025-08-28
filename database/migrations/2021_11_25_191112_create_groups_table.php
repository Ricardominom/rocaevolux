<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        DB::collection('groups')->insert(
            array(
                array(
                    'name'  => 'superadmin',
                    'description' => 'Super Administrador',
                    'level' => 1
                ),
                array(
                    'name'  => 'admin',
                    'description' => 'Administrador',
                    'level' => 3
                )
            )
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('groups');
    }
}
