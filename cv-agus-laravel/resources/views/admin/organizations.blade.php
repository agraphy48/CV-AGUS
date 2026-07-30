@extends('layouts.admin')

@section('title', 'Organizations')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Organizations</h1>
            <p class="text-slate-400 mt-1">Manage your organizational memberships and roles.</p>
        </div>
        <button onclick="openCreateModal()" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-xl transition-colors text-sm">
            + Add Organization
        </button>
    </div>
    
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-emerald-400 text-sm">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-800">
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Organization</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Role</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Period</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Level</th>
                        <th class="text-right px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($organizations as $org)
                        <tr class="hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-white max-w-md truncate">{{ $org->organization_name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300 max-w-xs truncate">{{ $org->role }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $org->period }}</td>
                            <td class="px-6 py-4">
                                <span class="text-xs px-2 py-1 rounded-lg 
                                    @if($org->level == 'Internasional') bg-purple-500/10 text-purple-400
                                    @elseif($org->level == 'Nasional') bg-blue-500/10 text-blue-400
                                    @else bg-emerald-500/10 text-emerald-400 @endif">
                                    {{ $org->level }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="editOrg({{ $org->id }})" class="p-2 text-slate-400 hover:text-amber-400 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('admin.organizations.destroy', $org->id) }}" method="POST" onsubmit="return confirm('Delete this organization?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-400 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">No organizations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div id="orgModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white" id="modalTitle">Add Organization</h2>
                <button onclick="closeModal()" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="orgForm" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id" id="orgId">
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Organization Name</label>
                    <input type="text" name="organization_name" id="organizationName" required
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Role</label>
                    <input type="text" name="role" id="role"
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Period</label>
                        <input type="text" name="period" id="period" placeholder="e.g., 2022 - Sekarang"
                               class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Level</label>
                        <select name="level" id="level" required
                                class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                            <option value="Institusi">Institusi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl transition-colors text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-xl transition-colors text-sm">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openCreateModal() {
    document.getElementById('modalTitle').textContent = 'Add Organization';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('orgForm').action = '{{ route("admin.organizations.store") }}';
    document.getElementById('orgId').value = '';
    document.getElementById('organizationName').value = '';
    document.getElementById('role').value = '';
    document.getElementById('period').value = '';
    document.getElementById('level').value = 'Institusi';
    document.getElementById('orgModal').classList.remove('hidden');
}

function editOrg(id) {
    fetch(`/admin/organizations/${id}/edit`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Organization';
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('orgForm').action = `/admin/organizations/${id}`;
            document.getElementById('orgId').value = id;
            document.getElementById('organizationName').value = data.organization_name;
            document.getElementById('role').value = data.role || '';
            document.getElementById('period').value = data.period || '';
            document.getElementById('level').value = data.level;
            document.getElementById('orgModal').classList.remove('hidden');
        });
}

function closeModal() {
    document.getElementById('orgModal').classList.add('hidden');
}
</script>
@endsection
