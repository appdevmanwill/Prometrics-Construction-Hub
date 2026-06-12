<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            [
                'name' => 'Alhaji Musa Yar\'Adua',
                'role' => 'Managing Director, Northern Logistics Corp',
                'feedback' => 'Prometrics Construction Hub executed our commercial warehousing complex in Abuja ahead of schedule and with structural precision. Their project management standards are truly world-class.',
                'rating' => 5,
                'image_path' => 'images/placeholder.png',
                'order' => 1,
                'is_visible' => true,
            ],
            [
                'name' => 'Dr. Olufemi Balogun',
                'role' => 'Principal Partner, Balogun Estates',
                'feedback' => 'For our high-rise luxury residential projects in Lekki, we needed an engineering partner obsessed with safety and technical detail. PCH delivered excellence on every single structural slab.',
                'rating' => 5,
                'image_path' => 'images/placeholder.png',
                'order' => 2,
                'is_visible' => true,
            ],
        ] as $testimonial) {
            Testimonial::updateOrCreate(['name' => $testimonial['name']], $testimonial);
        }
    }
}
