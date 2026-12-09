@extends('layouts.admin')

@section('title', 'Products Management — NexaGlam Admin')
@section('header_title', 'Skincare Formulation Archive & Inventory')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <!-- Search and Filter Form -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1 max-w-2xl">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name or SKU..." 
                   class="px-4 py-2.5 text-xs bg-white border border-black/10 rounded-xl focus:outline-none focus:border-[#141416] flex-1 min-w-[200px]">
            
            <select name="category" class="px-3 py-2.5 text-xs bg-white border border-black/10 rounded-xl focus:outline-none focus:border-[#141416]">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2.5 bg-[#141416] text-white text-xs font-bold uppercase rounded-xl hover:bg-black transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['q', 'category']))
                <a href="{{ route('admin.products.index') }}" class="px-3 py-2.5 text-xs text-[#71717A] hover:text-[#141416]">Clear</a>
            @endif
        </form>

        <!-- New Product Button -->
        <a href="{{ route('admin.products.create') }}" 
           class="px-5 py-2.5 bg-[#C29D59] hover:bg-[#b08b46] text-[#141416] font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-sm flex items-center gap-1.5 self-start sm:self-auto">
            <span>+</span>
            <span>New Product</span>
        </a>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-black/5 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F1EA] text-[#71717A] uppercase font-bold text-[10px] tracking-wider">
                    <tr>
                        <th class="p-4">Product</th>
                        <th class="p-4">SKU</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Selling / MRP</th>
                        <th class="p-4">Stock</th>
                        <th class="p-4">Featured</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse($products as $prod)
                        <tr class="hover:bg-[#F4F1EA]/50 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $prod->primary_image }}" alt="" class="w-12 h-14 rounded-lg object-cover bg-[#F4F1EA]">
                                    <div>
                                        <p class="font-bold text-[#141416] text-xs">{{ $prod->name }}</p>
                                        <p class="text-[10px] text-[#71717A]">{{ Str::limit($prod->description, 40) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 font-mono font-bold text-[#141416]">{{ $prod->sku }}</td>
                            <td class="p-4 text-[#71717A]">{{ $prod->category->name }}</td>
                            <td class="p-4">
                                <span class="font-bold text-[#141416]">₹{{ number_format($prod->selling_price, 2) }}</span>
                                @if($prod->marked_price > $prod->selling_price)
                                    <span class="text-[10px] text-[#A1A1AA] line-through block">₹{{ number_format($prod->marked_price, 2) }}</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $prod->stock_quantity <= 10 ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $prod->stock_quantity }} units
                                </span>
                            </td>
                            <td class="p-4">
                                @if($prod->is_featured)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#F4F1EA] text-[#C29D59]">Featured</span>
                                @else
                                    <span class="text-[#A1A1AA] text-[11px]">&mdash;</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $prod->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $prod->is_active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="p-1 text-[#71717A] hover:text-[#141416]" title="Preview">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="p-1 text-[#141416] hover:text-[#C29D59]" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Delete this skincare product entry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-red-500 hover:text-red-700" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-xs text-[#71717A]">No products matching filter criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-black/5">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
