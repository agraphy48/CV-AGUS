<section id="pengajaran" class="relative py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-500 font-mono text-sm tracking-widest">02 — DHARMA 1</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mt-4">Pengajaran</h2>
            <p class="text-slate-400 mt-2 max-w-2xl mx-auto">Mata kuliah yang diampu di Program Studi Manajemen Informatika POLSRI</p>
            <div class="w-20 h-1 bg-amber-500/50 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($courses as $course)
            <div class="bento-card rounded-2xl p-6 cursor-pointer" 
                 @click="courseModal = true; $wire.courseId = '{{ $course->id }}'">
                <div class="flex items-start justify-between mb-4">
                    <span class="px-2.5 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full">{{ $course->code }}</span>
                    <span class="text-xs text-slate-500">{{ $course->sks }} SKS</span>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">{{ $course->title }}</h3>
                <p class="text-sm text-slate-400 mb-3">{{ $course->english_title }}</p>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <span>Semester {{ $course->semester }}</span>
                    <span>•</span>
                    <span>{{ $course->category }}</span>
                    <span>•</span>
                    <span>{{ $course->program }}</span>
                </div>
                <p class="text-sm text-slate-400 mt-3 line-clamp-2">{{ $course->description }}</p>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-slate-400">Belum ada data mata kuliah.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
