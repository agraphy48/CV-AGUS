<x-filament-panels::page>
    <x-filament::tabs label="AI Generator">
        <x-filament::tabs.item
            tag="button"
            wire:click="setTab('create')"
            :active="$activeTab === 'create'"
            icon="heroicon-o-rocket-launch"
        >
            🚀 Buat Artikel Sekarang
        </x-filament::tabs.item>
        <x-filament::tabs.item
            tag="button"
            wire:click="setTab('schedule')"
            :active="$activeTab === 'schedule'"
            icon="heroicon-o-calendar-days"
        >
            Jadwal
        </x-filament::tabs.item>
        <x-filament::tabs.item
            tag="button"
            wire:click="setTab('review')"
            :active="$activeTab === 'review'"
            icon="heroicon-o-clock"
        >
            Menunggu Review
        </x-filament::tabs.item>
        <x-filament::tabs.item
            tag="button"
            wire:click="setTab('logs')"
            :active="$activeTab === 'logs'"
            icon="heroicon-o-document-text"
        >
            Log & Riwayat
        </x-filament::tabs.item>
        <x-filament::tabs.item
            tag="button"
            wire:click="setTab('settings')"
            :active="$activeTab === 'settings'"
            icon="heroicon-o-cog-6-tooth"
        >
            Pengaturan AI
        </x-filament::tabs.item>
    </x-filament::tabs>

    <div class="mt-6">
        @if ($activeTab === 'create')
            <x-filament::section>
                <x-slot name="heading">🚀 Buat Artikel Sekarang</x-slot>
                <x-slot name="description">Pilih kategori dan jumlah artikel, lalu jalankan AI Writer (dan AI Editor jika aktif) secara langsung.</x-slot>

                <form wire:submit="generateNow" class="space-y-4">
                    {{ $this->manualForm }}

                    <x-filament::button type="submit" icon="heroicon-o-bolt" wire:loading.attr="disabled" wire:target="generateNow">
                        <span wire:loading.remove wire:target="generateNow">Generate Sekarang</span>
                        <span wire:loading wire:target="generateNow">Memproses...</span>
                    </x-filament::button>
                </form>

                @if ($lastRunSummary)
                    <div class="mt-6 space-y-4 border-t border-gray-200 pt-4 dark:border-white/10">
                        <div class="grid grid-cols-3 gap-3 text-center text-sm sm:grid-cols-6">
                            <div class="rounded-lg bg-gray-50 p-3 dark:bg-white/5">
                                <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $lastRunSummary['created'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Dibuat</div>
                            </div>
                            <div class="rounded-lg bg-emerald-50 p-3 dark:bg-emerald-500/10">
                                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $lastRunSummary['published'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Diterbitkan</div>
                            </div>
                            <div class="rounded-lg bg-sky-50 p-3 dark:bg-sky-500/10">
                                <div class="text-2xl font-bold text-sky-600 dark:text-sky-400">{{ $lastRunSummary['scheduled'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Dijadwalkan</div>
                            </div>
                            <div class="rounded-lg bg-orange-50 p-3 dark:bg-orange-500/10">
                                <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $lastRunSummary['review'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Menunggu Review</div>
                            </div>
                            <div class="rounded-lg bg-rose-50 p-3 dark:bg-rose-500/10">
                                <div class="text-2xl font-bold text-rose-600 dark:text-rose-400">{{ $lastRunSummary['rejected'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Ditolak</div>
                            </div>
                            <div class="rounded-lg bg-gray-100 p-3 dark:bg-white/10">
                                <div class="text-2xl font-bold text-gray-500 dark:text-gray-300">{{ $lastRunSummary['failed'] }}</div>
                                <div class="text-gray-500 dark:text-gray-400">Gagal</div>
                            </div>
                        </div>

                        @if (! empty($lastRunSummary['messages']))
                            <ul class="list-disc space-y-1 pl-5 text-sm text-gray-500 dark:text-gray-400">
                                @foreach ($lastRunSummary['messages'] as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </x-filament::section>
        @elseif ($activeTab === 'schedule')
            @livewire('ai.rss-schedule-table')
        @elseif ($activeTab === 'review')
            @livewire('ai.pending-review-table')
        @elseif ($activeTab === 'logs')
            @livewire('ai.ai-log-table')
        @elseif ($activeTab === 'settings')
            <div class="space-y-6">
                @livewire('ai.provider-profile-table')

                <x-filament::section>
                    <x-slot name="heading">✍️ AI Writer (Penulis Berita)</x-slot>

                    <form wire:submit="saveWriterConfig" class="space-y-4">
                        {{ $this->writerForm }}
                        <x-filament::button type="submit">Simpan</x-filament::button>
                    </form>
                </x-filament::section>

                <x-filament::section>
                    <x-slot name="heading">🔎 AI Editor (Pengoreksi Fakta)</x-slot>

                    <form wire:submit="saveEditorConfig" class="space-y-4">
                        {{ $this->editorForm }}
                        <x-filament::button type="submit">Simpan</x-filament::button>
                    </form>
                </x-filament::section>

                <x-filament::section>
                    <x-slot name="heading">✅ AUTO KOREKSI &amp; 🔍 Pengaturan SEO</x-slot>

                    <form wire:submit="saveSettingsConfig" class="space-y-4">
                        {{ $this->settingsForm }}
                        <x-filament::button type="submit">Simpan</x-filament::button>
                    </form>
                </x-filament::section>

                <x-filament::section>
                    <x-slot name="heading">Jadwal Pembuatan Otomatis (AI Writer)</x-slot>

                    <form wire:submit="saveCreationSchedules" class="space-y-4">
                        {{ $this->creationScheduleForm }}
                        <x-filament::button type="submit">Simpan Jadwal Pembuatan</x-filament::button>
                    </form>
                </x-filament::section>

                <x-filament::section>
                    <x-slot name="heading">Jadwal Publish Otomatis</x-slot>

                    <form wire:submit="savePublishSchedules" class="space-y-4">
                        {{ $this->publishScheduleForm }}
                        <x-filament::button type="submit">Simpan Jadwal Publish</x-filament::button>
                    </form>
                </x-filament::section>
            </div>
        @endif
    </div>
</x-filament-panels::page>
