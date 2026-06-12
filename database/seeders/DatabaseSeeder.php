<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'd.odion@prometricsconstructionhub.com'],
            [
                'name' => 'Daniel Odion',
                'password' => Hash::make('password'),
                'role' => 'Super Admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'c.adeyemi@prometricsconstructionhub.com'],
            [
                'name' => 'Chioma Adeyemi',
                'password' => Hash::make('password'),
                'role' => 'Operations Manager',
            ]
        );

        $this->call([
            SiteSettingSeeder::class,
            ProjectSeeder::class,
            TeamMemberSeeder::class,
            TestimonialSeeder::class,
            PageContentSeeder::class,
        ]);
    }
}
