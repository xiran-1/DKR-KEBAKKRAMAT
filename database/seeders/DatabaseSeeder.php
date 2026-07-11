<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Hanya panggil seeder kita, matikan yang default
        $this->call(DkrSeeder::class);
    }
}
