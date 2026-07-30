@extends('layouts.app')

@section('meta_description', 'Portofolio Akademik & Tridharma Perguruan Tinggi ' . ($profile->name ?? 'Agus Setiawan, M.Kom.') . ' - Dosen Tetap Manajemen Informatika Politeknik Negeri Sriwijaya.')

@section('content')
<div x-data="app()" class="min-h-screen">

    @include('components.navbar')
    @include('components.hero')
    @include('components.profil')
    @include('components.pengajaran')
    @include('components.penelitian')
    @include('components.pkm')
    @include('components.penunjang')
    @include('components.kontak')
    @include('components.footer')
    @include('components.search-modal')
    @include('components.course-modal')
    @include('components.publication-modal')

</div>

<script>
function app() {
    return {
        searchOpen: false,
        searchQuery: '',
        searchResults: [],
        courseModal: null,
        pubModal: null,

        performSearch() {
            const query = this.searchQuery;
            if (query.length < 2) {
                this.searchResults = [];
                return;
            }
            fetch(`/search?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    const results = [];
                    data.courses.forEach(c => results.push({ ...c, type: 'course', type_label: 'Mata Kuliah', subtitle: c.code + ' • Semester ' + c.semester }));
                    data.publications.forEach(p => results.push({ ...p, type: 'publication', type_label: 'Publikasi', subtitle: p.year + ' • ' + p.type }));
                    data.pkmProjects.forEach(p => results.push({ ...p, type: 'pkm', type_label: 'PkM', subtitle: p.year + ' • ' + p.location }));
                    this.searchResults = results;
                });
        },

        loadCourse(id) {
            fetch(`/admin/courses/${id}/edit`)
                .then(res => res.json())
                .then(data => {
                    data.learning_outcomes = typeof data.learning_outcomes === 'string' ? JSON.parse(data.learning_outcomes) : data.learning_outcomes;
                    data.syllabus = typeof data.syllabus === 'string' ? JSON.parse(data.syllabus) : data.syllabus;
                    data.recommended_textbooks = typeof data.recommended_textbooks === 'string' ? JSON.parse(data.recommended_textbooks) : data.recommended_textbooks;
                    this.courseModal = data;
                });
        },

        loadPublication(id) {
            fetch(`/admin/publications/${id}/edit`)
                .then(res => res.json())
                .then(data => {
                    data.authors = typeof data.authors === 'string' ? JSON.parse(data.authors) : data.authors;
                    data.keywords = typeof data.keywords === 'string' ? JSON.parse(data.keywords) : data.keywords;
                    this.pubModal = data;
                });
        },

        handleResultClick(result) {
            if (result.type === 'course') {
                fetch(`/admin/courses/${result.id}/edit`)
                    .then(res => res.json())
                    .then(data => {
                        data.learning_outcomes = typeof data.learning_outcomes === 'string' ? JSON.parse(data.learning_outcomes) : data.learning_outcomes;
                        data.syllabus = typeof data.syllabus === 'string' ? JSON.parse(data.syllabus) : data.syllabus;
                        data.recommended_textbooks = typeof data.recommended_textbooks === 'string' ? JSON.parse(data.recommended_textbooks) : data.recommended_textbooks;
                        this.courseModal = data;
                        this.searchOpen = false;
                    });
            } else if (result.type === 'publication') {
                fetch(`/admin/publications/${result.id}/edit`)
                    .then(res => res.json())
                    .then(data => {
                        data.authors = typeof data.authors === 'string' ? JSON.parse(data.authors) : data.authors;
                        data.keywords = typeof data.keywords === 'string' ? JSON.parse(data.keywords) : data.keywords;
                        this.pubModal = data;
                        this.searchOpen = false;
                    });
            } else if (result.type === 'pkm') {
                window.location.hash = '#pkm';
                this.searchOpen = false;
            }
        }
    };
}
</script>

<style>
    .bento-card {
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .bento-card:hover {
        border-color: rgba(245, 158, 11, 0.3);
        box-shadow: 0 10px 30px -10px rgba(245, 158, 11, 0.1);
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
