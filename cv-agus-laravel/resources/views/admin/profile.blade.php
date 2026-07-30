@extends('layouts.admin')

@section('title', 'Edit Profile')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Edit Profile</h1>
        <p class="text-slate-400 mt-1">Update your academic profile information.</p>
    </div>
    
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-emerald-400 text-sm">
            {{ session('success') }}
        </div>
    @endif
    
    <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Basic Info -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Basic Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $profile->name ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Degree</label>
                    <input type="text" name="degree" value="{{ old('degree', $profile->degree ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title', $profile->title ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Institution</label>
                    <input type="text" name="institution" value="{{ old('institution', $profile->institution ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Department</label>
                    <input type="text" name="department" value="{{ old('department', $profile->department ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Study Program</label>
                    <input type="text" name="study_program" value="{{ old('study_program', $profile->study_program ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">NIDN</label>
                    <input type="text" name="nidn" value="{{ old('nidn', $profile->nidn ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip', $profile->nip ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Functional Rank</label>
                    <input type="text" name="functional_rank" value="{{ old('functional_rank', $profile->functional_rank ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">KUM Points</label>
                    <input type="number" name="kum_points" value="{{ old('kum_points', $profile->kum_points ?? 0) }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Employment Status</label>
                    <input type="text" name="employment_status" value="{{ old('employment_status', $profile->employment_status ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Office Location</label>
                    <input type="text" name="office_location" value="{{ old('office_location', $profile->office_location ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
            </div>
        </div>
        
        <!-- Bio -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Biography</h2>
            <textarea name="bio" rows="4" 
                      class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">{{ old('bio', $profile->bio ?? '') }}</textarea>
        </div>
        
        <!-- Scholar Stats -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Scholar Statistics</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Citations</label>
                    <input type="number" name="citations" value="{{ old('citations', $profile->citations ?? 0) }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">H-Index</label>
                    <input type="number" name="h_index" value="{{ old('h_index', $profile->h_index ?? 0) }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">i10-Index</label>
                    <input type="number" name="i10_index" value="{{ old('i10_index', $profile->i10_index ?? 0) }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">SINTA Score (3 Year)</label>
                    <input type="number" step="0.01" name="sinta_score_3yr" value="{{ old('sinta_score_3yr', $profile->sinta_score_3yr ?? 0) }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">SINTA Score (Overall)</label>
                    <input type="number" step="0.01" name="sinta_score_overall" value="{{ old('sinta_score_overall', $profile->sinta_score_overall ?? 0) }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
            </div>
        </div>
        
        <!-- Profile Links -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Academic Profile Links</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Google Scholar URL</label>
                    <input type="url" name="google_scholar" value="{{ old('google_scholar', $profile->google_scholar ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">SINTA URL</label>
                    <input type="url" name="sinta" value="{{ old('sinta', $profile->sinta ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Scopus URL</label>
                    <input type="url" name="scopus" value="{{ old('scopus', $profile->scopus ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">ORCID URL</label>
                    <input type="url" name="orcid" value="{{ old('orcid', $profile->orcid ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">ResearchGate URL</label>
                    <input type="url" name="research_gate" value="{{ old('research_gate', $profile->research_gate ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
            </div>
        </div>

        <!-- Additional Settings -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Additional Settings</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Avatar URL</label>
                    <input type="url" name="avatar_url" value="{{ old('avatar_url', $profile->avatar_url ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Hero Image URL</label>
                    <input type="url" name="hero_image_url" value="{{ old('hero_image_url', $profile->hero_image_url ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Status Badge</label>
                    <input type="text" name="status_badge" value="{{ old('status_badge', $profile->status_badge ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Academic Year</label>
                    <input type="text" name="academic_year" value="{{ old('academic_year', $profile->academic_year ?? '') }}" 
                           class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-colors">
                </div>
            </div>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-xl transition-colors">
                Update Profile
            </button>
        </div>
    </form>
</div>
@endsection
