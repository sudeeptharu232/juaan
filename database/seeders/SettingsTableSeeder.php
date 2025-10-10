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
                'key' => 'logo_text',
                'value' => 'सदस्यहरूको सशक्तिकरण र समुदायहरूको समृध्दी - नेपाल जापान सम्बन्धहरूमा मजबुती'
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
                'key' => 'registration',
                'value' => json_encode([
                    'title' => 'Register For Membership',
                    'note' => '<p><b>Note: Old members those who already paid the membership fee, does not need to go through the payment process</b>
                    but the new members those are not associated before should pay the membership fee as advised in the following screen.</p><p>I hereby wish to apply for the Japanese Universities Alumni Association, Nepal (JUAAN).

</p>',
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
                'key' => 'announcements',
                'value' => json_encode([
                    'hero_title' => 'Latest News & Announcements',
                    'hero_subtitle' => 'Stay updated with our recent activities, events, and updates.',
                    'announcements' => [
                        [
                            'title' => 'Annual General Meeting 2025',
                            'subtitle' => 'Join us for the yearly meeting to discuss organizational progress and goals.',
                            'image' => 'images/announcements/agm2025.jpg',
                            'date' => '2025-03-15',
                            'from_time' => '10:00',
                            'to_time' => '14:00',
                            'slug' => 'annual-general-meeting-2025',
                            'location' => 'Kathmandu Marriott Hotel, Nepal',
                            'description' => 'The Annual General Meeting (AGM) 2025 will bring together members to review the past year’s achievements, discuss future strategies, and elect new executive members.',
                            'read_more_link' => '#',
                        ],
                        [
                            'title' => 'Scholarship Application Open 2025',
                            'subtitle' => 'Apply now for academic scholarships available to outstanding students.',
                            'image' => 'images/announcements/scholarship2025.jpg',
                            'date' => '2025-05-01',
                            'from_time' => '00:00',
                            'to_time' => '23:59',
                            'slug' => 'scholarship-application-2025',
                            'location' => 'Online Application Portal',
                            'description' => 'We are pleased to announce the opening of scholarship applications for 2025. Eligible candidates can apply through the online portal before the deadline.',
                            'read_more_link' => '#',
                        ],
                        [
                            'title' => 'Community Outreach Program',
                            'subtitle' => 'Empowering local communities through skill-based training and engagement.',
                            'image' => 'images/announcements/outreach.jpg',
                            'date' => '2025-08-10',
                            'from_time' => '09:00',
                            'to_time' => '16:00',
                            'slug' => 'community-outreach-program-2025',
                            'location' => 'Pokhara, Nepal',
                            'description' => 'A full-day outreach program designed to strengthen community collaboration through education and empowerment initiatives.',
                            'read_more_link' => '#',
                        ],
                    ],
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ],
            [
                'key' => 'gallery',
                'value' => json_encode([
                    'title' => 'Our Gallery',
                    'images' => [
                        [
                            'image' => 'images/gallery/event1.jpg',
                            'alt' => 'Annual General Meeting 2025',
                            'caption' => 'A moment captured during the 2025 Annual General Meeting in Kathmandu.',
                        ],
                        [
                            'image' => 'images/gallery/scholarship.jpg',
                            'alt' => 'Scholarship Award Ceremony',
                            'caption' => 'Celebrating the success of scholarship recipients during the award ceremony.',
                        ],
                        [
                            'image' => 'images/gallery/community.jpg',
                            'alt' => 'Community Outreach Program',
                            'caption' => 'Volunteers participating in a local community outreach event.',
                        ],
                        [
                            'image' => 'images/gallery/team.jpg',
                            'alt' => 'Executive Committee Team',
                            'caption' => 'The dedicated members of our Executive Committee at the 2025 orientation program.',
                        ],
                    ],
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ],
            [
                'key' => 'benefits',
                'value' => json_encode([
                    'section_title' => 'Exclusive Benefits for JUAAN Members',
                    'section_description' => 'As a valued member of the Japanese Universities Alumni Association Nepal (JUAAN), enjoy exclusive discounts and special offers from our trusted partner companies.',

                    'benefits' => [
                        [
                            'logo' => 'benefits/logos/hotel-yak.png',
                            'company_name' => 'Hotel Yak & Yeti',
                            'company_type' => 'Hospitality',
                            'benefit_title' => '15% Discount on Dining and Stay',
                            'benefit_details' => 'Enjoy 15% off on all room bookings and in-house dining for JUAAN members upon showing a valid membership card.',
                            'code_label' => 'Promo Code:',
                            'code_value' => 'JUAAN15',
                        ],
                        [
                            'logo' => 'benefits/logos/nepal-airlines.png',
                            'company_name' => 'Nepal Airlines',
                            'company_type' => 'Travel & Transport',
                            'benefit_title' => '10% Discount on International Flights',
                            'benefit_details' => 'Get 10% off base fare on all international routes booked directly from Nepal Airlines offices.',
                            'code_label' => 'Promo Code:',
                            'code_value' => 'FLYJUAAN10',
                        ],
                        [
                            'logo' => 'benefits/logos/bhatbhateni.png',
                            'company_name' => 'Bhatbhateni Supermarket',
                            'company_type' => 'Retail',
                            'benefit_title' => 'Exclusive Member Offers',
                            'benefit_details' => 'Get seasonal offers and reward points multipliers on purchases with your JUAAN membership.',
                            'code_label' => 'Membership ID:',
                            'code_value' => 'JUAAN2025',
                        ],
                    ],

                    'second_title' => 'How to Use Your Benefits',
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => 'Verify Your Membership',
                            'description' => 'Ensure your JUAAN membership is active. You can verify through the member portal or by presenting your ID card.',
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Choose a Partner Company',
                            'description' => 'Select from our list of verified partner companies offering discounts and benefits.',
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Use Your Promo Code',
                            'description' => 'Show your JUAAN ID or apply the promo code during purchase or booking to enjoy discounts.',
                        ],
                    ],
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ],
            [
                'key' => 'executive_members',
                'value' => json_encode([
                    'title' => 'Our Executive Members',
                    'subtitle' => 'Meet the dedicated team leading JUAAN',
                    'members' => [
                        [
                            'name' => 'Dr. Rameshwar Pokharel',
                            'designation' => 'President',
                            'image' => 'executives/Rameshwar-tharu.jpg',
                            'email' => 'Rameshwar@example.com',
                            'phone' => '+977-9841234567',
                            'location' => 'Kathmandu, Nepal',
                            'term_start' => '2019-01-01',
                            'term_end' => '2020-12-31',
                            'organization' => 'Cedar Gate Services',
                            'education' => 'BSc in Computer Science',
                            'experience' => '5 years in Software Engineering',
                            'specialization' => 'Backend Development',
                            'description' => 'Rameshwar has been leading JUAAN with great vision and dedication.',
                            'responsibilities' => [
                                ['responsibility' => 'Oversee operations of JUAAN'],
                                ['responsibility' => 'Manage strategic partnerships'],
                                ['responsibility' => 'Lead executive meetings'],
                            ],
                        ],
                        [
                            'name' => 'Prof. Dr. Rohit Pokharel',
                            'designation' => 'Vice President',
                            'image' => 'executives/Rohit-subedi.jpg',
                            'email' => 'Rohit@example.com',
                            'phone' => '+977-9847654321',
                            'location' => 'Lalitpur, Nepal',
                            'term_start' => '2025-01-01',
                            'term_end' => '2026-12-31',
                            'organization' => 'Tech Solutions Pvt Ltd',
                            'education' => 'MBA in Management',
                            'experience' => '7 years in Corporate Strategy',
                            'specialization' => 'Project Management',
                            'description' => 'Rohit is instrumental in guiding the executive team towards success.',
                            'responsibilities' => [
                                ['responsibility' => 'Assist the President in decision-making'],
                                ['responsibility' => 'Coordinate member programs'],
                                ['responsibility' => 'Ensure smooth workflow across teams'],
                            ],
                        ],
                        [
                            'name' => 'Dr. Prem Prasad Paudel',
                            'designation' => 'Vice President',
                            'image' => 'executives/Prem-subedi.jpg',
                            'email' => 'Prem@example.com',
                            'phone' => '+977-9847654321',
                            'location' => 'Lalitpur, Nepal',
                            'term_start' => '2025-01-01',
                            'term_end' => '2026-12-31',
                            'organization' => 'Tech Solutions Pvt Ltd',
                            'education' => 'MBA in Management',
                            'experience' => '7 years in Corporate Strategy',
                            'specialization' => 'Project Management',
                            'description' => 'Prem is instrumental in guiding the executive team towards success.',
                            'responsibilities' => [
                                ['responsibility' => 'Assist the President in decision-making'],
                                ['responsibility' => 'Coordinate member programs'],
                                ['responsibility' => 'Ensure smooth workflow across teams'],
                            ],
                        ],
                    ],
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ],

            [
                'key' => 'presidents',
                'value' => json_encode([
                    'title' => 'JUAAN Presidents',
                    'subtitle' => 'Our esteemed leaders over the years',
                    'presidents' => [
                        [
                            'slug' => 'dr-sunil-babu-shrestha',
                            'name' => 'Dr. Sunil Babu Shrestha',
                            'image' => 'images/presidents/sunil-babu-shrestha.png',
                            'education' => 'Doctor of Engineering, Environmental Development Engineering, Osaka Sangyo University, Osaka, Japan.',
                            'profession' => [
                                "Past affiliations:",
                                "• National Project Development Expert (NPDE) & Project Development Officer (PDO), Public Private Partnership for Urban Environment (PPPUE/ UNDP-GoN), 2005-2009",
                                "• Member, National Planning Commission (NPC), 2009, 2015-2018",
                                "• Vice-Chancellor, Nepal Academy of Science and Technology (NAST), 2019-20"
                            ],
                            'start_year' => 2023,
                            'end_year' => 2025,
                            'achievements' => [
                                ['achievement' => "Established JUAAN's foundational constitution and organizational structure"],
                                ['achievement' => "Created the first formal network of Japanese university alumni in Nepal"],
                                ['achievement' => "Initiated scholarship programs for Nepali students to study in Japan"],
                                ['achievement' => "Established partnerships with major Japanese universities and institutions"],
                                ['achievement' => "Launched the first Nepal-Japan educational exchange programs"],
                            ],
                            'description' => "Founding President who established JUAAN's foundational structure and vision for Nepal-Japan educational cooperation.\n\nDr. Bishnu Prasad Lamichhane served as the founding President of JUAAN from 1998 to 2001, playing a pivotal role in establishing the organization's foundational structure and vision. As a distinguished engineer with a Ph.D. from Tokyo Institute of Technology, he brought extensive expertise in infrastructure development and project management.\n\nDuring his tenure as Director General of the Department of Roads, Dr. Lamichhane was instrumental in modernizing Nepal's transportation infrastructure. His leadership at JUAAN focused on creating strong institutional frameworks and establishing meaningful partnerships between Nepali and Japanese educational institutions.\n\nHis vision for JUAAN emphasized the importance of knowledge transfer, cultural exchange, and professional development opportunities for Nepali students and professionals. Under his leadership, JUAAN established its core mission of strengthening Nepal-Japan relations through education and professional collaboration."
                        ],
                        [
                            'slug' => 'dr-prabin-shrestha',
                            'name' => 'Dr. Prabin Shrestha',
                            'image' => 'images/presidents/prabin-shrestha.png',
                            'education' => 'Ph.D. in Medical Sciences, University of Tokyo (1992)',
                            'profession' => 'Former Vice-Chancellor, Tribhuvan University',
                            'start_year' => 2021,
                            'end_year' => 2023,
                            'achievements' => [
                                ['achievement' => "Expanded JUAAN membership from 50 to over 150 active members"],
                                ['achievement' => "Established medical research collaboration programs with Japanese universities"],
                                ['achievement' => "Created the JUAAN Research Grant Program for young researchers"],
                                ['achievement' => "Organized the first Nepal-Japan Medical Conference in Kathmandu"],
                                ['achievement' => "Developed sustainable funding mechanisms for educational programs"],
                            ],
                            'description' => "Expanded JUAAN's academic programs and strengthened research collaborations between Nepal and Japan.\n\nProf. Dr. Ram Kantha Makaju Shrestha served as JUAAN's second President from 2001 to 2004, bringing his extensive academic leadership and medical expertise to the organization. With a Ph.D. in Medical Sciences from the University of Tokyo, he significantly expanded JUAAN's academic programs and research initiatives.\n\nAs the former Vice-Chancellor of Tribhuvan University, Prof. Shrestha understood the importance of international academic collaboration. His presidency focused on strengthening research partnerships between Nepali and Japanese institutions, particularly in the fields of medicine, public health, and medical education.\n\nUnder his leadership, JUAAN established several key research collaboration programs and expanded its membership base significantly. He was instrumental in creating sustainable funding mechanisms for student exchange programs and research grants."
                        ],
                        [
                            'slug' => 'dr-prem-prasad-paudel',
                            'name' => 'Dr. Prem Prasad Paudel',
                            'image' => 'images/presidents/prem-prasad-paudel.png',
                            'education' => 'Ph.D. in Agricultural Sciences, Kyoto University (1989)',
                            'profession' => 'Former Secretary, Ministry of Agriculture',
                            'start_year' => 2019,
                            'end_year' => 2021,
                            'achievements' => [
                                ['achievement' => "Launched the Nepal-Japan Agricultural Technology Transfer Program"],
                                ['achievement' => "Established 5 agricultural demonstration farms across Nepal"],
                                ['achievement' => "Created farmer training programs benefiting over 1,000 rural families"],
                                ['achievement' => "Secured funding for rural irrigation and farming equipment projects"],
                                ['achievement' => "Organized annual agricultural technology seminars and workshops"],
                            ],
                            'description' => "Focused on agricultural development and rural technology transfer programs between Nepal and Japan.\n\nDr. Prem Prasad Paudel served as JUAAN's third President from 2019 to 2021, bringing his expertise in agricultural sciences and rural development. With a Ph.D. from Kyoto University, he focused on leveraging Japanese agricultural technologies and practices to address Nepal's food security challenges.\n\nAs the former Secretary of the Ministry of Agriculture, Dr. Paudel had deep understanding of Nepal's agricultural sector and its development needs. His presidency emphasized practical applications of Japanese agricultural innovations in the Nepali context, particularly in sustainable farming practices and rural technology transfer.\n\nUnder his leadership, JUAAN established several agricultural demonstration projects and farmer training programs. He was particularly successful in creating partnerships with Japanese agricultural research institutions and securing funding for rural development initiatives."
                        ],
                        [
                            'slug' => 'prof-dr-rohit-pokharel',
                            'name' => 'Prof. Dr. Rohit Pokharel',
                            'image' => 'images/presidents/rohit-pokharel.png',
                            'education' => 'Ph.D. in Environmental Sciences, Hokkaido University (1994)',
                            'profession' => 'Former Director, Department of Environment',
                            'start_year' => 2015,
                            'end_year' => 2017,
                            'achievements' => [
                                ['achievement' => "Established the Nepal-Japan Environmental Research Consortium"],
                                ['achievement' => "Launched climate change adaptation projects in 3 districts"],
                                ['achievement' => "Created environmental monitoring programs in collaboration with Japanese institutions"],
                                ['achievement' => "Organized the first Nepal-Japan Environmental Conference"],
                                ['achievement' => "Secured funding for renewable energy demonstration projects"],
                            ],
                            'description' => "Pioneered environmental conservation programs and climate change research initiatives.\n\nProf. Dr. Rohit Pokharel served as JUAAN's fourth President from 2015 to 2017, bringing his expertise in environmental sciences and conservation. With a Ph.D. from Hokkaido University, he pioneered JUAAN's involvement in environmental conservation and climate change research.\n\nAs the former Director of the Department of Environment, Prof. Pokharel understood the critical environmental challenges facing Nepal. His presidency focused on leveraging Japanese expertise in environmental technology and conservation practices to address Nepal's environmental concerns.\n\nUnder his leadership, JUAAN established several environmental research programs and conservation initiatives. He was instrumental in creating partnerships with Japanese environmental organizations and securing funding for climate change adaptation projects in Nepal."
                        ],
                        [
                            'slug' => 'dr-rameshwar-pokharel',
                            'name' => 'Dr. Rameshwar Pokharel',
                            'image' => 'images/presidents/rameshwar-pokharel.png',
                            'education' => 'Ph.D. in Economics, Waseda University (1996)',
                            'profession' => 'Former Joint Secretary, Ministry of Finance',
                            'start_year' => 2011,
                            'end_year' => 2013,
                            'achievements' => [
                                ['achievement' => "Established the Nepal-Japan Business Development Program"],
                                ['achievement' => "Created entrepreneurship training programs for young professionals"],
                                ['achievement' => "Organized annual Nepal-Japan Trade and Investment Seminars"],
                                ['achievement' => "Facilitated business partnerships between Nepali and Japanese companies"],
                                ['achievement' => "Launched the JUAAN Business Incubation Center"],
                            ],
                            'description' => "Strengthened economic cooperation and established business development programs.\n\nDr. Rameshwar Pokharel served as JUAAN's fifth President from 2015 to 2017, bringing his expertise in economics and public policy. With a Ph.D. from Waseda University, he focused on strengthening economic cooperation and business development programs between Nepal and Japan.\n\nAs the former Joint Secretary of the Ministry of Finance, Dr. Pokharel had extensive experience in economic policy and international cooperation. His presidency emphasized creating opportunities for Nepali businesses to learn from Japanese business practices and establishing trade promotion initiatives.\n\nUnder his leadership, JUAAN expanded its focus beyond education to include economic cooperation and business development. He was successful in creating partnerships with Japanese business organizations and establishing programs for entrepreneurship development."
                        ],
                        [
                            'slug' => 'keshab-shrestha',
                            'name' => 'Keshab Shrestha',
                            'image' => 'images/presidents/keshab-shrestha.png',
                            'education' => 'Ph.D. in Information Technology, University of Tokyo (1998)',
                            'profession' => 'Former Director, Department of Information Technology',
                            'start_year' => 2009,
                            'end_year' => 2011,
                            'achievements' => [
                                ['achievement' => "Launched JUAAN's first official website and online member portal"],
                                ['achievement' => "Established digital archives of JUAAN's history and activities"],
                                ['achievement' => "Created online platforms for virtual events and webinars"],
                                ['achievement' => "Developed the comprehensive JUAAN Alumni Database"],
                                ['achievement' => "Introduced digital membership services and online payments"],
                            ],
                            'description' => "Modernized JUAAN's operations and established digital platforms for member engagement.\n\nKeshab Shrestha served as JUAAN's sixth President from 2009 to 2011, bringing his expertise in information technology and digital transformation. With a Ph.D. from the University of Tokyo, he focused on modernizing JUAAN's operations and establishing digital platforms for better member engagement.\n\nAs the former Director of the Department of Information Technology, Dr. Shrestha understood the importance of technology in organizational development. His presidency emphasized leveraging digital technologies to improve JUAAN's services and expand its reach to alumni across Nepal and Japan.\n\nUnder his leadership, JUAAN underwent significant digital transformation, including the development of online platforms for member services, digital archives, and virtual events. He was instrumental in creating JUAAN's first comprehensive database of Japanese university alumni in Nepal."
                        ],
                        [
                            'slug' => 'bal-parajuli',
                            'name' => 'Bal Parajuli',
                            'image' => 'images/presidents/bal-parajuli.png',
                            'education' => 'Ph.D. in Civil Engineering, Kyoto University (1993)',
                            'profession' => 'Former Chief Engineer, Department of Urban Development',
                            'start_year' => 2007,
                            'end_year' => 2009,
                            'achievements' => [
                                ['achievement' => "Led JUAAN's post-earthquake reconstruction support programs"],
                                ['achievement' => "Established partnerships with Japanese disaster management organizations"],
                                ['achievement' => "Created technical training programs for earthquake-resistant construction"],
                                ['achievement' => "Facilitated Japanese technical assistance for infrastructure projects"],
                                ['achievement' => "Organized disaster preparedness and management workshops"],
                            ],
                            'description' => "Led post-earthquake reconstruction efforts and infrastructure development programs.\n\nBal Parajuli served as JUAAN's seventh President from 2007 to 2009, during a critical period following Nepal's devastating earthquakes. With a Ph.D. in Civil Engineering from Kyoto University, he led JUAAN's efforts in post-earthquake reconstruction and infrastructure development programs.\n\nAs the former Chief Engineer of the Department of Urban Development, Bal Parajuli had extensive experience in urban planning and infrastructure development. His presidency focused on leveraging Japanese expertise in earthquake-resistant construction and disaster management to support Nepal's reconstruction efforts.\n\nUnder his leadership, JUAAN played a significant role in post-earthquake reconstruction activities, providing technical expertise and facilitating partnerships with Japanese organizations involved in disaster recovery and infrastructure development."
                        ],
                        [
                            'slug' => 'harendra-b-barua',
                            'name' => 'Harendra B Barua',
                            'image' => 'images/presidents/harendra-barua.png',
                            'education' => 'Ph.D. in Mechanical Engineering, Tohoku University (2001)',
                            'profession' => 'Former Director, Alternative Energy Promotion Centre',
                            'start_year' => 1995,
                            'end_year' => 2001,
                            'achievements' => [
                                ['achievement' => "Established the Nepal-Japan Renewable Energy Partnership Program"],
                                ['achievement' => "Created solar energy training programs for rural communities"],
                                ['achievement' => "Facilitated technology transfer for micro-hydro power projects"],
                                ['achievement' => "Organized annual clean energy technology seminars"],
                                ['achievement' => "Secured funding for renewable energy demonstration projects in 10 districts"],
                            ],
                            'description' => "Promoted renewable energy initiatives and sustainable development programs.\n\nHarendra B Barua served as JUAAN's eighth President from 1995 to 2001, bringing his expertise in mechanical engineering and renewable energy. With a Ph.D. from Tohoku University, he focused on promoting renewable energy initiatives and sustainable development programs.\n\nAs the former Director of the Alternative Energy Promotion Centre, Harendra B Barua had extensive experience in renewable energy development and promotion. His presidency emphasized leveraging Japanese expertise in clean energy technologies to support Nepal's sustainable development goals.\n\nUnder his leadership, JUAAN established several renewable energy demonstration projects and training programs. He was instrumental in creating partnerships with Japanese clean energy companies and research institutions, facilitating technology transfer and capacity building in the renewable energy sector."
                        ],
                    ],
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ],
            ['key' => 'alumni',
            
                'value' => json_encode([
                    'title' => 'Our Alumni Network',
                    'subtitle' => 'Connect with our distinguished alumni community from Japanese universities.',
                ])
            ]

        ]);
    }
}
