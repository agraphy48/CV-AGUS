<?php

namespace App\Filament\Resources;

use App\Models\Certification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;

class CertificationResource extends Resource
{
    protected static ?string $model = Certification::class;
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'Sertifikasi';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'certifications';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Sertifikasi')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('type')
                        ->label('Tipe')
                        ->required()
                        ->options([
                            'Profesi' => 'Profesi',
                            'Pendidik' => 'Pendidik',
                            'Teknis' => 'Teknis',
                        ])
                        ->native(false),
                ]),
                Grid::make(3)->schema([
                    Forms\Components\TextInput::make('issuer')
                        ->label('Penerbit')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('year')
                        ->label('Tahun')
                        ->required()
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue(now()->year + 1),
                    Forms\Components\TextInput::make('valid_until')
                        ->label('Masa Berlaku')
                        ->placeholder('2026')
                        ->helperText('Tahun berakhir, kosongkan jika seumur hidup'),
                ]),
                Grid::make(2)->schema([
                    Forms\Components\TextInput::make('certificate_no')
                        ->label('No. Sertifikat')
                        ->maxLength(255)
                        ->columnSpan(1),
                    Forms\Components\Select::make('icon')
                        ->label('Ikon')
                        ->required()
                        ->options([
                            'Award' => '🏆 Award',
                            'BadgeCheck' => '✅ Badge Check',
                            'ShieldCheck' => '🛡️ Shield Check',
                            'Database' => '🗄️ Database',
                            'Code' => '💻 Code',
                            'BookOpen' => '📖 Book',
                            'Globe' => '🌐 Globe',
                        ])
                        ->native(false)
                        ->searchable(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Sertifikasi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(40),
                Tables\Columns\TextColumn::make('issuer')
                    ->label('Penerbit')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('valid_until')
                    ->label('Berlaku s/d')
                    ->badge()
                    ->color(fn (?string $state): string => match (true) {
                        !$state => 'success',
                        (int) $state < now()->year => 'danger',
                        (int) $state <= now()->year + 1 => 'warning',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (?string $state): string => $state ? "Tahun $state" : 'Seumur Hidup'),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Profesi' => 'warning',
                        'Pendidik' => 'success',
                        'Teknis' => 'info',
                    }),
                Tables\Columns\TextColumn::make('certificate_no')
                    ->label('No. Sertifikat')
                    ->copyable()
                    ->fontFamily('monospace')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'Profesi' => 'Profesi',
                        'Pendidik' => 'Pendidik',
                        'Teknis' => 'Teknis',
                    ]),
                SelectFilter::make('issuer')
                    ->options(fn () => Certification::distinct()->pluck('issuer', 'issuer')->toArray()),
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
            'index' => \App\Filament\Resources\CertificationResource\Pages\ListCertifications::route('/'),
            'create' => \App\Filament\Resources\CertificationResource\Pages\CreateCertification::route('/create'),
            'edit' => \App\Filament\Resources\CertificationResource\Pages\EditCertification::route('/{record}/edit'),
        ];
    }
}
