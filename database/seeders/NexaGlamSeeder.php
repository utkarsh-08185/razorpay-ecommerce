<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NexaGlamSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create or Update Administrator
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'NexaGlam Admin',
                'password' => Hash::make('1234567890'),
                'role' => 'admin',
                'age' => 28,
                'date_of_birth' => '1998-05-15',
                'phone' => '+91 98765 43210',
                'is_active' => true,
            ]
        );

        // 2. Create or Update Demo Customer
        $customer = User::updateOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Aarav Sharma',
                'password' => Hash::make('1234567890'),
                'role' => 'customer',
                'age' => 24,
                'date_of_birth' => '2002-08-20',
                'phone' => '+91 99250 70310',
                'is_active' => true,
            ]
        );

        // Ensure user id 1 is active with a role if present
        $firstUser = User::find(1);
        if ($firstUser && empty($firstUser->role)) {
            $firstUser->role = 'customer';
            $firstUser->save();
        }

        // Demo Address for Customer
        Address::updateOrCreate(
            ['user_id' => $customer->id, 'recipient_name' => 'Aarav Sharma'],
            [
                'phone' => '+91 99250 70310',
                'address_line_1' => 'Flat 402, Signature Heights',
                'address_line_2' => 'Indiranagar 100ft Road',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'postal_code' => '560038',
                'country' => 'India',
                'is_default' => true,
            ]
        );

        // 3. Luxury Skincare Categories
        $categoriesData = [
            [
                'name' => 'Face',
                'slug' => 'face',
                'description' => 'Multi-ceramide barrier repair cremes, cellular radiance gel-creams, and botanical gentle cleansing mists.',
                'image' => 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Serums',
                'slug' => 'serums',
                'description' => 'High-potency clinical elixirs, concentrated multi-peptides, 15% Vitamin C, and pure hyaluronic acid droppers.',
                'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Hair',
                'slug' => 'hair',
                'description' => 'Ayurvedic scalp density oils, peptide root treatments, keratin molecular bond repair masks, and botanical gloss serums.',
                'image' => 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Body',
                'slug' => 'body',
                'description' => 'Crushed bamboo and squalane resurfacing polishes, whipped multi-ceramide soufflés, and firming botanical oils.',
                'image' => 'https://images.unsplash.com/photo-1599305090598-fe179d501227?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Nails',
                'slug' => 'nails',
                'description' => 'Restorative keratin nail elixirs, cold-pressed rosehip cuticle pens, and long-wear diamond glass lacquers.',
                'image' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Makeup',
                'slug' => 'makeup',
                'description' => 'Clean skincare-infused beauty: luminous peptide skin tints, velvet cushion lip soufflés, and dewy botanical cheek pigments.',
                'image' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Eye Care',
                'slug' => 'eye-care',
                'description' => 'Caffeine and copper peptide de-puffing balms, 24K bio-gold firming elixirs, and dark-circle correcting nectars.',
                'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Sun Care',
                'slug' => 'sun-care',
                'description' => 'Invisible broad-spectrum SPF 50+ PA++++ mineral veils, cica-infused hydration fluids, and antioxidant solar shields.',
                'image' => 'https://images.unsplash.com/photo-1617897903246-719242758050?w=800&auto=format&fit=crop&q=80',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[$catData['slug']] = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
        }

        // 4. Luxury Skincare Compilation Products (24 curated pieces)
        $productsData = [
            // SERUMS
            [
                'category_slug' => 'serums',
                'name' => '15% Ethyl Vitamin C + Ferulic Acid Radiance Dropper',
                'sku' => 'NG-SER-001',
                'selling_price' => 1499,
                'marked_price' => 1999,
                'stock_quantity' => 85,
                'is_featured' => true,
                'description' => 'Clinical-grade 15% Ethyl Ascorbic Acid stabilized with 1% Ferulic Acid and Japanese Camellia extract. Targets hyperpigmentation, uneven skin tone, and dullness while providing all-day antioxidant defense against pollution and UV stress.',
                'fabric_details' => '15% Ethyl Ascorbic Acid + 1% Ferulic Acid + Japanese Camellia. pH 3.6. 100% Fragrance-Free, Non-Comedogenic, Vegan.',
                'images' => [
                    'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30ml', '50ml'],
                'colors' => ['Amber UV Glass Dropper', 'Frosted Glass Dropper'],
            ],
            [
                'category_slug' => 'serums',
                'name' => 'Multi-Peptide + Copper Tripeptide-1 Firming Concentrate',
                'sku' => 'NG-SER-002',
                'selling_price' => 2199,
                'marked_price' => 2799,
                'stock_quantity' => 60,
                'is_featured' => true,
                'description' => 'An ultra-advanced cellular elixir featuring Matrixyl 3000, Argireline, and pure Copper Tripeptide-1. Clinically formulated to visibly enhance dermal elasticity, soften expression lines, and restore smooth, resilient bounce.',
                'fabric_details' => '3% Matrixyl 3000 + 1% Copper Tripeptide-1 + Snow Mushroom Hyaluronic. Paraben-free, Cruelty-free.',
                'images' => [
                    'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30ml', '50ml'],
                'colors' => ['Cobalt Blue Dropper', 'Frosted Glass Dropper'],
            ],
            [
                'category_slug' => 'serums',
                'name' => '2% Pure Hyaluronic + Polyglutamic Deep Hydration Elixir',
                'sku' => 'NG-SER-003',
                'selling_price' => 1199,
                'marked_price' => 1599,
                'stock_quantity' => 90,
                'is_featured' => false,
                'description' => 'Multi-depth moisture replenishment with 5 molecular weights of pure Hyaluronic Acid and 1% Polyglutamic Acid to lock in 4000x its weight in water. Quenches dehydrated barrier layers instantly without stickiness.',
                'fabric_details' => '5 Multi-Weight Hyaluronic Acids + 1% Polyglutamic Acid + Panthenol B5. Hypoallergenic.',
                'images' => [
                    'https://images.unsplash.com/photo-1563178406-4cdc2923acbc?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30ml', '50ml'],
                'colors' => ['Clear Glass Pipette', 'Ultra-Clean Pump'],
            ],
            [
                'category_slug' => 'serums',
                'name' => '0.2% Micro-Encapsulated Retinaldehyde Night Renewal Oil',
                'sku' => 'NG-SER-004',
                'selling_price' => 2499,
                'marked_price' => 3199,
                'stock_quantity' => 50,
                'is_featured' => true,
                'description' => 'Next-generation Retinaldehyde converts 11x faster than traditional retinol for rapid cellular turnover with zero redness. Infused into organic cold-pressed Marula and Centella Asiatica phytosterols.',
                'fabric_details' => '0.2% Encapsulated Retinal + Cold-Pressed Marula Oil + Centella Phytosterols. For evening ritual.',
                'images' => [
                    'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30ml'],
                'colors' => ['Opaque Amber Dropper', 'UV Shield Bottle'],
            ],

            // FACE
            [
                'category_slug' => 'face',
                'name' => 'Ceramide Complex Cellular Barrier Recovery Creme',
                'sku' => 'NG-FAC-001',
                'selling_price' => 1850,
                'marked_price' => 2399,
                'stock_quantity' => 75,
                'is_featured' => true,
                'description' => 'A velvet barrier balm mimicking the skin natural lipid structure with 5 bio-identical ceramides, cholesterol, and golden oat lipids. Rebuilds compromised acid mantles and soothes sensitized tropical skin.',
                'fabric_details' => '5 Essential Ceramides (EOP, NP, AP, AS, NS) + 2% Phytosphingosine + Golden Oat Lipids.',
                'images' => [
                    'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['50ml', '100ml'],
                'colors' => ['Frosted Glass Jar', 'Airless Pump Jar'],
            ],
            [
                'category_slug' => 'face',
                'name' => 'Swiss Alpine Edelweiss Radiance Day Gel-Cream',
                'sku' => 'NG-FAC-002',
                'selling_price' => 1699,
                'marked_price' => 2199,
                'stock_quantity' => 65,
                'is_featured' => false,
                'description' => 'Weightless whipped water-gel formulated with wild-harvested Swiss Alpine Edelweiss and 4% Niacinamide. Delivers 72-hour continuous hydration, refines pore texture, and impart a dewy porcelain glow.',
                'fabric_details' => 'Leontopodium Alpinum Meristem Cell Culture + Niacinamide 4% + Pure Squalane. Non-oily finish.',
                'images' => [
                    'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['50ml', '100ml'],
                'colors' => ['Porcelain Glass Jar', 'Luxe Silver Trim'],
            ],
            [
                'category_slug' => 'face',
                'name' => 'Gentle Amino Acid Velvet Cleansing Foam',
                'sku' => 'NG-FAC-003',
                'selling_price' => 999,
                'marked_price' => 1399,
                'stock_quantity' => 110,
                'is_featured' => false,
                'description' => 'A sulfate-free pH-balanced cleanser utilizing pure apple amino acids to dissolve impurities and waterproof cosmetics while preserving delicate lipid barriers. Leaves skin cushioned and supple.',
                'fabric_details' => 'Apple Amino Acids + Chamomile Hydrosol + Tasmanian Mountain Pepper Berry. pH 5.5.',
                'images' => [
                    'https://images.unsplash.com/photo-1608248597359-e9381dbbeec8?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['150ml', '200ml'],
                'colors' => ['Soft Matte Pump', 'Eco Refill Pouch'],
            ],
            [
                'category_slug' => 'face',
                'name' => 'Himalayan Wild Damask Rose Hydrating Essence Mist',
                'sku' => 'NG-FAC-004',
                'selling_price' => 1299,
                'marked_price' => 1699,
                'stock_quantity' => 70,
                'is_featured' => false,
                'description' => 'Steam-distilled from fresh Kashmiri and Himalayan Damask roses at dawn. Enriched with mineral copper peptides and humectants to revitalize tired skin, reset makeup, and drench the epidermis in antioxidant flora.',
                'fabric_details' => '100% Steam-Distilled Rosa Damascena Floral Water + Copper Peptides + Electrolyte Complex.',
                'images' => [
                    'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1608248597359-e9381dbbeec8?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['100ml'],
                'colors' => ['Micro-Fine Gold Mist', 'Frosted Glass Bottle'],
            ],

            // HAIR
            [
                'category_slug' => 'hair',
                'name' => 'Nilgiri Rosemary & Cold-Pressed Argan Scalp Revival Oil',
                'sku' => 'NG-HAR-001',
                'selling_price' => 1399,
                'marked_price' => 1899,
                'stock_quantity' => 95,
                'is_featured' => true,
                'description' => 'A potent botanical trichological elixir crafted with high-altitude Nilgiri Rosemary, Cold-Pressed Moroccan Argan, and Bhringraj roots. Stimulates micro-circulation in hair follicles and promotes visible strand density.',
                'fabric_details' => 'Steam-Distilled Rosemary Oil + Cold-Pressed Argan + Amla & Bhringraj Infusion. 100% Pure Plant Oil.',
                'images' => [
                    'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1631729371254-42c2892f0e6e?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['50ml', '100ml'],
                'colors' => ['Precision Scalp Dropper', 'Vintage Amber Bottle'],
            ],
            [
                'category_slug' => 'hair',
                'name' => 'Keratin & Silk Protein Molecular Bond Repair Hair Mask',
                'sku' => 'NG-HAR-002',
                'selling_price' => 1750,
                'marked_price' => 2299,
                'stock_quantity' => 60,
                'is_featured' => false,
                'description' => 'Patented biomimetic peptide chain repairs broken disulfide bonds caused by heat styling, color processing, and environmental hard water. Reconstructs hair cortex integrity in a single 10-minute treatment.',
                'fabric_details' => 'Biomimetic Keratin Oligopeptides + Hydrolyzed Silk + Raw Amazonian Murumuru Butter.',
                'images' => [
                    'https://images.unsplash.com/photo-1631729371254-42c2892f0e6e?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['200ml'],
                'colors' => ['Onyx Atelier Tub', 'Gold Monogram Jar'],
            ],
            [
                'category_slug' => 'hair',
                'name' => 'Golden Jojoba & Camellia Anti-Frizz Gloss Serum',
                'sku' => 'NG-HAR-003',
                'selling_price' => 1199,
                'marked_price' => 1599,
                'stock_quantity' => 80,
                'is_featured' => false,
                'description' => 'Silicone-free botanical smoothing gloss engineered with golden Jojoba and Camellia Japonica seeds. Tames humidity-induced frizz, seals flyaways, and creates mirror-like reflective shine without weighing down strands.',
                'fabric_details' => 'Virgin Golden Jojoba + Camellia Seed Oil + Plant Hemisqualane. Heat protection up to 230°C.',
                'images' => [
                    'https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['50ml', '100ml'],
                'colors' => ['Liquid Gold Pump', 'Travel Slim Vial'],
            ],

            // BODY
            [
                'category_slug' => 'body',
                'name' => 'Crushed Bamboo & Squalane Resurfacing Body Polish',
                'sku' => 'NG-BOD-001',
                'selling_price' => 1450,
                'marked_price' => 1950,
                'stock_quantity' => 70,
                'is_featured' => true,
                'description' => 'A luxurious spa treatment combining ultra-fine crushed Himalayan bamboo particles with sugarcane glycolic acid and pure olive squalane. Buffs away dry patches, smoothens keratosis pilaris, and leaves skin silk-soft.',
                'fabric_details' => 'Micro-Fine Bamboo Stem Exfoliants + 10% Plant Squalane + Sweet Almond Lipids.',
                'images' => [
                    'https://images.unsplash.com/photo-1599305090598-fe179d501227?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1512290900672-1f5be57d19a4?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['200ml', '300ml'],
                'colors' => ['Natural Stone Glass Jar', 'Luxe Brass Cap'],
            ],
            [
                'category_slug' => 'body',
                'name' => 'Whipped Shea & 3-Ceramide Velvet Body Soufflé',
                'sku' => 'NG-BOD-002',
                'selling_price' => 1699,
                'marked_price' => 2199,
                'stock_quantity' => 65,
                'is_featured' => false,
                'description' => 'Cloud-like body butter infused with cold-pressed Nilotica Shea, 3 skin-identical ceramides, and 3% Niacinamide. Penetrates deep dermal layers immediately for 48-hour continuous moisture retention.',
                'fabric_details' => 'Cold-Pressed Nilotica Shea + Ceramides NP/AP/EOP + Niacinamide 3%. Fast-absorbing.',
                'images' => [
                    'https://images.unsplash.com/photo-1512290900672-1f5be57d19a4?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1599305090598-fe179d501227?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['200ml'],
                'colors' => ['Ivory Ceramic Jar', 'Minimalist Aluminum Tub'],
            ],
            [
                'category_slug' => 'body',
                'name' => 'Botanical AHA Glow Exfoliating Shower Emulsion',
                'sku' => 'NG-BOD-003',
                'selling_price' => 1250,
                'marked_price' => 1650,
                'stock_quantity' => 90,
                'is_featured' => false,
                'description' => 'A therapeutic shower gel formulated with 5% Lactic Acid and 1% Salicylic Acid to clarify pores, prevent body breakouts, and illuminate skin texture. Scented with wild Bergamot and Vetiver distillates.',
                'fabric_details' => '5% Lactic Acid + 1% Salicylic Acid + Vetiver & Italian Bergamot Essential Extracts.',
                'images' => [
                    'https://images.unsplash.com/photo-1608248597359-e9381dbbeec8?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['250ml', '400ml'],
                'colors' => ['Eco-Luxe Pump Dispenser', 'Recycled Amber Bottle'],
            ],

            // NAILS
            [
                'category_slug' => 'nails',
                'name' => 'Cold-Pressed Rosehip & Vitamin E Cuticle Infusion Pen',
                'sku' => 'NG-NAI-001',
                'selling_price' => 950,
                'marked_price' => 1299,
                'stock_quantity' => 120,
                'is_featured' => false,
                'description' => 'A portable, spill-proof dispensing pen containing virgin Chilean Rosehip seed oil, d-Alpha Tocopherol, and Jojoba esters. Softens hardened cuticles, accelerates nail matrix recovery, and prevents hangnails.',
                'fabric_details' => 'Organic Rosa Rubiginosa Seed Oil + Natural Vitamin E + Jojoba Esters. Precision tip.',
                'images' => [
                    'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['5ml', '10ml Duo'],
                'colors' => ['Precision Brush Pen', 'Rose Gold Finish'],
            ],
            [
                'category_slug' => 'nails',
                'name' => 'Restorative Keratin & Calcium Shield Strengthening Elixir',
                'sku' => 'NG-NAI-002',
                'selling_price' => 1099,
                'marked_price' => 1499,
                'stock_quantity' => 85,
                'is_featured' => true,
                'description' => 'Clinical nail treatment fortified with bio-fermented keratin peptides, calcium pantothenate, and bamboo silica. Rebuilds peeling, brittle, and damaged nails within 14 days of application.',
                'fabric_details' => 'Bio-Available Keratin Peptide + Calcium Pantothenate + Bamboo Silica. Formaldehyde-Free.',
                'images' => [
                    'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['15ml'],
                'colors' => ['Diamond Glass Vial', 'Frosted Dropper'],
            ],
            [
                'category_slug' => 'nails',
                'name' => 'Glass-Shine Gel Finish Breathable Lacquer — Bare Petal',
                'sku' => 'NG-NAI-003',
                'selling_price' => 899,
                'marked_price' => 1199,
                'stock_quantity' => 100,
                'is_featured' => false,
                'description' => 'A clean, 21-free breathable luxury nail lacquer providing 10 days of chip-resistant, cushion-like gel shine without UV lamp curing. Formulated with organic bamboo silica for strengthening.',
                'fabric_details' => '21-Free Breathable Formula + Bamboo Silica + Oxygen-Permeable Polymer Matrix.',
                'images' => [
                    'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['12ml'],
                'colors' => ['Bare Petal', 'Cashmere Nude', 'Crimson Velvet'],
            ],

            // MAKEUP
            [
                'category_slug' => 'makeup',
                'name' => 'Luminous Peptide Serum Skin Tint SPF 30',
                'sku' => 'NG-MAK-001',
                'selling_price' => 1950,
                'marked_price' => 2499,
                'stock_quantity' => 75,
                'is_featured' => true,
                'description' => 'A hybrid serum makeup foundation that unifies skincare and clean pigment. Infused with copper peptides, hyaluronic spheres, and non-nano zinc oxide for a breathable second-skin dewy finish with broad UV defense.',
                'fabric_details' => 'Copper Peptides + Hyaluronic Spheres + Non-Nano Zinc Oxide SPF 30. Non-comedogenic.',
                'images' => [
                    'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1515688594390-b649af70d282?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30ml'],
                'colors' => ['01 Ivory Glow', '02 Warm Honey', '03 Golden Toffee', '04 Rich Cocoa'],
            ],
            [
                'category_slug' => 'makeup',
                'name' => 'Velvet Cushion Hydrating Lip Soufflé',
                'sku' => 'NG-MAK-002',
                'selling_price' => 1299,
                'marked_price' => 1699,
                'stock_quantity' => 90,
                'is_featured' => false,
                'description' => 'A featherweight whipped lip cream delivering blurred cloud-matte pigmentation with deep hydration. Formulated with Maxi-Lip tripeptides, organic mango butter, and pure mineral earth pigments.',
                'fabric_details' => 'Maxi-Lip Tripeptide + Mango Seed Butter + Micronized Earth Pigments. Non-drying.',
                'images' => [
                    'https://images.unsplash.com/photo-1515688594390-b649af70d282?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['7ml'],
                'colors' => ['Spiced Cinnamon', 'Rosewater Nude', 'Atelier Plum'],
            ],
            [
                'category_slug' => 'makeup',
                'name' => 'Dewy Botanical Multi-Pot Cheek & Lip Tint',
                'sku' => 'NG-MAK-003',
                'selling_price' => 1150,
                'marked_price' => 1499,
                'stock_quantity' => 80,
                'is_featured' => false,
                'description' => 'A multifunctional cream pigment crafted with plant squalane and wild rosehip seed oil. Melts upon finger contact to create an ethereal, lit-from-within flush across cheekbones, lips, and eyelids.',
                'fabric_details' => 'Plant Squalane + Wild Rosehip Extract + Candelilla Wax. Multi-use clean beauty.',
                'images' => [
                    'https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['10g'],
                'colors' => ['Sunlit Terracotta', 'Fresh Peony', 'Berry Flush'],
            ],

            // EYE CARE
            [
                'category_slug' => 'eye-care',
                'name' => 'Caffeine & Copper Peptide De-Puffing Eye Contour Balm',
                'sku' => 'NG-EYE-001',
                'selling_price' => 1599,
                'marked_price' => 2099,
                'stock_quantity' => 70,
                'is_featured' => true,
                'description' => 'A cooling targeted eye balm formulated with 3% green tea caffeine, copper peptides, and licorice root glabridin. Visibly depuffs under-eye fluid accumulation and lightens stubborn dark circles within minutes.',
                'fabric_details' => '3% Green Tea Caffeine + Copper Tripeptide-1 + Licorice Glabridin. Ophthalmologist Tested.',
                'images' => [
                    'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['15ml'],
                'colors' => ['Cooling Ceramic Tip', 'Frosted Glass Pot'],
            ],
            [
                'category_slug' => 'eye-care',
                'name' => '24K Bio-Gold Illuminating Under-Eye Night Nectar',
                'sku' => 'NG-EYE-002',
                'selling_price' => 2250,
                'marked_price' => 2899,
                'stock_quantity' => 45,
                'is_featured' => false,
                'description' => 'A royal nocturnal eye elixir infused with suspended 24K colloidal gold, natural 1% Bakuchiol, and Meadowfoam seed oil. Smoothes crow’s feet and delivers deep regenerative micro-nourishment overnight.',
                'fabric_details' => '24K Colloidal Bio-Gold + Bakuchiol 1% + Meadowfoam Seed Oil. Hypoallergenic.',
                'images' => [
                    'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['15ml'],
                'colors' => ['Gold Accent Rollerball', 'Amber Glass Dropper'],
            ],

            // SUN CARE
            [
                'category_slug' => 'sun-care',
                'name' => 'Invisible Mineral Veil Sun Drops SPF 50+ PA++++',
                'sku' => 'NG-SUN-001',
                'selling_price' => 1499,
                'marked_price' => 1899,
                'stock_quantity' => 90,
                'is_featured' => true,
                'description' => 'An ultra-fluid 100% physical mineral sunscreen crafted with micronized non-nano Zinc Oxide and Ectoin cellular protectant. Glides on completely transparent with zero white cast, greasiness, or stinging around eyes.',
                'fabric_details' => '18% Non-Nano Zinc Oxide + Ectoin 1% + Niacinamide 2%. Reef-safe, Water-resistant (80 min).',
                'images' => [
                    'https://images.unsplash.com/photo-1617897903246-719242758050?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1608248597359-e9381dbbeec8?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['50ml'],
                'colors' => ['Shake-Well Matte Bottle', 'Airless Pump Flask'],
            ],
            [
                'category_slug' => 'sun-care',
                'name' => 'Dewy Hydrating Cica Sun Milk SPF 50+ Broad Spectrum',
                'sku' => 'NG-SUN-002',
                'selling_price' => 1350,
                'marked_price' => 1750,
                'stock_quantity' => 75,
                'is_featured' => false,
                'description' => 'A cooling antioxidant solar shield infused with 49% Centella Asiatica (Cica) and triple molecular Hyaluronic Acid. Calms tropical heat irritation while providing photostable broad-spectrum UVA/UVB defense.',
                'fabric_details' => 'Centella Asiatica 49% + Triple Hyaluronic + Green Tea Polyphenols. Fragrance-free.',
                'images' => [
                    'https://images.unsplash.com/photo-1617897903246-719242758050?w=1000&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=1000&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['50ml', '100ml'],
                'colors' => ['Soft Squeeze Flask', 'Eco Tube'],
            ],
        ];

        // Safely update or insert products
        foreach ($productsData as $pData) {
            $category = $categories[$pData['category_slug']];
            $slug = Str::slug($pData['name']);

            $product = Product::updateOrCreate(
                ['sku' => $pData['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $pData['name'],
                    'slug' => $slug,
                    'description' => $pData['description'],
                    'fabric_details' => $pData['fabric_details'],
                    'selling_price' => $pData['selling_price'],
                    'marked_price' => $pData['marked_price'],
                    'stock_quantity' => $pData['stock_quantity'],
                    'images' => $pData['images'],
                    'is_featured' => $pData['is_featured'],
                    'is_active' => true,
                ]
            );

            // Create Variants for each size & color/finish combination
            foreach ($pData['colors'] as $color) {
                foreach ($pData['sizes'] as $size) {
                    $colorCode = strtoupper(substr(str_replace(' ', '', $color), 0, 3));
                    $sizeCode = strtoupper(substr(str_replace([' ', '.'], '', $size), 0, 4));
                    $variantSku = $product->sku . '-' . $colorCode . '-' . $sizeCode;

                    ProductVariant::updateOrCreate(
                        ['sku' => $variantSku],
                        [
                            'product_id' => $product->id,
                            'size' => $size,
                            'color' => $color,
                            'stock_quantity' => rand(20, 45),
                            'price_override' => null,
                        ]
                    );
                }
            }
        }

        // Deactivate old fashion products and categories if any
        $activeCategoryIds = collect($categories)->pluck('id')->all();
        Category::whereNotIn('id', $activeCategoryIds)->update(['is_active' => false]);
        Product::whereNotIn('category_id', $activeCategoryIds)->update(['is_active' => false]);
    }
}
