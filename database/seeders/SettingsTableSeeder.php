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
                'value' => 'info.juaan@gmail.com'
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
            [
                'key'   => 'homepage_banners',
                'value' => json_encode([
                    'homepage_banners' => [
                        [
                            'image' => 'banners/banner1.jpg',
                            'title' => 'Welcome to Our Organization',
                        ],
                        [
                            'image' => 'banners/banner2.jpg',
                            'title' => 'Empowering Communities Across Nepal',
                        ],
                        [
                            'image' => 'banners/banner3.jpg',
                            'title' => 'Innovative Governance for a Better Future',
                        ],
                    ],
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            ],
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
            [
                'key'   => 'contact',
                'value' => json_encode([
                    'hero_title'    => 'Get in Touch with Us',
                    'hero_subtitle' => 'We are here to assist you. Reach out to us anytime.',

                    'address'       => 'Thamel, Kathmandu, Nepal',

                    'phones' => [
                        ['number' => '+977-1-4444444'],
                        ['number' => '+977-9841234567'],
                    ],

                    'emails' => [
                        ['email' => 'info@apunepal.org'],
                        ['email' => 'president@apunepal.org'],
                    ],

                    'response_time' => 'We typically respond within 24 hours during business days',

                    'office_hours' => [
                        ['day' => 'Monday - Friday', 'time' => '09:00 AM - 05:00 PM'],
                        ['day' => 'Saturday', 'time' => '10:00 AM - 02:00 PM'],
                        ['day' => 'Sunday', 'time' => 'Closed'],
                    ],

                    'map_text' => 'Interactive Map Coming Soon - Thamel, Kathmandu',
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            ],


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
                        ['label' => 'Announcements', 'url' => '/announcements'],
                        ['label' => 'About Us', 'url' => '/about-us'],
                        ['label' => 'Executive Committee 2025-2027', 'url' => '/executive-members'],
                        ['label' => 'Members', 'url' => '/members'],
                        ['label' => 'Contact', 'url' => '/contact'],
                        ['label' => 'Member Benefits', 'url' => '/member-benefits'],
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
                        ['label' => 'Embassy of Japan in Nepal', 'url' => 'https://www.np.emb-japan.go.jp/'],
                        ['label' => 'Study in Japan', 'url' => 'https://www.studyinjapan.go.jp/ja/'],
                       
                    ],
                ]),
            ],
            [
                'key' => 'social_links',
                'value' => json_encode([
                    [
                        'label' => 'Facebook',
                        'url' => 'https://facebook.com/cigpnepal',
                        'icon' => 'social_icons/facebook.svg'
                    ],
                    [
                        'label' => 'LinkedIn',
                        'url' => 'https://linkedin.com/company/cigpnepal',
                        'icon' => 'social_icons/linkedin.svg'
                    ],
                    [
                        'label' => 'Twitter',
                        'url' => 'https://twitter.com/cigpnepal',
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
            [
                'key' => 'terms_conditions',

                'value' => json_encode([
                    [
                        'term' => 'Benefits are exclusive to active JUAAN members only',
                    ],
                    [
                        'term' => 'Membership verification may be required at the time of purchase',
                    ],
                    [
                        'term' => 'Discounts cannot be combined with other promotional offers',
                    ],
                    [
                        'term' => 'Benefits are subject to change without prior notice',
                    ],
                    [
                        'term' => 'Some restrictions may apply for certain products or services',
                    ],
                    [
                        'term' => 'Contact JUAAN office for any queries regarding member benefits',
                    ],
                ]),
            ],
            [
                'key' => 'president_message',

                'value' => json_encode([
                    'main_title'     => 'Message from the President',
                    'greeting_title' => 'Greetings and Warm Welcome to JUAAN!',
                    'namaste'        => 'Namaste こんにちは',
                    'salutation'     => 'Dear Esteemed Alumni,',
                    'body' => <<<HTML
                <p>
                    It is with great honor and enthusiasm that we welcome you to the 
                    <strong>Japanese University Alumni Association of Nepal (JUAAN)</strong> 
                    —a vibrant community uniting Nepali graduates from Japanese universities.
                </p>
                <p>
                    Our time in Japan was more than just academic pursuit; it was a transformative journey 
                    that shaped our perspectives, skills, and futures. Today, as proud alumni, we carry 
                    forward the values of excellence, innovation, and cross-cultural understanding instilled 
                    in us. <strong>JUAAN</strong> serves as a bridge—connecting our shared past in Japan to a future of 
                    collective growth, collaboration, and contribution to both Nepal and Japan.
                </p>
                <p>
                    We extend our deepest appreciation to the people and Government of Japan for their 
                    unwavering support in making world-class education accessible to Nepali students. 
                    Their generosity has empowered generations of professionals, and it is now our 
                    privilege to pay this forward by strengthening ties between our nations.
                </p>
                <p>
                    <strong>JUAAN</strong> is committed to creating opportunities for professional growth, networking, and 
                    lifelong learning, applying our knowledge and skills to drive positive change in Nepal.
                </p>
            HTML,
                ]),
            ],
            [
                'key' => 'about',
                'value' => json_encode([

                    'banner_image' => 'banners/default.jpg',
                    'banner_title' => 'About CIGP',

                    'about_heading' => 'Who We Are',
                    'about_content' => '<h1>CIGP Establishment</h1><p><strong>The Centre for Innovative Governance Practices (CIGP)</strong> is a not-for-profit organization established in August 2020. Even if the organization is new, its members are experienced professionals with national and international experience in a wide range of governance and development issues for more than 3 decades.</p>
                            <p>The registration documents related to CIGP are attached as <em>Annex 1: Registration Documents</em>.</p>

                            <h3>Technical Competency</h3>
                            <p>CIGP has strong competency in governance, institution building and public-sector management. Other areas of strength include: federalism, including governance arrangements for all three spheres of government, economic growth and development, and social inclusion. CIGP provides professional services to development agencies, including research, communications and training.</p>

                            <p>Its members bring in significant experience in diverse fields of governance, economy, and management, including capacity building. The proposed trainers for this program have long experience of conducting trainings on various contemporary subjects.</p>

                            <p>CIGP is working with institutions in the public sector, civil society, and the private sectors to promote policy and programme implementation by helping implementing agencies to develop capacity, inclusivity, and resilience. CIGP’s agenda for institutional transformation includes specific arrangements to serve the interest of vulnerable communities.</p>',
                    'services' => [
                        [
                            'image' => 'services/service1.jpg',
                            'icon' => 'service_icons/icon1.svg',
                            'title' => 'Governance',
                            'link' => '/services/education',
                            'description' => '
                  Good governance fosters transparency, accountability, and inclusivity, ensuring sustainable progress.
                  Strong policies and ethical leadership drive societal growth, empowering communities through equitable decision-making.
                 ',
                        ],
                        [
                            'image' => 'services/service2.jpg',
                            'icon' => 'service_icons/icon2.svg',
                            'title' => 'Public Finance and Financial Management',
                            'link' => '/services/healthcare',
                            'description' => '
                  Efficient public finance ensures sustainable economic growth by optimizing resource allocation and fiscal policies. 
                  Transparent budgeting, responsible expenditure, and strategic financial planning.
                  ',
                        ],
                        [
                            'image' => 'services/service3.jpg',
                            'icon' => 'service_icons/icon3.svg',
                            'title' => 'Human Resource Development',
                            'link' => '/services/community',
                            'description' => '
                  Human resource development enhances skills, knowledge, and productivity, fostering a dynamic and competitive workforce.
                  Through training, education, and leadership initiatives, organizations empower individuals for growth.
                   ',
                        ],
                        [
                            'image' => 'services/service3.jpg',
                            'icon' => 'service_icons/icon3.svg',
                            'title' => 'Others',
                            'link' => '/services/community',
                            'description' => '
                  The social sector plays a vital role in community well-being through education, healthcare, and social services.
                   Strengthening policies, fostering inclusivity, and ensuring resource accessibility drive sustainable impact.
                    ',
                        ],
                        [
                            'image' => 'services/service3.jpg',
                            'icon' => 'service_icons/icon3.svg',
                            'title' => 'Social Sector',
                            'link' => '/services/community',
                            'description' => '
                  Various sectors contribute to societal progress through innovation, policy development, and strategic initiatives.
                  Effective governance, resource management, and collaboration drive sustainable growth. 
                  ',
                        ],
                    ],

                    'about_title' => 'We’re Non-Profit Charity & NGO Organization',
                    'about_description' => '
              Founded in August 2020, our organization is dedicated to driving positive change through impactful initiatives. Though newly established, our team comprises seasoned professionals with decades of expertise in social welfare, community development, and global humanitarian efforts. We strive to empower communities, promote sustainable development, and create meaningful change for a better future.
              ',
                    'about_image' => 'about/images/about.jpg',
                    'about_link' => '#',
                ],),
            ],
            [
                'key'   => 'publications',
                'value' => json_encode([
                    'banner_title'     => 'Workshops & Publications',
                    'banner_sub_title' => 'Workshops & Publications',
                    'heading'          => 'Workshops & Publications',
                    'banner_image'     => 'publications/banner/default.jpg',

                    'publications' => [
                        [
                            'image'            => 'publications/images/pub1.jpg',
                            'title'            => 'Capacity Building Workshop on Federal Governance',
                            'description'      => 'This workshop aimed to strengthen local governments by providing practical tools and frameworks for federal governance.',
                            'link'             => '/publications/capacity-building',
                            'slug'             => 'Current Project',
                            'project_category' => 'Governance',
                            'slugs'          => 'gov109'

                        ],
                        [
                            'image'            => 'publications/images/pub2.jpg',
                            'title'            => 'Research Report on Social Inclusion',
                            'description'      => 'An in-depth research publication on promoting inclusive governance practices across Nepal.',
                            'link'             => '/publications/social-inclusion',
                            'slug'             => 'Past Project',
                            'project_category' => 'Governance',
                            'slugs'          => 'gov1'

                        ],
                        [
                            'image'            => 'publications/images/pub3.jpg',
                            'title'            => 'Workshop on Community Resilience',
                            'description'      => 'Interactive workshop with civil society organizations focusing on resilience and capacity building.',
                            'link'             => '/publications/community-resilience',
                            'slug'             => 'Current Project',
                            'project_category' => 'Governance',
                            'slugs'          => 'gov109'

                        ],
                        [
                            'image'            => 'publications/images/pub1.jpg',
                            'title'            => 'Capacity Building Workshop on Federal Governance',
                            'description'      => 'This workshop aimed to strengthen local governments by providing practical tools and frameworks for federal governance.',
                            'link'             => '/publications/capacity-building',
                            'slug'             => 'Current Project',
                            'project_category' => 'Human Resource Development',
                            'slugs'          => 'gov444441'

                        ],
                        [
                            'image'            => 'publications/images/pub2.jpg',
                            'title'            => 'Research Report on Social Inclusion',
                            'description'      => 'An in-depth research publication on promoting inclusive governance practices across Nepal.',
                            'link'             => '/publications/social-inclusion',
                            'slug'             => 'Past Project',
                            'project_category' => 'Social Sector',
                            'slugs'          => 'gov100o'

                        ],
                        [
                            'image'            => 'publications/images/pub3.jpg',
                            'title'            => 'Workshop on Community Resilience',
                            'description'      => 'Interactive workshop with civil society organizations focusing on resilience and capacity building.',
                            'link'             => '/publications/community-resilience',
                            'slug'             => 'Current Project',
                            'project_category' => 'Others',
                            'slugs'          => 'gov1567333'

                        ],
                        [
                            'image'            => 'publications/images/pub2.jpg',
                            'title'            => 'Research Report on Social Inclusion',
                            'description'      => 'An in-depth research publication on promoting inclusive governance practices across Nepal.',
                            'link'             => '/publications/social-inclusion',
                            'slug'             => 'Past Project',
                            'project_category' => 'Social Sector',
                            'slugs'          => 'gov1980980'

                        ],
                        [
                            'image'            => 'publications/images/pub3.jpg',
                            'title'            => 'Workshop on Community Resilience',
                            'description'      => 'Interactive workshop with civil society organizations focusing on resilience and capacity building.',
                            'link'             => '/publications/community-resilience',
                            'slug'             => 'Current Project',
                            'project_category' => 'Others',
                            'slugs'          => 'gov178783333'

                        ],
                    ],
                ], JSON_PRETTY_PRINT),
            ],
            [
                'key'   => 'events',
                'value' => json_encode([
                    'banner_title' => 'Workshops & Events',
                    'heading'      => 'Workshops & Events',
                    'banner_image' => 'events/banner/default.jpg',

                    'events' => [
                        [
                            'image'       => 'events/images/event1.jpg',
                            'title'       => 'Capacity Building Workshop',
                            'description' => 'An interactive workshop designed to strengthen the capacity of local government officials in governance and service delivery.',
                            'link'        => '/events/capacity-building',
                            'date'        => '2025-09-25',
                            'time'        => '10:00',
                            'slug'          => 'gov18'

                        ],
                        [
                            'image'       => 'events/images/event2.jpg',
                            'title'       => 'Annual Governance Forum',
                            'description' => 'A forum bringing together policymakers, practitioners, and researchers to discuss contemporary governance challenges and solutions.',
                            'link'        => '/events/governance-forum',
                            'date'        => '2025-11-05',
                            'time'        => '14:30',
                            'slug'          => 'gov98'

                        ],
                        [
                            'image'       => 'events/images/event3.jpg',
                            'title'       => 'Community Engagement Seminar',
                            'description' => 'This seminar focuses on promoting participatory governance and encouraging inclusive community engagement strategies.',
                            'link'        => '/events/community-engagement',
                            'date'        => '2026-01-15',
                            'time'        => '09:00',
                            'slug'          => 'gov188'

                        ],
                        [
                            'image'       => 'events/images/event3.jpg',
                            'title'       => 'Community Engagement Seminar',
                            'description' => 'This seminar focuses on promoting participatory governance and encouraging inclusive community engagement strategies.',
                            'link'        => '/events/community-engagement',
                            'date'        => '2024-01-15',
                            'time'        => '09:00',
                            'slug'          => 'gov091'

                        ],
                        [
                            'image'       => 'events/images/event3.jpg',
                            'title'       => 'Community Engagement Seminar',
                            'description' => 'This seminar focuses on promoting participatory governance and encouraging inclusive community engagement strategies.',
                            'link'        => '/events/community-engagement',
                            'date'        => '2024-01-15',
                            'time'        => '09:00',
                            'slug'          => 'gov551'

                        ],
                        [
                            'image'       => 'events/images/event3.jpg',
                            'title'       => 'Community Engagement Seminar',
                            'description' => 'This seminar focuses on promoting participatory governance and encouraging inclusive community engagement strategies.',
                            'link'        => '/events/community-engagement',
                            'date'        => '2024-01-15',
                            'time'        => '09:00',
                            'slug'          => 'gov10000'

                        ],

                    ],
                ], JSON_PRETTY_PRINT),
            ],
            [
                'key'   => 'news',
                'value' => json_encode([
                    'banner_title'    => 'Latest News & Updates',
                    'banner_subtitle' => 'Stay informed about our latest initiatives',
                    'banner_image'    => 'news/banner/default.jpg',

                    'articles' => [
                        [
                            'category'      => 'Governance',
                            'title'         => 'Federal Governance Workshop Concludes Successfully',
                            'excerpt'       => 'The workshop brought together officials from across the country to discuss best practices in federal governance.',
                            'date'          => '2025-09-10',
                            'color'         => 'blue',
                            'read_more_link' => '/news/federal-governance-workshop',
                            'image'         => 'news/article1.jpg',
                            'slug'          => 'gov1'
                        ],
                        [
                            'category'      => 'Social Inclusion',
                            'title'         => 'Research on Inclusive Governance Published',
                            'excerpt'       => 'A new research report highlights the importance of inclusive policies and practices in Nepal’s public sector.',
                            'date'          => '2025-08-20',
                            'color'         => 'green',
                            'read_more_link' => '/news/inclusive-governance-report',
                            'image'         => 'news/article2.jpg',
                            'slug'          => 'gov2'

                        ],
                        [
                            'category'      => 'Community Development',
                            'title'         => 'Community Engagement Seminar Held in Lalitpur',
                            'excerpt'       => 'Local communities participated in interactive sessions to enhance engagement and governance practices.',
                            'date'          => '2025-07-15',
                            'color'         => 'red',
                            'read_more_link' => '/news/community-engagement-seminar',
                            'image'         => 'news/article3.jpg',
                            'slug'          => 'gov3'

                        ],
                        [
                            'category'      => 'Governance',
                            'title'         => 'Federal Governance Workshop Concludes Successfully',
                            'excerpt'       => 'The workshop brought together officials from across the country to discuss best practices in federal governance.',
                            'date'          => '2025-09-10',
                            'color'         => 'blue',
                            'read_more_link' => '/news/federal-governance-workshop',
                            'image'         => 'news/article1.jpg',
                            'slug'          => 'gov4'

                        ],
                        [
                            'category'      => 'Social Inclusion',
                            'title'         => 'Research on Inclusive Governance Published',
                            'excerpt'       => 'A new research report highlights the importance of inclusive policies and practices in Nepal’s public sector.',
                            'date'          => '2025-08-20',
                            'color'         => 'green',
                            'read_more_link' => '/news/inclusive-governance-report',
                            'image'         => 'news/article2.jpg',
                            'slug'          => 'gov6'

                        ],
                        [
                            'category'      => 'Community Development',
                            'title'         => 'Community Engagement Seminar Held in Lalitpur',
                            'excerpt'       => 'Local communities participated in interactive sessions to enhance engagement and governance practices.',
                            'date'          => '2025-07-15',
                            'color'         => 'red',
                            'read_more_link' => '/news/community-engagement-seminar',
                            'image'         => 'news/article3.jpg',
                            'slug'          => 'gov7'

                        ],
                        [
                            'category'      => 'Governance',
                            'title'         => 'Federal Governance Workshop Concludes Successfully',
                            'excerpt'       => 'The workshop brought together officials from across the country to discuss best practices in federal governance.',
                            'date'          => '2025-09-10',
                            'color'         => 'blue',
                            'read_more_link' => '/news/federal-governance-workshop',
                            'image'         => 'news/article1.jpg',
                            'slug'          => 'gov8'

                        ],
                        [
                            'category'      => 'Social Inclusion',
                            'title'         => 'Research on Inclusive Governance Published',
                            'excerpt'       => 'A new research report highlights the importance of inclusive policies and practices in Nepal’s public sector.',
                            'date'          => '2025-08-20',
                            'color'         => 'green',
                            'read_more_link' => '/news/inclusive-governance-report',
                            'image'         => 'news/article2.jpg',
                            'slug'          => 'gov19'

                        ],
                        [
                            'category'      => 'Community Development',
                            'title'         => 'Community Engagement Seminar Held in Lalitpur',
                            'excerpt'       => 'Local communities participated in interactive sessions to enhance engagement and governance practices.',
                            'date'          => '2025-07-15',
                            'color'         => 'red',
                            'read_more_link' => '/news/community-engagement-seminar',
                            'image'         => 'news/article3.jpg',
                            'slug'          => 'gov167'

                        ],
                    ],

                    'newsletter_heading' => 'Stay Updated',
                    'newsletter_text'    => 'Subscribe to our newsletter to receive the latest news, events, and publications from CIGP.',
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            ],
            [
                'key' => 'presidents',
                'value' => json_encode([
                    'presidents' => [
                        [
                            'name' => 'Dr. Ram Shrestha',
                            'tenure' => '2001–2003',
                            'start_year' => '2001',
                            'end_year' => '2003',
                            'image' => 'images/presidents/ram.png',
                            'education' => 'PhD in Economics, Tokyo University',
                            'profession' => 'Professor at Tribhuvan University',
                            'achievements' => [
                                ['achievement' => 'Established JUAAN in 2001'],
                                ['achievement' => 'Strengthened ties with Japan Alumni Association'],
                            ],
                            'description' => 'He laid the foundation of JUAAN and inspired many graduates.',
                        ],
                        [
                            'name' => 'Prof. Sita Koirala',
                            'tenure' => '2004–2006',
                            'start_year' => '2004',
                            'end_year' => '2006',
                            'image' => 'images/presidents/sita.png',
                            'education' => 'MSc in Engineering, Kyoto University',
                            'profession' => 'Senior Engineer at Kumo Labs',
                            'achievements' => [
                                ['achievement' => 'Expanded alumni network internationally'],
                                ['achievement' => 'Initiated annual alumni meetups'],
                            ],
                            'description' => 'She played a key role in expanding JUAAN’s reach globally.',
                        ],
                        [
                            'name' => 'Mr. Current President',
                            'tenure' => '2023–Present',
                            'start_year' => '2023',
                            'end_year' => null,
                            'image' => 'images/presidents/current.png',
                            'education' => 'MBA, Osaka University',
                            'profession' => 'CEO at Mandala Agrifresh',
                            'achievements' => [
                                ['achievement' => 'Modernized JUAAN digital presence'],
                                ['achievement' => 'Introduced mentorship programs for young alumni'],
                            ],
                            'description' => 'Currently leading JUAAN with a focus on innovation and alumni engagement.',
                        ],
                    ],
                ])
            ]



        ]);
    }
}
