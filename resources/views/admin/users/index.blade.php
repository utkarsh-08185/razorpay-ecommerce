@extends('layouts.admin')

@section('title', 'Client Profiles — NexaGlam Admin')
@section('header_title', 'Registered Client Accounts')

@section('content')
<div class="space-y-6">

    <!-- Filters Bar -->
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-3 bg-white p-4 rounded-2xl border border-black/5 shadow-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name, email, or phone..." 
               class="px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416] flex-1 min-w-[220px]">
        
        <select name="role" class="px-3 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
            <option value="">All Roles</option>
            <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
        </select>

        <button type="submit" class="px-5 py-2.5 bg-[#141416] text-white text-xs font-bold uppercase rounded-xl hover:bg-black transition-colors">
            Filter
        </button>

        @if(request()->hasAny(['q', 'role']))
            <a href="{{ route('admin.users.index') }}" class="px-3 py-2.5 text-xs text-[#71717A] hover:text-[#141416]">Clear</a>
        @endif
    </form>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-black/5 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F1EA] text-[#71717A] uppercase font-bold text-[10px] tracking-wider">
                    <tr>
                        <th class="p-4">User</th>
                        <th class="p-4">Contact</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Orders Placed</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Joined Date</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse($users as $u)
                        <tr class="hover:bg-[#F4F1EA]/50 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#141416] text-[#C29D59] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ substr($u->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-[#141416]">{{ $u->name }}</p>
                                        <p class="text-[11px] text-[#71717A]">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-[#71717A]">
                                {{ $u->phone ?? 'Not provided' }}
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $u->isAdmin() ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-[#141416]">{{ $u->orders_count }} orders</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $u->is_active ? 'Active' : 'Deactivated' }}
                                </span>
                            </td>
                            <td class="p-4 text-[#71717A] text-[11px]">
                                {{ $u->created_at->format('M d, Y') }}
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.show', $u->id) }}" 
                                       class="px-3 py-1.5 bg-[#F4F1EA] hover:bg-[#ddd7cc] text-[#141416] text-[11px] font-bold uppercase rounded-lg transition-colors inline-block">
                                        Inspect
                                    </a>
                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.toggle-status', $u->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1.5 text-[11px] font-bold uppercase rounded-lg border {{ $u->is_active ? 'border-red-300 text-red-600 hover:bg-red-50' : 'border-emerald-300 text-emerald-600 hover:bg-emerald-50' }}">
                                                {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-xs text-[#71717A]">No client accounts found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-black/5">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
