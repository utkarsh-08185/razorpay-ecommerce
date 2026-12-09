@extends('layouts.admin')

@section('title', 'Edit ' . $product->name . ' — NexaGlam Admin')
@section('header_title', 'Edit Formulation')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<style>
    .cropper-view-box {
        outline: 2px solid #C29D59 !important;
        outline-color: #C29D59 !important;
    }
    .cropper-line {
        background-color: #C29D59 !important;
    }
    .cropper-point {
        background-color: #C29D59 !important;
        width: 8px !important;
        height: 8px !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl bg-white p-8 rounded-2xl border border-black/5 shadow-xs space-y-6">

    <div class="flex items-center justify-between border-b border-black/5 pb-4">
        <div>
            <h2 class="font-editorial text-xl font-bold text-[#141416]">Edit: {{ $product->name }}</h2>
            <p class="text-xs text-[#71717A]">SKU: {{ $product->sku }} &bull; ID #{{ $product->id }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="text-xs font-bold text-[#C29D59] hover:underline">
                View in Storefront &rarr;
            </a>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#71717A] hover:text-[#141416]">&larr; Back to Products</a>
        </div>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Category -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Collection Category *</label>
                <select name="category_id" required class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- SKU -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Atelier SKU Code *</label>
                <input type="text" name="sku" required value="{{ old('sku', $product->sku) }}" 
                       class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl uppercase font-mono focus:bg-white focus:outline-none focus:border-[#141416]">
                @error('sku')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <!-- Name -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Product Title / Name *</label>
            <input type="text" name="name" required value="{{ old('name', $product->name) }}" 
                   class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Pricing & Stock -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Selling Price (INR ₹) *</label>
                <input type="number" step="0.01" name="selling_price" required value="{{ old('selling_price', $product->selling_price) }}" 
                       class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
                @error('selling_price')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Marked Price MRP (INR ₹) *</label>
                <input type="number" step="0.01" name="marked_price" required value="{{ old('marked_price', $product->marked_price) }}" 
                       class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
                @error('marked_price')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Stock Quantity (Units) *</label>
                <input type="number" name="stock_quantity" required value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" 
                       class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
                @error('stock_quantity')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <!-- Product Media & Studio Imagery (Upload, Crop & File Explorer) -->
        <div class="space-y-3 pt-2">
            <div class="flex items-center justify-between">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#141416]">
                        Primary Studio Media & Imagery
                    </label>
                    <p class="text-[11px] text-[#71717A]">
                        Update formulation photography by cropping media from File Explorer or specifying an external URL.
                    </p>
                </div>

                <!-- Input Mode Switcher -->
                <div class="flex items-center p-1 bg-[#F4F1EA] rounded-xl border border-black/5 text-[11px] font-semibold">
                    <button type="button" id="tabUploadBtn" class="px-3 py-1 rounded-lg bg-white text-[#141416] shadow-xs transition font-bold flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-[#C29D59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Upload & Crop
                    </button>
                    <button type="button" id="tabUrlBtn" class="px-3 py-1 rounded-lg text-[#71717A] hover:text-[#141416] transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        Web URL
                    </button>
                </div>
            </div>

            <!-- Panel 1: File Explorer Upload & Crop -->
            <div id="panelUpload" class="space-y-4">
                <input type="file" id="mediaFileInput" name="image_file" accept="image/jpeg,image/png,image/webp,image/jpg" class="hidden">

                <!-- Preview Card (Shows Current Media Initially or Newly Cropped Media) -->
                <div id="croppedPreviewWrapper" class="bg-[#FAF8F5] border border-black/10 rounded-2xl p-4 transition-all">
                    <div class="flex items-center gap-5">
                        <div class="relative w-24 h-32 rounded-xl overflow-hidden bg-black/5 shadow-md shrink-0 border border-black/10">
                            <img id="croppedPreviewImg" src="{{ $product->primary_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="space-y-2 flex-1">
                            <div class="flex items-center gap-2">
                                <span id="statusBadge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wide uppercase bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    Active Studio Media
                                </span>
                                <span id="cropRatioBadge" class="text-[10px] text-[#71717A] font-mono">Portrait 3:4</span>
                            </div>
                            <p class="text-xs font-semibold text-[#141416]" id="cropFileName">Current product image</p>
                            <p class="text-[11px] text-[#71717A]">Select a new file from your device to crop, replace, and enhance the visual presentation.</p>
                            
                            <div class="flex items-center gap-2 pt-1">
                                <button type="button" id="browseMediaBtn" class="px-3 py-1.5 text-[11px] font-bold text-white bg-[#141416] hover:bg-[#C29D59] hover:text-[#141416] rounded-lg transition shadow-xs flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                    Upload & Crop from File Explorer
                                </button>
                                <button type="button" id="reCropBtn" class="px-3 py-1.5 text-[11px] font-bold text-[#141416] bg-white border border-black/15 hover:border-[#141416] rounded-lg transition shadow-xs flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-[#C29D59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Crop / Reframe
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dropzone (Hidden when preview is present, but accessible via drag over) -->
                <div id="dropzoneContainer" 
                     class="group relative border-2 border-dashed border-black/15 hover:border-[#C29D59] bg-[#FAF8F5] hover:bg-[#F5F2EB] transition-all duration-300 rounded-2xl p-6 text-center cursor-pointer">
                    <div class="max-w-md mx-auto flex flex-col items-center">
                        <p class="text-xs font-bold text-[#141416] mb-1">
                            Or drag & drop new replacement photo here
                        </p>
                        <p class="text-[11px] text-[#71717A]">
                            Supports high-res PNG, JPG, WEBP. Interactive crop tool will open instantly.
                        </p>
                    </div>
                </div>

                <!-- Hidden Cropped Image Base64 -->
                <input type="hidden" name="cropped_image" id="croppedImageInput" value="">
            </div>

            <!-- Panel 2: Direct URL Input -->
            <div id="panelUrl" class="hidden space-y-2">
                <input type="text" name="image_url" id="imageUrlInput" value="{{ old('image_url', $product->primary_image) }}" placeholder="https://images.unsplash.com/photo-..." 
                       class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
                <p class="text-[11px] text-[#71717A]">Specify an external image URL. Uploaded cropped media will take precedence if provided.</p>
            </div>
            @error('image_url')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            @error('cropped_image')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Description -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Formulation Overview & Clinical Benefits *</label>
            <textarea name="description" rows="4" required class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">{{ old('description', $product->description) }}</textarea>
            @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Fabric Details -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Active Bio-Actives & Botanical Specs</label>
            <input type="text" name="fabric_details" value="{{ old('fabric_details', $product->fabric_details) }}" 
                   class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
        </div>

        <!-- Toggles -->
        <div class="flex items-center gap-8 pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-[#141416]">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="w-4 h-4 rounded border-black/20 text-[#141416]">
                <span>Feature on Homepage Atelier Drop</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-[#141416]">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-black/20 text-[#141416]">
                <span>Active & Visible in Storefront</span>
            </label>
        </div>

        <!-- Buttons -->
        <div class="pt-4 border-t border-black/5 flex items-center justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 text-xs font-bold text-[#71717A] hover:text-[#141416]">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-[#141416] hover:bg-black text-white text-xs font-bold uppercase tracking-widest rounded-xl transition-all shadow-md">
                Update Product
            </button>
        </div>
    </form>

</div>

<!-- CROPPER MODAL DIALOG -->
<div id="cropperModal" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full border border-black/10 flex flex-col overflow-hidden max-h-[92vh]">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-black/10 flex items-center justify-between bg-[#FCFBF9]">
            <div>
                <h3 class="font-editorial text-lg font-bold text-[#141416]">Crop & Frame Product Media</h3>
                <p class="text-xs text-[#71717A]">Move, resize, or rotate the crop area for luxury skincare presentation.</p>
            </div>
            <button type="button" id="closeCropperModalBtn" class="w-8 h-8 rounded-lg flex items-center justify-center text-[#71717A] hover:text-[#141416] hover:bg-black/5 text-2xl font-bold leading-none">&times;</button>
        </div>

        <!-- Modal Body: Image Stage -->
        <div class="p-6 bg-[#18181B] flex items-center justify-center overflow-hidden">
            <div class="max-h-[50vh] w-full flex items-center justify-center overflow-hidden">
                <img id="cropperImageElement" src="" alt="To Crop" class="max-w-full block" style="max-height: 48vh;">
            </div>
        </div>

        <!-- Modal Toolbar -->
        <div class="px-6 py-3.5 bg-[#FAF8F5] border-t border-black/10 flex flex-wrap items-center justify-between gap-3 text-xs">
            <!-- Aspect Ratio Selector -->
            <div class="flex items-center gap-1 bg-white p-1 rounded-xl border border-black/10">
                <span class="text-[10px] uppercase font-bold text-[#71717A] px-2">Ratio:</span>
                <button type="button" data-ratio="0.75" class="aspect-btn px-2.5 py-1 rounded-lg text-xs font-bold transition bg-[#141416] text-white">3:4 Portrait</button>
                <button type="button" data-ratio="1" class="aspect-btn px-2.5 py-1 rounded-lg text-xs font-bold transition text-[#71717A] hover:text-[#141416]">1:1 Square</button>
                <button type="button" data-ratio="NaN" class="aspect-btn px-2.5 py-1 rounded-lg text-xs font-bold transition text-[#71717A] hover:text-[#141416]">Free</button>
            </div>

            <!-- Tool controls: Zoom & Rotate -->
            <div class="flex items-center gap-1.5">
                <button type="button" id="btnZoomIn" title="Zoom In" class="w-8 h-8 rounded-lg bg-white border border-black/10 flex items-center justify-center text-[#141416] hover:bg-black/5 font-bold">+</button>
                <button type="button" id="btnZoomOut" title="Zoom Out" class="w-8 h-8 rounded-lg bg-white border border-black/10 flex items-center justify-center text-[#141416] hover:bg-black/5 font-bold">&minus;</button>
                <button type="button" id="btnRotateLeft" title="Rotate -90°" class="h-8 px-2.5 rounded-lg bg-white border border-black/10 flex items-center justify-center text-[#141416] hover:bg-black/5 font-bold gap-1">
                    ↺ -90°
                </button>
                <button type="button" id="btnRotateRight" title="Rotate +90°" class="h-8 px-2.5 rounded-lg bg-white border border-black/10 flex items-center justify-center text-[#141416] hover:bg-black/5 font-bold gap-1">
                    ↻ +90°
                </button>
                <button type="button" id="btnResetCrop" title="Reset Frame" class="h-8 px-2.5 rounded-lg bg-white border border-black/10 flex items-center justify-center text-[#71717A] hover:text-[#141416] hover:bg-black/5 font-semibold text-xs">
                    Reset
                </button>
            </div>
        </div>

        <!-- Modal Footer Actions -->
        <div class="px-6 py-4 bg-white border-t border-black/10 flex items-center justify-end gap-3">
            <button type="button" id="cancelCropBtn" class="px-5 py-2.5 text-xs font-bold text-[#71717A] hover:text-[#141416]">Cancel</button>
            <button type="button" id="applyCropBtn" class="px-6 py-2.5 bg-[#141416] hover:bg-[#C29D59] hover:text-[#141416] text-white text-xs font-bold uppercase tracking-widest rounded-xl transition shadow flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Crop & Apply Media
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabUploadBtn = document.getElementById('tabUploadBtn');
    const tabUrlBtn = document.getElementById('tabUrlBtn');
    const panelUpload = document.getElementById('panelUpload');
    const panelUrl = document.getElementById('panelUrl');

    const dropzoneContainer = document.getElementById('dropzoneContainer');
    const browseMediaBtn = document.getElementById('browseMediaBtn');
    const mediaFileInput = document.getElementById('mediaFileInput');
    const croppedPreviewWrapper = document.getElementById('croppedPreviewWrapper');
    const croppedPreviewImg = document.getElementById('croppedPreviewImg');
    const croppedImageInput = document.getElementById('croppedImageInput');
    const cropRatioBadge = document.getElementById('cropRatioBadge');
    const cropFileName = document.getElementById('cropFileName');
    const statusBadge = document.getElementById('statusBadge');
    const reCropBtn = document.getElementById('reCropBtn');

    const cropperModal = document.getElementById('cropperModal');
    const cropperImageElement = document.getElementById('cropperImageElement');
    const closeCropperModalBtn = document.getElementById('closeCropperModalBtn');
    const cancelCropBtn = document.getElementById('cancelCropBtn');
    const applyCropBtn = document.getElementById('applyCropBtn');

    const btnZoomIn = document.getElementById('btnZoomIn');
    const btnZoomOut = document.getElementById('btnZoomOut');
    const btnRotateLeft = document.getElementById('btnRotateLeft');
    const btnRotateRight = document.getElementById('btnRotateRight');
    const btnResetCrop = document.getElementById('btnResetCrop');
    const aspectButtons = document.querySelectorAll('.aspect-btn');

    let cropperInstance = null;
    let rawImageDataUrl = null;
    let currentAspectRatio = 0.75; // 3:4 portrait default
    let selectedFileName = '';

    // Tab switching
    tabUploadBtn.addEventListener('click', () => {
        tabUploadBtn.classList.add('bg-white', 'text-[#141416]', 'shadow-xs', 'font-bold');
        tabUploadBtn.classList.remove('text-[#71717A]');
        tabUrlBtn.classList.remove('bg-white', 'text-[#141416]', 'shadow-xs', 'font-bold');
        tabUrlBtn.classList.add('text-[#71717A]');
        panelUpload.classList.remove('hidden');
        panelUrl.classList.add('hidden');
    });

    tabUrlBtn.addEventListener('click', () => {
        tabUrlBtn.classList.add('bg-white', 'text-[#141416]', 'shadow-xs', 'font-bold');
        tabUrlBtn.classList.remove('text-[#71717A]');
        tabUploadBtn.classList.remove('bg-white', 'text-[#141416]', 'shadow-xs', 'font-bold');
        tabUploadBtn.classList.add('text-[#71717A]');
        panelUrl.classList.remove('hidden');
        panelUpload.classList.add('hidden');
    });

    // File Explorer Trigger
    browseMediaBtn.addEventListener('click', () => mediaFileInput.click());
    dropzoneContainer.addEventListener('click', () => mediaFileInput.click());

    // Drag & Drop
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzoneContainer.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzoneContainer.classList.add('border-[#C29D59]', 'bg-[#FAF5EC]');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzoneContainer.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzoneContainer.classList.remove('border-[#C29D59]', 'bg-[#FAF5EC]');
        });
    });

    dropzoneContainer.addEventListener('drop', (e) => {
        if (e.dataTransfer.files && e.dataTransfer.files[0]) {
            handleSelectedFile(e.dataTransfer.files[0]);
        }
    });

    mediaFileInput.addEventListener('change', (e) => {
        if (e.target.files && e.target.files[0]) {
            handleSelectedFile(e.target.files[0]);
        }
    });

    function handleSelectedFile(file) {
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file (PNG, JPG, WEBP).');
            return;
        }

        selectedFileName = file.name;
        const reader = new FileReader();
        reader.onload = function (event) {
            rawImageDataUrl = event.target.result;
            openCropper(rawImageDataUrl);
        };
        reader.readAsDataURL(file);
    }

    function openCropper(imageSrc) {
        cropperImageElement.src = imageSrc;
        cropperModal.classList.remove('hidden');
        cropperModal.classList.add('flex');

        if (cropperInstance) {
            cropperInstance.destroy();
        }

        cropperInstance = new Cropper(cropperImageElement, {
            aspectRatio: currentAspectRatio,
            viewMode: 1,
            autoCropArea: 0.95,
            responsive: true,
            background: false,
            movable: true,
            zoomable: true,
            rotatable: true,
            scalable: true
        });
    }

    function closeCropper() {
        cropperModal.classList.add('hidden');
        cropperModal.classList.remove('flex');
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }
    }

    closeCropperModalBtn.addEventListener('click', closeCropper);
    cancelCropBtn.addEventListener('click', closeCropper);

    // Aspect Ratio Switching
    aspectButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            aspectButtons.forEach(b => {
                b.classList.remove('bg-[#141416]', 'text-white');
                b.classList.add('text-[#71717A]');
            });
            this.classList.add('bg-[#141416]', 'text-white');
            this.classList.remove('text-[#71717A]');

            const ratioVal = parseFloat(this.dataset.ratio);
            currentAspectRatio = isNaN(ratioVal) ? NaN : ratioVal;

            if (cropperInstance) {
                cropperInstance.setAspectRatio(currentAspectRatio);
            }

            if (currentAspectRatio === 0.75) {
                cropRatioBadge.textContent = 'Portrait 3:4';
            } else if (currentAspectRatio === 1) {
                cropRatioBadge.textContent = 'Square 1:1';
            } else {
                cropRatioBadge.textContent = 'Custom Crop';
            }
        });
    });

    // Zoom & Rotate Controls
    btnZoomIn.addEventListener('click', () => cropperInstance && cropperInstance.zoom(0.1));
    btnZoomOut.addEventListener('click', () => cropperInstance && cropperInstance.zoom(-0.1));
    btnRotateLeft.addEventListener('click', () => cropperInstance && cropperInstance.rotate(-90));
    btnRotateRight.addEventListener('click', () => cropperInstance && cropperInstance.rotate(90));
    btnResetCrop.addEventListener('click', () => cropperInstance && cropperInstance.reset());

    // Apply Crop Action
    applyCropBtn.addEventListener('click', () => {
        if (!cropperInstance) return;

        const canvas = cropperInstance.getCroppedCanvas({
            maxWidth: 1600,
            maxHeight: 2133,
            imageSmoothingQuality: 'high'
        });

        if (!canvas) {
            alert('Unable to process crop frame. Please try another area.');
            return;
        }

        const croppedBase64 = canvas.toDataURL('image/jpeg', 0.92);
        croppedImageInput.value = croppedBase64;
        croppedPreviewImg.src = croppedBase64;
        cropFileName.textContent = selectedFileName ? selectedFileName + ' (Cropped)' : 'New Cropped Media Ready';
        statusBadge.innerHTML = `<svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> New Crop Pending Save`;

        closeCropper();
    });

    // Re-crop
    reCropBtn.addEventListener('click', () => {
        if (rawImageDataUrl) {
            openCropper(rawImageDataUrl);
        } else if (croppedPreviewImg.src) {
            openCropper(croppedPreviewImg.src);
        }
    });

    // Keyboard ESC to close modal
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !cropperModal.classList.contains('hidden')) {
            closeCropper();
        }
    });
});
</script>
@endpush
