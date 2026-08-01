<?php

namespace App\Filament\Resources;

use App\Models\WorkExperience;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Filters\SelectFilter;

class WorkExperienceResource extends Resource
{
    protected static ?string $model = WorkExperience::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Pengalaman Profesional';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'work-experiences';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('position')
                        ->label('Jabatan / Posisi')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('company')
                        ->label('Perusahaan / Instansi')
                        ->required()
                        ->maxLength(255),
                ]),
                Grid::make(3)->schema([
                    Forms\Components\TextInput::make('location')
                        ->label('Lokasi')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('start_date')
                        ->label('Tahun Mulai')
                        ->required()
                        ->maxLength(20),
                    Forms\Components\TextInput::make('end_date')
                        ->label('Tahun Selesai')
                        ->maxLength(20),
                ]),
                Grid::make(2)->schema([
                    Forms\Components\Select::make('type')
                        ->label('Tipe')
                        ->options([
                            'Profesional' => 'Profesional',
                            'Pendidikan' => 'Pendidikan',
                            'Konsultan' => 'Konsultan',
                            'Lainnya' => 'Lainnya',
                        ]),
                    Toggle::make('is_current')
                        ->label('Masih Bekerja')
                        ->default(false)
                        ->inline(false),
                ]),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('achievements')
                    ->label('Pencapaian')
                    ->schema([
                        Forms\Components\TextInput::make('item')->label('Pencapaian'),
                    ])
                    ->default([])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(35),
                Tables\Columns\TextColumn::make('company')
                    ->label('Perusahaan')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Periode')
                    ->sortable()
                    ->formatStateUsing(fn ($record) => $record->start_date . ' - ' . ($record->is_current ? 'Sekarang' : $record->end_date)),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color('info'),
                Tables\Columns\IconColumn::make('is_current')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('start_date', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'Profesional' => 'Profesional',
                        'Pendidikan' => 'Pendidikan',
                        'Konsultan' => 'Konsultan',
                        'Lainnya' => 'Lainnya',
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
            'index' => \App\Filament\Resources\WorkExperienceResource\Pages\ListWorkExperiences::route('/'),
            'create' => \App\Filament\Resources\WorkExperienceResource\Pages\CreateWorkExperience::route('/create'),
            'edit' => \App\Filament\Resources\WorkExperienceResource\Pages\EditWorkExperience::route('/{record}/edit'),
        ];
    }
}
