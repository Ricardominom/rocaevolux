<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        DB::collection('users')->insert(
            array(
                'group' => 'superadmin',
                'name'  => 'Iván Gil',
                'email' => 'ivan.gil@dfsoft.mx',
                'verified' => true,
                'active'    => 1,
                'password' => '$2y$10$7TOMAbvpLS5H/QrMhZGnAu.zMg5LjhC3gk.gYMACBWLE.9TgLBqdS'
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
        Schema::dropIfExists('users');
    }
}
