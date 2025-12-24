<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);
      
        
        // $this->call(SalesSeeder::class);

        $this->call([
            ProdukSeeder::class,
            PenjualanSeeder::class,
            DatasetSeeder::class,
        ]);
    }
}
