<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->insert([
            // [
            //     'key' => 'hero_welome_text',
            //     'value' => 'Welcome to MSK Global Pvt. Ltd.'
            // ],
            // [
            //     'key' => 'hero_title',
            //     'value' => 'Strategic Business Bridge Between Japan and Nepal'
            // ],
            // [
            //     'key' => 'hero_description',
            //     'value' => 'Leveraging 10+ years of experience in Japan and a strong network across both countries to provide seamless consulting and business solutions for global companies.'
            // ],
            // [
            //     'key' => 'hero_cta_one_text',
            //     'value' => 'Start Your Expansion'
            // ],
            // [
            //     'key' => 'hero_cta_two_text',
            //     'value' => 'Explore Our Services'
            // ],
            [
                'key' => 'footer_description',
                'value' => 'Your trusted partner for business success in Nepal. We specialize in connecting Japanese and international companies with opportunities in Nepal.'
            ],
            [
                'key' => 'address',
                'value' => 'Kumari Marg-66, Kuleshwor,Kathmandu-14, Nepal'
            ],
            [
                'key' => 'contact_number',
                'value' => '+977 9822784000'
            ],

            [
                'key' => 'contact_email',
                'value' => 'info.mskglobal@gmail.com'
            ],
            // [
            //     'key' => 'linkedin',
            //     'value' => ''
            // ],
            // [
            //     'key' => 'facebook',
            //     'value' => ''
            // ],
            // [
            //     'key' => 'twitter',
            //     'value' => ''
            // ],
            // [
            //     'key' => 'instagram',
            //     'value' => ''
            // ],
            [
                'key' => 'map',
                'value' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4562.836892170491!2d85.31590852637976!3d27.701261176186122!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19aaefffffff%3A0xf9b51a8fe0c38804!2sSainik%20Tudikhel!5e1!3m2!1sen!2snp!4v1754804279290!5m2!1sen!2snp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>'
            ],
            // [
            //     'key' => 'homepage_banners',
            //     'value' => json_encode([])
            // ],
            // [
            //     'key' => 'intro_welcome_text',
            //     'value' => 'MSK Global Pvt. Ltd.'
            // ],
            // [
            //     'key' => 'intro_title',
            //     'value' => 'Your Trusted Partner for Business Success in Nepal'
            // ],
            // [
            //     'key' => 'intro_description',
            //     'value' => 'MSK Global specializes in connecting Japanese and international companies with Nepal\'s emerging market opportunities through personalized consultancy, strategic partnerships, and comprehensive business solutions.'
            // ],
            // [
            //     'key' => 'intro_image',
            //     'value' => ''
            // ],
            // [
            //     'key' => 'intro_offers_title',
            //     'value' => 'What We Offer'
            // ],
            // [
            //     'key' => 'intro_offers',
            //     'value' => json_encode([])
            // ],
            // [
            //     'key' => 'intro_quote',
            //     'value' => 'Our mission is to create sustainable business connections between Japan and Nepal, leveraging our deep understanding of both cultures and markets'
            // ],
            // [
            //     'key' => 'intro_highlights',
            //     'value' => json_encode([])
            // ],

            // [
            //     'key' => 'service_welcome_text',
            //     'value' => 'Our Services'
            // ],
            // [
            //     'key' => 'service_title',
            //     'value' => 'Comprehensive Business Solutions '
            // ],
            // [
            //     'key' => 'service_description',
            //     'value' => 'MSK Global offers specialized services designed to help international companies successfully navigate and thrive in Nepal\'s business landscape, with particular expertise in Japan-Nepal business relations.'
            // ],
            // [
            //     'key' => 'services',
            //     'value' => json_encode([])
            // ],
            [
                'key' => 'header_logo',
                'value' => null
            ],
            [
                'key' => 'footer_logo',
                'value' => null
            ],
            [
                'key' => 'quick_links',
                'value' => json_encode([
                    'title' => 'Quick Links',
                    'links' => [
                        ['label' => 'Home', 'url' => '/'],
                        ['label' => 'About Us', 'url' => '/about'],
                        ['label' => 'News & Updates', 'url' => '/news'],
                        ['label' => 'Events', 'url' => '/events'],
                        ['label' => 'Join Us', 'url' => '/join'],
                        ['label' => 'Contact', 'url' => '/contact'],
                    ],
                ]),

            ],
            [
                'key' => 'policy_think_tank',
                'value' => json_encode([
                    'title' => 'policy_think_tank',
                    'items' => [
                        ['icon' => 'icons/policy1.svg'],
                        ['icon' => 'icons/policy2.png'],
                    ],
                ]),

            ],
            [
                'key' => 'strategic_partners',
                'value' => json_encode([
                    'title' => 'strategic_partners',
                    'items' => [
                        ['icon' => 'icons/policy1.svg'],
                        ['icon' => 'icons/policy2.png'],
                    ],
                ]),

            ],
            [
                'key' => 'international_agencies',
                'value' => json_encode([
                    'title' => 'international_agencies',
                    'items' => [
                        ['icon' => 'icons/policy1.svg'],
                        ['icon' => 'icons/policy2.png'],
                    ],
                ]),

            ],
            [
                'key' => 'resources_links',
                'value' => json_encode([
                    'title' => 'Resources',
                    'links' => [
                        ['label' => 'Alumni Directory', 'url' => '/alumni'],
                        ['label' => 'Career Opportunities', 'url' => '/careers'],
                        ['label' => 'Mentorship Program', 'url' => '/mentorship'],
                        ['label' => 'Newsletter', 'url' => '/newsletter'],
                    ],
                ]),
            ],
            [
                'key' => 'social_links',
                'value' => json_encode([
                    [
                        'label' => 'Facebook',
                        'url' => 'https://facebook.com/apunepal',
                        'icon' => 'social_icons/facebook.svg'
                    ],
                    [
                        'label' => 'LinkedIn',
                        'url' => 'https://linkedin.com/company/apunepal',
                        'icon' => 'social_icons/linkedin.svg'
                    ],
                    [
                        'label' => 'Twitter',
                        'url' => 'https://twitter.com/apunepal',
                        'icon' => 'social_icons/twitter.svg'
                    ],
                ]),
            ],
            [
                'key' => 'project_category',
                'value' => json_encode([
                    'title' => 'Projects and Research',
                    'items' => [
                        ['title' => 'Governance'],
                        ['title' => 'Public Finance and Financial Management'],
                        ['title' => 'Human Resource Development'],
                        ['title' => 'Social Sector'],
                        ['title' => 'Others'],
                    ],
                ]),
            ],




        ]);
    }
}
