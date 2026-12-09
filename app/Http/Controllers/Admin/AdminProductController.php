<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('q')) {
            $search = '%' . trim($request->q) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                  ->orWhere('sku', 'like', $search);
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'selling_price' => ['required', 'numeric', 'min:1'],
            'marked_price' => ['required', 'numeric', 'min:1'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'fabric_details' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
            'cropped_image' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:10240'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $primaryImage = $this->handleImageUpload($request);
        $images = [$primaryImage];

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . strtolower(Str::random(4)),
            'sku' => strtoupper($request->sku),
            'selling_price' => $request->selling_price,
            'marked_price' => $request->marked_price,
            'stock_quantity' => $request->stock_quantity,
            'description' => $request->description,
            'fabric_details' => $request->fabric_details,
            'images' => $images,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products.index')->with('success', "Product '{$product->name}' created successfully.");
    }

    public function edit($id)
    {
        $product = Product::with('variants')->findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', Rule::unique('products')->ignore($product->id)],
            'selling_price' => ['required', 'numeric', 'min:1'],
            'marked_price' => ['required', 'numeric', 'min:1'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'fabric_details' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
            'cropped_image' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:10240'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $existingPrimary = is_array($product->images) && count($product->images) > 0 ? $product->images[0] : null;

        if ($request->filled('cropped_image') || $request->hasFile('image_file') || $request->filled('image_url')) {
            $primaryImage = $this->handleImageUpload($request, $existingPrimary);
            $images = [$primaryImage];
        } else {
            $images = $product->images ?? [];
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'sku' => strtoupper($request->sku),
            'selling_price' => $request->selling_price,
            'marked_price' => $request->marked_price,
            'stock_quantity' => $request->stock_quantity,
            'description' => $request->description,
            'fabric_details' => $request->fabric_details,
            'images' => $images,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')->with('success', "Product '{$product->name}' updated successfully.");
    }

    /**
     * Process image uploads (cropped base64, uploaded file, or URL).
     */
    protected function handleImageUpload(Request $request, ?string $fallback = null): string
    {
        // 1. Cropped base64 image data from file explorer
        if ($request->filled('cropped_image') && str_starts_with($request->cropped_image, 'data:image/')) {
            $dataUrl = $request->cropped_image;
            if (preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $matches)) {
                $ext = strtolower($matches[1]);
                if ($ext === 'jpeg') {
                    $ext = 'jpg';
                }
                $imageData = substr($dataUrl, strpos($dataUrl, ',') + 1);
                $decoded = base64_decode($imageData);

                if ($decoded !== false) {
                    $filename = 'product_' . time() . '_' . Str::random(8) . '.' . $ext;
                    Storage::disk('public')->put('products/' . $filename, $decoded);
                    return '/storage/products/' . $filename;
                }
            }
        }

        // 2. Direct file upload from file explorer (if uncropped)
        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $path = $request->file('image_file')->store('products', 'public');
            return '/storage/' . $path;
        }

        // 3. Remote or direct image URL provided
        if ($request->filled('image_url')) {
            return trim($request->image_url);
        }

        // 4. Return existing or default skincare luxury image
        return $fallback ?: 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80';
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Product '{$name}' deleted.");
    }
}
