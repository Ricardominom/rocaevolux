<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        \App\Models\User::insert(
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
}
