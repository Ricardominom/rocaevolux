<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ModulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if(Storage::exists('seeders/modules')){
            $module_Files = Storage::files('seeders/modules');
            //dd($module_Files);
            foreach($module_Files as $k => $f){
                $mod_file = Storage::get($f);
                $mod = json_decode($mod_file, true);
                \App\Models\Dfsoft\Module::insert($mod);
            }
        }
    }
}
