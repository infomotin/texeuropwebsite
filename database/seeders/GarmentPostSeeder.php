<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GarmentPostSeeder extends Seeder
{
    public function run(): void
    {
        // 1. More Menu Seeding
        if (!Menu::where('slug', 'footer-quick-links')->exists()) {
            Menu::create([
                'name' => 'Footer Quick Links',
                'slug' => 'footer-quick-links',
                'location' => 'footer_column_1',
                'items' => [
                    ['title' => 'Company Profile', 'url' => '/downloads', 'target' => '_blank'],
                    ['title' => 'Our Legacy', 'url' => '/about', 'target' => '_self'],
                    ['title' => 'Sustainability Report', 'url' => '/sustainability', 'target' => '_self'],
                    ['title' => 'Careers Listing', 'url' => '/careers', 'target' => '_self'],
                    ['title' => 'Contact Headquarters', 'url' => '/contact', 'target' => '_self'],
                ]
            ]);
        }

        if (!Menu::where('slug', 'footer-services')->exists()) {
            Menu::create([
                'name' => 'Footer Services & Divisions',
                'slug' => 'footer-services',
                'location' => 'footer_column_2',
                'items' => [
                    ['title' => 'Apparel Manufacturing', 'url' => '/products-page', 'target' => '_self'],
                    ['title' => 'Textiles & Spinning', 'url' => '/spinning-unit', 'target' => '_self'],
                    ['title' => 'R&D Innovation Lab', 'url' => '/innovation-lab', 'target' => '_self'],
                    ['title' => 'Wet Dyeing & Processing', 'url' => '/dyeing-unit', 'target' => '_self'],
                    ['title' => 'Quality Assurance Lab', 'url' => '/quality-lab', 'target' => '_self'],
                ]
            ]);
        }

        // 2. Seeding 40 Garments-related Posts
        $postsData = [
            [
                'title' => 'Green Energy Transition: Installing 2.2MW Solar at Adamjee EPZ Factory',
                'subtitle' => 'Pioneering clean energy adoption in Bangladesh\'s RMG sector',
                'content' => '<p>TexEurop has successfully completed the installation of a 2.2MW rooftop solar array at our main manufacturing plant in Adamjee EPZ. This installation will generate clean power covering approximately 40% of our daily electricity consumption.</p><p>By reducing our dependency on fossil fuel-based grid electricity, this solar system will prevent over 3,200 tonnes of carbon dioxide emissions annually, supporting our net-zero goals.</p>',
                'image' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?q=80&w=800&auto=format&fit=crop',
                'read_time' => 5
            ],
            [
                'title' => 'Implementing ZDHC MRSL Standards Across Dyeing & Finishing Operations',
                'subtitle' => 'Eliminating hazardous chemicals from wet processing operations',
                'content' => '<p>TexEurop has integrated the Zero Discharge of Hazardous Chemicals (ZDHC) Manufacturing Restricted Substances List (MRSL) into our dyeing and finishing units. This ensures that no toxic chemicals are used in fabric processing.</p><p>We collaborate closely with chemical suppliers to verify compliance, ensuring our wastewater and finished textiles are safe for consumers and the local environment.</p>',
                'image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'GOTS Organic Cotton Farming Partnership Launched in Kushtia',
                'subtitle' => 'Supporting 350+ local organic cotton farming families',
                'content' => '<p>TexEurop has partnered with farming cooperatives in Kushtia to source high-grade organic cotton. Under this contract, we purchase cotton directly from farmers, guaranteeing fair-trade premiums and transparent supply chains.</p><p>The organic cotton is fully GOTS certified and traceable, allowing international fashion buyers to trace their garments from soil to store.</p>',
                'image' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop',
                'read_time' => 6
            ],
            [
                'title' => 'BGMEA President Commends TexEurop\'s Safety & Compliance Standards',
                'subtitle' => 'A model factory demonstrating world-class working conditions',
                'content' => '<p>The President of the Bangladesh Garment Manufacturers and Exporters Association (BGMEA) visited our factory in Narayanganj EPZ. The delegation inspected our fire protection systems, structural integrity, and worker welfare programs.</p><p>The President commended TexEurop for exceeding local Accord and Alliance guidelines, establishing a benchmark for worker safety in Bangladesh.</p>',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'TexEurop Export Revenue Crosses $60 Million in Fiscal Year 2025-26',
                'subtitle' => 'Strong demand for sustainable RMG products drives growth',
                'content' => '<p>TexEurop has reported record annual export earnings of $60 million, representing an 18% growth year-on-year. The increase is driven by solid demand for organic knitwear and sustainable denim from EU and US fashion retailers.</p><p>We plan to add four new automated sewing lines next quarter to meet expanding buyer capacities.</p>',
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Eid-ul-Fitr Bonus Distribution and Holiday Operations Schedule',
                'subtitle' => 'Ensuring worker welfare and clear logistics prior to holiday closure',
                'content' => '<p>In line with national guidelines and TexEurop\'s corporate policy, all workers have received their Eid-ul-Fitr bonuses ahead of schedule. The factory will remain closed for a 6-day holiday to celebrate with family.</p><p>Production will resume on standard schedules, and all urgent buyer shipments have been successfully dispatched prior to closure.</p>',
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Deployment of Gerber Automatic Fabric Cutting Systems',
                'subtitle' => 'Cutting-edge CAD markers and computerized cutting tables reduce fabric waste',
                'content' => '<p>TexEurop has installed advanced Gerber automatic fabric cutting tables in our apparel division. The system utilizes CAD marker planning, reducing cutting fabric wastage from 8% down to 2.5%.</p><p>This automated solution improves cutting accuracy, speed, and overall sewing assembly line efficiency.</p>',
                'image' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Joint Fire Safety and Earthquake Drill Held at Adamjee EPZ Factory',
                'subtitle' => 'Partnering with Fire Service and Civil Defence to train 4,500 workers',
                'content' => '<p>TexEurop, in coordination with the Bangladesh Fire Service & Civil Defence, conducted a comprehensive safety evacuation drill. All 4,500 workers successfully evacuated the facility in under 3 minutes.</p><p>We perform safety drills quarterly to ensure every supervisor and worker knows escape routes and emergency safety protocols.</p>',
                'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Successful Renewal of ISO 9001:2015 Quality Management System',
                'subtitle' => 'Continuous improvement and standard operating procedures validated',
                'content' => '<p>We are pleased to announce that TexEurop\'s ISO 9001:2015 quality management certification has been successfully renewed. Auditors verified our process controls, QA testing, and defect tracking systems.</p><p>This renewal demonstrates our dedication to providing defect-free apparel to global buyers.</p>',
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Worker Health Welfare: Free Medical Clinic Operations and Checkups',
                'subtitle' => 'Providing essential healthcare and free medicines to our employees',
                'content' => '<p>Our in-factory medical clinic has expanded its services, offering free consultations, maternal healthcare, and standard medicines. The clinic is staffed full-time by two certified doctors and three nurses.</p><p>Worker health and safety is our top priority, ensuring a healthy work environment and reducing absenteeism.</p>',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Rainwater Harvesting System Collects 5 Million Litres Annually',
                'subtitle' => 'Reducing groundwater extraction at our Narayanganj EPZ factory',
                'content' => '<p>TexEurop\'s newly deployed rainwater harvesting facility has reached full capacity. The system collects and filters rainwater, saving 5 million litres of groundwater extraction per year.</p><p>Harvested water is used in cooling towers and steam boilers, lowering our environmental footprint.</p>',
                'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800&auto=format&fit=crop',
                'read_time' => 5
            ],
            [
                'title' => 'Launching Recycled Polyester Yarn Activewear for European Markets',
                'subtitle' => 'Circular fashion solutions utilizing GRS certified ocean plastic',
                'content' => '<p>TexEurop has launched a new performance activewear line made from Global Recycled Standard (GRS) certified recycled polyester yarn. The raw material is sourced from recycled ocean plastic.</p><p>This eco-friendly sportswear offers excellent durability, moisture-wicking capability, and a reduced carbon footprint.</p>',
                'image' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'RSC & Accord Factory Assessment: TexEurop Achieves 99% Compliance Score',
                'subtitle' => 'Electrical, fire, and structural safety audits completed successfully',
                'content' => '<p>The RMG Sustainability Council (RSC) has completed its annual structural safety audit at our factory. TexEurop achieved a near-perfect compliance score of 99%.</p><p>We continuously invest in upgrading fire doors, sprinkler systems, and electrical wiring to maintain standard safety regulations.</p>',
                'image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'TexEurop to Participate in Heimtextil Trade Show in Frankfurt, Germany',
                'subtitle' => 'Showcasing sustainable knitwear and organic home textiles',
                'content' => '<p>Our business development team will showcase TexEurop\'s latest organic cotton knitwear and sustainable denim collections at the upcoming Heimtextil Trade Show in Frankfurt.</p><p>Visit our booth to explore our zero-liquid-discharge manufacturing capabilities and speak with our sourcing managers.</p>',
                'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Empowering Women: Leadership Training on the Factory Floor',
                'subtitle' => 'Promoting skilled female workers to line supervisor roles',
                'content' => '<p>TexEurop, in partnership with local development NGOs, has graduated its third batch of female line supervisors. The program provides leadership, communication, and technical training.</p><p>We are committed to creating equal career opportunities and increasing female representation in factory management roles.</p>',
                'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Diversification: Shifting From Basic Tees to High-Value Activewear',
                'subtitle' => 'Adding value to Bangladesh\'s readymade garment exports',
                'content' => '<p>To capture higher unit prices, TexEurop has expanded production lines for performance sportswear. We have added specialized machines for flatlock stitching and seamless bonding.</p><p>This shift allows us to provide technical sportswear to premium international sports brands.</p>',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'In-House Day Care Center Supports Working Mothers at TexEurop',
                'subtitle' => 'Providing free childcare and nursing facilities during shift hours',
                'content' => '<p>TexEurop has upgraded its in-factory day care center. The facility provides free child monitoring, early education, and meals for children of working mothers.</p><p>This initiative helps mothers continue their careers with peace of mind knowing their children are safe and cared for.</p>',
                'image' => 'https://images.unsplash.com/photo-1503919545889-aef636e74ad4?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Mayer & Cie Circular Knitting Machines Expansion Completed',
                'subtitle' => 'Increasing fabric knitting capacity by 15 tons per day',
                'content' => '<p>We have installed 15 new circular knitting machines from German manufacturer Mayer & Cie. The expansion increases our knit fabric production capacity to 45 tons per day.</p><p>This investment shortens production lead times and ensures excellent fabric tension and consistency.</p>',
                'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Integrating Shima Seiki WholeGarment Knitwear Solutions',
                'subtitle' => 'Zero-waste seamless knitting technology adopted in Dhaka plant',
                'content' => '<p>TexEurop is proud to introduce Shima Seiki WholeGarment machines. This state-of-the-art technology knits entire garments seamlessly, eliminating yarn waste and stitching lines.</p><p>Seamless garments offer superior comfort, stretch, and fit, ideal for high-end fashion lines.</p>',
                'image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Supply Chain Traceability Secured via Blockchain Ledger',
                'subtitle' => 'Offering verified transparency from yarn spinning to retail delivery',
                'content' => '<p>TexEurop is piloting a blockchain supply chain platform. Every batch of organic cotton is logged at the farm, spinning unit, dyeing lab, and sewing factory.</p><p>Brands can scan a QR code to view the exact carbon emissions and production journey of each garment.</p>',
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=800&auto=format&fit=crop',
                'read_time' => 5
            ],
            [
                'title' => 'Waterless Denim Washing: Ozone and Jeanologia E-Flow Systems',
                'subtitle' => 'Reducing chemical and water consumption in denim finishing by 90%',
                'content' => '<p>TexEurop has deployed Jeanologia e-flow and ozone washing machines. This setup uses nanobubbles of air instead of water to apply chemicals and bleach denim.</p><p>This technology saves millions of litres of water while reducing chemical release in wet processing.</p>',
                'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'CSR Initiative: Distributing Food & Warm Clothing Packages in Narayanganj',
                'subtitle' => 'Supporting low-income families in local communities near Adamjee EPZ',
                'content' => '<p>TexEurop\'s corporate social responsibility team distributed food and warm clothing packages to 2,000 underprivileged families in Narayanganj.</p><p>We remain committed to supporting local development and uplifting the communities around our production centers.</p>',
                'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Sourcing Partnership with BUFT (BGMEA University of Fashion & Technology)',
                'subtitle' => 'Fostering talent through internships and textile engineering research',
                'content' => '<p>TexEurop has signed an MOU with BUFT to offer paid internships and research opportunities to textile engineering students.</p><p>This collaboration helps bridge the gap between classroom theory and factory floor operations, preparing the next generation of RMG leaders.</p>',
                'image' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Wage Increment & Welfare Allowances Implemented for All Workers',
                'subtitle' => 'Enhancing worker livelihoods and compliance with national policies',
                'content' => '<p>TexEurop has implemented a new wage structure including increased basic pay, transport allowances, and attendance bonuses for all sewing operators.</p><p>Ensuring fair compensation is central to our values as a responsible garment manufacturer.</p>',
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'LED Lighting Retrofit Reduces Energy Consumption on Sewing Floor',
                'subtitle' => 'Replacing 3,000 fluorescent tubes with energy-efficient smart LEDs',
                'content' => '<p>Our engineering department completed a facility-wide LED retrofit, replacing old fluorescent tube lights. This change reduces sewing floor energy consumption by 15%.</p><p>The LEDs also provide better illumination, reducing eye strain and improving overall productivity.</p>',
                'image' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Heat Recovery Steam Generators Installed in Dyeing Boiler Units',
                'subtitle' => 'Capturing waste exhaust heat to preheat boiler feed water',
                'content' => '<p>TexEurop has installed heat recovery steam generator (HRSG) units on our dyeing plant boilers. The system captures exhaust heat, reducing natural gas usage by 12%.</p><p>This project is part of our carbon emission reduction plan, reducing operational costs.</p>',
                'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Supplier Audit Performance: TexEurop Achieves 98% Score from H&M',
                'subtitle' => 'Social, environmental, and ethical audits verify outstanding performance',
                'content' => '<p>We are proud to report that TexEurop scored 98% in H&M\'s annual supplier compliance audit, highlighting our social and environmental standards.</p><p>We thank our compliance team for maintaining these excellent standards on the factory floor.</p>',
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Introduction of Antibacterial Fabric Finishing for Medical Garments',
                'subtitle' => 'Adding functional treatments to our product catalog',
                'content' => '<p>TexEurop has developed a new line of medical scrubs and uniforms treated with antibacterial finishes that inhibit microbial growth.</p><p>This functional fabric finish meets international medical standards, ideal for healthcare uniforms.</p>',
                'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'GOTS 7.0 Certification Standards Implemented in Spinning Mills',
                'subtitle' => 'Updating process guidelines to GOTS 7.0 standards',
                'content' => '<p>TexEurop has updated its spinning mill operations to align with GOTS 7.0 guidelines. The updates focus on fiber purity and worker safety.</p><p>This update ensures our yarns meet the highest social and environmental certification standards.</p>',
                'image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Zero Waste to Landfill Initiative: Recycling Textile Scraps',
                'subtitle' => 'Partnering with local recycling mills to process cotton Jhoot scraps',
                'content' => '<p>TexEurop has launched a zero-waste initiative, ensuring 100% of fabric cutting scraps (locally known as "Jhoot") are sent to specialized recycling mills.</p><p>These scraps are processed back into regenerated cotton yarn, promoting circular economy practices.</p>',
                'image' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Optimizing Marker Planning with 3D CAD Software Integration',
                'subtitle' => 'Smart CAD software reduces fabric cost per garment',
                'content' => '<p>Our design studio has integrated advanced 3D CAD modeling and digital marker software. The system allows pattern makers to simulate fabric drape and fit digitally.</p><p>This optimization speeds up buyer sample approvals and reduces fabric waste prior to bulk cutting.</p>',
                'image' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Smart Warehouse Project: RFID Tracking for Finished Garment Cartons',
                'subtitle' => 'Automated carton tracking increases shipping speed and dispatch accuracy',
                'content' => '<p>TexEurop has deployed an RFID-based tracking system in our main export warehouse. Cartons are scanned automatically as they pass RFID gates, updating inventory levels in real-time.</p><p>This system eliminates manual scanning errors and accelerates export logistics.</p>',
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Providing Clean Drinking Water to Local Schools in Siddhirganj',
                'subtitle' => 'Installing water filtration systems as part of our community welfare initiatives',
                'content' => '<p>As part of our community outreach, TexEurop has installed clean drinking water filtration systems in three schools in Siddhirganj, Narayanganj.</p><p>This program provides clean drinking water to over 1,500 students, improving community health.</p>',
                'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Successful Renewal of BSTI Certification for Local Textile Standards',
                'subtitle' => 'Compliance with Bangladesh standards verified for domestic products',
                'content' => '<p>TexEurop has renewed its product certification with the Bangladesh Standards and Testing Institution (BSTI) for local textile specifications.</p><p>This renewal confirms that our fabrics meet national quality and strength criteria.</p>',
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=800&auto=format&fit=crop',
                'read_time' => 3
            ],
            [
                'title' => 'Joint Worker-Management Safety Committee Enhances Workplace Safety',
                'subtitle' => 'Worker representatives actively participate in safety hazard identification',
                'content' => '<p>TexEurop\'s Safety Committee, comprising worker-elected representatives and management staff, held its monthly inspection review.</p><p>This committee allows workers to directly report potential safety hazards, ensuring a safe and compliance-focused work environment.</p>',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Lean Manufacturing: Reducing Setup and Transition Times by 40%',
                'subtitle' => 'Kaizen principles implemented across sewing lines to increase productivity',
                'content' => '<p>Our industrial engineering team has completed a lean manufacturing study. By restructuring line layouts, transition times for new styles have been reduced by 40%.</p><p>This improvement increases overall line output and allows us to handle smaller order runs efficiently.</p>',
                'image' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'Market Report: Organic Cotton Yarn Sourcing Price Trends',
                'subtitle' => 'Analyzing Ne 30/1 combed yarn price fluctuations in global markets',
                'content' => '<p>Global organic cotton yarn prices have stabilized following increased crop yields in India and Central Asia. TexEurop has secured long-term yarn supplies to guarantee stable pricing for buyers.</p><p>We continue to monitor market trends to help our clients plan their procurement budgets.</p>',
                'image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop',
                'read_time' => 5
            ],
            [
                'title' => 'EU CBAM Prep: Tracking Carbon Footprint in Textile Processing',
                'subtitle' => 'Preparing for the European Union\'s Carbon Border Adjustment Mechanism',
                'content' => '<p>TexEurop has initiated a carbon footprint assessment across all production steps, preparing for the EU\'s Carbon Border Adjustment Mechanism (CBAM).</p><p>By tracking emissions from spinning to finishing, we ensure our European clients meet import requirements.</p>',
                'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop',
                'read_time' => 5
            ],
            [
                'title' => 'Training Academy Graduation: 50 Female Operators Promote to Line Supervisors',
                'subtitle' => 'Developing skilled leaders on the shop floor at our Narayanganj plant',
                'content' => '<p>The TexEurop Training Academy celebrated the graduation of 50 female sewing operators who have been promoted to line supervisor roles.</p><p>This graduation represents our commitment to professional development and women\'s leadership in RMG manufacturing.</p>',
                'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
            [
                'title' => 'TexEurop Invests in State-of-the-Art Fabric Quality Inspection Labs',
                'subtitle' => 'Acquiring advanced testing equipment to verify yarn count and fabric pilling',
                'content' => '<p>We have upgraded our quality laboratory with new testing equipment from SDL Atlas, including pilling testers and yarn count analyzers.</p><p>This lab ensures that every roll of fabric meets our clients\' physical strength and shrinkage standards.</p>',
                'image' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop',
                'read_time' => 4
            ],
        ];

        foreach ($postsData as $index => $postInfo) {
            $slug = Str::slug($postInfo['title']);
            // Ensure unique slug
            if (Post::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . ($index + 1);
            }

            Post::create([
                'title' => $postInfo['title'],
                'slug' => $slug,
                'content' => $postInfo['content'],
                'image' => $postInfo['image'],
                'status' => 'published',
                'custom_fields' => [
                    'subtitle' => $postInfo['subtitle'],
                    'read_time' => $postInfo['read_time']
                ],
                'created_at' => now()->subDays(40 - $index),
            ]);
        }
    }
}
