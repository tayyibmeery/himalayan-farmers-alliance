<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Disable FK checks for the whole seeder — allows truncating tables that
        //    are referenced by foreign keys (e.g. blog_posts ← blog_comments)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        $now = now();

        // ================= HERO SLIDES (5) =================
        DB::table('hero_slides')->truncate();
        DB::table('hero_slides')->insert([
            [
                'title' => 'Rooted in the Mountains. Growing for the Future.',
                'subtitle' => 'Himalayan Farmers Alliance',
                'content' => 'Integrated, field-tested solutions across agriculture, forestry, livestock, and aquaculture in Gilgit-Baltistan.',
                'description' => 'Bridging traditional mountain resilience with climate-smart agricultural technology and end-to-end supply chain solutions.',
                'button1_text' => 'Explore Our Services',
                'button1_link' => '#services',
                'button2_text' => 'Request a Quote',
                'button2_link' => '#contact',
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Climate-Resilient Agriculture',
                'subtitle' => 'High-Altitude Farming Systems',
                'content' => 'Climate-adapted seed selection, soil health management, organic inputs, and water-efficient irrigation infrastructure.',
                'description' => 'Tunnel farming, orchard development, and modern irrigation for mountain producers.',
                'button1_text' => 'Our Services',
                'button1_link' => '#services',
                'button2_text' => 'View Projects',
                'button2_link' => '#projects',
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'From Farm Gate to Global Market',
                'subtitle' => 'End-to-End Value Chain Development',
                'content' => 'Post-harvest handling, quality grading, cold storage, packaging, and export market access.',
                'description' => 'Maximizing returns for local growers through integrated market linkages.',
                'button1_text' => 'View Gallery',
                'button1_link' => '#gallery',
                'button2_text' => 'Contact Us',
                'button2_link' => '#contact',
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Livestock, Dairy & Poultry',
                'subtitle' => 'Commercial Herd & Flock Development',
                'content' => 'Breed improvement, balanced feed formulation, veterinary management, and hygienic processing of milk, meat, and poultry.',
                'description' => 'Sustainably producing quality animal protein for local and export markets.',
                'button1_text' => 'Learn More',
                'button1_link' => '#services',
                'button2_text' => 'Contact Us',
                'button2_link' => '#contact',
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Aquaculture in the Mountains',
                'subtitle' => 'Freshwater Fish & Cold-Chain Processing',
                'content' => 'Sustainable freshwater fish farms, freezing, filleting, drying, and export-grade packaging.',
                'description' => 'Building export-ready fish supply chains in Gilgit-Baltistan.',
                'button1_text' => 'View Projects',
                'button1_link' => '#projects',
                'button2_text' => 'Contact Us',
                'button2_link' => '#contact',
                'order' => 5,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= ABOUT (4) =================
        DB::table('about_sections')->truncate();
        DB::table('about_sections')->insert([
            [
                'title' => 'About Himalayan Farmers Alliance',
                'subtitle' => 'Rooted in the Mountains. Growing for the Future.',
                'content' => 'Himalayan Farmers Alliance is a registered agribusiness, consultancy, and value-chain enterprise headquartered in the heart of Gilgit-Baltistan, Pakistan. Incorporated under the Companies Act, 2017, we bridge traditional mountain resilience with climate-smart agricultural technology, specialized advisory services, and end-to-end supply chain solutions for national and international markets.',
                'features' => json_encode([
                    ['icon' => 'leaf', 'title' => 'Climate-Resilient Farming & Horticulture', 'description' => 'High-value mountain crops and orchard fruits using tunnel farming, resilient seed varieties, organic inputs, and water-efficient irrigation.'],
                    ['icon' => 'briefcase', 'title' => 'Agribusiness & Technical Consultancy', 'description' => 'Specialized technical know-how, project implementation, and strategic advisory for farmers, firms, NGOs, and government bodies.'],
                    ['icon' => 'link', 'title' => 'End-to-End Value Chain Development', 'description' => 'Post-harvest processing, quality grading, cold-chain logistics, packaging, and market access from farm gate to consumer.'],
                    ['icon' => 'cow', 'title' => 'Livestock & Dairy Development', 'description' => 'Cattle, sheep, goat, and poultry farming with modern breeding, feed management, and trade of dairy, meat, eggs, and livestock.'],
                    ['icon' => 'fish', 'title' => 'Aquaculture & Seafood Processing', 'description' => 'Sustainable fish farms and harvesting, freezing, filleting, drying, packaging, and distribution for local and global buyers.'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'What We Do',
                'subtitle' => 'An operational producer and a strategic service provider',
                'content' => 'Operating across the unique ecological zones of Gilgit-Baltistan, we serve as both an operational producer and a strategic service provider across key sectors — from farm gate to consumer.',
                'features' => json_encode([
                    ['icon' => 'sprout', 'title' => 'Climate-Resilient Farming & Horticulture', 'description' => 'We cultivate, process, and supply high-value mountain crops and orchard fruits using climate-smart practices.'],
                    ['icon' => 'briefcase', 'title' => 'Agribusiness & Technical Consultancy', 'description' => 'We deliver specialized technical know-how, project implementation, and strategic advisory services.'],
                    ['icon' => 'link', 'title' => 'End-to-End Value Chain Development', 'description' => 'We build integrated market linkages from farm gate to consumer.'],
                    ['icon' => 'cow', 'title' => 'Livestock & Dairy Development', 'description' => 'From cattle, sheep, and goat rearing to poultry farming, we manage modern breeding and trade.'],
                    ['icon' => 'fish', 'title' => 'Aquaculture & Seafood Processing', 'description' => 'We establish sustainable fish farms and oversee harvesting, processing, and distribution.'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Our Mission',
                'subtitle' => 'Unlocking the agricultural and natural potential of Gilgit-Baltistan',
                'content' => 'To unlock the agricultural and natural potential of Gilgit-Baltistan by building ethical, scalable, and climate-resilient value chains — empowering local growers through expert consultancy and market integration while delivering pure, high-quality Himalayan produce to the world.',
                'features' => json_encode([]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Corporate Profile',
                'subtitle' => 'Registered under the Companies Act, 2017',
                'content' => 'Legal Entity: Himalayan Farmers Alliance. Registered Office: Gilgit-Baltistan, Pakistan. Core Focus Areas: Climate-Resilient Agriculture, Technical & Forestry Consultancy, Value Chain Development, Livestock & Dairy, Aquaculture & Food Processing.',
                'features' => json_encode([
                    ['icon' => 'shield', 'title' => 'Legal Entity', 'description' => 'Himalayan Farmers Alliance — Registered under the Companies Act, 2017.'],
                    ['icon' => 'map-pin', 'title' => 'Registered Office', 'description' => 'Gilgit-Baltistan, Pakistan.'],
                    ['icon' => 'list', 'title' => 'Core Focus Areas', 'description' => 'Climate-Resilient Agriculture, Technical & Forestry Consultancy, Value Chain Development, Livestock & Dairy, Aquaculture & Food Processing.'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= SERVICES (5) =================
        DB::table('services')->truncate();
        DB::table('services')->insert([
            ['title' => 'Climate-Resilient Agriculture & Farm Management', 'subtitle' => 'High-Altitude Crop, Orchard & Tunnel Farming', 'content' => 'Design and implementation of high-altitude crop, orchard, and tunnel-farming systems, including climate-adapted seed selection, soil health management, organic inputs, and modern water-efficient irrigation infrastructure.', 'icon' => 'sprout', 'link' => '#contact', 'order' => 1, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Technical & Forestry Consultancy', 'subtitle' => 'Advisory, Feasibility & Capacity Building', 'content' => 'Specialized advisory services, feasibility studies, capacity-building workshops, and technical know-how in sustainable forestry, mountain agro-ecology, and rural enterprise development.', 'icon' => 'trees', 'link' => '#contact', 'order' => 2, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Value Chain & Market Linkage Development', 'subtitle' => 'Farm Gate to Consumer', 'content' => 'End-to-end supply chain structuring — covering farmer mobilization, cooperative governance, post-harvest handling, quality grading, cold storage, packaging, and domestic and export market access.', 'icon' => 'truck', 'link' => '#contact', 'order' => 3, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Livestock, Dairy & Poultry Solutions', 'subtitle' => 'Commercial Herd & Flock Development', 'content' => 'Commercial herd and flock development, breed improvement, balanced feed formulation, veterinary management, and hygienic processing and trade of milk, meat, and poultry products.', 'icon' => 'cow', 'link' => '#contact', 'order' => 4, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Aquaculture & Cold-Chain Processing', 'subtitle' => 'Freshwater Fish Farms & Export-Grade Processing', 'content' => 'Establishment of freshwater fish farms alongside commercial processing services — freezing, filleting, drying, and export-grade packaging.', 'icon' => 'fish', 'link' => '#contact', 'order' => 5, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ================= TEAM / LEADERSHIP (5) =================
        DB::table('team_members')->truncate();
        DB::table('team_members')->insert([
            [
                'name' => 'Raza Ul Haq Madani',
                'position' => 'President',
                'bio' => 'Raza Ul Haq Madani brings over a decade of executive leadership across commercial business development, large-scale program management, agricultural value chains, and institutional capacity building in Pakistan and international forums. Before founding Himalayan Farmers Alliance, he served as Provincial President of the Karakoram Farmers Cooperative Network (KFCN), District Program Officer for the USAID Pakistan Reading Project (PRP), and Regional Head & Sales and Marketing Manager at the Association for Academic Quality (AFAQ). He holds an M.Sc. in Defence and Strategic Studies from Quaid-i-Azam University, an M.Ed. and B.Ed. from Karakoram International University, and an M.A. in Arabic and Islamic Studies.',
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Ahmed Karim',
                'position' => 'Head of Agriculture',
                'bio' => 'Ahmed Karim oversees climate-resilient agriculture and horticulture programs. He brings over 8 years of experience in high-altitude crop management, tunnel farming, and irrigation systems in Gilgit-Baltistan.',
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Fatima Zahra',
                'position' => 'Head of Livestock & Dairy',
                'bio' => 'Fatima Zahra leads commercial herd development, breed improvement, and veterinary management. She has extensive experience in dairy processing and hygienic trade of livestock products.',
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Imran Ali',
                'position' => 'Head of Aquaculture',
                'bio' => 'Imran Ali manages freshwater fish farm establishment and cold-chain processing. He specializes in freezing, filleting, drying, and export-grade packaging.',
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Sana Yousuf',
                'position' => 'Head of Value Chain & Market Linkages',
                'bio' => 'Sana Yousuf oversees end-to-end supply chain structuring, farmer mobilization, cooperative governance, and market access for domestic and export channels.',
                'order' => 5,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= WHY US (4) =================
        DB::table('why_us_sections')->truncate();
        DB::table('why_us_sections')->insert([
            [
                'title' => 'Why Choose Himalayan Farmers Alliance',
                'content' => 'We combine local mountain knowledge with climate-smart technology and global market access.',
                'features' => json_encode([
                    ['icon' => 'mountain', 'title' => 'Mountain-Rooted Expertise', 'description' => 'Headquartered in Gilgit-Baltistan with deep understanding of high-altitude ecology.'],
                    ['icon' => 'shield', 'title' => 'Registered & Compliant', 'description' => 'Incorporated under the Companies Act, 2017.'],
                    ['icon' => 'globe', 'title' => 'Global Market Access', 'description' => 'Export-grade processing and national/international linkages.'],
                    ['icon' => 'handshake', 'title' => 'Partnership-Driven', 'description' => 'Working with farmers, cooperatives, investors, NGOs, and government.'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Field-Tested Solutions',
                'content' => 'Every practice we deploy has been tested in the field across mountain ecological zones.',
                'features' => json_encode([
                    ['icon' => 'flask', 'title' => 'Tested Locally', 'description' => 'Proven in Gilgit-Baltistan’s unique microclimates and soil conditions.'],
                    ['icon' => 'refresh', 'title' => 'Adaptive & Scalable', 'description' => 'Solutions designed to scale with cooperative and investor participation.'],
                    ['icon' => 'check-circle', 'title' => 'Outcome-Focused', 'description' => 'We measure success by yields, incomes, and market access.'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'End-to-End Value Chains',
                'content' => 'We connect farm gate to consumer through integrated processing, grading, cold-chain logistics, packaging, and market access.',
                'features' => json_encode([
                    ['icon' => 'truck', 'title' => 'Cold-Chain Logistics', 'description' => 'Temperature-controlled transport from farm gate to market.'],
                    ['icon' => 'package', 'title' => 'Export-Grade Packaging', 'description' => 'Rigorous quality grading and packaging to international standards.'],
                    ['icon' => 'globe', 'title' => 'Market Linkages', 'description' => 'Domestic and export market access that maximizes returns for local growers.'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Ethical & Sustainable Practices',
                'content' => 'We believe in ethical, scalable, and climate-resilient value chains that protect both livelihoods and the environment.',
                'features' => json_encode([
                    ['icon' => 'leaf', 'title' => 'Organic Inputs', 'description' => 'Sustainable soil health management and organic practices.'],
                    ['icon' => 'droplet', 'title' => 'Water-Efficient Irrigation', 'description' => 'Modern irrigation systems that conserve scarce mountain water.'],
                    ['icon' => 'heart', 'title' => 'Community Empowerment', 'description' => 'Fair returns and governance for local growers and cooperatives.'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= FAQ (5) =================
        DB::table('faqs')->truncate();
        DB::table('faqs')->insert([
            ['question' => 'Where is Himalayan Farmers Alliance based?', 'answer' => 'We are headquartered in Gilgit-Baltistan, Pakistan, operating across the region’s unique ecological zones.', 'order' => 1, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['question' => 'What sectors do you serve?', 'answer' => 'Climate-resilient agriculture, forestry, livestock and dairy, aquaculture, and value-chain development.', 'order' => 2, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['question' => 'Do you work with government and NGOs?', 'answer' => 'Yes. We deliver consultancy, feasibility studies, and capacity-building for public and private sector clients, including government institutions and NGOs.', 'order' => 3, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['question' => 'Do you supply products for export?', 'answer' => 'Yes. Freshwater fish, dairy, meat, poultry, and high-value mountain crops processed to export-grade standards.', 'order' => 4, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['question' => 'How can I request a quote?', 'answer' => 'Use the contact/quote form on this website or email us; our team will respond with a tailored proposal.', 'order' => 5, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ================= CONTACT (4) =================
        DB::table('contact_sections')->truncate();
        DB::table('contact_sections')->insert([
            [
                'title' => 'Contact Us',
                'subtitle' => 'Let’s grow together',
                'content' => 'Reach out for consultancy, partnerships, or product inquiries.',
                'phone' => '+92-000-0000000',
                'email' => 'info@himalayanfarmersalliance.com',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Sales & Partnerships',
                'subtitle' => 'Work with us',
                'content' => 'For product sales, cooperative partnerships, or investor inquiries, contact our sales team.',
                'phone' => '+92-000-0000001',
                'email' => 'sales@himalayanfarmersalliance.com',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Technical Consultancy',
                'subtitle' => 'Feasibility & Advisory',
                'content' => 'Feasibility studies, capacity-building workshops, and technical advisory for farmers, cooperatives, and institutions.',
                'phone' => '+92-000-0000002',
                'email' => 'consultancy@himalayanfarmersalliance.com',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Export & Trade',
                'subtitle' => 'Global Market Access',
                'content' => 'Export inquiries for freshwater fish, dairy, meat, poultry, and high-value mountain crops.',
                'phone' => '+92-000-0000003',
                'email' => 'export@himalayanfarmersalliance.com',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= FOOTER (4) =================
        DB::table('footer_sections')->truncate();
        DB::table('footer_sections')->insert([
            [
                'title' => 'Himalayan Farmers Alliance',
                'address' => 'Gilgit-Baltistan, Pakistan',
                'phone' => '+92-000-0000000',
                'email' => 'info@himalayanfarmersalliance.com',
                'copyright' => '© ' . date('Y') . ' Himalayan Farmers Alliance. All rights reserved.',
                'newsletter_text' => 'Subscribe for updates on mountain agriculture and value chains.',
                'service_links' => json_encode([
                    ['title' => 'Climate-Resilient Agriculture', 'url' => '#services'],
                    ['title' => 'Technical & Forestry Consultancy', 'url' => '#services'],
                    ['title' => 'Value Chain Development', 'url' => '#services'],
                    ['title' => 'Livestock & Dairy', 'url' => '#services'],
                    ['title' => 'Aquaculture & Processing', 'url' => '#services'],
                ]),
                'quick_links' => json_encode([
                    ['title' => 'About Us', 'url' => '#about'],
                    ['title' => 'Services', 'url' => '#services'],
                    ['title' => 'Projects', 'url' => '#projects'],
                    ['title' => 'Gallery', 'url' => '#gallery'],
                    ['title' => 'Blog', 'url' => '#blog'],
                    ['title' => 'Contact', 'url' => '#contact'],
                ]),
                'company_links' => json_encode([
                    ['title' => 'Leadership', 'url' => '#team'],
                    ['title' => 'FAQs', 'url' => '#faq'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Himalayan Farmers Alliance',
                'address' => 'Hunza Valley Office, Gilgit-Baltistan',
                'phone' => '+92-000-0000001',
                'email' => 'hunza@himalayanfarmersalliance.com',
                'copyright' => 'Regional office — Hunza Valley.',
                'newsletter_text' => 'Local updates from Hunza Valley.',
                'service_links' => json_encode([
                    ['title' => 'Orchard Development', 'url' => '#services'],
                    ['title' => 'Tunnel Farming', 'url' => '#services'],
                ]),
                'quick_links' => json_encode([
                    ['title' => 'Hunza Projects', 'url' => '#projects'],
                ]),
                'company_links' => json_encode([
                    ['title' => 'Regional Team', 'url' => '#team'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Himalayan Farmers Alliance',
                'address' => 'Skardu Office, Gilgit-Baltistan',
                'phone' => '+92-000-0000002',
                'email' => 'skardu@himalayanfarmersalliance.com',
                'copyright' => 'Regional office — Skardu.',
                'newsletter_text' => 'Local updates from Skardu.',
                'service_links' => json_encode([
                    ['title' => 'Livestock & Dairy', 'url' => '#services'],
                    ['title' => 'Aquaculture', 'url' => '#services'],
                ]),
                'quick_links' => json_encode([
                    ['title' => 'Skardu Projects', 'url' => '#projects'],
                ]),
                'company_links' => json_encode([
                    ['title' => 'Regional Team', 'url' => '#team'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Himalayan Farmers Alliance',
                'address' => 'Chitral Office, Khyber Pakhtunkhwa',
                'phone' => '+92-000-0000003',
                'email' => 'chitral@himalayanfarmersalliance.com',
                'copyright' => 'Regional office — Chitral.',
                'newsletter_text' => 'Local updates from Chitral.',
                'service_links' => json_encode([
                    ['title' => 'Forestry & Agro-Ecology', 'url' => '#services'],
                    ['title' => 'Value Chain', 'url' => '#services'],
                ]),
                'quick_links' => json_encode([
                    ['title' => 'Chitral Projects', 'url' => '#projects'],
                ]),
                'company_links' => json_encode([
                    ['title' => 'Regional Team', 'url' => '#team'],
                ]),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= PRICING (Engagement Models) (4) =================
        DB::table('pricing_plans')->truncate();
        DB::table('pricing_plans')->insert([
            [
                'title' => 'Consultancy Engagement',
                'section_title' => 'Engagement Models',
                'section_content' => 'Flexible engagement models for farmers, cooperatives, and institutions.',
                'price' => 'Custom',
                'interval' => 'per project',
                'features' => "Feasibility studies\nCapacity-building workshops\nTechnical advisory\nProject implementation support",
                'button_text' => 'Request Quote',
                'button_link' => '#contact',
                'featured' => true,
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Advisory Retainer',
                'section_title' => 'Engagement Models',
                'section_content' => 'Ongoing technical advisory for cooperatives and agribusinesses.',
                'price' => 'Monthly',
                'interval' => 'per month',
                'features' => "Dedicated advisor\nMonthly site visits\nQuarterly reviews\nPriority support",
                'button_text' => 'Contact Sales',
                'button_link' => '#contact',
                'featured' => false,
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Value Chain Structuring',
                'section_title' => 'Engagement Models',
                'section_content' => 'End-to-end supply chain structuring for cooperatives and investors.',
                'price' => 'Custom',
                'interval' => 'per project',
                'features' => "Farmer mobilization\nCooperative governance\nPost-harvest handling\nMarket linkages",
                'button_text' => 'Request Quote',
                'button_link' => '#contact',
                'featured' => false,
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Export Processing Partnership',
                'section_title' => 'Engagement Models',
                'section_content' => 'Processing and export partnership for freshwater fish, dairy, meat, and poultry.',
                'price' => 'Custom',
                'interval' => 'per engagement',
                'features' => "Cold-chain processing\nExport-grade packaging\nQuality grading\nInternational market access",
                'button_text' => 'Contact Export Team',
                'button_link' => '#contact',
                'featured' => false,
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= TESTIMONIALS (5) =================
        DB::table('testimonials')->truncate();
        DB::table('testimonials')->insert([
            ['name' => 'Local Cooperative Partner', 'title' => 'Gilgit-Baltistan', 'content' => 'HFA helped us structure our value chain and access new markets with climate-smart practices.', 'rating' => 5, 'order' => 1, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Ahmed Khan', 'title' => 'Orchard Farmer, Gilgit', 'content' => 'With HFA’s tunnel farming support, we extended our growing season and doubled our apricot yield.', 'rating' => 5, 'order' => 2, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Fatima Noor', 'title' => 'Dairy Producer, Skardu', 'content' => 'The breed improvement program and feed formulation training transformed our dairy business.', 'rating' => 5, 'order' => 3, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Imran Hussain', 'title' => 'Fish Farm Operator, Hunza', 'content' => 'HFA’s cold-chain support made our freshwater fish export-ready and opened new markets.', 'rating' => 5, 'order' => 4, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sana Malik', 'title' => 'Agribusiness Consultant, Chitral', 'content' => 'Working with HFA on feasibility studies has been exceptional — professional and field-tested.', 'rating' => 5, 'order' => 5, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ================= BLOG POSTS (5) =================
        DB::table('blog_comments')->delete();
        DB::table('blog_posts')->truncate();
        DB::table('blog_posts')->insert([
            [
                'title' => 'Climate-Smart Agriculture in Gilgit-Baltistan',
                'slug' => 'climate-smart-agriculture-gilgit-baltistan',
                'excerpt' => 'How tunnel farming and resilient seed varieties are transforming mountain agriculture.',
                'content' => "Mountain agriculture faces unique challenges. HFA is working with local growers to adopt climate-smart practices including tunnel farming, water-efficient irrigation, and resilient seed selection.\n\nThese practices extend growing seasons, protect crops from frost, and improve yields in high-altitude conditions. Working together with cooperatives, HFA is building a knowledge base of field-tested practices tailored to the mountain ecosystem.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Building Export-Grade Cold Chains for Mountain Produce',
                'slug' => 'export-grade-cold-chains-mountain-produce',
                'excerpt' => 'Post-harvest handling, grading, and cold storage are key to premium mountain produce.',
                'content' => "From farm gate to export markets, cold-chain logistics determine quality and price. HFA is structuring cold storage, grading, and packaging systems so local growers capture more value from high-value crops, dairy, meat, and freshwater fish.\n\nThe result: reduced losses and premium pricing for mountain producers.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 2,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Freshwater Aquaculture in the Mountains',
                'slug' => 'freshwater-aquaculture-in-the-mountains',
                'excerpt' => 'Establishing sustainable fish farms and export-grade processing in Gilgit-Baltistan.',
                'content' => "HFA supports the establishment of freshwater fish farms alongside commercial processing services—including freezing, filleting, drying, and export-grade packaging.\n\nThese initiatives create new income streams for mountain communities while meeting rigorous export standards.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 3,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Livestock, Dairy & Poultry — Building Mountain Protein',
                'slug' => 'livestock-dairy-poultry-mountain-protein',
                'excerpt' => 'Modern breeding and feed formulation bring quality animal protein to local and export markets.',
                'content' => "From commercial herd development to hygienic poultry processing, HFA is enabling mountain producers to meet quality standards for dairy, meat, and eggs.\n\nBy combining veterinary management, feed formulation, and hygienic processing, we are building a reliable supply of quality animal protein from Gilgit-Baltistan.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 4,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Value Chains, Cooperatives & Market Linkages',
                'slug' => 'value-chains-cooperatives-market-linkages',
                'excerpt' => 'Farmer mobilization, cooperative governance, and market access for mountain producers.',
                'content' => "End-to-end supply chain structuring is key to sustainable growth for mountain communities. HFA works with cooperatives to build farmer mobilization, governance, and market access.\n\nThe result: higher margins, reliable supply, and stronger local institutions.",
                'published_at' => $now,
                'author' => 'HFA Team',
                'order' => 5,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // ================= GALLERY ITEMS (10) =================
        DB::table('gallery_items')->truncate();
        $gallery = [
            ['Tunnel Farming — Gilgit',        'Climate-smart tunnel farming for high-altitude crops.', 'crops',      'Gilgit'],
            ['Mountain Orchard',               'High-value orchard fruits.',                            'crops',      'Gilgit-Baltistan'],
            ['Drip Irrigation',                'Water-efficient irrigation system.',                    'crops',      'Gilgit-Baltistan'],
            ['Dairy Herd',                     'Commercial dairy herd development.',                    'livestock',  'Gilgit-Baltistan'],
            ['Poultry Unit',                   'Hygienic poultry production.',                          'livestock',  'Gilgit-Baltistan'],
            ['Freshwater Fish Farm',           'Sustainable freshwater aquaculture.',                   'aquaculture', 'Gilgit-Baltistan'],
            ['Cold Storage Facility',          'Cold-chain storage for quality preservation.',          'processing', 'Gilgit-Baltistan'],
            ['Packaging & Grading',            'Export-grade packaging.',                               'processing', 'Gilgit-Baltistan'],
            ['Sustainable Forestry',           'Mountain agro-ecology and forestry.',                   'forestry',   'Gilgit-Baltistan'],
            ['Farmer Training',                'Capacity-building workshop.',                           'training',   'Gilgit-Baltistan'],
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

        // ================= PROJECTS (5) =================
        DB::table('projects')->truncate();
        $projects = [
            [
                'title' => 'High-Altitude Tunnel Farming Initiative',
                'excerpt' => 'Deployment of tunnel-farming systems with climate-adapted seeds and water-efficient irrigation.',
                'content' => "## Overview\nThis initiative deploys tunnel-farming systems to extend growing seasons and protect high-value crops in Gilgit-Baltistan.\n\n## Scope\n- Climate-adapted seed selection\n- Soil health management\n- Organic inputs\n- Water-efficient irrigation infrastructure\n\n## Impact\nImproved yields, reduced frost losses, and stronger returns for local growers.",
                'sector' => 'Climate-Resilient Agriculture',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Ongoing',
                'partners' => 'Local cooperatives, private investors',
                'highlights' => ['Tunnel farming systems', 'Climate-adapted seeds', 'Water-efficient irrigation'],
                'outcomes' => ['Extended growing season', 'Reduced frost losses', 'Higher yields per hectare'],
                'featured' => true,
            ],
            [
                'title' => 'Mountain Orchard Development Program',
                'excerpt' => 'Development of high-value orchard fruits with organic inputs and soil health management.',
                'content' => "## Overview\nDevelopment of high-value mountain orchard fruits using climate-smart practices.\n\n## Scope\n- Orchard design and planting\n- Organic inputs\n- Soil health management\n\n## Impact\nPremium fruit quality and expanded market access.",
                'sector' => 'Horticulture',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Ongoing',
                'partners' => 'Farmers, cooperatives',
                'highlights' => ['Orchard fruits', 'Organic inputs', 'Soil health management'],
                'outcomes' => ['Premium fruit quality', 'New market access', 'Higher farm incomes'],
                'featured' => true,
            ],
            [
                'title' => 'Export-Grade Cold Chain & Processing',
                'excerpt' => 'Cold storage, grading, packaging, and export market access for mountain produce.',
                'content' => "## Overview\nEnd-to-end cold-chain and processing for mountain produce, dairy, meat, and freshwater fish.\n\n## Scope\n- Cold storage\n- Quality grading\n- Packaging\n- Export market access\n\n## Impact\nReduced post-harvest losses and higher margins for growers.",
                'sector' => 'Value Chain Development',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Ongoing',
                'partners' => 'Private investors, exporters',
                'highlights' => ['Cold storage', 'Quality grading', 'Export packaging'],
                'outcomes' => ['Reduced losses', 'Premium pricing', 'Export readiness'],
                'featured' => true,
            ],
            [
                'title' => 'Freshwater Aquaculture & Fish Processing',
                'excerpt' => 'Sustainable fish farms with commercial processing—freezing, filleting, drying, packaging.',
                'content' => "## Overview\nSustainable freshwater fish farms and commercial processing.\n\n## Scope\n- Farm establishment\n- Freezing, filleting, drying\n- Export-grade packaging\n\n## Impact\nNew income streams and export-ready products.",
                'sector' => 'Aquaculture',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Ongoing',
                'partners' => 'Local growers, buyers',
                'highlights' => ['Fish farms', 'Freezing & filleting', 'Export packaging'],
                'outcomes' => ['New income streams', 'Export-ready products', 'Sustainable fish supply'],
                'featured' => false,
            ],
            [
                'title' => 'Livestock, Dairy & Poultry Development',
                'excerpt' => 'Commercial herd and flock development, breed improvement, and hygienic processing.',
                'content' => "## Overview\nCommercial herd and flock development with modern management.\n\n## Scope\n- Breed improvement\n- Balanced feed formulation\n- Veterinary management\n- Hygienic processing and trade\n\n## Impact\nHigher productivity and safer, quality products.",
                'sector' => 'Livestock & Dairy',
                'location' => 'Gilgit-Baltistan',
                'status_label' => 'Ongoing',
                'partners' => 'Farmers, private sector',
                'highlights' => ['Breed improvement', 'Feed formulation', 'Hygienic processing'],
                'outcomes' => ['Higher productivity', 'Quality meat, milk, and eggs', 'Stronger local supply'],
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

        // ✅ Re-enable foreign key checks (defensive — connection resets them at request end anyway)
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
