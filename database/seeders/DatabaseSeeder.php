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
            NewsSeeder::class,
            AnnouncementSeeder::class,
            JournalSeeder::class,
            IssueSeeder::class,
        ]);

        if (filled(config('admin.email')) && filled(config('admin.password'))) {
            $this->call(AdminSeeder::class);
        }
    }
}
