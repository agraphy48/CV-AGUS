<?php

namespace App\Filament\Resources;

use App\Models\Organization;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;

class OrganizationResource extends Resource
{
    protected static ?string $model = Organization::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?string $navigationLabel = 'Organisasi';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'organizations';
    protected static ?int $navigationSort = 8;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('role')
                    ->label('Peran / Jabatan')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('organization_name')
                    ->label('Nama Organisasi')
                    ->required()
                    ->maxLength(255),
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('period')
                        ->label('Periode')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('2022 - Sekarang'),
                    Forms\Components\Select::make('level')
                        ->label('Level')
                        ->required()
                        ->options([
                            'Nasional' => '🇮🇩 Nasional',
                            'Internasional' => '🌍 Internasional',
                            'Institusi' => '🏛️ Institusi',
                        ])
                        ->native(false),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('role')
                    ->label('Peran')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(40),
                Tables\Columns\TextColumn::make('organization_name')
                    ->label('Organisasi')
                    ->searchable()
                    ->sortable()
                    ->limit(35),
                Tables\Columns\TextColumn::make('period')
                    ->label('Periode')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('level')
                    ->label('Level')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Nasional' => 'primary',
                        'Internasional' => 'success',
                        'Institusi' => 'info',
                    }),
            ])
            ->defaultSort('level')
            ->filters([
                SelectFilter::make('level')
                    ->options([
                        'Nasional' => 'Nasional',
                        'Internasional' => 'Internasional',
                        'Institusi' => 'Institusi',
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
            'index' => \App\Filament\Resources\OrganizationResource\Pages\ListOrganizations::route('/'),
            'create' => \App\Filament\Resources\OrganizationResource\Pages\CreateOrganization::route('/create'),
            'edit' => \App\Filament\Resources\OrganizationResource\Pages\EditOrganization::route('/{record}/edit'),
        ];
    }
}
