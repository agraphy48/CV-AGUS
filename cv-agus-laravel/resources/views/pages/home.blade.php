@extends('layouts.app')

@section('title', 'Agus Setiawan, M.Kom. — Dosen Manajemen Informatika POLSRI')

@section('content')
<div class="relative min-h-screen" x-data="{ 
    searchOpen: false,
    courseModal: null,
    pubModal: null,
    searchQuery: '',
    searchResults: [],
    searchCourses: @json($courses),
    searchPublications: @json($publications),
    searchPkm: @json($pkmProjects),
    
    performSearch() {
        const q = this.searchQuery.toLowerCase();
        if (!q) { this.searchResults = []; return; }
        const results = [];
        this.searchCourses.forEach(c => {
            if (c.title.toLowerCase().includes(q) || c.code.toLowerCase().includes(q)) {
                results.push({ type: 'course', data: c, label: c.code + ' - ' + c.title });
            }
        });
        this.searchPublications.forEach(p => {
            if (p.title.toLowerCase().includes(q) || (p.authors && p.authors.some(a => a.toLowerCase().includes(q)))) {
                results.push({ type: 'publication', data: p, label: p.title });
            }
        });
        this.searchPkm.forEach(p => {
            if (p.title.toLowerCase().includes(q)) {
                results.push({ type: 'pkm', data: p, label: p.title });
            }
        });
        this.searchResults = results.slice(0, 10);
    }
}">
    @include('components.navbar')
    
    <main>
        @include('components.hero')
        @include('components.profil')
        @include('components.pengajaran')
        @include('components.penelitian')
        @include('components.pkm')
        @include('components.penunjang')
        @include('components.kontak')
    </main>
    
    @include('components.footer')
    
    <!-- Search Modal -->
    @include('components.search-modal')
    
    <!-- Course Modal -->
    @include('components.course-modal')
    
    <!-- Publication Modal -->
    @include('components.publication-modal')
</div>
@endsection
