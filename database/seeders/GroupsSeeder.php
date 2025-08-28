<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GroupsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::collection('groups')->insert(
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
                ),
                array(
                    'name'  => 'operadpr',
                    'description' => 'Operador de la APP',
                    'level' => 7
                )
            )
        );
    }
}
