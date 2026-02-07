<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PelangganSeeder::class,
            DistributorSeeder::class,
            JenisObatSeeder::class,
            ObatSeeder::class,
            MetodeBayarSeeder::class,
            JenisPengirimanSeeder::class,
        ]);
    }

}
