<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NexaWearSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create or Update Administrator
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'NexaWear Admin',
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

        // Ensure existing user id 1 is active with a role if present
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

        // 3. Categories Data
        $categoriesData = [
            [
                'name' => 'Oversized T-shirts',
                'slug' => 'oversized-t-shirts',
                'description' => 'Boxy drops, heavy cotton drapery, and effortless modern streetwear silhouettes.',
                'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Regular-fit T-shirts',
                'slug' => 'regular-fit-t-shirts',
                'description' => 'Tailored staples engineered from ultra-soft combed cotton for everyday precision.',
                'image' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Graphic T-shirts',
                'slug' => 'graphic-t-shirts',
                'description' => 'High-density screen prints and conceptual typography created by indie design studios.',
                'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Casual shirts',
                'slug' => 'casual-shirts',
                'description' => 'Camp collars, textured cotton slubs, and easy overshirts designed for layered looks.',
                'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Linen shirts',
                'slug' => 'linen-shirts',
                'description' => 'Pre-washed French flax linen with breathable textures that soften with every wear.',
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Formal shirts',
                'slug' => 'formal-shirts',
                'description' => 'Two-ply Egyptian Giza cotton weaves tailored with razor-sharp collars and cuffs.',
                'image' => 'https://images.unsplash.com/photo-1620012253295-c15c429f6004?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Straight-fit pants',
                'slug' => 'straight-fit-pants',
                'description' => 'Korean-inspired architectural pleats and clean straight legs for timeless balance.',
                'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Cargo pants',
                'slug' => 'cargo-pants',
                'description' => 'Technical ripstop fabrics, ergonomic deep gussets, and utilitarian tactical pockets.',
                'image' => 'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Relaxed-fit trousers',
                'slug' => 'relaxed-fit-trousers',
                'description' => 'Fluid drape slacks and lightweight elasticated waists for comfortable all-day luxury.',
                'image' => 'https://images.unsplash.com/photo-1479064555552-3ef4979f8908?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Shorts',
                'slug' => 'shorts',
                'description' => 'Heavyweight French terry lounge shorts and tailored walk shorts for warm days.',
                'image' => 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Denim',
                'slug' => 'denim',
                'description' => '13.5oz shuttle-loom selvedge denim and relaxed 90s vintage stonewash finishes.',
                'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Vegetable-tanned full grain leather belts, vintage caps, and minimal essentials.',
                'image' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=800&auto=format&fit=crop&q=80',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[$catData['slug']] = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
        }

        // 4. Products Data (24 realistic sample products)
        $productsData = [
            // Oversized T-shirts
            [
                'category_slug' => 'oversized-t-shirts',
                'name' => 'Heavyweight Boxy Drop-Shoulder Tee',
                'sku' => 'NW-OVT-001',
                'selling_price' => 799,
                'marked_price' => 1299,
                'stock_quantity' => 85,
                'is_featured' => true,
                'description' => 'Cut in an oversized, boxy silhouette from 240 GSM combed cotton. Features dropped shoulders, a tight ribbed mock collar, and clean double-stitched hems designed to maintain structure after repeated washes.',
                'fabric_details' => '100% Combed Compact Cotton (240 GSM). Bio-washed, pre-shrunk, breathable weave.',
                'images' => [
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Bone White', 'Washed Charcoal'],
            ],
            [
                'category_slug' => 'oversized-t-shirts',
                'name' => 'Vintage Acid-Wash Distressed Tee',
                'sku' => 'NW-OVT-002',
                'selling_price' => 899,
                'marked_price' => 1499,
                'stock_quantity' => 60,
                'is_featured' => false,
                'description' => 'Individually mineral-washed for a subtle grunge patina. Features a relaxed neckline and drape that sits naturally over cargo pants or straight denim.',
                'fabric_details' => '100% Ring-Spun Cotton (220 GSM). Enzyme stone-wash finish.',
                'images' => [
                    'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['M', 'L', 'XL', 'XXL'],
                'colors' => ['Slate Grey', 'Olive Earth'],
            ],

            // Regular-fit T-shirts
            [
                'category_slug' => 'regular-fit-t-shirts',
                'name' => 'Luxe Supima Crewneck T-Shirt',
                'sku' => 'NW-RGT-001',
                'selling_price' => 749,
                'marked_price' => 1199,
                'stock_quantity' => 95,
                'is_featured' => true,
                'description' => 'The ultimate everyday essential crafted from long-staple Supima cotton for unmatched silkiness, strength, and vibrant color retention.',
                'fabric_details' => '100% American Supima Cotton (190 GSM). Ultra-fine yarn count.',
                'images' => [
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Jet Black', 'Optic White', 'Navy Blue'],
            ],
            [
                'category_slug' => 'regular-fit-t-shirts',
                'name' => 'Mercerized Minimalist Pocket Tee',
                'sku' => 'NW-RGT-002',
                'selling_price' => 849,
                'marked_price' => 1399,
                'stock_quantity' => 50,
                'is_featured' => false,
                'description' => 'Double mercerized finish gives this pocket tee a subtle satin sheen. Clean tailored cut with seamless pocket integration on the chest.',
                'fabric_details' => '100% Double Mercerized Cotton (200 GSM). Anti-pilling treatment.',
                'images' => [
                    'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Sage Green', 'Camel Khaki'],
            ],

            // Graphic T-shirts
            [
                'category_slug' => 'graphic-t-shirts',
                'name' => 'Tokyo Botanical Heavy Graphic Tee',
                'sku' => 'NW-GPT-001',
                'selling_price' => 999,
                'marked_price' => 1499,
                'stock_quantity' => 70,
                'is_featured' => true,
                'description' => 'Featuring intricate botanical artwork inspired by Tokyo brutalist architecture. Printed with crack-resistant plastisol inks with subtle puff-print typography on the back.',
                'fabric_details' => '100% Cotton (230 GSM). Screen printed with water-based eco dyes.',
                'images' => [
                    'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Off-White', 'Pitch Black'],
            ],
            [
                'category_slug' => 'graphic-t-shirts',
                'name' => 'Neo-Constructivist Typographic Tee',
                'sku' => 'NW-GPT-002',
                'selling_price' => 949,
                'marked_price' => 1449,
                'stock_quantity' => 45,
                'is_featured' => false,
                'description' => 'Bold Swiss typography meets modern streetwear styling. Heavyweight drape with subtle tonal sleeve prints.',
                'fabric_details' => '100% Combed Ringspun Cotton (220 GSM).',
                'images' => [
                    'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['M', 'L', 'XL'],
                'colors' => ['Mineral Blue', 'Vintage Taupe'],
            ],

            // Casual shirts
            [
                'category_slug' => 'casual-shirts',
                'name' => 'Brushed Flannel Overshirt',
                'sku' => 'NW-CSS-001',
                'selling_price' => 1299,
                'marked_price' => 1999,
                'stock_quantity' => 65,
                'is_featured' => true,
                'description' => 'Engineered for seasonal layering, this brushed flannel overshirt delivers plush thermal warmth with dual flap chest pockets and faux horn buttons.',
                'fabric_details' => '100% Yarn-Dyed Brushed Cotton Twill (280 GSM). Double-brushed exterior.',
                'images' => [
                    'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Rust Plaid', 'Forest Plaid'],
            ],
            [
                'category_slug' => 'casual-shirts',
                'name' => 'Camp-Collar Waffle Resort Shirt',
                'sku' => 'NW-CSS-002',
                'selling_price' => 1199,
                'marked_price' => 1899,
                'stock_quantity' => 55,
                'is_featured' => false,
                'description' => 'A relaxed Cuban collar silhouette cut in airy 3D waffle cotton slub. Perfect for warm evenings, resort getaways, and smart casual pairing.',
                'fabric_details' => '100% Textured Cotton Slub Waffle weave (180 GSM).',
                'images' => [
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Sand Beige', 'Terracotta'],
            ],

            // Linen shirts
            [
                'category_slug' => 'linen-shirts',
                'name' => 'Pure Normandy French Linen Shirt',
                'sku' => 'NW-LNS-001',
                'selling_price' => 1499,
                'marked_price' => 2299,
                'stock_quantity' => 50,
                'is_featured' => true,
                'description' => 'Harvested from certified French flax in Normandy, this garment-dyed linen shirt offers unparalleled airflow and a naturally relaxed texture.',
                'fabric_details' => '100% French Normandy Flax Linen (165 GSM). Pre-washed with natural enzymes.',
                'images' => [
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1620012253295-c15c429f6004?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['White Mist', 'Aegean Blue'],
            ],
            [
                'category_slug' => 'linen-shirts',
                'name' => 'Band-Collar Relaxed Linen Shirt',
                'sku' => 'NW-LNS-002',
                'selling_price' => 1599,
                'marked_price' => 2399,
                'stock_quantity' => 40,
                'is_featured' => false,
                'description' => 'Minimalist mandarin band collar shirt featuring mother-of-pearl buttons, curved hem, and lightweight breathable drape.',
                'fabric_details' => '100% Organic European Linen (170 GSM). Breathable moisture-wicking weave.',
                'images' => [
                    'https://images.unsplash.com/photo-1620012253295-c15c429f6004?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['M', 'L', 'XL'],
                'colors' => ['Natural Ecru', 'Olive Dusk'],
            ],

            // Formal shirts
            [
                'category_slug' => 'formal-shirts',
                'name' => 'Egyptian Giza Spread-Collar Shirt',
                'sku' => 'NW-FMS-001',
                'selling_price' => 1699,
                'marked_price' => 2599,
                'stock_quantity' => 60,
                'is_featured' => false,
                'description' => 'Precision-tailored from long-staple Egyptian Giza 86 cotton with removable brass collar stays, split back yoke, and clean single-needle stitching.',
                'fabric_details' => '100% Egyptian Giza Cotton (120/2 Ply). Easy-iron crease-resistant finish.',
                'images' => [
                    'https://images.unsplash.com/photo-1620012253295-c15c429f6004?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['38', '40', '42', '44'],
                'colors' => ['Crisp White', 'Sky Blue'],
            ],
            [
                'category_slug' => 'formal-shirts',
                'name' => 'Royal Micro-Stripe Oxford Shirt',
                'sku' => 'NW-FMS-002',
                'selling_price' => 1499,
                'marked_price' => 2199,
                'stock_quantity' => 45,
                'is_featured' => false,
                'description' => 'Subtle hairline stripe woven in a dense royal Oxford weave. Ideal for business presentations, formal evenings, and tailored blazers.',
                'fabric_details' => '100% Compact Cotton Royal Oxford (145 GSM). Silky touch finish.',
                'images' => [
                    'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1620012253295-c15c429f6004?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['38', '40', '42', '44'],
                'colors' => ['French Blue', 'Silver Grey'],
            ],

            // Straight-fit pants
            [
                'category_slug' => 'straight-fit-pants',
                'name' => 'Pleated Korean Straight-Fit Trousers',
                'sku' => 'NW-SFP-001',
                'selling_price' => 1799,
                'marked_price' => 2699,
                'stock_quantity' => 70,
                'is_featured' => true,
                'description' => 'Inspired by contemporary Seoul menswear, these trousers feature dual front pleats, hidden elastic side tabs, and an elegant straight drape through the leg.',
                'fabric_details' => '65% Poly, 33% Rayon, 2% Spandex. Wrinkle-resistant fluid gabardine.',
                'images' => [
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1479064555552-3ef4979f8908?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30', '32', '34', '36'],
                'colors' => ['Charcoal', 'Espresso Brown'],
            ],
            [
                'category_slug' => 'straight-fit-pants',
                'name' => 'Heavy Peached Cotton Chino Pants',
                'sku' => 'NW-SFP-002',
                'selling_price' => 1499,
                'marked_price' => 2299,
                'stock_quantity' => 55,
                'is_featured' => false,
                'description' => 'Constructed from heavy combed cotton twill peached for a suede-like soft touch. Clean angled welt pockets and reinforced seat seams.',
                'fabric_details' => '98% Peached Cotton Twill, 2% Elastane (290 GSM).',
                'images' => [
                    'https://images.unsplash.com/photo-1479064555552-3ef4979f8908?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30', '32', '34', '36'],
                'colors' => ['British Khaki', 'Olive Green'],
            ],

            // Cargo pants
            [
                'category_slug' => 'cargo-pants',
                'name' => 'Modular Tactical Parachute Cargo',
                'sku' => 'NW-CGP-001',
                'selling_price' => 1799,
                'marked_price' => 2499,
                'stock_quantity' => 75,
                'is_featured' => true,
                'description' => 'Engineered with 6 tactical bellows pockets, adjustable ankle bungee toggles, and articulated knees for unrestricted urban mobility.',
                'fabric_details' => 'Technical Ripstop Cotton-Nylon Blend (260 GSM). Water-repellent finish.',
                'images' => [
                    'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Matte Black', 'Gunmetal Grey'],
            ],
            [
                'category_slug' => 'cargo-pants',
                'name' => 'Vintage Multi-Pocket Utility Cargo',
                'sku' => 'NW-CGP-002',
                'selling_price' => 1699,
                'marked_price' => 2399,
                'stock_quantity' => 60,
                'is_featured' => false,
                'description' => 'Heavy duty workwear canvas washed down for broken-in comfort. Deep side flap pockets with brass hardware accents.',
                'fabric_details' => '100% Durable Cotton Canvas (310 GSM). Enzyme softened.',
                'images' => [
                    'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1479064555552-3ef4979f8908?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30', '32', '34', '36'],
                'colors' => ['Desert Sand', 'Dark Olive'],
            ],

            // Relaxed-fit trousers
            [
                'category_slug' => 'relaxed-fit-trousers',
                'name' => 'Drawstring Linen-Blend Lounge Trousers',
                'sku' => 'NW-RFT-001',
                'selling_price' => 1599,
                'marked_price' => 2299,
                'stock_quantity' => 80,
                'is_featured' => true,
                'description' => 'Combining the luxury of linen with the soft structure of combed cotton. Features an elasticated waistband with interior cotton drawcords and deep slash pockets.',
                'fabric_details' => '55% Pure Flax Linen, 45% Cotton (210 GSM).',
                'images' => [
                    'https://images.unsplash.com/photo-1479064555552-3ef4979f8908?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Oat Melange', 'Washed Navy'],
            ],
            [
                'category_slug' => 'relaxed-fit-trousers',
                'name' => 'Fluid Wide-Leg Wool-Touch Slacks',
                'sku' => 'NW-RFT-002',
                'selling_price' => 1899,
                'marked_price' => 2799,
                'stock_quantity' => 45,
                'is_featured' => false,
                'description' => 'A relaxed silhouette that pools cleanly over sneakers or loafers. Premium weight ensures high crease resistance and dramatic walking drape.',
                'fabric_details' => '70% Polyester, 28% Rayon, 2% Polyurethane Gabardine.',
                'images' => [
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1479064555552-3ef4979f8908?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['M', 'L', 'XL'],
                'colors' => ['Pitch Charcoal', 'Taupe Brown'],
            ],

            // Shorts
            [
                'category_slug' => 'shorts',
                'name' => 'French Terry Leisure Sweat Shorts',
                'sku' => 'NW-SHT-001',
                'selling_price' => 699,
                'marked_price' => 999,
                'stock_quantity' => 90,
                'is_featured' => true,
                'description' => 'Cut just above the knee from 320 GSM loopback French terry. Equipped with deep phone pockets, a rear welt pocket, and thick ribbed waistband with metallic aglet drawstrings.',
                'fabric_details' => '100% Cotton Heavy Loopback French Terry (320 GSM).',
                'images' => [
                    'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Heather Grey', 'Onyx Black'],
            ],
            [
                'category_slug' => 'shorts',
                'name' => 'Tailored Linen Walk Shorts',
                'sku' => 'NW-SHT-002',
                'selling_price' => 849,
                'marked_price' => 1299,
                'stock_quantity' => 65,
                'is_featured' => false,
                'description' => 'Crisp linen blend tailored with a clean front button closure and rear button-through welt pockets. Crisp summer sophistication.',
                'fabric_details' => '55% Linen, 45% Cotton (200 GSM). Pre-shrunk finish.',
                'images' => [
                    'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30', '32', '34', '36'],
                'colors' => ['Safari Sand', 'Sage Olive'],
            ],

            // Denim
            [
                'category_slug' => 'denim',
                'name' => 'Selvedge Rigid Raw Straight Denim',
                'sku' => 'NW-DNM-001',
                'selling_price' => 2299,
                'marked_price' => 3299,
                'stock_quantity' => 50,
                'is_featured' => true,
                'description' => 'Crafted on traditional shuttle looms from 13.5 oz unwashed red-line selvedge denim. Develops custom personalized fades and honeycombs with wear over time.',
                'fabric_details' => '100% Shuttle Loomed Cotton Selvedge Denim (13.5 oz). Solid brass rivets and donut buttons.',
                'images' => [
                    'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30', '32', '34', '36'],
                'colors' => ['Raw Indigo', 'Vintage Deep Blue'],
            ],
            [
                'category_slug' => 'denim',
                'name' => '90s Relaxed Skate Stonewash Denim',
                'sku' => 'NW-DNM-002',
                'selling_price' => 1999,
                'marked_price' => 2799,
                'stock_quantity' => 60,
                'is_featured' => false,
                'description' => 'A relaxed, easy-fitting skate silhouette with authentic 90s stone-washing, light whisker details, and wide leg openings that sit cleanly over sneakers.',
                'fabric_details' => '100% Heavy Cotton Denim (13 oz). Eco-stone washed.',
                'images' => [
                    'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['30', '32', '34', '36'],
                'colors' => ['Mid Stonewash', 'Vintage Bleach'],
            ],

            // Accessories
            [
                'category_slug' => 'accessories',
                'name' => 'Full-Grain Italian Leather Belt',
                'sku' => 'NW-ACC-001',
                'selling_price' => 899,
                'marked_price' => 1499,
                'stock_quantity' => 100,
                'is_featured' => true,
                'description' => 'Handcrafted from 3.5mm thick vegetable-tanned full grain cowhide with hand-beveled edges and a custom brushed gunmetal buckle.',
                'fabric_details' => '100% Vegetable-Tanned Full Grain Leather. Solid brass hardware.',
                'images' => [
                    'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['32-36', '36-40'],
                'colors' => ['Vintage Tan', 'Midnight Black'],
            ],
            [
                'category_slug' => 'accessories',
                'name' => 'Structured Heavy Cotton Dad Cap',
                'sku' => 'NW-ACC-002',
                'selling_price' => 599,
                'marked_price' => 999,
                'stock_quantity' => 85,
                'is_featured' => false,
                'description' => 'Low profile six-panel cap crafted from washed heavy cotton twill with an embroidered tonal emblem and an antique brass buckle slider strap.',
                'fabric_details' => '100% Washed Heavy Cotton Chino Twill (280 GSM).',
                'images' => [
                    'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=800&auto=format&fit=crop&q=80',
                ],
                'sizes' => ['Free Size'],
                'colors' => ['Vintage Forest', 'Washed Black'],
            ],
        ];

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

            // Create Variants for each size & color combination
            foreach ($pData['colors'] as $color) {
                foreach ($pData['sizes'] as $size) {
                    $variantSku = $product->sku . '-' . strtoupper(substr(str_replace(' ', '', $color), 0, 3)) . '-' . $size;
                    ProductVariant::updateOrCreate(
                        ['sku' => $variantSku],
                        [
                            'product_id' => $product->id,
                            'size' => $size,
                            'color' => $color,
                            'stock_quantity' => rand(15, 30),
                            'price_override' => null,
                        ]
                    );
                }
            }
        }
    }
}
