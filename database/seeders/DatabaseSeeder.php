<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // llamamos el seeder que queremos realizar para no tener que hacer el comando especifico
        $this->call(ProductoSeeder::class);

    }
}
