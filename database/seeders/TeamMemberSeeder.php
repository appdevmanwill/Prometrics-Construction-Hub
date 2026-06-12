<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeamMember;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            [
                'name' => 'Daniel Odion',
                'role' => 'Founder & Chief Director',
                'bio' => 'With over 30 years overseeing mega-projects across Nigeria, Daniel established Prometrics to bring a new level of mathematical rigor to structural engineering and commercial development.',
                'image_path' => 'images/daniel.png',
                'order' => 1,
                'is_visible' => true,
            ],
            [
                'name' => 'Chioma Adeyemi',
                'role' => 'VP of Structural Integrity',
                'bio' => 'Chioma leads our quality assurance and compliance divisions, ensuring that every project exceeds national and international safety standards through innovative material stress testing.',
                'image_path' => 'images/chioma.png',
                'order' => 2,
                'is_visible' => true,
            ],
        ] as $member) {
            TeamMember::updateOrCreate(['name' => $member['name']], $member);
        }
    }
}
