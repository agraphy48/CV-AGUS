<?php

namespace App\Filament\Resources;

use App\Models\Publication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Publikasi Ilmiah';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'publications';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3)->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Publikasi')
                        ->required()
                        ->maxLength(500)
                        ->columnSpan(2),
                    Forms\Components\TextInput::make('year')
                        ->label('Tahun')
                        ->required()
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue(now()->year + 1),
                ]),
                Grid::make(3)->schema([
                    Forms\Components\Select::make('type')
                        ->label('Tipe Publikasi')
                        ->required()
                        ->options([
                            'Jurnal' => 'Jurnal',
                            'Prosiding' => 'Prosiding',
                            'Buku' => 'Buku',
                            'HKI' => 'HKI',
                        ])
                        ->native(false),
                    Forms\Components\Select::make('indexation')
                        ->label('Indeksasi')
                        ->required()
                        ->options([
                            'Scopus' => 'Scopus',
                            'SINTA 1' => 'SINTA 1',
                            'SINTA 2' => 'SINTA 2',
                            'SINTA 3' => 'SINTA 3',
                            'SINTA 4' => 'SINTA 4',
                            'SINTA 5' => 'SINTA 5',
                            'SINTA 6' => 'SINTA 6',
                            'IEEE' => 'IEEE',
                            'Google Scholar' => 'Google Scholar',
                            'Lainnya' => 'Lainnya',
                        ])
                        ->native(false)
                        ->searchable(),
                    Forms\Components\TextInput::make('citation_count')
                        ->label('Jumlah Sitasi')
                        ->numeric()
                        ->default(0)
                        ->suffix('x'),
                ]),
                Section::make('Detail Publikasi')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('journal_or_conference')
                            ->label('Jurnal / Konferensi')
                            ->required()
                            ->maxLength(500),
                        Forms\Components\TextInput::make('publisher')
                            ->label('Penerbit')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('doi')
                            ->label('DOI')
                            ->maxLength(255)
                            ->prefix('https://doi.org/')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('url')
                            ->label('URL')
                            ->url()
                            ->maxLength(500)
                            ->prefixIcon('heroicon-o-link'),
                        Forms\Components\TextInput::make('pdf_url')
                            ->label('URL PDF')
                            ->url()
                            ->maxLength(500)
                            ->prefixIcon('heroicon-o-document-arrow-down'),
                    ]),
                Section::make('Konten Ilmiah')
                    ->schema([
                        TagsInput::make('authors')
                            ->label('Penulis')
                            ->required()
                            ->placeholder('Tambah penulis')
                            ->splitKeys(['tab', 'enter'])
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('abstract')
                            ->label('Abstrak')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        TagsInput::make('keywords')
                            ->label('Kata Kunci')
                            ->placeholder('Tambah keyword')
                            ->splitKeys(['tab', 'enter'])
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('bibtex')
                            ->label('BibTeX')
                            ->rows(4)
                            ->fontFamily('monospace')
                            ->columnSpanFull(),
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
                    ->color('gray'),
                Tables\Columns\TextColumn::make('indexation')
                    ->label('Indeks')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Scopus' => 'success',
                        'SINTA 1', 'SINTA 2' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Jurnal' => 'primary',
                        'Prosiding' => 'info',
                        'Buku' => 'success',
                        'HKI' => 'danger',
                    }),
                Tables\Columns\TextColumn::make('journal_or_conference')
                    ->label('Jurnal/Conf')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('citation_count')
                    ->label('Sitasi')
                    ->numeric()
                    ->sortable()
                    ->color('warning')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'Jurnal' => 'Jurnal',
                        'Prosiding' => 'Prosiding',
                        'Buku' => 'Buku',
                        'HKI' => 'HKI',
                    ]),
                SelectFilter::make('indexation')
                    ->options([
                        'Scopus' => 'Scopus',
                        'SINTA 1' => 'SINTA 1',
                        'SINTA 2' => 'SINTA 2',
                        'SINTA 3' => 'SINTA 3',
                        'SINTA 4' => 'SINTA 4',
                        'SINTA 5' => 'SINTA 5',
                        'SINTA 6' => 'SINTA 6',
                        'IEEE' => 'IEEE',
                    ]),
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
            'index' => \App\Filament\Resources\PublicationResource\Pages\ListPublications::route('/'),
            'create' => \App\Filament\Resources\PublicationResource\Pages\CreatePublication::route('/create'),
            'edit' => \App\Filament\Resources\PublicationResource\Pages\EditPublication::route('/{record}/edit'),
        ];
    }
}
