<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            PartnerSeeder::class,
            InternshipSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
