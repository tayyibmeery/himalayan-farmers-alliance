<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        $now = now();

        // ================= HERO SLIDES =================
        DB::table('hero_slides')->truncate();

        DB::table('hero_slides')->insert([
            [
                'title' => 'Rooted in the Mountains',
                'subtitle' => 'Himalayan Farmers Alliance',
                'content' => 'Growing for the Future.',
                'description' => 'Advancing sustainable agriculture, agribusiness development, farmer empowerment, and responsible value chains across the Himalayan region.',
                'button1_text' => 'Explore Services',
                'button1_link' => '#services',
                'button2_text' => 'Become a Partner',
                'button2_link' => '#contact',
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Sustainable Mountain Agriculture',
                'subtitle' => 'Climate-Smart Farming',
                'content' => 'Building Resilient Agricultural Systems',
                'description' => 'Promoting horticulture, orchard development, protected cultivation, improved farming practices, and efficient use of natural resources.',
                'button1_text' => 'Our Services',
                'button1_link' => '#services',
                'button2_text' => 'Learn More',
                'button2_link' => '#about',
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Livestock & Dairy Development',
                'subtitle' => 'Livestock, Dairy & Poultry',
                'content' => 'Strengthening Rural Livelihoods',
                'description' => 'Supporting improved animal husbandry, livestock management, animal nutrition, dairy development, and sustainable poultry production.',
                'button1_text' => 'Explore Services',
                'button1_link' => '#services',
                'button2_text' => 'Contact Us',
                'button2_link' => '#contact',
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Aquaculture & Fisheries',
                'subtitle' => 'Freshwater Fish Production',
                'content' => 'Developing Sustainable Fish Value Chains',
                'description' => 'Encouraging responsible freshwater aquaculture, improved fish production, post-harvest handling, processing, and market development.',
                'button1_text' => 'Our Services',
                'button1_link' => '#services',
                'button2_text' => 'Contact Us',
                'button2_link' => '#contact',
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Connecting Farmers to Markets',
                'subtitle' => 'Agricultural Value Chains',
                'content' => 'From Farm Production to Market Opportunities',
                'description' => 'Developing market-oriented agricultural systems through farmer organization, aggregation, quality improvement, processing, and market linkages.',
                'button1_text' => 'View Projects',
                'button1_link' => '#projects',
                'button2_text' => 'Partner With Us',
                'button2_link' => '#contact',
                'order' => 5,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= ABOUT =================
        DB::table('about_sections')->truncate();

        DB::table('about_sections')->insert([
            [
                'title' => 'About Himalayan Farmers Alliance',
                'subtitle' => 'Rooted in the Mountains. Growing for the Future.',
                'content' => 'Himalayan Farmers Alliance (HFA) is an agribusiness, consultancy, and agricultural value-chain enterprise based in Gilgit-Baltistan, Pakistan. HFA aims to connect traditional mountain farming knowledge with modern agricultural practices, technical expertise, entrepreneurship, and market opportunities. Our work focuses on strengthening agricultural systems, improving rural livelihoods, encouraging responsible natural resource management, and creating sustainable opportunities for farmers and agribusiness stakeholders.',
                'features' => json_encode([
                    [
                        'icon' => 'leaf',
                        'title' => 'Sustainable Agriculture',
                        'description' => 'Promoting climate-smart farming, horticulture, orchard development, and efficient agricultural practices.',
                    ],
                    [
                        'icon' => 'briefcase',
                        'title' => 'Agricultural Consultancy',
                        'description' => 'Supporting feasibility studies, project planning, technical assessments, and institutional capacity building.',
                    ],
                    [
                        'icon' => 'truck',
                        'title' => 'Value Chain Development',
                        'description' => 'Encouraging aggregation, quality improvement, processing, packaging, and market connections.',
                    ],
                    [
                        'icon' => 'cow',
                        'title' => 'Livestock & Dairy',
                        'description' => 'Supporting improved livestock management, animal nutrition, dairy development, and poultry production.',
                    ],
                    [
                        'icon' => 'fish',
                        'title' => 'Aquaculture',
                        'description' => 'Promoting sustainable freshwater fish production, post-harvest management, and fisheries development.',
                    ],
                    [
                        'icon' => 'users',
                        'title' => 'Farmer Empowerment',
                        'description' => 'Encouraging farmer participation, skills development, women-led enterprises, and youth entrepreneurship.',
                    ],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Our Vision',
                'subtitle' => 'A prosperous and sustainable Himalayan agricultural future.',
                'content' => 'To contribute to a prosperous, climate-resilient, and market-connected Himalayan agricultural economy where farmers are empowered, rural enterprises thrive, natural resources are responsibly managed, and agricultural products achieve greater value in national and international markets.',
                'features' => json_encode([
                    [
                        'icon' => 'check-circle',
                        'title' => 'Prosperous Farmers',
                        'description' => 'Improved livelihood opportunities and stronger rural agricultural enterprises.',
                    ],
                    [
                        'icon' => 'check-circle',
                        'title' => 'Resilient Agriculture',
                        'description' => 'Agricultural systems adapted to mountain environments and changing climatic conditions.',
                    ],
                    [
                        'icon' => 'check-circle',
                        'title' => 'Competitive Markets',
                        'description' => 'Quality mountain products connected with wider markets.',
                    ],
                    [
                        'icon' => 'check-circle',
                        'title' => 'Inclusive Development',
                        'description' => 'Meaningful participation of women, youth, farmers, and rural communities.',
                    ],
                    [
                        'icon' => 'check-circle',
                        'title' => 'Environmental Responsibility',
                        'description' => 'Sustainable management of land, water, forests, and biodiversity.',
                    ],
                    [
                        'icon' => 'check-circle',
                        'title' => 'Agribusiness Innovation',
                        'description' => 'Modern knowledge, technologies, and entrepreneurship in mountain agriculture.',
                    ],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Our Mission',
                'subtitle' => 'Unlocking the agricultural potential of Gilgit-Baltistan.',
                'content' => 'Our mission is to strengthen agriculture and rural enterprise through sustainable production systems, professional consultancy, practical technologies, farmer training, agricultural innovation, and market-oriented value-chain development. We work towards creating opportunities for farmers, cooperatives, businesses, and institutions while promoting responsible use of the Himalayan region’s natural resources.',
                'features' => json_encode([
                    [
                        'icon' => 'users',
                        'title' => 'Farmer-Centered Development',
                        'description' => 'Place farmers and rural communities at the center of agricultural development.',
                    ],
                    [
                        'icon' => 'cloud-sun',
                        'title' => 'Climate-Smart Solutions',
                        'description' => 'Promote farming practices suited to mountain climates and local conditions.',
                    ],
                    [
                        'icon' => 'handshake',
                        'title' => 'Market Integration',
                        'description' => 'Strengthen connections among producers, cooperatives, businesses, and buyers.',
                    ],
                    [
                        'icon' => 'heart',
                        'title' => 'Community Empowerment',
                        'description' => 'Encourage inclusive opportunities for women, youth, and rural entrepreneurs.',
                    ],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Our Core Objectives',
                'subtitle' => 'Creating lasting value across mountain agriculture.',
                'content' => 'HFA works towards improving agricultural productivity, strengthening rural livelihoods, developing competitive value chains, and encouraging sustainable agribusiness investment throughout the Himalayan region.',
                'features' => json_encode([
                    [
                        'icon' => 'sprout',
                        'title' => 'Agricultural Development',
                        'description' => 'Promote modern farming, horticulture, protected cultivation, and improved crop management.',
                    ],
                    [
                        'icon' => 'cow',
                        'title' => 'Livestock Development',
                        'description' => 'Encourage improved breeding, animal health, dairy, and poultry production.',
                    ],
                    [
                        'icon' => 'fish',
                        'title' => 'Fisheries Development',
                        'description' => 'Support freshwater aquaculture, fish production, and processing opportunities.',
                    ],
                    [
                        'icon' => 'trees',
                        'title' => 'Natural Resource Management',
                        'description' => 'Encourage sustainable forestry, soil conservation, and responsible water management.',
                    ],
                    [
                        'icon' => 'graduation-cap',
                        'title' => 'Skills & Capacity Building',
                        'description' => 'Provide knowledge-sharing, training, technical guidance, and entrepreneurship support.',
                    ],
                    [
                        'icon' => 'globe',
                        'title' => 'Market & Value Chain Development',
                        'description' => 'Improve product quality, processing, packaging, supply chains, and market access.',
                    ],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= SERVICES =================
        DB::table('services')->truncate();

        DB::table('services')->insert([
            [
                'title' => 'Agriculture & Horticulture Development',
                'subtitle' => 'Sustainable Mountain Farming',
                'content' => 'Agricultural development services covering crop production, horticulture, orchard establishment and management, tunnel farming, improved agricultural practices, soil health, quality inputs, and efficient irrigation systems.',
                'icon' => 'sprout',
                'link' => '#contact',
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Livestock, Dairy & Poultry Development',
                'subtitle' => 'Improved Animal Production Systems',
                'content' => 'Technical support for livestock and poultry development, animal nutrition, breed improvement, farm management, dairy production, animal health awareness, and hygienic handling of livestock products.',
                'icon' => 'cow',
                'link' => '#contact',
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Aquaculture & Fisheries Development',
                'subtitle' => 'Freshwater Fish Production & Management',
                'content' => 'Support for freshwater aquaculture planning, fish farm development, production management, harvesting practices, post-harvest handling, processing opportunities, and fisheries value-chain development.',
                'icon' => 'fish',
                'link' => '#contact',
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Agricultural, Forestry & Technical Consultancy',
                'subtitle' => 'Professional Advisory & Project Development',
                'content' => 'Consultancy services covering feasibility studies, technical assessments, project planning, agricultural development, sustainable forestry, agro-ecology, institutional strengthening, and capacity-building initiatives.',
                'icon' => 'trees',
                'link' => '#contact',
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Value Chain & Market Development',
                'subtitle' => 'Connecting Producers with Markets',
                'content' => 'Support for farmer mobilization, cooperative development, product aggregation, grading, storage, processing, packaging, supply-chain improvement, and market linkages.',
                'icon' => 'truck',
                'link' => '#contact',
                'order' => 5,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Farmer Empowerment & Rural Entrepreneurship',
                'subtitle' => 'Training, Inclusion & Capacity Building',
                'content' => 'Promoting agricultural skills, farmer awareness, cooperative strengthening, women’s participation, youth entrepreneurship, rural enterprise development, and community-based initiatives.',
                'icon' => 'users',
                'link' => '#contact',
                'order' => 6,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= TEAM / LEADERSHIP =================
        // Only retain the leadership information supplied for HFA.
        // Add other members after confirming their names and biographies.
        DB::table('team_members')->truncate();

        DB::table('team_members')->insert([
            [
                'name' => 'Raza Ul Haq Madani',
                'position' => 'President',
                'bio' => 'An experienced professional with a background in organizational leadership, program management, and community development. His stated professional background includes serving as Provincial President of KFCN, District Program Officer for USAID PRP, and Regional Head at AFAQ. His academic qualifications include M.Sc. Defence & Strategic Studies, M.Ed./B.Ed., and M.A. Arabic & Islamic Studies.',
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= WHY CHOOSE HFA =================
        DB::table('why_us_sections')->truncate();

        DB::table('why_us_sections')->insert([
            [
                'title' => 'Understanding of Mountain Agriculture',
                'content' => 'HFA focuses on agricultural opportunities and challenges in the Himalayan region, recognizing the importance of local knowledge, mountain environments, and climate-sensitive farming systems.',
                'features' => json_encode([
                    [
                        'icon' => 'mountain',
                        'title' => 'Mountain Agriculture Focus',
                        'description' => 'An approach designed around the opportunities and conditions of Himalayan agriculture.',
                    ],
                    [
                        'icon' => 'map-pin',
                        'title' => 'Regional Commitment',
                        'description' => 'A focus on the agricultural development of Gilgit-Baltistan and surrounding mountain communities.',
                    ],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Integrated Agricultural Solutions',
                'content' => 'HFA brings together agricultural development, consultancy, livestock, aquaculture, forestry, value-chain development, and farmer capacity building under an integrated approach.',
                'features' => json_encode([
                    [
                        'icon' => 'layers',
                        'title' => 'Multiple Sectors',
                        'description' => 'Agriculture, horticulture, livestock, fisheries, forestry, and agribusiness.',
                    ],
                    [
                        'icon' => 'briefcase',
                        'title' => 'Technical Consultancy',
                        'description' => 'Planning, assessments, feasibility studies, and development support.',
                    ],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Farmer-Centered Development',
                'content' => 'HFA emphasizes farmer participation, practical knowledge, capacity building, entrepreneurship, and stronger connections between rural producers and agricultural markets.',
                'features' => json_encode([
                    [
                        'icon' => 'users',
                        'title' => 'Farmer Empowerment',
                        'description' => 'Encouraging farmer participation, knowledge, and enterprise development.',
                    ],
                    [
                        'icon' => 'graduation-cap',
                        'title' => 'Skills Development',
                        'description' => 'Promoting training, technical learning, and agricultural innovation.',
                    ],
                    [
                        'icon' => 'heart-handshake',
                        'title' => 'Inclusive Opportunities',
                        'description' => 'Encouraging participation of women, youth, and rural communities.',
                    ],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Sustainable Value Chain Development',
                'content' => 'HFA promotes stronger agricultural value chains through better production practices, product quality, processing, packaging, supply-chain coordination, and market development.',
                'features' => json_encode([
                    [
                        'icon' => 'globe',
                        'title' => 'Market Opportunities',
                        'description' => 'Supporting connections between producers, buyers, and businesses.',
                    ],
                    [
                        'icon' => 'handshake',
                        'title' => 'Strategic Collaboration',
                        'description' => 'Encouraging partnerships among farmers, institutions, and private businesses.',
                    ],
                    [
                        'icon' => 'leaf',
                        'title' => 'Responsible Development',
                        'description' => 'Promoting environmentally responsible and commercially sustainable practices.',
                    ],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= FAQ =================
        DB::table('faqs')->truncate();

        DB::table('faqs')->insert([
            [
                'question' => 'What is Himalayan Farmers Alliance?',
                'answer' => 'Himalayan Farmers Alliance (HFA) is an agribusiness, consultancy, and agricultural value-chain enterprise focused on sustainable agriculture and rural economic development.',
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Where does HFA operate?',
                'answer' => 'HFA is based in Gilgit-Baltistan, Pakistan, with a focus on agricultural development and opportunities in the Himalayan region.',
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Which sectors does HFA focus on?',
                'answer' => 'HFA focuses on agriculture, horticulture, livestock, dairy, poultry, aquaculture, fisheries, forestry, agricultural consultancy, processing, and value-chain development.',
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Does HFA provide agricultural consultancy?',
                'answer' => 'HFA’s consultancy focus includes feasibility studies, agricultural planning, technical assessments, project development, forestry advisory, and capacity building.',
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Does HFA work with farmers and cooperatives?',
                'answer' => 'Yes. Farmer engagement, cooperative development, capacity building, and improved market connections are important parts of HFA’s development approach.',
                'order' => 5,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Does HFA support women and youth?',
                'answer' => 'HFA promotes inclusive agricultural development by encouraging women’s participation, youth entrepreneurship, skills development, and rural enterprise opportunities.',
                'order' => 6,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'What agricultural products and value chains are relevant to HFA?',
                'answer' => 'HFA’s areas of focus include mountain horticulture, agricultural produce, livestock and dairy products, poultry, freshwater fish, and related processing and market-development opportunities.',
                'order' => 7,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Can organizations collaborate with HFA?',
                'answer' => 'HFA welcomes opportunities to explore collaboration with agricultural institutions, government departments, development organizations, universities, cooperatives, investors, and private businesses.',
                'order' => 8,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'How can I request consultancy services?',
                'answer' => 'You can contact HFA through the website contact form or the official email address to discuss your project requirements and consultancy needs.',
                'order' => 9,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'How can I become an HFA partner?',
                'answer' => 'You can contact HFA with information about your organization, proposed collaboration, expertise, and areas of mutual interest.',
                'order' => 10,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= CONTACT =================
        DB::table('contact_sections')->truncate();

        DB::table('contact_sections')->insert([
            [
                'title' => 'Contact Himalayan Farmers Alliance',
                'subtitle' => 'Let’s Grow Together',
                'content' => 'Contact us to discuss agricultural consultancy, farmer development, agribusiness opportunities, partnerships, and value-chain initiatives.',
                'phone' => null,
                'email' => 'info@himalayanfarmersalliance.com',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Agribusiness & Partnerships',
                'subtitle' => 'Building Strategic Collaborations',
                'content' => 'For institutional partnerships, cooperative development, agribusiness collaboration, and investment-related inquiries.',
                'phone' => null,
                'email' => 'info@himalayanfarmersalliance.com',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Technical Consultancy',
                'subtitle' => 'Planning, Advisory & Development',
                'content' => 'For feasibility studies, agricultural assessments, project planning, forestry consultancy, and technical support inquiries.',
                'phone' => null,
                'email' => 'info@himalayanfarmersalliance.com',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Value Chains & Market Development',
                'subtitle' => 'Connecting Producers and Markets',
                'content' => 'For agricultural products, processing opportunities, supply-chain development, and market-linkage inquiries.',
                'phone' => null,
                'email' => 'info@himalayanfarmersalliance.com',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= FOOTER =================
        DB::table('footer_sections')->truncate();

        DB::table('footer_sections')->insert([
            [
                'title' => 'Himalayan Farmers Alliance',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'phone' => null,
                'email' => 'info@himalayanfarmersalliance.com',
                'copyright' => '© ' . date('Y') . ' Himalayan Farmers Alliance. All rights reserved.',
                'newsletter_text' => 'Stay connected with HFA for updates on sustainable agriculture, mountain agribusiness, farmer development, and agricultural opportunities.',
                'service_links' => json_encode([
                    ['title' => 'Agriculture & Horticulture', 'url' => '#services'],
                    ['title' => 'Livestock & Dairy', 'url' => '#services'],
                    ['title' => 'Aquaculture & Fisheries', 'url' => '#services'],
                    ['title' => 'Technical Consultancy', 'url' => '#services'],
                    ['title' => 'Value Chain Development', 'url' => '#services'],
                    ['title' => 'Farmer Empowerment', 'url' => '#services'],
                ]),
                'quick_links' => json_encode([
                    ['title' => 'About Us', 'url' => '#about'],
                    ['title' => 'Our Vision', 'url' => '#about'],
                    ['title' => 'Services', 'url' => '#services'],
                    ['title' => 'Projects', 'url' => '#projects'],
                    ['title' => 'Gallery', 'url' => '#gallery'],
                    ['title' => 'Blog', 'url' => '#blog'],
                    ['title' => 'Contact', 'url' => '#contact'],
                ]),
                'company_links' => json_encode([
                    ['title' => 'Leadership', 'url' => '#team'],
                    ['title' => 'Partners', 'url' => '#partners'],
                    ['title' => 'FAQs', 'url' => '#faq'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= ENGAGEMENT MODELS =================
        DB::table('pricing_plans')->truncate();

        DB::table('pricing_plans')->insert([
            [
                'title' => 'Project-Based Consultancy',
                'section_title' => 'Our Engagement Models',
                'section_content' => 'Flexible engagement opportunities for farmers, cooperatives, businesses, and institutions.',
                'price' => 'Custom',
                'interval' => 'per project',
                'features' => "Feasibility studies\nTechnical assessments\nProject planning\nAgricultural advisory\nCapacity building",
                'button_text' => 'Request Consultation',
                'button_link' => '#contact',
                'featured' => true,
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Ongoing Technical Advisory',
                'section_title' => 'Our Engagement Models',
                'section_content' => 'Continued technical support based on organizational and project requirements.',
                'price' => 'Custom',
                'interval' => 'per agreement',
                'features' => "Technical guidance\nAgricultural planning\nProgress reviews\nCapacity development\nAdvisory support",
                'button_text' => 'Contact Us',
                'button_link' => '#contact',
                'featured' => false,
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Value Chain Development',
                'section_title' => 'Our Engagement Models',
                'section_content' => 'Support for strengthening agricultural supply chains and market-oriented enterprises.',
                'price' => 'Custom',
                'interval' => 'per project',
                'features' => "Farmer mobilization\nCooperative development\nProduct quality improvement\nProcessing and packaging\nMarket linkages",
                'button_text' => 'Discuss Partnership',
                'button_link' => '#contact',
                'featured' => false,
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Institutional & Development Partnerships',
                'section_title' => 'Our Engagement Models',
                'section_content' => 'Collaboration opportunities for institutions, development organizations, and private-sector stakeholders.',
                'price' => 'Custom',
                'interval' => 'per engagement',
                'features' => "Joint project development\nAgricultural initiatives\nTraining and capacity building\nTechnical collaboration\nRural enterprise development",
                'button_text' => 'Become a Partner',
                'button_link' => '#contact',
                'featured' => false,
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= TESTIMONIALS =================
        // No fabricated testimonials. Add genuine, approved feedback
        // from actual HFA clients and partners before publishing.
        DB::table('testimonials')->truncate();

        // ================= BLOG POSTS =================
        DB::table('blog_comments')->delete();
        DB::table('blog_posts')->truncate();

        DB::table('blog_posts')->insert([
            [
                'title' => 'Climate-Smart Agriculture in Gilgit-Baltistan',
                'slug' => 'climate-smart-agriculture-gilgit-baltistan',
                'excerpt' => 'Exploring sustainable agricultural practices for mountain environments.',
                'content' => "Mountain agriculture operates under distinctive climatic, geographical, and seasonal conditions. Sustainable farming practices can help agricultural communities respond to these challenges.\n\nClimate-smart approaches include improved crop management, protected cultivation, efficient irrigation, soil conservation, and appropriate crop selection.\n\nStrengthening farmer knowledge and access to practical agricultural solutions can contribute to more resilient production systems.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Developing Mountain Horticulture Value Chains',
                'slug' => 'developing-mountain-horticulture-value-chains',
                'excerpt' => 'Why quality, handling, processing, and market connections matter for mountain produce.',
                'content' => "Mountain regions have opportunities to develop horticultural products through improved production, post-harvest management, and market-oriented planning.\n\nQuality grading, careful handling, suitable storage, processing, and packaging can help preserve product value.\n\nStrong connections between farmers, cooperatives, processors, and buyers are important for building competitive agricultural value chains.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Sustainable Freshwater Aquaculture',
                'slug' => 'sustainable-freshwater-aquaculture',
                'excerpt' => 'Understanding opportunities for responsible freshwater fish production in mountain regions.',
                'content' => "Freshwater aquaculture can contribute to rural economic opportunities when developed with appropriate planning and responsible resource management.\n\nFarm design, water quality, fish health, feed management, harvesting, and post-harvest handling are important elements of sustainable production.\n\nProcessing, storage, and market development can further strengthen fisheries value chains.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Improving Livestock and Dairy Production',
                'slug' => 'improving-livestock-and-dairy-production',
                'excerpt' => 'The importance of animal nutrition, health, and improved livestock management.',
                'content' => "Livestock plays an important role in rural livelihoods and agricultural systems.\n\nBetter feeding practices, animal health management, breeding decisions, housing, and hygiene can contribute to improved livestock productivity.\n\nKnowledge sharing and access to suitable technical support are important for sustainable livestock and dairy development.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Strengthening Farmers Through Value Chains',
                'slug' => 'strengthening-farmers-through-value-chains',
                'excerpt' => 'Building stronger connections between agricultural producers and markets.',
                'content' => "Agricultural value chains connect production with storage, processing, transportation, and markets.\n\nFarmer organization, cooperative development, product aggregation, quality standards, and reliable market information can improve the way agricultural products reach consumers.\n\nA coordinated value-chain approach can create opportunities for farmers, rural businesses, and other stakeholders.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 5,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= GALLERY ITEMS =================
        DB::table('gallery_items')->truncate();

        $gallery = [
            ['Mountain Agriculture', 'Sustainable agricultural practices in Himalayan environments.', 'agriculture', 'Gilgit-Baltistan'],
            ['Horticulture & Orchards', 'Mountain fruit production and orchard management.', 'agriculture', 'Gilgit-Baltistan'],
            ['Tunnel Farming', 'Protected cultivation and improved crop production.', 'agriculture', 'Gilgit-Baltistan'],
            ['Water-Efficient Irrigation', 'Efficient water management for agricultural production.', 'agriculture', 'Gilgit-Baltistan'],
            ['Livestock Development', 'Improved livestock production and animal management.', 'livestock', 'Gilgit-Baltistan'],
            ['Dairy Production', 'Dairy farming and rural livestock enterprises.', 'livestock', 'Gilgit-Baltistan'],
            ['Freshwater Aquaculture', 'Freshwater fish production and fisheries development.', 'aquaculture', 'Gilgit-Baltistan'],
            ['Food Processing & Packaging', 'Post-harvest handling and agricultural product value addition.', 'processing', 'Gilgit-Baltistan'],
            ['Forestry & Natural Resources', 'Sustainable forestry and responsible natural resource management.', 'forestry', 'Gilgit-Baltistan'],
            ['Farmer Training & Capacity Building', 'Knowledge sharing and agricultural skills development.', 'training', 'Gilgit-Baltistan'],
        ];

        foreach ($gallery as $i => $g) {
            DB::table('gallery_items')->insert([
                'title' => $g[0],
                'description' => $g[1],
                'category' => $g[2],
                'location' => $g[3],
                'order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // ================= PROJECTS =================
        // These are proposed focus areas, not claims of completed projects.
        DB::table('projects')->truncate();

        $projects = [
            [
                'title' => 'Climate-Smart Mountain Agriculture',
                'excerpt' => 'Promoting improved farming practices and resilient agricultural production.',
                'content' => "## Overview\nA proposed development focus on sustainable agricultural practices adapted to mountain environments.\n\n## Key Areas\n- Climate-adapted crop management\n- Protected cultivation\n- Soil health improvement\n- Efficient irrigation\n- Farmer capacity building\n\n## Intended Outcomes\nMore resilient farming systems and improved agricultural opportunities.",
                'sector' => 'Agriculture',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Development Focus',
                'partners' => 'Potential collaboration with farmers, cooperatives, and agricultural institutions.',
                'highlights' => ['Climate-smart farming', 'Protected cultivation', 'Soil and water management'],
                'outcomes' => ['Improved farming practices', 'More resilient production', 'Stronger farmer knowledge'],
                'featured' => true,
            ],
            [
                'title' => 'Mountain Horticulture & Orchard Development',
                'excerpt' => 'Strengthening orchard management, fruit quality, and horticultural value chains.',
                'content' => "## Overview\nA development focus on improving mountain horticulture and orchard-based agricultural opportunities.\n\n## Key Areas\n- Orchard management\n- Improved production practices\n- Soil health\n- Post-harvest handling\n- Product quality and marketing\n\n## Intended Outcomes\nImproved product quality and stronger market opportunities for horticultural producers.",
                'sector' => 'Horticulture',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Development Focus',
                'partners' => 'Potential collaboration with farmers, cooperatives, and agribusiness stakeholders.',
                'highlights' => ['Orchard management', 'Fruit quality improvement', 'Post-harvest practices'],
                'outcomes' => ['Improved product quality', 'Reduced post-harvest losses', 'Better market opportunities'],
                'featured' => true,
            ],
            [
                'title' => 'Agricultural Processing & Value Chains',
                'excerpt' => 'Encouraging product quality, processing, packaging, and market connections.',
                'content' => "## Overview\nA development focus on strengthening agricultural value chains from production to market.\n\n## Key Areas\n- Product aggregation\n- Quality grading\n- Storage and handling\n- Processing and packaging\n- Market development\n\n## Intended Outcomes\nStronger market connections and greater value addition for agricultural products.",
                'sector' => 'Value Chains',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Development Focus',
                'partners' => 'Potential collaboration with producers, processors, buyers, and private businesses.',
                'highlights' => ['Product aggregation', 'Processing and packaging', 'Market linkages'],
                'outcomes' => ['Improved product handling', 'Value addition opportunities', 'Stronger supply chains'],
                'featured' => true,
            ],
            [
                'title' => 'Sustainable Freshwater Aquaculture',
                'excerpt' => 'Supporting responsible fish production and fisheries value-chain opportunities.',
                'content' => "## Overview\nA development focus on freshwater aquaculture and responsible fisheries development.\n\n## Key Areas\n- Aquaculture planning\n- Fish farm management\n- Water quality awareness\n- Harvesting and handling\n- Processing and marketing\n\n## Intended Outcomes\nImproved knowledge, responsible production, and stronger fisheries opportunities.",
                'sector' => 'Aquaculture',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Development Focus',
                'partners' => 'Potential collaboration with fish producers, technical institutions, and buyers.',
                'highlights' => ['Aquaculture planning', 'Fish farm management', 'Post-harvest handling'],
                'outcomes' => ['Improved production practices', 'Better product handling', 'New enterprise opportunities'],
                'featured' => false,
            ],
            [
                'title' => 'Livestock & Dairy Development',
                'excerpt' => 'Promoting improved animal husbandry, nutrition, and rural livestock enterprises.',
                'content' => "## Overview\nA development focus on sustainable livestock, dairy, and poultry production.\n\n## Key Areas\n- Livestock management\n- Animal nutrition\n- Breed improvement awareness\n- Animal health management\n- Dairy and poultry development\n\n## Intended Outcomes\nImproved livestock practices and stronger rural enterprise opportunities.",
                'sector' => 'Livestock',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Development Focus',
                'partners' => 'Potential collaboration with farmers, livestock specialists, and private businesses.',
                'highlights' => ['Animal nutrition', 'Livestock management', 'Dairy and poultry development'],
                'outcomes' => ['Improved animal husbandry', 'Better production practices', 'Stronger rural livelihoods'],
                'featured' => false,
            ],
        ];

        foreach ($projects as $i => $p) {
            DB::table('projects')->insert([
                'title' => $p['title'],
                'slug' => Str::slug($p['title']),
                'excerpt' => $p['excerpt'],
                'content' => $p['content'],
                'sector' => $p['sector'],
                'location' => $p['location'],
                'status_label' => $p['status_label'],
                'partners' => $p['partners'],
                'highlights' => json_encode($p['highlights']),
                'outcomes' => json_encode($p['outcomes']),
                'gallery' => json_encode([]),
                'order' => $i + 1,
                'featured' => $p['featured'],
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
