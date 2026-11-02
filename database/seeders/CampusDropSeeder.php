<?php

namespace Database\Seeders;

use App\Models\AiCredit;
use App\Models\Category;
use App\Models\Club;
use App\Models\ClubMember;
use App\Models\Coupon;
use App\Models\Department;
use App\Models\Design;
use App\Models\DesignVersion;
use App\Models\GroupCampaign;
use App\Models\GroupCampaignMember;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Shipment;
use App\Models\Supplier;
use App\Models\SupplierPortfolio;
use App\Models\University;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CampusDropSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Universities
        $buet = University::create([
            'name' => 'Bangladesh University of Engineering and Technology',
            'code' => 'BUET',
            'slug' => 'buet',
            'city' => 'Dhaka',
            'address' => 'Palashi, Dhaka 1000',
            'website' => 'https://buet.ac.bd',
            'logo' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=200&auto=format&fit=crop&q=80',
            'is_active' => true,
        ]);

        $du = University::create([
            'name' => 'University of Dhaka',
            'code' => 'DU',
            'slug' => 'du',
            'city' => 'Dhaka',
            'address' => 'Nilkhet Road, Dhaka 1000',
            'website' => 'https://du.ac.bd',
            'logo' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=200&auto=format&fit=crop&q=80',
            'is_active' => true,
        ]);

        $nsu = University::create([
            'name' => 'North South University',
            'code' => 'NSU',
            'slug' => 'nsu',
            'city' => 'Dhaka',
            'address' => 'Plot 15, Block B, Bashundhara R/A, Dhaka 1229',
            'website' => 'https://northsouth.edu',
            'logo' => 'https://images.unsplash.com/photo-1562774053-701939374585?w=200&auto=format&fit=crop&q=80',
            'is_active' => true,
        ]);

        $bracu = University::create([
            'name' => 'BRAC University',
            'code' => 'BRACU',
            'slug' => 'bracu',
            'city' => 'Dhaka',
            'address' => 'Merul Badda, Dhaka 1212',
            'website' => 'https://bracu.ac.bd',
            'logo' => 'https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?w=200&auto=format&fit=crop&q=80',
            'is_active' => true,
        ]);

        // Departments
        $cseBuet = Department::create(['university_id' => $buet->id, 'name' => 'Computer Science & Engineering', 'code' => 'CSE']);
        $eeeBuet = Department::create(['university_id' => $buet->id, 'name' => 'Electrical & Electronic Engineering', 'code' => 'EEE']);
        $meBuet = Department::create(['university_id' => $buet->id, 'name' => 'Mechanical Engineering', 'code' => 'ME']);

        $cseDu = Department::create(['university_id' => $du->id, 'name' => 'Computer Science & Engineering', 'code' => 'CSE']);
        $bbaDu = Department::create(['university_id' => $du->id, 'name' => 'Institute of Business Administration', 'code' => 'IBA']);

        $eceNsu = Department::create(['university_id' => $nsu->id, 'name' => 'Electrical & Computer Engineering', 'code' => 'ECE']);
        $bbaNsu = Department::create(['university_id' => $nsu->id, 'name' => 'School of Business & Economics', 'code' => 'SBE']);

        // 2. Users (Role-based testing accounts)
        $superAdmin = User::create([
            'name' => 'Farhan Kabir (Super Admin)',
            'email' => 'admin@campusdrop.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'phone' => '+8801711000001',
            'university_id' => $buet->id,
            'department_id' => $cseBuet->id,
            'student_id' => 'ADMIN-001',
            'bio' => 'System Architect and Administrator for CampusDrop platform.',
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Sadia Rahman (Catalog Admin)',
            'email' => 'moderator@campusdrop.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '+8801711000002',
            'university_id' => $du->id,
            'department_id' => $bbaDu->id,
            'student_id' => 'MOD-002',
            'bio' => 'Campus Community Operations & Quality Lead.',
            'status' => 'active',
        ]);

        $clubRep = User::create([
            'name' => 'Tanvir Ahmed (BUET Robotics Rep)',
            'email' => 'club@campusdrop.com',
            'password' => Hash::make('password123'),
            'role' => 'club_rep',
            'phone' => '+8801711000003',
            'university_id' => $buet->id,
            'department_id' => $cseBuet->id,
            'student_id' => '1905044',
            'bio' => 'President, BUET Robotics Society. Organizing RoboCarnival 2026.',
            'status' => 'active',
        ]);

        $designer = User::create([
            'name' => 'Ayesha Siddiqua (Lead Merch Artist)',
            'email' => 'designer@campusdrop.com',
            'password' => Hash::make('password123'),
            'role' => 'designer',
            'phone' => '+8801711000004',
            'university_id' => $du->id,
            'department_id' => $cseDu->id,
            'student_id' => '1802105',
            'bio' => 'Vector illustrator, cyber-aesthetic streetwear creator, and freelance brand designer.',
            'status' => 'active',
        ]);

        $supplierUser = User::create([
            'name' => 'Rafiqul Islam (Vertex Apparels)',
            'email' => 'supplier@campusdrop.com',
            'password' => Hash::make('password123'),
            'role' => 'supplier',
            'phone' => '+8801711000005',
            'bio' => 'Managing Director, Vertex Merch & Screenprinting Hub. Specialized in 320 GSM fleece & DTF prints.',
            'status' => 'active',
        ]);

        $student = User::create([
            'name' => 'Zubair Hossain',
            'email' => 'student@campusdrop.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+8801711000006',
            'university_id' => $nsu->id,
            'department_id' => $eceNsu->id,
            'student_id' => '2111589',
            'bio' => 'Tech enthusiast, CS sophomore, loves oversized hoodies and hackathons.',
            'status' => 'active',
        ]);

        // Allocate AI Credits to users
        foreach ([$superAdmin, $admin, $clubRep, $designer, $student] as $u) {
            AiCredit::create([
                'user_id' => $u->id,
                'balance' => 30,
                'total_used' => 2,
                'tier' => $u->role === 'club_rep' ? 'club' : ($u->role === 'designer' ? 'pro' : 'standard'),
            ]);
        }

        // 3. Suppliers
        $supplier = Supplier::create([
            'user_id' => $supplierUser->id,
            'company_name' => 'Vertex Premium Apparels Ltd.',
            'slug' => 'vertex-premium-apparels',
            'registration_no' => 'REG-DHK-88941',
            'phone' => '+8801711000005',
            'email' => 'sales@vertexapparels.com',
            'city' => 'Dhaka',
            'address' => 'Plot 42, Sector 3, Uttara Industrial Zone, Dhaka',
            'min_order_qty' => 15,
            'avg_lead_days' => 5,
            'capacity_per_week' => 2500,
            'rating' => 4.95,
            'is_verified' => true,
            'bio' => 'Pioneer in campus batch merchandise, screen-print, HD embroidery, high-density puff print, and heavyweight 320 GSM fleece hoodies.',
            'certifications' => ['OEKO-TEX Standard 100', 'GOTS Organic Certified', 'ISO 9001:2015'],
        ]);

        SupplierPortfolio::create([
            'supplier_id' => $supplier->id,
            'title' => 'Varsity Heavyweight Fleece Hoodies',
            'description' => '320 GSM combed fleece with premium metal aglets and chain-stitch embroidered typography.',
            'image_url' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=800&auto=format&fit=crop&q=80',
            'category' => 'Hoodies',
        ]);
        SupplierPortfolio::create([
            'supplier_id' => $supplier->id,
            'title' => 'Esports Sublimated Performance Jersey',
            'description' => 'Breathable dry-fit honeycomb mesh with full-dye heat sublimation.',
            'image_url' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=800&auto=format&fit=crop&q=80',
            'category' => 'Jerseys',
        ]);

        // 4. Clubs
        $roboticsClub = Club::create([
            'university_id' => $buet->id,
            'leader_id' => $clubRep->id,
            'name' => 'BUET Robotics Society',
            'slug' => 'buet-robotics-society',
            'description' => 'The premier robotics and embedded intelligence club of BUET. Creators of national champion combat bots and space rovers.',
            'category' => 'Robotics & Tech',
            'logo' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=200&auto=format&fit=crop&q=80',
            'banner' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1200&auto=format&fit=crop&q=80',
            'is_verified' => true,
        ]);

        ClubMember::create([
            'club_id' => $roboticsClub->id,
            'user_id' => $clubRep->id,
            'role' => 'president',
            'status' => 'active',
        ]);
        ClubMember::create([
            'club_id' => $roboticsClub->id,
            'user_id' => $designer->id,
            'role' => 'designer',
            'status' => 'active',
        ]);

        $duItSociety = Club::create([
            'university_id' => $du->id,
            'leader_id' => $admin->id,
            'name' => 'Dhaka University IT Society (DUITS)',
            'slug' => 'du-it-society',
            'description' => 'Leading student tech movement at University of Dhaka fostering digital skills and nationwide cyber competitions.',
            'category' => 'Technology',
            'logo' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=200&auto=format&fit=crop&q=80',
            'banner' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200&auto=format&fit=crop&q=80',
            'is_verified' => true,
        ]);

        $nsuGamingClub = Club::create([
            'university_id' => $nsu->id,
            'leader_id' => $student->id,
            'name' => 'NSU Computer & Gaming Club',
            'slug' => 'nsu-computer-gaming-club',
            'description' => 'Campus hub for game developers, competitive esports athletes, and software engineers.',
            'category' => 'Esports & Gaming',
            'logo' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=200&auto=format&fit=crop&q=80',
            'banner' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?w=1200&auto=format&fit=crop&q=80',
            'is_verified' => true,
        ]);

        // 5. Product Categories
        $catHoodie = Category::create([
            'name' => 'Hoodies & Fleece',
            'slug' => 'hoodies-fleece',
            'description' => 'Heavyweight fleece, oversized streetwear hoodies, and drop-shoulder silhouettes.',
            'icon' => 'sparkles',
            'image' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=600&auto=format&fit=crop&q=80',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $catTshirt = Category::create([
            'name' => 'T-Shirts & Polos',
            'slug' => 't-shirts-polos',
            'description' => '220 GSM combed organic cotton, boxy fit, DTF and puff screen-printed tees.',
            'icon' => 'shirt',
            'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=600&auto=format&fit=crop&q=80',
            'display_order' => 2,
            'is_active' => true,
        ]);

        $catJersey = Category::create([
            'name' => 'Esports & Sports Jerseys',
            'slug' => 'jerseys',
            'description' => 'Anti-sweat micro-polyester jerseys engineered for esports leagues and sports meets.',
            'icon' => 'zap',
            'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&auto=format&fit=crop&q=80',
            'display_order' => 3,
            'is_active' => true,
        ]);

        $catCaps = Category::create([
            'name' => 'Caps & Headwear',
            'slug' => 'caps-headwear',
            'description' => '6-panel structured snapbacks, vintage dad caps, and 3D puff embroidery.',
            'icon' => 'compass',
            'image' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=600&auto=format&fit=crop&q=80',
            'display_order' => 4,
            'is_active' => true,
        ]);

        $catTote = Category::create([
            'name' => 'Totes & Backpacks',
            'slug' => 'totes-backpacks',
            'description' => 'Heavy-gauge canvas tote bags, laptop daypacks, and waterproof event gear.',
            'icon' => 'shopping-bag',
            'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?w=600&auto=format&fit=crop&q=80',
            'display_order' => 5,
            'is_active' => true,
        ]);

        // 6. Products
        $hoodieProduct = Product::create([
            'category_id' => $catHoodie->id,
            'name' => 'AeroDrop Heavyweight Streetwear Hoodie',
            'slug' => 'aerodrop-heavyweight-hoodie',
            'description' => 'Engineered with 320 GSM brushed French Terry cotton. Double-layered hood, kangaroo pocket, ribbed side gussets, and pre-shrunk fabric built to last through years of campus life.',
            'base_price' => 1250.00,
            'default_model_type' => 'hoodie',
            'is_customizable' => true,
            'min_bulk_quantity' => 15,
            'featured_image' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=800&auto=format&fit=crop&q=80',
            'gallery_images' => [
                'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=800&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1509967419530-da38b4704bc6?w=800&auto=format&fit=crop&q=80',
            ],
            'specifications' => [
                'Fabric' => '80% Combed Cotton, 20% Polyester Anti-Pilling Fleece',
                'Weight' => '320 GSM Heavyweight',
                'Fit' => 'Modern Relaxed Drop-Shoulder',
                'Pockets' => 'Reinforced Bar-Tacked Kangaroo Pocket',
                'Drawstrings' => 'Braided Cotton with Gunmetal Aglets',
                'Origin' => 'Sourced & Crafted in Gazipur, Bangladesh',
            ],
            'is_active' => true,
        ]);

        $teeProduct = Product::create([
            'category_id' => $catTshirt->id,
            'name' => 'Quantum Boxy-Fit Heavy Cotton Tee',
            'slug' => 'quantum-boxy-fit-tee',
            'description' => 'Our flagship 220 GSM combed cotton t-shirt with tight collar ribbing that never sags. Perfect base canvas for high-definition DTF artwork and screen prints.',
            'base_price' => 580.00,
            'default_model_type' => 'tshirt',
            'is_customizable' => true,
            'min_bulk_quantity' => 20,
            'featured_image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
            'gallery_images' => [
                'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&auto=format&fit=crop&q=80',
            ],
            'specifications' => [
                'Fabric' => '100% Ring-Spun Combed Organic Cotton',
                'Weight' => '220 GSM Medium-Heavyweight',
                'Collar' => '1.25 inch Lycra Ribbed Crewneck',
                'Stitching' => 'Double-needle hem and sleeve edges',
                'Colorfastness' => 'Grade 4+ Reactive Dyeing',
            ],
            'is_active' => true,
        ]);

        $jerseyProduct = Product::create([
            'category_id' => $catJersey->id,
            'name' => 'Apex Pro Cyber Esports Jersey',
            'slug' => 'apex-pro-cyber-jersey',
            'description' => 'Aerodynamic athletic cut made of 160 GSM moisture-wicking honeycomb mesh. Unlimited full-coverage digital sublimation printing for custom gamertags, university emblems, and sponsor logos.',
            'base_price' => 750.00,
            'default_model_type' => 'jersey',
            'is_customizable' => true,
            'min_bulk_quantity' => 10,
            'featured_image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=800&auto=format&fit=crop&q=80',
            'gallery_images' => [
                'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=800&auto=format&fit=crop&q=80',
            ],
            'specifications' => [
                'Fabric' => '100% Quick-Dry Polyester Honeycomb Mesh',
                'Print' => 'All-Over Italian Sublimation (Zero Fading)',
                'Anti-Odor' => 'Silver-Ion Antimicrobial Treatment',
                'Collar' => 'Ergonomic V-Neck / Mandarin Hybrid',
            ],
            'is_active' => true,
        ]);

        $capProduct = Product::create([
            'category_id' => $catCaps->id,
            'name' => 'Heritage 6-Panel Structured Snapback',
            'slug' => 'heritage-structured-snapback',
            'description' => 'Structured crown, flat or curved visor option, wool-blend fabric with brass buckled backstrap or classic snapback closure. Supports high-density 3D puff embroidery.',
            'base_price' => 450.00,
            'default_model_type' => 'cap',
            'is_customizable' => true,
            'min_bulk_quantity' => 25,
            'featured_image' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=800&auto=format&fit=crop&q=80',
            'gallery_images' => [
                'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=800&auto=format&fit=crop&q=80',
            ],
            'specifications' => [
                'Structure' => '6-Panel High Crown Buckram',
                'Eyelets' => '6 Embroidered Ventilation Eyelets',
                'Closure' => 'Adjustable Plastic Snap / Antique Brass Buckle',
            ],
            'is_active' => true,
        ]);

        $toteProduct = Product::create([
            'category_id' => $catTote->id,
            'name' => 'Campus Canvas Minimalist Tote',
            'slug' => 'campus-canvas-minimalist-tote',
            'description' => '16 oz heavy duck cotton canvas, reinforced cross-stitched handles, interior zippered pocket for phone and keys, and generous 18L capacity for books, laptops, and everyday campus gear.',
            'base_price' => 380.00,
            'default_model_type' => 'tote',
            'is_customizable' => true,
            'min_bulk_quantity' => 30,
            'featured_image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?w=800&auto=format&fit=crop&q=80',
            'gallery_images' => [
                'https://images.unsplash.com/photo-1544816155-12df9643f363?w=800&auto=format&fit=crop&q=80',
            ],
            'specifications' => [
                'Fabric' => '100% Unbleached Eco Canvas (16 oz)',
                'Dimensions' => '42cm x 38cm x 10cm Base Gusset',
                'Handles' => '65cm Reinforced Cotton Webbing Straps',
            ],
            'is_active' => true,
        ]);

        // Product Variants (Colors & Sizes)
        $colors = [
            ['name' => 'Obsidian Black', 'hex' => '#0F172A'],
            ['name' => 'Electric Violet', 'hex' => '#7C3AED'],
            ['name' => 'Arctic White', 'hex' => '#F8FAFC'],
            ['name' => 'Midnight Indigo', 'hex' => '#1E1B4B'],
            ['name' => 'Forest Emerald', 'hex' => '#064E3B'],
        ];

        foreach ([$hoodieProduct, $teeProduct, $jerseyProduct] as $prod) {
            foreach ($colors as $col) {
                foreach (['S', 'M', 'L', 'XL', 'XXL'] as $sz) {
                    ProductVariant::create([
                        'product_id' => $prod->id,
                        'size' => $sz,
                        'color_name' => $col['name'],
                        'color_hex' => $col['hex'],
                        'stock_quantity' => rand(30, 150),
                        'additional_price' => ($sz === 'XXL') ? 50.00 : 0.00,
                        'sku' => strtoupper(substr($prod->slug, 0, 4) . '-' . substr($col['name'], 0, 3) . '-' . $sz),
                    ]);
                }
            }
        }

        // Product Materials
        ProductMaterial::create([
            'product_id' => $hoodieProduct->id,
            'name' => 'Heavyweight French Terry (320 GSM)',
            'description' => 'Ultra-dense knit with soft loopback interior, zero shrinkage, winter warmth.',
            'gsm' => 320,
            'eco_certified' => true,
            'additional_cost' => 0.00,
        ]);
        ProductMaterial::create([
            'product_id' => $hoodieProduct->id,
            'name' => 'Organic Carbon-Brushed Fleece (360 GSM Luxury)',
            'description' => 'Heaviest grade available in South Asia, velvety suede-touch exterior finish.',
            'gsm' => 360,
            'eco_certified' => true,
            'additional_cost' => 150.00,
        ]);

        ProductMaterial::create([
            'product_id' => $teeProduct->id,
            'name' => '100% Combed Compact Cotton (220 GSM)',
            'description' => 'Silky smooth handfeel, enzyme-washed, minimal fuzz.',
            'gsm' => 220,
            'eco_certified' => true,
            'additional_cost' => 0.00,
        ]);

        // 7. Community & Club Designs
        $design1 = Design::create([
            'user_id' => $designer->id,
            'club_id' => $roboticsClub->id,
            'product_id' => $hoodieProduct->id,
            'title' => 'BUET Cyber Mecha MechRobotics Hoodie',
            'slug' => 'buet-cyber-mecha-hoodie',
            'description' => 'Futuristic cybernetic mascot with glowing neon circuit vectors and minimal isometric typography.',
            'preview_image' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=800&auto=format&fit=crop&q=80',
            'print_file_url' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=1000&auto=format&fit=crop&q=80',
            'placement_data' => [
                'garment_color' => '#0F172A',
                'front' => [
                    'artwork_url' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&auto=format&fit=crop&q=80',
                    'scale' => 0.65,
                    'x' => 0,
                    'y' => -0.15,
                    'rotation' => 0,
                ],
                'back' => [
                    'text' => 'BUET ROBOTICS SOCIETY // 2026',
                    'font' => 'monospace',
                    'color' => '#38BDF8',
                    'y' => 0.2,
                ],
            ],
            'is_public' => true,
            'is_approved_for_sale' => true,
            'views_count' => 1420,
            'likes_count' => 380,
            'sales_count' => 95,
        ]);

        DesignVersion::create([
            'design_id' => $design1->id,
            'version_number' => 1,
            'configuration' => $design1->placement_data,
            'preview_image' => $design1->preview_image,
            'change_notes' => 'Initial concept release for RoboCarnival 2026',
            'created_by' => $designer->id,
        ]);

        $design2 = Design::create([
            'user_id' => $designer->id,
            'club_id' => $duItSociety->id,
            'product_id' => $teeProduct->id,
            'title' => 'Dhaka Curzon Hall Minimalist Vector Tee',
            'slug' => 'du-curzon-hall-minimalist-tee',
            'description' => 'Architectural linework illustration of Curzon Hall blended with retro-futuristic red brick tones.',
            'preview_image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
            'print_file_url' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=1000&auto=format&fit=crop&q=80',
            'placement_data' => [
                'garment_color' => '#F8FAFC',
                'front' => [
                    'artwork_url' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=600&auto=format&fit=crop&q=80',
                    'scale' => 0.55,
                    'x' => 0,
                    'y' => -0.05,
                ],
            ],
            'is_public' => true,
            'is_approved_for_sale' => true,
            'views_count' => 960,
            'likes_count' => 245,
            'sales_count' => 64,
        ]);

        $design3 = Design::create([
            'user_id' => $student->id,
            'club_id' => $nsuGamingClub->id,
            'product_id' => $jerseyProduct->id,
            'title' => 'NSU Gladiators Valorant Division Jersey',
            'slug' => 'nsu-gladiators-valorant-jersey',
            'description' => 'Electric cyan & neon purple cyberpunk geometric shards with personalized gamer tag field.',
            'preview_image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=800&auto=format&fit=crop&q=80',
            'print_file_url' => 'https://images.unsplash.com/photo-1550684848-fac1c5b4e853?w=1000&auto=format&fit=crop&q=80',
            'placement_data' => [
                'garment_color' => '#1E1B4B',
                'front' => [
                    'artwork_url' => 'https://images.unsplash.com/photo-1550684848-fac1c5b4e853?w=600&auto=format&fit=crop&q=80',
                    'scale' => 0.7,
                    'x' => 0,
                    'y' => 0,
                ],
            ],
            'is_public' => true,
            'is_approved_for_sale' => true,
            'views_count' => 840,
            'likes_count' => 195,
            'sales_count' => 48,
        ]);

        // 8. Active Group Campaigns
        $campaign1 = GroupCampaign::create([
            'club_id' => $roboticsClub->id,
            'creator_id' => $clubRep->id,
            'product_id' => $hoodieProduct->id,
            'design_id' => $design1->id,
            'title' => 'BUET RoboCarnival 2026 Official Batch Hoodie Drop',
            'slug' => 'buet-robocarnival-2026-hoodie-drop',
            'description' => 'The official premium batch hoodie for RoboCarnival 2026 participants, volunteers, and alumni. Hit higher quantities to unlock discounted price tiers for everyone!',
            'target_quantity' => 100,
            'current_quantity' => 74,
            'min_order_qty' => 25,
            'base_price' => 1250.00,
            'tier_1_qty' => 30,
            'tier_1_price' => 1100.00,
            'tier_2_qty' => 60,
            'tier_2_price' => 980.00,
            'tier_3_qty' => 100,
            'tier_3_price' => 890.00,
            'deadline' => Carbon::now()->addDays(9),
            'status' => 'active',
            'cover_image' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=1000&auto=format&fit=crop&q=80',
            'is_featured' => true,
        ]);

        // Add participants to campaign 1
        GroupCampaignMember::create([
            'group_campaign_id' => $campaign1->id,
            'user_id' => $student->id,
            'size' => 'L',
            'color' => 'Obsidian Black',
            'quantity' => 2,
            'unit_price' => 980.00,
            'total_amount' => 1960.00,
            'payment_status' => 'paid',
            'trx_id' => 'TRX' . strtoupper(Str::random(10)),
            'payment_method' => 'bkash',
        ]);
        GroupCampaignMember::create([
            'group_campaign_id' => $campaign1->id,
            'user_id' => $designer->id,
            'size' => 'M',
            'color' => 'Obsidian Black',
            'quantity' => 1,
            'unit_price' => 980.00,
            'total_amount' => 980.00,
            'payment_status' => 'paid',
            'trx_id' => 'TRX' . strtoupper(Str::random(10)),
            'payment_method' => 'nagad',
        ]);

        $campaign2 = GroupCampaign::create([
            'club_id' => $duItSociety->id,
            'creator_id' => $admin->id,
            'product_id' => $teeProduct->id,
            'design_id' => $design2->id,
            'title' => 'DU IT Society National Hackathon Official Tee',
            'slug' => 'du-hackathon-official-tee',
            'description' => 'High-GSM combed organic cotton tee celebrating national tech innovators. Target tier: 150 participants.',
            'target_quantity' => 150,
            'current_quantity' => 112,
            'min_order_qty' => 30,
            'base_price' => 580.00,
            'tier_1_qty' => 50,
            'tier_1_price' => 490.00,
            'tier_2_qty' => 100,
            'tier_2_price' => 430.00,
            'tier_3_qty' => 150,
            'tier_3_price' => 380.00,
            'deadline' => Carbon::now()->addDays(5),
            'status' => 'active',
            'cover_image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=1000&auto=format&fit=crop&q=80',
            'is_featured' => true,
        ]);

        // 9. Orders
        $order = Order::create([
            'order_number' => 'CD-' . strtoupper(Str::random(8)),
            'user_id' => $student->id,
            'supplier_id' => $supplier->id,
            'order_type' => 'direct',
            'status' => 'production_started',
            'subtotal' => 1250.00,
            'discount' => 100.00,
            'shipping_fee' => 60.00,
            'tax' => 0.00,
            'total' => 1210.00,
            'payment_status' => 'paid',
            'payment_method' => 'bkash',
            'trx_id' => 'BKASH' . rand(10000000, 99999999),
            'shipping_address' => [
                'full_name' => 'Zubair Hossain',
                'phone' => '+8801711000006',
                'university' => 'North South University',
                'hall_or_hostel' => 'Bashundhara R/A Block C, House 22',
                'city' => 'Dhaka',
                'postal_code' => '1229',
            ],
            'notes' => 'Deliver before 5 PM on weekdays if possible.',
            'qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=CD-ORDER-VERIFIED-2026',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $hoodieProduct->id,
            'design_id' => $design1->id,
            'size' => 'L',
            'color' => 'Obsidian Black',
            'quantity' => 1,
            'unit_price' => 1250.00,
            'total_price' => 1250.00,
            'customization_data' => $design1->placement_data,
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'pending_confirmation',
            'comment' => 'Order placed by customer via bKash payment.',
            'changed_by' => $student->id,
        ]);
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'payment_confirmed',
            'comment' => 'bKash merchant API verified payment of BDT 1210.00',
            'changed_by' => $superAdmin->id,
        ]);
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'supplier_assigned',
            'comment' => 'Assigned to Vertex Premium Apparels Ltd. for production.',
            'changed_by' => $admin->id,
        ]);
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'production_started',
            'comment' => 'Cut & sew fleece pattern finalized; DTF print curing in progress.',
            'changed_by' => $supplierUser->id,
        ]);

        Shipment::create([
            'order_id' => $order->id,
            'tracking_number' => 'STDF-8839210-BD',
            'courier_name' => 'Steadfast Courier',
            'tracking_url' => 'https://steadfast.com.bd/t/STDF-8839210-BD',
            'status' => 'processing',
            'estimated_delivery' => Carbon::now()->addDays(3),
        ]);

        // 10. Coupons
        Coupon::create([
            'code' => 'CAMPUS10',
            'type' => 'percentage',
            'value' => 10.00,
            'min_order_amount' => 500.00,
            'max_discount' => 250.00,
            'usage_limit' => 500,
            'times_used' => 42,
            'starts_at' => Carbon::now()->subDays(5),
            'expires_at' => Carbon::now()->addMonths(6),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'FREESHIP',
            'type' => 'fixed',
            'value' => 60.00,
            'min_order_amount' => 1000.00,
            'max_discount' => 60.00,
            'usage_limit' => 200,
            'times_used' => 18,
            'starts_at' => Carbon::now()->subDays(5),
            'expires_at' => Carbon::now()->addMonths(3),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'ROBOCARNIVAL',
            'type' => 'fixed',
            'value' => 150.00,
            'min_order_amount' => 1200.00,
            'max_discount' => 150.00,
            'usage_limit' => 100,
            'times_used' => 27,
            'starts_at' => Carbon::now()->subDays(2),
            'expires_at' => Carbon::now()->addDays(20),
            'is_active' => true,
        ]);

        // 11. Reviews
        Review::create([
            'user_id' => $student->id,
            'product_id' => $hoodieProduct->id,
            'supplier_id' => $supplier->id,
            'rating' => 5,
            'comment' => 'The fleece weight is genuine 320 GSM! Absolutely warm and the 3D customizer print placed accurately on the chest. Best campus merch experience ever.',
            'is_approved' => true,
        ]);

        Review::create([
            'user_id' => $designer->id,
            'product_id' => $teeProduct->id,
            'supplier_id' => $supplier->id,
            'rating' => 5,
            'comment' => 'The color fastness and collar elasticity are top tier. As a designer, I love seeing my vector art rendered crisply onto high-density cotton.',
            'is_approved' => true,
        ]);
    }
}
