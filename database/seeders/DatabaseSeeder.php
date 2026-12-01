<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

//seeder
// seeder utama yang memanggil semua seeder secara berurutan
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JurusanSeeder::class,
            UserSeeder::class,
            AlumniProfileSeeder::class,
            CareerHistorySeeder::class,
            EventSeeder::class,
            TestimonialSeeder::class,
            JobPostSeeder::class,
        ]);
    }
}
