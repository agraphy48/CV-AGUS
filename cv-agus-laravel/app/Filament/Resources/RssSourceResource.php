<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RssSourceResource\Pages;
use App\Models\RssSource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RssSourceResource extends Resource
{
    protected static ?string $model = RssSource::class;

    protected static ?string $navigationIcon = 'heroicon-o-rss';

    protected static ?string $navigationLabel = 'Sumber RSS';

    protected static ?string $navigationGroup = 'AI Generator';

    protected static ?string $slug = 'rss-sources';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->label('Nama Sumber')
                ->required()
                ->maxLength(255),
            TextInput::make('url')
                ->label('URL Feed (RSS/Atom)')
                ->required()
                ->url()
                ->maxLength(500),
            Select::make('category_id')
                ->label('Kategori Default')
                ->relationship('category', 'name')
                ->placeholder('Semua Kategori')
                ->searchable(),
            Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
            TimePicker::make('schedule_override_time')
                ->label('Override Jadwal (opsional)')
                ->seconds(false)
                ->helperText('Jika diisi, sumber ini hanya diproses pada jam ini, bukan pada setiap jadwal pembuatan.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Sumber')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('url')
                    ->label('URL')
                    ->limit(50)
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->placeholder('Semua Kategori'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('schedule_override_time')
                    ->label('Override Jadwal')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('last_fetched_at')
                    ->label('Terakhir Diambil')
                    ->dateTime('d M Y H:i')
                    ->since()
                    ->placeholder('Belum pernah'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('category');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageRssSources::route('/'),
        ];
    }
}
