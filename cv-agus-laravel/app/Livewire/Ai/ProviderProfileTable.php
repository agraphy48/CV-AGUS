<?php

namespace App\Livewire\Ai;

use App\Models\AiProviderProfile;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Livewire\Component;

/**
 * Tab "Pengaturan AI" > "Provider AI Tersimpan": CRUD for saved provider profiles. Only vendor
 * "openai_compatible" is supported (covers OpenAI, DeepSeek, and any custom endpoint via base_url)
 * since Anthropic/Gemini use a different request/response shape and aren't trivial to fold into the
 * same generic client - deferred, see report.
 *
 * The API key is never redisplayed after saving (write-only field) and is stored via the model's
 * `encrypted` cast.
 */
class ProviderProfileTable extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected function profileForm(): array
    {
        return [
            TextInput::make('name')
                ->label('Nama Profil')
                ->placeholder('mis. DeepSeek Utama')
                ->required()
                ->maxLength(255),
            Select::make('vendor')
                ->label('Tipe Vendor')
                ->options([
                    'openai_compatible' => 'OpenAI-compatible (OpenAI, DeepSeek, dll.)',
                ])
                ->default('openai_compatible')
                ->required(),
            TextInput::make('model')
                ->label('Nama Model')
                ->placeholder('mis. deepseek-chat, gpt-4o-mini')
                ->required()
                ->maxLength(255),
            TextInput::make('base_url')
                ->label('Base URL (opsional)')
                ->placeholder('https://api.deepseek.com/v1')
                ->helperText('Kosongkan untuk memakai endpoint OpenAI resmi. Isi untuk DeepSeek atau endpoint custom lain.')
                ->url()
                ->maxLength(255),
            TextInput::make('api_key')
                ->label('API Key')
                ->password()
                ->revealable()
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn ($state) => filled($state))
                ->helperText('Disimpan terenkripsi. Kosongkan saat edit jika tidak ingin mengubah key yang tersimpan.'),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(AiProviderProfile::query())
            ->heading('Provider AI Tersimpan')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Profil')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('vendor')
                    ->label('Vendor')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => 'OpenAI-compatible'),
                Tables\Columns\TextColumn::make('model')
                    ->label('Model'),
                Tables\Columns\TextColumn::make('base_url')
                    ->label('Base URL')
                    ->placeholder('Default OpenAI'),
                Tables\Columns\TextColumn::make('api_key')
                    ->label('API Key')
                    ->formatStateUsing(fn () => '••••••••'), // never reveal the decrypted key
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('+ Tambah Provider')
                    ->form($this->profileForm())
                    ->successNotificationTitle('Provider AI disimpan.'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->form($this->profileForm())
                    ->fillForm(fn (AiProviderProfile $record) => [
                        'name' => $record->name,
                        'vendor' => $record->vendor,
                        'model' => $record->model,
                        'base_url' => $record->base_url,
                        'api_key' => null, // never prefill the decrypted key back into the form
                    ])
                    ->successNotificationTitle('Provider AI diperbarui.'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->successNotificationTitle('Provider AI dihapus.'),
            ])
            ->emptyStateHeading('Belum ada provider AI tersimpan')
            ->emptyStateDescription('Tambahkan profil provider (OpenAI/DeepSeek/dll.) sebelum mengaktifkan AI Writer atau AI Editor.')
            ->paginated(false);
    }

    public function render()
    {
        return view('livewire.ai.provider-profile-table');
    }
}
