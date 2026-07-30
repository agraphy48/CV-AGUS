<?php

namespace App\Filament\Resources;

use App\Models\Award;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Grid;
use Filament\Tables\Filters\SelectFilter;

class AwardResource extends Resource
{
    protected static ?string $model = Award::class;
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationLabel = 'Penghargaan';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'awards';
    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Nama Penghargaan')
                    ->required()
                    ->maxLength(255),
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('event')
                        ->label('Acara / Event')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('issuer')
                        ->label('Pemberi')
                        ->required()
                        ->maxLength(255),
                ]),
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('year')
                        ->label('Tahun')
                        ->required()
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue(now()->year + 1),
                    Forms\Components\TextInput::make('category')
                        ->label('Kategori')
                        ->required()
                        ->maxLength(255),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Penghargaan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(40),
                Tables\Columns\TextColumn::make('event')
                    ->label('Event')
                    ->searchable()
                    ->limit(35),
                Tables\Columns\TextColumn::make('issuer')
                    ->label('Pemberi')
                    ->searchable()
                    ->limit(25),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('info'),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                SelectFilter::make('category')
                    ->options(fn () => Award::distinct()->pluck('category', 'category')->toArray()),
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
            'index' => \App\Filament\Resources\AwardResource\Pages\ListAwards::route('/'),
            'create' => \App\Filament\Resources\AwardResource\Pages\CreateAward::route('/create'),
            'edit' => \App\Filament\Resources\AwardResource\Pages\EditAward::route('/{record}/edit'),
        ];
    }
}
