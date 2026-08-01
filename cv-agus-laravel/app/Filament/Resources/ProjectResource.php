<?php

namespace App\Filament\Resources;

use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Filters\SelectFilter;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;
    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationLabel = 'Proyek';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'projects';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Nama Proyek')
                    ->required()
                    ->maxLength(255),
                Grid::make(3)->schema([
                    Forms\Components\TextInput::make('client')
                        ->label('Klien')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('year')
                        ->label('Tahun')
                        ->maxLength(20),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'Selesai' => 'Selesai',
                            'Berjalan' => 'Berjalan',
                            'Ditunda' => 'Ditunda',
                        ])
                        ->default('Selesai'),
                ]),
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('category')
                        ->label('Kategori')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('link')
                        ->label('Link')
                        ->url()
                        ->maxLength(500),
                ]),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('tech_stack')
                    ->label('Teknologi')
                    ->schema([
                        Forms\Components\TextInput::make('item')->label('Teknologi'),
                    ])
                    ->default([])
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('image_url')
                    ->label('Gambar')
                    ->image()
                    ->directory('projects')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Proyek')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(40),
                Tables\Columns\TextColumn::make('client')
                    ->label('Klien')
                    ->searchable()
                    ->limit(25),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable()
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Selesai' => 'success',
                        'Berjalan' => 'info',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Selesai' => 'Selesai',
                        'Berjalan' => 'Berjalan',
                        'Ditunda' => 'Ditunda',
                    ]),
                SelectFilter::make('category')
                    ->options(fn () => Project::distinct()->pluck('category', 'category')->toArray()),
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
            'index' => \App\Filament\Resources\ProjectResource\Pages\ListProjects::route('/'),
            'create' => \App\Filament\Resources\ProjectResource\Pages\CreateProject::route('/create'),
            'edit' => \App\Filament\Resources\ProjectResource\Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
