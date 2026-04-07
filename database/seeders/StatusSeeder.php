<?php


namespace Database\Seeders;
// database/seeders/StatusSeeder.php
use Illuminate\Database\Seeder;
use App\Models\Statu;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        Statu::insert([
            ['id' => 1, 'name' => 'libre', 'color' => 'green'],
            ['id' => 2, 'name' => 'occupée', 'color' => 'red'],
             ['id' => 3,'name' => 'maintenance', 'color' => 'orange']
        ]);
    }
}


