<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if(Storage::exists('seeders/menu')){
            $module_Files = Storage::files('seeders/menu');
            //dd($module_Files);
            foreach($module_Files as $k => $f){
                $mod_file = Storage::get($f);
                $mod = json_decode($mod_file, true);
                \App\Models\Dfsoft\Menu::insert($mod);
            }
        }
    }
}
