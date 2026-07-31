<?php

namespace App\Filament\Resources;

use App\Models\PkmProject;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class PkmProjectResource extends Resource
{
    protected static ?string $model = PkmProject::class;
    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $navigationLabel = 'PkM (Pengabdian)';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'pkm-projects';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Kegiatan')
                        ->required()
                        ->maxLength(500)
                        ->columnSpan(2),
                ]),
                Grid::make(4)->schema([
                    Forms\Components\TextInput::make('year')
                        ->label('Tahun')
                        ->required()
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue(now()->year + 1),
                    Forms\Components\TextInput::make('location')
                        ->label('Lokasi')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('target_community')
                        ->label('Masyarakat Sasaran')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('partner')
                        ->label('Mitra')
                        ->required()
                        ->maxLength(255),
                ]),
                Section::make('Detail Kegiatan')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(4),
                        TagsInput::make('outcomes')
                            ->label('Luaran Kegiatan')
                            ->placeholder('Tambah luaran')
                            ->splitKeys(['tab', 'enter']),
                        Forms\Components\TextInput::make('funding_source')
                            ->label('Sumber Dana')
                            ->maxLength(255)
                            ->placeholder('PNBP POLSRI / Mandiri'),
                    ]),
                Section::make('Media & Dokumentasi')
                    ->columns(2)
                    ->schema([
                        Forms\Components\FileUpload::make('image_url')
                            ->label('Gambar Utama (Foto Kegiatan)')
                            ->image()
                            ->imageEditor()
                            ->directory('pkm-images')
                            ->visibility('public')
                            ->disk('public')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('4:3')
                            ->columnSpanFull()
                            ->helperText('Upload foto dokumentasi kegiatan PkM. Disimpan di storage dan disajikan otomatis.'),
                        Repeater::make('gallery_urls')
                            ->label('Galeri Foto (URL)')
                            ->simple(
                                Forms\Components\TextInput::make('url')
                                    ->label('URL Gambar')
                                    ->url()
                                    ->maxLength(500)
                            )
                            ->addActionLabel('Tambah URL Foto')
                            ->collapsible(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
                    ->searchable()
                    ->limit(25),
                Tables\Columns\TextColumn::make('target_community')
                    ->label('Sasaran')
                    ->searchable()
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('partner')
                    ->label('Mitra')
                    ->searchable()
                    ->limit(25),
                Tables\Columns\TextColumn::make('funding_source')
                    ->label('Sumber Dana')
                    ->badge()
                    ->color('warning')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                Filter::make('year')
                    ->form([
                        Forms\Components\TextInput::make('year_from')
                            ->label('Tahun dari')
                            ->numeric(),
                        Forms\Components\TextInput::make('year_until')
                            ->label('Tahun sampai')
                            ->numeric(),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['year_from'], fn ($q) => $q->where('year', '>=', $data['year_from']))
                        ->when($data['year_until'], fn ($q) => $q->where('year', '<=', $data['year_until']))),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->slideOver()
                    ->label('Edit'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\PkmProjectResource\Pages\ListPkmProjects::route('/'),
            'create' => \App\Filament\Resources\PkmProjectResource\Pages\CreatePkmProject::route('/create'),
            'edit' => \App\Filament\Resources\PkmProjectResource\Pages\EditPkmProject::route('/{record}/edit'),
        ];
    }
}
