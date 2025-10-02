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
        // Seed TALAS system with all necessary data
        $this->call(TalasSystemSeeder::class);
        $this->call(SanFernandoLocationSeeder::class);
        $this->call(ClassRoomSeeder::class);
        $this->call(ReadingAssessmentSeeder::class);
    }
}
