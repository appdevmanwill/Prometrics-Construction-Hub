<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = [
            // HOME PAGE
            [
                'key' => 'home.mandate.title',
                'value' => 'Our Core Mandate',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Core Mandate',
                'label' => 'Title',
            ],
            [
                'key' => 'home.mandate.desc',
                'value' => 'We operate on a foundation of absolute integrity, ensuring every structural element we deploy meets the highest threshold of safety and longevity.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Core Mandate',
                'label' => 'Description',
            ],
            [
                'key' => 'home.mandate.card1.title',
                'value' => 'Unwavering Reliability',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Core Mandate',
                'label' => 'Card 1 Title',
            ],
            [
                'key' => 'home.mandate.card1.desc',
                'value' => 'We deliver on exact timelines and rigid budgets. Our project management framework ensures that promises made are structures delivered.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Core Mandate',
                'label' => 'Card 1 Description',
            ],
            [
                'key' => 'home.mandate.card2.title',
                'value' => 'Structural Integrity',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Core Mandate',
                'label' => 'Card 2 Title',
            ],
            [
                'key' => 'home.mandate.card2.desc',
                'value' => 'Beyond physical materials, we build relationships anchored in transparency. Honest reporting, ethical sourcing, and straightforward communication are non-negotiable.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Core Mandate',
                'label' => 'Card 2 Description',
            ],
            [
                'key' => 'home.mandate.card3.title',
                'value' => 'Technical Precision',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Core Mandate',
                'label' => 'Card 3 Title',
            ],
            [
                'key' => 'home.mandate.card3.desc',
                'value' => 'Leveraging the latest in BIM modeling and smart materials, we eliminate margins of error before ground is even broken.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Core Mandate',
                'label' => 'Card 3 Description',
            ],
            [
                'key' => 'home.approach.title',
                'value' => 'A Legacy of Precision Built Over Decades',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Strategic Approach',
                'label' => 'Title',
            ],
            [
                'key' => 'home.approach.desc',
                'value' => 'While our formal identity as Prometrics Construction Hub was established in 2018, our collective engineering heritage spans decades of complex structural deployment across the Nigerian landscape.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Strategic Approach',
                'label' => 'Description',
            ],
            [
                'key' => 'home.approach.step1.title',
                'value' => 'Pre-Construction Intelligence',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Strategic Approach',
                'label' => 'Step 1 Title',
            ],
            [
                'key' => 'home.approach.step1.desc',
                'value' => 'Every project begins with rigorous soil analysis, BIM modeling, and environmental impact assessments to ensure zero-failure execution.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Strategic Approach',
                'label' => 'Step 1 Description',
            ],
            [
                'key' => 'home.approach.step2.title',
                'value' => 'Material Integrity Management',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Strategic Approach',
                'label' => 'Step 2 Title',
            ],
            [
                'key' => 'home.approach.step2.desc',
                'value' => 'We maintain a strict supply chain audit, sourcing only industrial-grade reinforcements and high-performance concrete mixes.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Strategic Approach',
                'label' => 'Step 2 Description',
            ],
            [
                'key' => 'home.approach.step3.title',
                'value' => 'Structural Quality Assurance',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Strategic Approach',
                'label' => 'Step 3 Title',
            ],
            [
                'key' => 'home.approach.step3.desc',
                'value' => 'Continuous monitoring and multi-stage inspections define our on-site culture, ensuring every brick and beam meets elite standards.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Strategic Approach',
                'label' => 'Step 3 Description',
            ],
            [
                'key' => 'home.approach.img1',
                'value' => '', // Starts empty, will fallback to asset('images/approach1.png') in blade
                'type' => 'image',
                'page' => 'Home',
                'section' => 'Strategic Approach Images',
                'label' => 'Approach Image 1',
            ],
            [
                'key' => 'home.approach.img2',
                'value' => '', // Starts empty
                'type' => 'image',
                'page' => 'Home',
                'section' => 'Strategic Approach Images',
                'label' => 'Approach Image 2',
            ],
            [
                'key' => 'home.approach.img3',
                'value' => '', // Starts empty
                'type' => 'image',
                'page' => 'Home',
                'section' => 'Strategic Approach Images',
                'label' => 'Approach Image 3',
            ],
            [
                'key' => 'home.approach.img4',
                'value' => '', // Starts empty
                'type' => 'image',
                'page' => 'Home',
                'section' => 'Strategic Approach Images',
                'label' => 'Approach Image 4',
            ],
            
            // ABOUT PAGE
            [
                'key' => 'about.hero.title',
                'value' => 'Our Story',
                'type' => 'text',
                'page' => 'About',
                'section' => 'Hero',
                'label' => 'Title',
            ],
            [
                'key' => 'about.hero.desc',
                'value' => 'Prometrics Construction Hub is more than a building firm. We are architects of progress, engineering the future of Nigerian infrastructure with mathematical precision.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'Hero',
                'label' => 'Description',
            ],
            [
                'key' => 'about.history.title',
                'value' => 'Building with Integrity since April 2018',
                'type' => 'text',
                'page' => 'About',
                'section' => 'History',
                'label' => 'Title',
            ],
            [
                'key' => 'about.history.desc',
                'value' => 'Prometrics Construction Hub was formally established on April 19th, 2018, with a clear mandate: to elevate the standard of structural engineering and commercial development in Nigeria. Registered under BN 2598561, we have consistently delivered projects that harmonize aesthetic beauty with structural resilience.<br><br>From our humble beginnings as a specialized consultancy, we have grown into a multi-disciplinary hub capable of managing mega-scale infrastructure, high-rise residential developments, and complex industrial structures.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'History',
                'label' => 'Content',
            ],
            [
                'key' => 'about.mission.title',
                'value' => 'Our Mission',
                'type' => 'text',
                'page' => 'About',
                'section' => 'Values',
                'label' => 'Mission Title',
            ],
            [
                'key' => 'about.mission.desc',
                'value' => 'To transform architectural visions into enduring realities through innovative engineering, ethical practices, and an unwavering commitment to structural safety.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'Values',
                'label' => 'Mission Description',
            ],
            [
                'key' => 'about.vision.title',
                'value' => 'Our Vision',
                'type' => 'text',
                'page' => 'About',
                'section' => 'Values',
                'label' => 'Vision Title',
            ],
            [
                'key' => 'about.vision.desc',
                'value' => 'To be the most trusted name in Nigerian infrastructure, setting the global benchmark for technical precision and sustainable development.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'Values',
                'label' => 'Vision Description',
            ],
            [
                'key' => 'about.safety.title',
                'value' => 'Safety & Compliance Standards',
                'type' => 'text',
                'page' => 'About',
                'section' => 'Safety',
                'label' => 'Title',
            ],
            [
                'key' => 'about.safety.desc',
                'value' => 'Our operations are governed by the highest international safety protocols, ensuring every project site is a secure environment.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'Safety',
                'label' => 'Description',
            ],

            // SERVICES PAGE
            [
                'key' => 'services.hero.title',
                'value' => 'Our Engineering Capabilities',
                'type' => 'text',
                'page' => 'Services',
                'section' => 'Hero',
                'label' => 'Title',
            ],
            [
                'key' => 'services.hero.desc',
                'value' => 'We deliver precision-engineered construction solutions for enterprise and residential projects. Reliability, safety, and architectural integrity are built into every project we undertake.',
                'type' => 'textarea',
                'page' => 'Services',
                'section' => 'Hero',
                'label' => 'Description',
            ],

            // RENTALS PAGE
            [
                'key' => 'rentals.hero.title',
                'value' => 'Heavy Equipment Rentals',
                'type' => 'text',
                'page' => 'Rentals',
                'section' => 'Hero',
                'label' => 'Title',
            ],
            [
                'key' => 'rentals.hero.desc',
                'value' => 'Power your projects with our fleet of industrial-grade machinery. Rigorously maintained, operator-ready, and available for deployment across Nigeria.',
                'type' => 'textarea',
                'page' => 'Rentals',
                'section' => 'Hero',
                'label' => 'Description',
            ],

            // CALCULATORS PAGE
            [
                'key' => 'calculators.hero.title',
                'value' => 'Material Estimators',
                'type' => 'text',
                'page' => 'Calculators',
                'section' => 'Hero',
                'label' => 'Title',
            ],
            [
                'key' => 'calculators.hero.desc',
                'value' => 'Generate highly accurate material requirement projections for your projects. Eliminate waste and optimize your procurement budget with our proprietary estimation algorithms.',
                'type' => 'textarea',
                'page' => 'Calculators',
                'section' => 'Hero',
                'label' => 'Description',
            ],

            // CONTACT PAGE
            [
                'key' => 'contact.hero.title',
                'value' => 'Request Consultation',
                'type' => 'text',
                'page' => 'Contact',
                'section' => 'Hero',
                'label' => 'Title',
            ],
            [
                'key' => 'contact.hero.desc',
                'value' => 'Engage our engineering and project management team to discuss the technical requirements, timelines, and structural specifications of your upcoming development.',
                'type' => 'textarea',
                'page' => 'Contact',
                'section' => 'Hero',
                'label' => 'Description',
            ],

            // QUOTE PAGE
            [
                'key' => 'quote.hero.title',
                'value' => 'Project Quotation',
                'type' => 'text',
                'page' => 'Quote',
                'section' => 'Hero',
                'label' => 'Title',
            ],
            [
                'key' => 'quote.hero.desc',
                'value' => 'Provide the initial parameters of your development. Our estimation engineers will analyze the specifications and return a comprehensive structural evaluation and cost projection.',
                'type' => 'textarea',
                'page' => 'Quote',
                'section' => 'Hero',
                'label' => 'Description',
            ],
            // Home - Featured Projects
            [
                'key' => 'home.projects.title',
                'value' => 'Featured Projects',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Projects',
                'label' => 'Title'
            ],
            [
                'key' => 'home.projects.subtitle',
                'value' => 'Our Portfolio',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Projects',
                'label' => 'Subtitle'
            ],

            // Home - Services
            [
                'key' => 'home.services.title',
                'value' => 'Professional Services',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Services',
                'label' => 'Title'
            ],
            [
                'key' => 'home.services.subtitle',
                'value' => 'What We Offer',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Services',
                'label' => 'Subtitle'
            ],
            [
                'key' => 'home.services.desc',
                'value' => 'At Prometrics Construction Hub, we combine decades of engineering expertise with a modern approach to planning and execution.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Services',
                'label' => 'Description'
            ],
            [
                'key' => 'home.services.img',
                'value' => '',
                'type' => 'image',
                'page' => 'Home',
                'section' => 'Services',
                'label' => 'Featured Image'
            ],

            // Home - Team
            [
                'key' => 'home.team.title',
                'value' => 'The Architects of Execution',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'Team',
                'label' => 'Title'
            ],
            [
                'key' => 'home.team.desc',
                'value' => 'Led by industry veterans, engineered by innovators.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'Team',
                'label' => 'Description'
            ],

            // Home - CTA
            [
                'key' => 'home.cta.title',
                'value' => 'Ready to build your vision?',
                'type' => 'text',
                'page' => 'Home',
                'section' => 'CTA',
                'label' => 'Title'
            ],
            [
                'key' => 'home.cta.desc',
                'value' => 'Our team of experts is ready to assist you with precision engineering and world-class construction services.',
                'type' => 'textarea',
                'page' => 'Home',
                'section' => 'CTA',
                'label' => 'Description'
            ],
            // About Page
            [
                'key' => 'about.hero.title',
                'value' => 'Our Story',
                'type' => 'text',
                'page' => 'About',
                'section' => 'Hero',
                'label' => 'Hero Title'
            ],
            [
                'key' => 'about.hero.desc',
                'value' => 'Prometrics Construction Hub is more than a building firm. We are architects of progress, engineering the future of Nigerian infrastructure with mathematical precision.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'Hero',
                'label' => 'Hero Description'
            ],
            [
                'key' => 'about.history.title',
                'value' => 'Building with Integrity since April 2018',
                'type' => 'text',
                'page' => 'About',
                'section' => 'History',
                'label' => 'History Title'
            ],
            [
                'key' => 'about.history.desc',
                'value' => 'Prometrics Construction Hub was formally established on April 19th, 2018, with a clear mandate: to elevate the standard of structural engineering and commercial development in Nigeria. Registered under BN 2598561, we have consistently delivered projects that harmonize aesthetic beauty with structural resilience.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'History',
                'label' => 'History Description'
            ],
            [
                'key' => 'about.mission.title',
                'value' => 'Our Mission',
                'type' => 'text',
                'page' => 'About',
                'section' => 'Mission',
                'label' => 'Mission Title'
            ],
            [
                'key' => 'about.mission.desc',
                'value' => 'To transform architectural visions into enduring realities through innovative engineering, ethical practices, and an unwavering commitment to structural safety.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'Mission',
                'label' => 'Mission Description'
            ],
            [
                'key' => 'about.vision.title',
                'value' => 'Our Vision',
                'type' => 'text',
                'page' => 'About',
                'section' => 'Vision',
                'label' => 'Vision Title'
            ],
            [
                'key' => 'about.vision.desc',
                'value' => 'To be the most trusted name in Nigerian infrastructure, setting the global benchmark for technical precision and sustainable development.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'Vision',
                'label' => 'Vision Description'
            ],
            [
                'key' => 'about.safety.title',
                'value' => 'Safety & Compliance Standards',
                'type' => 'text',
                'page' => 'About',
                'section' => 'Safety',
                'label' => 'Safety Title'
            ],
            [
                'key' => 'about.safety.desc',
                'value' => 'Our operations are governed by the highest international safety protocols, ensuring every project site is a secure environment.',
                'type' => 'textarea',
                'page' => 'About',
                'section' => 'Safety',
                'label' => 'Safety Description'
            ],

            // Services Page
            [
                'key' => 'services.hero.title',
                'value' => 'Our Engineering Capabilities',
                'type' => 'text',
                'page' => 'Services',
                'section' => 'Hero',
                'label' => 'Hero Title'
            ],
            [
                'key' => 'services.hero.desc',
                'value' => 'We deliver precision-engineered construction solutions for enterprise and residential projects. Reliability, safety, and architectural integrity are built into every project we undertake.',
                'type' => 'textarea',
                'page' => 'Services',
                'section' => 'Hero',
                'label' => 'Hero Description'
            ],
            [
                'key' => 'services.hero.img',
                'value' => '',
                'type' => 'image',
                'page' => 'Services',
                'section' => 'Images',
                'label' => 'Hero Background Image'
            ],
            [
                'key' => 'services.blueprint.img',
                'value' => '',
                'type' => 'image',
                'page' => 'Services',
                'section' => 'Images',
                'label' => 'Blueprint Image'
            ],
            [
                'key' => 'services.planning.img',
                'value' => '',
                'type' => 'image',
                'page' => 'Services',
                'section' => 'Images',
                'label' => 'Planning Image'
            ],

            // Rentals Page
            [
                'key' => 'rentals.hero.title',
                'value' => 'Equipment Rentals',
                'type' => 'text',
                'page' => 'Rentals',
                'section' => 'Hero',
                'label' => 'Hero Title'
            ],
            [
                'key' => 'rentals.hero.desc',
                'value' => 'Access our fleet of high-performance construction machinery. Maintained to the highest standards, ready to power your next project.',
                'type' => 'textarea',
                'page' => 'Rentals',
                'section' => 'Hero',
                'label' => 'Hero Description'
            ],
            [
                'key' => 'rentals.hero.img1',
                'value' => '',
                'type' => 'image',
                'page' => 'Rentals',
                'section' => 'Images',
                'label' => 'Hero Image 1'
            ],
            [
                'key' => 'rentals.hero.img2',
                'value' => '',
                'type' => 'image',
                'page' => 'Rentals',
                'section' => 'Images',
                'label' => 'Hero Image 2'
            ],

            // Calculators Page
            [
                'key' => 'calculators.hero.title',
                'value' => 'Material Estimators',
                'type' => 'text',
                'page' => 'Calculators',
                'section' => 'Hero',
                'label' => 'Hero Title'
            ],
            [
                'key' => 'calculators.hero.desc',
                'value' => "We don't just build; we engineer. Our technical team utilizes advanced modeling, stress testing, and material optimization tools to ensure every structure is a masterpiece of safety and efficiency.",
                'type' => 'textarea',
                'page' => 'Calculators',
                'section' => 'Hero',
                'label' => 'Hero Description'
            ],
            [
                'key' => 'calculators.hero.img',
                'value' => '',
                'type' => 'image',
                'page' => 'Calculators',
                'section' => 'Images',
                'label' => 'Hero Image'
            ],

            // Contact Page
            [
                'key' => 'contact.hero.title',
                'value' => 'Request Consultation',
                'type' => 'text',
                'page' => 'Contact',
                'section' => 'Hero',
                'label' => 'Hero Title'
            ],
            [
                'key' => 'contact.hero.desc',
                'value' => 'Engage our engineering and project management team to discuss the technical requirements, timelines, and structural specifications of your upcoming development.',
                'type' => 'textarea',
                'page' => 'Contact',
                'section' => 'Hero',
                'label' => 'Hero Description'
            ],

            // Quote Page
            [
                'key' => 'quote.hero.title',
                'value' => 'Engineered Cost Optimization',
                'type' => 'text',
                'page' => 'Quote',
                'section' => 'Hero',
                'label' => 'Hero Title'
            ],
            [
                'key' => 'quote.hero.desc',
                'value' => 'Request a <br><span class="text-pch-grey">Project Quote</span>',
                'type' => 'textarea',
                'page' => 'Quote',
                'section' => 'Hero',
                'label' => 'Hero Description'
            ],
        ];

        foreach ($contents as $content) {
            \App\Models\PageContent::updateOrCreate(
                ['key' => $content['key']],
                $content
            );
        }
    }
}
