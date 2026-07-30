@extends('layouts.admin')

@section('title', 'PKM Projects')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">PKM Projects</h1>
            <p class="text-slate-400 mt-1">Manage your community service (Pengabdian) projects.</p>
        </div>
        <button onclick="openCreateModal()" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-xl transition-colors text-sm">
            + Add PKM Project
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
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Title</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Year</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Location</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Partner</th>
                        <th class="text-right px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($pkmProjects as $pkm)
                        <tr class="hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-white max-w-md truncate">{{ $pkm->title }}</div>
                                <div class="text-xs text-slate-500">{{ $pkm->target_community }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $pkm->year }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300 max-w-xs truncate">{{ $pkm->location }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300 max-w-xs truncate">{{ $pkm->partner }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="editPkm({{ $pkm->id }})" class="p-2 text-slate-400 hover:text-amber-400 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('admin.pkm.destroy', $pkm->id) }}" method="POST" onsubmit="return confirm('Delete this PKM project?')">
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
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">No PKM projects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div id="pkmModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white" id="modalTitle">Add PKM Project</h2>
                <button onclick="closeModal()" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="pkmForm" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id" id="pkmId">
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Title</label>
                    <input type="text" name="title" id="title" required
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Year</label>
                        <input type="number" name="year" id="year" required min="2000" max="{{ date('Y') }}"
                               class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Location</label>
                        <input type="text" name="location" id="location"
                               class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Target Community</label>
                        <input type="text" name="target_community" id="targetCommunity"
                               class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Partner</label>
                        <input type="text" name="partner" id="partner"
                               class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Description</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Funding Source</label>
                    <input type="text" name="funding_source" id="fundingSource"
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Image URL</label>
                    <input type="url" name="image_url" id="imageUrl"
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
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
    document.getElementById('modalTitle').textContent = 'Add PKM Project';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('pkmForm').action = '{{ route("admin.pkm.store") }}';
    document.getElementById('pkmId').value = '';
    document.getElementById('title').value = '';
    document.getElementById('year').value = '';
    document.getElementById('location').value = '';
    document.getElementById('targetCommunity').value = '';
    document.getElementById('partner').value = '';
    document.getElementById('description').value = '';
    document.getElementById('fundingSource').value = '';
    document.getElementById('imageUrl').value = '';
    document.getElementById('pkmModal').classList.remove('hidden');
}

function editPkm(id) {
    fetch(`/admin/pkm/${id}/edit`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit PKM Project';
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('pkmForm').action = `/admin/pkm/${id}`;
            document.getElementById('pkmId').value = id;
            document.getElementById('title').value = data.title;
            document.getElementById('year').value = data.year;
            document.getElementById('location').value = data.location || '';
            document.getElementById('targetCommunity').value = data.target_community || '';
            document.getElementById('partner').value = data.partner || '';
            document.getElementById('description').value = data.description || '';
            document.getElementById('fundingSource').value = data.funding_source || '';
            document.getElementById('imageUrl').value = data.image_url || '';
            document.getElementById('pkmModal').classList.remove('hidden');
        });
}

function closeModal() {
    document.getElementById('pkmModal').classList.add('hidden');
}
</script>
@endsection
