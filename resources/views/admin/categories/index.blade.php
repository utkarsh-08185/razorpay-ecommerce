@extends('layouts.admin')

@section('title', 'Categories — NexaGlam Admin')
@section('header_title', 'Skincare Taxonomy & Categories')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Left: Existing Categories Table (7 cols) -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-black/5 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-black/5 flex items-center justify-between">
            <h2 class="font-editorial text-lg font-bold text-[#141416]">Active Taxonomy ({{ $categories->total() }})</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F1EA] text-[#71717A] uppercase font-bold text-[10px] tracking-wider">
                    <tr>
                        <th class="p-4">Category</th>
                        <th class="p-4">Slug</th>
                        <th class="p-4">Products</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-[#F4F1EA]/50 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $cat->image }}" alt="" class="w-10 h-10 rounded-lg object-cover bg-[#F4F1EA]">
                                    <div>
                                        <p class="font-bold text-[#141416]">{{ $cat->name }}</p>
                                        <p class="text-[10px] text-[#71717A] line-clamp-1">{{ $cat->description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 font-mono text-[11px] text-[#71717A]">{{ $cat->slug }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 bg-[#F4F1EA] rounded-full text-[10px] font-bold text-[#141416]">
                                    {{ $cat->products_count }} items
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $cat->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Delete this category?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-red-500 hover:text-red-700" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-xs text-[#71717A]">No categories created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="p-4 border-t border-black/5">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    <!-- Right: Add New Category Form (5 cols) -->
    <div class="lg:col-span-5 bg-white p-6 sm:p-8 rounded-2xl border border-black/5 shadow-xs space-y-6">
        <div>
            <h2 class="font-editorial text-xl font-bold text-[#141416]">Add New Category</h2>
            <p class="text-xs text-[#71717A]">Create a new wardrobe taxonomy drop section.</p>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Category Name *</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. Japanese Selvedge Raw Denim" 
                       class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Image URL</label>
                <input type="url" name="image" value="{{ old('image') }}" placeholder="https://images.unsplash.com/photo-..." 
                       class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#141416] mb-1.5">Description</label>
                <textarea name="description" rows="3" placeholder="Architectural description of this collection..." 
                          class="w-full px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416]">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-[#141416]">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded border-black/20 text-[#141416]">
                    <span>Active in Store Navigation</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" 
                        class="w-full py-3 bg-[#141416] hover:bg-black text-white text-xs font-bold uppercase tracking-widest rounded-xl transition-all shadow-md">
                    Create Category
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
