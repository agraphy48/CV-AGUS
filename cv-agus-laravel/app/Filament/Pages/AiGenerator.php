<?php

namespace App\Filament\Pages;

use App\Models\AiGenerationSchedule;
use App\Models\AiProviderProfile;
use App\Models\AiRoleConfig;
use App\Models\AiSetting;
use App\Models\NewsCategory;
use App\Services\Ai\ArticleGenerationPipeline;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class AiGenerator extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'AI Generator';

    protected static ?string $navigationGroup = 'AI Generator';

    protected static ?string $title = 'AI Generator';

    protected static ?string $slug = 'ai-generator';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.ai-generator';

    public string $activeTab = 'create';

    public ?array $manualData = [];

    public ?array $writerData = [];

    public ?array $editorData = [];

    public ?array $settingsData = [];

    public array $creationSchedules = [];

    public array $publishSchedules = [];

    /** @var array<string, mixed>|null */
    public ?array $lastRunSummary = null;

    public function mount(): void
    {
        $writer = AiRoleConfig::writer();
        $editor = AiRoleConfig::editor();
        $settings = AiSetting::current();

        $this->manualForm->fill(['category_id' => null, 'limit' => 5]);

        $this->writerForm->fill([
            'is_active' => $writer->is_active,
            'provider_profile_id' => $writer->provider_profile_id,
            'prompt' => $writer->prompt,
        ]);

        $this->editorForm->fill([
            'is_active' => $editor->is_active,
            'provider_profile_id' => $editor->provider_profile_id,
            'prompt' => $editor->prompt,
        ]);

        $this->settingsForm->fill([
            'auto_koreksi' => $settings->auto_koreksi,
            'seo_enabled' => $settings->seo_enabled,
            'seo_keywords' => $settings->seo_keywords,
        ]);

        $this->creationScheduleForm->fill([
            'rows' => AiGenerationSchedule::query()->creation()->orderBy('time')->get()
                ->map(fn (AiGenerationSchedule $s) => [
                    'time' => $s->timeHhMm(),
                    'mode' => $s->mode,
                    'category_id' => $s->category_id,
                    'max_articles' => $s->max_articles,
                ])->toArray(),
        ]);

        $this->publishScheduleForm->fill([
            'rows' => AiGenerationSchedule::query()->publish()->orderBy('time')->get()
                ->map(fn (AiGenerationSchedule $s) => ['time' => $s->timeHhMm()])->toArray(),
        ]);
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    protected function getForms(): array
    {
        return [
            'manualForm',
            'writerForm',
            'editorForm',
            'settingsForm',
            'creationScheduleForm',
            'publishScheduleForm',
        ];
    }

    protected function categoryOptions(): array
    {
        return NewsCategory::query()->orderBy('name')->pluck('name', 'id')->toArray();
    }

    protected function providerOptions(): array
    {
        return AiProviderProfile::query()->orderBy('name')->pluck('name', 'id')->toArray();
    }

    public function manualForm(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('category_id')
                    ->label('Kategori')
                    ->options($this->categoryOptions())
                    ->placeholder('Semua Kategori'),
                TextInput::make('limit')
                    ->label('Jumlah Artikel')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(20)
                    ->default(5)
                    ->required(),
            ])
            ->statePath('manualData');
    }

    public function writerForm(Form $form): Form
    {
        return $form
            ->schema([
                Toggle::make('is_active')->label('Aktif'),
                Select::make('provider_profile_id')
                    ->label('Provider AI')
                    ->options($this->providerOptions())
                    ->searchable()
                    ->placeholder('Pilih provider tersimpan'),
                Textarea::make('prompt')
                    ->label('Prompt Default Penulisan')
                    ->rows(8)
                    ->placeholder('Instruksi umum gaya penulisan, nada, panjang artikel, dsb.'),
            ])
            ->statePath('writerData');
    }

    public function editorForm(Form $form): Form
    {
        return $form
            ->schema([
                Toggle::make('is_active')->label('Aktif'),
                Select::make('provider_profile_id')
                    ->label('Provider AI')
                    ->options($this->providerOptions())
                    ->searchable()
                    ->placeholder('Pilih provider tersimpan'),
                Textarea::make('prompt')
                    ->label('Aturan Tambahan Review')
                    ->rows(8)
                    ->placeholder('Aturan tambahan di luar pemeriksaan standar (fakta, etika, gaya bahasa, dsb.)'),
            ])
            ->statePath('editorData');
    }

    public function settingsForm(Form $form): Form
    {
        return $form
            ->schema([
                Toggle::make('auto_koreksi')
                    ->label('AUTO KOREKSI')
                    ->helperText('Jika aktif, AI Editor otomatis mereview setiap artikel AI Writer: sunting bahasa, cek plagiarisme & humanize, fact-check, nilai kelayakan berita, tulis ulang judul/lead, cek etika/legalitas, dan saran visual.'),
                Toggle::make('seo_enabled')
                    ->label('Pengaturan SEO')
                    ->helperText('Jika aktif, AI Writer juga menghasilkan meta title, meta description, dan focus keyword.'),
                Textarea::make('seo_keywords')
                    ->label('Fokus Kata Kunci / Niche Situs')
                    ->rows(3)
                    ->placeholder('Indonesia, Sumatera, Sumatera Selatan, Palembang, AI, Teknologi & Gadget, ...')
                    ->helperText('Pisahkan dengan koma. Akan diselipkan secara alami ke artikel, tidak dipaksakan.'),
            ])
            ->statePath('settingsData');
    }

    public function creationScheduleForm(Form $form): Form
    {
        return $form
            ->schema([
                Repeater::make('rows')
                    ->label('Jadwal Pembuatan Otomatis (AI Writer)')
                    ->addActionLabel('+ Tambah Jam')
                    ->schema([
                        TimePicker::make('time')->label('Jam')->seconds(false)->required(),
                        Select::make('mode')
                            ->label('Mode')
                            ->options(['draft' => 'Draft', 'auto_publish' => 'Auto-Publish'])
                            ->default('draft')
                            ->required(),
                        Select::make('category_id')
                            ->label('Kategori')
                            ->options($this->categoryOptions())
                            ->placeholder('Semua Kategori'),
                        TextInput::make('max_articles')
                            ->label('Jumlah Artikel Maksimal per Jadwal')
                            ->numeric()
                            ->minValue(1)
                            ->default(7)
                            ->required(),
                    ])
                    ->columns(4)
                    ->defaultItems(0)
                    ->reorderable(false),
            ])
            ->statePath('creationSchedules');
    }

    public function publishScheduleForm(Form $form): Form
    {
        return $form
            ->schema([
                Repeater::make('rows')
                    ->label('Jadwal Publish Otomatis')
                    ->addActionLabel('+ Tambah Jam')
                    ->helperText('Jika kosong, artikel yang disetujui/lolos AI Editor langsung tayang begitu disetujui.')
                    ->schema([
                        TimePicker::make('time')->label('Jam')->seconds(false)->required(),
                    ])
                    ->columns(1)
                    ->defaultItems(0)
                    ->reorderable(false),
            ])
            ->statePath('publishSchedules');
    }

    public function generateNow(ArticleGenerationPipeline $pipeline): void
    {
        $data = $this->manualForm->getState();

        $writer = AiRoleConfig::writer();

        if (! $writer->isUsable()) {
            Notification::make()
                ->title('Provider AI belum diatur')
                ->body('Aktifkan AI Writer dan pilih provider tersimpan di tab Pengaturan AI terlebih dahulu.')
                ->danger()
                ->send();

            return;
        }

        $summary = $pipeline->runManual(
            $data['category_id'] ?? null,
            (int) ($data['limit'] ?? 5),
            (int) (auth()->id() ?? 0),
        );

        $this->lastRunSummary = $summary;

        Notification::make()
            ->title('Proses generate selesai')
            ->body("Dibuat: {$summary['created']} | Diterbitkan: {$summary['published']} | Dijadwalkan: {$summary['scheduled']} | Menunggu Review: {$summary['review']} | Ditolak: {$summary['rejected']} | Gagal: {$summary['failed']}")
            ->success()
            ->send();
    }

    public function saveWriterConfig(): void
    {
        $data = $this->writerForm->getState();
        AiRoleConfig::writer()->update($data);

        Notification::make()->title('AI Writer disimpan.')->success()->send();
    }

    public function saveEditorConfig(): void
    {
        $data = $this->editorForm->getState();
        AiRoleConfig::editor()->update($data);

        Notification::make()->title('AI Editor disimpan.')->success()->send();
    }

    public function saveSettingsConfig(): void
    {
        $data = $this->settingsForm->getState();
        AiSetting::current()->update($data);

        Notification::make()->title('Pengaturan AUTO KOREKSI & SEO disimpan.')->success()->send();
    }

    public function saveCreationSchedules(): void
    {
        $rows = $this->creationScheduleForm->getState()['rows'] ?? [];

        AiGenerationSchedule::query()->creation()->delete();

        foreach ($rows as $row) {
            AiGenerationSchedule::create([
                'type' => 'creation',
                'time' => $row['time'],
                'mode' => $row['mode'] ?? 'draft',
                'category_id' => $row['category_id'] ?? null,
                'max_articles' => $row['max_articles'] ?? 7,
                'is_active' => true,
            ]);
        }

        Notification::make()->title('Jadwal Pembuatan Otomatis disimpan.')->success()->send();
    }

    public function savePublishSchedules(): void
    {
        $rows = $this->publishScheduleForm->getState()['rows'] ?? [];

        AiGenerationSchedule::query()->publish()->delete();

        foreach ($rows as $row) {
            AiGenerationSchedule::create([
                'type' => 'publish',
                'time' => $row['time'],
                'is_active' => true,
            ]);
        }

        Notification::make()->title('Jadwal Publish Otomatis disimpan.')->success()->send();
    }
}
