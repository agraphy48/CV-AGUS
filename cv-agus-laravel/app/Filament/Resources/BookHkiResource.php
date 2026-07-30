<?php

namespace App\Filament\Resources;

use App\Models\BookHki;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;

class BookHkiResource extends Resource
{
    protected static ?string $model = BookHki::class;
    protected static ?string $navigationIcon = 'heroicon-o-bookmark-square';
    protected static ?string $navigationLabel = 'Buku & HKI';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'books-hki';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    Forms\Components\Select::make('type')
                        ->label('Tipe')
                        ->required()
                        ->options([
                            'Buku Ajar' => 'Buku Ajar',
                            'Buku Referensi' => 'Buku Referensi',
                            'Hak Cipta HKI' => 'Hak Cipta HKI',
                            'Paten' => 'Paten',
                        ])
                        ->native(false),
                    Forms\Components\TextInput::make('year')
                        ->label('Tahun')
                        ->required()
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue(now()->year + 1),
                ]),
                Forms\Components\TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(500)
                    ->columnSpanFull(),
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('registration_number')
                        ->label('No. Registrasi / ISBN')
                        ->maxLength(255)
                        ->placeholder('978-623-123-456-7'),
                    Forms\Components\TextInput::make('publisher_or_agency')
                        ->label('Penerbit / Lembaga')
                        ->required()
                        ->maxLength(255),
                ]),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('link')
                    ->label('URL')
                    ->url()
                    ->maxLength(500)
                    ->prefixIcon('heroicon-o-link'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Buku Ajar' => 'primary',
                        'Buku Referensi' => 'info',
                        'Hak Cipta HKI' => 'warning',
                        'Paten' => 'success',
                    }),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(60)
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('registration_number')
                    ->label('No. Registrasi')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('monospace')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('publisher_or_agency')
                    ->label('Penerbit')
                    ->searchable()
                    ->limit(30),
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
                        'Buku Ajar' => 'Buku Ajar',
                        'Buku Referensi' => 'Buku Referensi',
                        'Hak Cipta HKI' => 'Hak Cipta HKI',
                        'Paten' => 'Paten',
                    ]),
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
            'index' => \App\Filament\Resources\BookHkiResource\Pages\ListBookHkis::route('/'),
            'create' => \App\Filament\Resources\BookHkiResource\Pages\CreateBookHki::route('/create'),
            'edit' => \App\Filament\Resources\BookHkiResource\Pages\EditBookHki::route('/{record}/edit'),
        ];
    }
}
