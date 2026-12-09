<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $customerUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'name' => 'Admin Controller',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('1234567890'),
            'role' => 'admin',
            'phone' => '+91 98765 43210',
            'phone_normalized' => '+919876543210',
            'is_active' => true,
        ]);
        $this->adminUser->email_verified_at = now();
        $this->adminUser->phone_verified_at = now();
        $this->adminUser->save();

        $this->customerUser = User::create([
            'name' => 'Ordinary Customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('1234567890'),
            'role' => 'customer',
            'phone' => '+91 99250 70310',
            'phone_normalized' => '+919925070310',
            'is_active' => true,
        ]);
        $this->customerUser->email_verified_at = now();
        $this->customerUser->phone_verified_at = now();
        $this->customerUser->save();
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->customerUser)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_access_dashboard_and_metrics(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Studio Executive Overview');
        $response->assertSee('Gross Realized Sales');
    }

    public function test_admin_product_create_page_renders_upload_and_crop_ui(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.products.create'));
        $response->assertStatus(200);
        $response->assertSee('Primary Studio Media & Imagery', false);
        $response->assertSee('Upload & Crop', false);
        $response->assertSee('Browse File Explorer');
        $response->assertSee('cropperModal');
        $response->assertSee('Portrait 3:4');
        $response->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_admin_can_create_new_product(): void
    {
        $category = Category::create([
            'name' => 'Denim',
            'slug' => 'denim',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => '14oz Raw Selvedge Denim',
            'sku' => 'NX-DENIM-001',
            'selling_price' => 5999.00,
            'marked_price' => 8999.00,
            'stock_quantity' => 25,
            'description' => 'Unwashed Japanese selvedge denim.',
            'fabric_details' => '100% Cotton 14oz shuttle-loomed',
            'is_active' => 1,
            'is_featured' => 1,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', [
            'sku' => 'NX-DENIM-001',
            'name' => '14oz Raw Selvedge Denim',
        ]);
    }

    public function test_admin_can_create_product_with_cropped_image(): void
    {
        Storage::fake('public');

        $category = Category::create([
            'name' => 'Serums',
            'slug' => 'serums',
            'is_active' => true,
        ]);

        // 1x1 transparent png base64
        $fakeBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        $response = $this->actingAs($this->adminUser)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Niacinamide Atelier Serum',
            'sku' => 'NG-SER-002',
            'selling_price' => 1899.00,
            'marked_price' => 2499.00,
            'stock_quantity' => 40,
            'description' => 'High performance calming serum.',
            'fabric_details' => '10% Niacinamide + Zinc',
            'cropped_image' => $fakeBase64,
            'is_active' => 1,
            'is_featured' => 1,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product = Product::where('sku', 'NG-SER-002')->first();
        $this->assertNotNull($product);
        $this->assertNotEmpty($product->images);
        $this->assertStringStartsWith('/storage/products/', $product->images[0]);

        $storedFilename = basename($product->images[0]);
        Storage::disk('public')->assertExists('products/' . $storedFilename);
    }

    public function test_admin_can_create_product_with_uploaded_file(): void
    {
        Storage::fake('public');

        $category = Category::create([
            'name' => 'Hair',
            'slug' => 'hair',
            'is_active' => true,
        ]);

        $file = UploadedFile::fake()->create('treatment.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($this->adminUser)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Hair Botanical Elixir',
            'sku' => 'NG-HAIR-001',
            'selling_price' => 2199.00,
            'marked_price' => 2899.00,
            'stock_quantity' => 30,
            'description' => 'Strengthening hair peptide elixir.',
            'fabric_details' => 'Rosemary & Biotin',
            'image_file' => $file,
            'is_active' => 1,
            'is_featured' => 0,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product = Product::where('sku', 'NG-HAIR-001')->first();
        $this->assertNotNull($product);
        $this->assertNotEmpty($product->images);
        $this->assertStringStartsWith('/storage/products/', $product->images[0]);
    }

    public function test_admin_can_update_product_with_cropped_image(): void
    {
        Storage::fake('public');

        $category = Category::create([
            'name' => 'Face',
            'slug' => 'face',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Original Botanical Cream',
            'sku' => 'NG-CREAM-001',
            'selling_price' => 1299.00,
            'marked_price' => 1699.00,
            'stock_quantity' => 15,
            'description' => 'Original moisturizing face cream.',
            'fabric_details' => 'Ceramides & Peptides',
            'images' => ['https://images.unsplash.com/photo-1598440947619-2c35fc9aa908'],
            'is_active' => true,
        ]);

        $newCropBase64 = 'data:image/jpeg;base64,' . base64_encode('fake-jpg-content');

        $response = $this->actingAs($this->adminUser)->put(route('admin.products.update', $product->id), [
            'category_id' => $category->id,
            'name' => 'Updated Botanical Cream',
            'sku' => 'NG-CREAM-001',
            'selling_price' => 1299.00,
            'marked_price' => 1699.00,
            'stock_quantity' => 20,
            'description' => 'Updated moisturizing cream with new formulation.',
            'fabric_details' => 'Ceramides & Peptides',
            'cropped_image' => $newCropBase64,
            'is_active' => 1,
            'is_featured' => 1,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product->refresh();
        $this->assertStringStartsWith('/storage/products/', $product->images[0]);
        $storedFilename = basename($product->images[0]);
        Storage::disk('public')->assertExists('products/' . $storedFilename);
    }

    public function test_admin_cannot_deactivate_their_own_account(): void
    {
        $response = $this->actingAs($this->adminUser)->patch(route('admin.users.toggle-status', $this->adminUser->id));
        $response->assertSessionHas('error');
        $this->assertTrue($this->adminUser->fresh()->is_active);
    }
}
