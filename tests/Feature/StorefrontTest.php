<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Cellular Serums',
            'slug' => 'cellular-serums',
            'description' => 'Targeted bio-molecular serums for deep dermal restoration.',
            'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => '15% Vitamin C & Ferulic Bio-Active Radiance Serum',
            'slug' => '15-vitamin-c-ferulic-bio-active-radiance-serum',
            'sku' => 'NG-SER-001',
            'selling_price' => 1899.00,
            'marked_price' => 2499.00,
            'stock_quantity' => 45,
            'description' => 'A potent, gold-standard antioxidant elixir engineered to reverse hyperpigmentation.',
            'fabric_details' => '15% Ethyl Ascorbic Acid + 1% Ferulic Acid + Japanese Camellia. pH 3.6',
            'images' => ['https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800'],
            'is_featured' => true,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'NG-SER-001-30ML',
            'size' => '30ml',
            'color' => 'Amber UV Glass Dropper',
            'stock_quantity' => 10,
            'is_active' => true,
        ]);
    }

    public function test_homepage_loads_successfully_with_brand_and_products(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('NEXAGLAM');
        $response->assertSee('15% Vitamin C & Ferulic Bio-Active Radiance Serum');
        $response->assertSee('₹1,899');
    }

    public function test_catalogue_shop_page_renders_with_filters(): void
    {
        $response = $this->get(route('shop'));

        $response->assertStatus(200);
        $response->assertSee('THE COMPILATION');
        $response->assertSee('15% Vitamin C & Ferulic Bio-Active Radiance Serum');
    }

    public function test_catalogue_search_filters_correctly(): void
    {
        $response = $this->get(route('shop', ['q' => 'Vitamin C']));

        $response->assertStatus(200);
        $response->assertSee('15% Vitamin C & Ferulic Bio-Active Radiance Serum');

        $emptyResponse = $this->get(route('shop', ['q' => 'NonExistentProductXYZ']));
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('No Matching Formulations Found');
    }

    public function test_product_detail_page_renders_with_atelier_specs(): void
    {
        $response = $this->get(route('products.show', $this->product->slug));

        $response->assertStatus(200);
        $response->assertSee('15% Vitamin C & Ferulic Bio-Active Radiance Serum');
        $response->assertSee('NG-SER-001');
        $response->assertSee('₹1,899');
        $response->assertSee('15% Ethyl Ascorbic Acid + 1% Ferulic Acid + Japanese Camellia. pH 3.6');
        $response->assertSee('CHECK INDIAN PIN CODE AVAILABILITY');
    }

    public function test_category_page_renders_products(): void
    {
        $response = $this->get(route('category.show', $this->category->slug));

        $response->assertStatus(200);
        $response->assertSee('Cellular Serums');
        $response->assertSee('15% Vitamin C & Ferulic Bio-Active Radiance Serum');
    }

    public function test_editorial_about_page_renders(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('THE NEXAGLAM MANIFESTO');
        $response->assertSee('CELLULAR BIO-SCIENCE FOR THE SUBCONTINENT');
    }

    public function test_concierge_contact_page_and_form_submission(): void
    {
        $response = $this->get(route('contact'));
        $response->assertStatus(200);
        $response->assertSee('CLIENT CONCIERGE DESK');

        $postResponse = $this->post(route('contact.submit'), [
            'name' => 'Dev Test User',
            'email' => 'devtest@example.com',
            'subject' => 'Sizing Inquiry',
            'message' => 'Please provide sizing details for linen overshirts.',
        ]);

        $postResponse->assertSessionHas('success');
    }
}
