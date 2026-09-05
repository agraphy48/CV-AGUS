<div class="fi-ai-article-preview space-y-4 text-sm">
    <div class="flex flex-wrap gap-2 text-xs text-gray-500 dark:text-gray-400">
        <span>Kategori: <strong>{{ $article->category?->name ?? '-' }}</strong></span>
        @if($article->source_url)
            <span>&middot; Sumber: <a href="{{ $article->source_url }}" target="_blank" rel="noopener" class="text-amber-500 underline">{{ \Illuminate\Support\Str::limit($article->source_url, 60) }}</a></span>
        @endif
    </div>

    @if($article->excerpt)
        <p class="italic text-gray-600 dark:text-gray-300">{{ $article->excerpt }}</p>
    @endif

    <div class="prose prose-sm dark:prose-invert max-w-none">
        {!! $article->content !!}
    </div>

    @if($article->ai_notes)
        <div class="rounded-lg border border-amber-500/30 bg-amber-500/10 p-3">
            <p class="font-semibold text-amber-600 dark:text-amber-400">Catatan AI Editor</p>
            <p class="text-gray-700 dark:text-gray-200">{{ $article->ai_notes }}</p>
        </div>
    @endif

    @if($article->visual_suggestions)
        <div class="rounded-lg border border-sky-500/30 bg-sky-500/10 p-3">
            <p class="font-semibold text-sky-600 dark:text-sky-400">Saran Visual untuk Tim Desain</p>
            <p class="text-gray-700 dark:text-gray-200">{{ $article->visual_suggestions }}</p>
        </div>
    @endif

    @if(!empty($article->reference_list))
        <div>
            <p class="font-semibold">Daftar Pustaka / Referensi</p>
            <ul class="list-disc pl-5">
                @foreach($article->reference_list as $ref)
                    <li>
                        @if(!empty($ref['url']))
                            <a href="{{ $ref['url'] }}" target="_blank" rel="noopener" class="text-amber-500 underline">{{ $ref['title'] ?? $ref['url'] }}</a>
                        @else
                            {{ $ref['title'] ?? '' }}
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
