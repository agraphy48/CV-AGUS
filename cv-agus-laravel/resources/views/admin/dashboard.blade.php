@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Dashboard</h1>
        <p class="text-slate-400 mt-1">Overview of your academic portfolio data.</p>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-xs text-slate-500">Profile</span>
            </div>
            <div class="text-2xl font-bold text-white">{{ $stats['profile'] ?? 0 }}</div>
            <div class="text-xs text-slate-500 mt-1">Academic profile</div>
        </div>
        
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="text-xs text-slate-500">Courses</span>
            </div>
            <div class="text-2xl font-bold text-white">{{ $stats['courses'] ?? 0 }}</div>
            <div class="text-xs text-slate-500 mt-1">Mata kuliah</div>
        </div>
        
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <span class="text-xs text-slate-500">Publications</span>
            </div>
            <div class="text-2xl font-bold text-white">{{ $stats['publications'] ?? 0 }}</div>
            <div class="text-xs text-slate-500 mt-1">Penelitian & publikasi</div>
        </div>
        
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-slate-500">PkM</span>
            </div>
            <div class="text-2xl font-bold text-white">{{ $stats['pkm'] ?? 0 }}</div>
            <div class="text-xs text-slate-500 mt-1">Pengabdian masyarakat</div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-8">
        <h2 class="text-lg font-semibold text-white mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 px-4 py-3 bg-slate-800 rounded-xl hover:bg-slate-700 transition-colors">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
                <span class="text-sm text-slate-300">Edit Profile</span>
            </a>
            <a href="{{ route('admin.courses') }}" class="flex items-center gap-3 px-4 py-3 bg-slate-800 rounded-xl hover:bg-slate-700 transition-colors">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="text-sm text-slate-300">Add Course</span>
            </a>
            <a href="{{ route('admin.publications') }}" class="flex items-center gap-3 px-4 py-3 bg-slate-800 rounded-xl hover:bg-slate-700 transition-colors">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="text-sm text-slate-300">Add Publication</span>
            </a>
        </div>
    </div>
    
    <!-- Recent Items -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Courses -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Recent Courses</h2>
            @if(isset($recentCourses) && count($recentCourses) > 0)
                <div class="space-y-3">
                    @foreach($recentCourses as $course)
                        <div class="flex items-center justify-between py-2 border-b border-slate-800 last:border-0">
                            <div>
                                <div class="text-sm font-medium text-white">{{ $course->title }}</div>
                                <div class="text-xs text-slate-500">{{ $course->code }} • SKS {{ $course->sks }}</div>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-lg bg-slate-800 text-slate-400">{{ $course->semester }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">No courses yet.</p>
            @endif
        </div>
        
        <!-- Recent Publications -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Recent Publications</h2>
            @if(isset($recentPublications) && count($recentPublications) > 0)
                <div class="space-y-3">
                    @foreach($recentPublications as $pub)
                        <div class="py-2 border-b border-slate-800 last:border-0">
                            <div class="text-sm font-medium text-white">{{ Str::limit($pub->title, 60) }}</div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs px-2 py-0.5 rounded-lg bg-emerald-500/10 text-emerald-400">{{ $pub->type }}</span>
                                <span class="text-xs text-slate-500">{{ $pub->year }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">No publications yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
