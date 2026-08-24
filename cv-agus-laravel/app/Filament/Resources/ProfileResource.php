<?php

namespace App\Filament\Resources;

use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Support\Colors\Color;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationLabel = 'Profil Dosen';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'profile';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Profile')
                    ->tabs([
                        Tabs\Tab::make('Identitas Diri')
                            ->icon('heroicon-o-identification')
                            ->schema([
                                Grid::make(4)->schema([
                                    Forms\Components\TextInput::make('front_degree')
                                        ->label('Gelar Depan')
                                        ->maxLength(50)
                                        ->placeholder('Dr.'),
                                    Forms\Components\TextInput::make('name')
                                        ->label('Nama Lengkap')
                                        ->required()
                                        ->maxLength(255)
                                        ->columnSpan(2),
                                    Forms\Components\TextInput::make('degree')
                                        ->label('Gelar Belakang')
                                        ->required()
                                        ->maxLength(100)
                                        ->placeholder('M.Kom.'),
                                ]),
                                Forms\Components\TextInput::make('title')
                                    ->label('Jabatan/Titel')
                                    ->required()
                                    ->maxLength(255),
                                Grid::make(3)->schema([
                                    Forms\Components\TextInput::make('nidn')
                                        ->label('NIDN')
                                        ->required()
                                        ->maxLength(20),
                                    Forms\Components\TextInput::make('nip')
                                        ->label('NIP')
                                        ->required()
                                        ->maxLength(30),
                                    Forms\Components\TextInput::make('functional_rank')
                                        ->label('Jabatan Fungsional')
                                        ->required()
                                        ->maxLength(100),
                                ]),
                                Grid::make(3)->schema([
                                    Forms\Components\TextInput::make('kum_points')
                                        ->label('Angka Kredit (KUM)')
                                        ->numeric()
                                        ->default(0),
                                    Forms\Components\TextInput::make('employment_status')
                                        ->label('Status Kepegawaian')
                                        ->required()
                                        ->maxLength(100),
                                    Forms\Components\TextInput::make('academic_year')
                                        ->label('Tahun Akademik')
                                        ->maxLength(20)
                                        ->placeholder('2024/2025'),
                                ]),
                                Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('institution')
                                        ->label('Institusi')
                                        ->required()
                                        ->maxLength(255)
                                        ->default('Politeknik Negeri Sriwijaya (POLSRI)'),
                                    Forms\Components\TextInput::make('email')
                                        ->label('Email')
                                        ->email()
                                        ->required()
                                        ->maxLength(255),
                                ]),
                                Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('department')
                                        ->label('Jurusan')
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('study_program')
                                        ->label('Program Studi')
                                        ->required()
                                        ->maxLength(255),
                                ]),
                                Forms\Components\Textarea::make('office_location')
                                    ->label('Lokasi Kantor')
                                    ->required()
                                    ->rows(2),
                                Forms\Components\Textarea::make('bio')
                                    ->label('Biografi')
                                    ->required()
                                    ->rows(4),
                                Forms\Components\TextInput::make('status_badge')
                                    ->label('Status Badge')
                                    ->maxLength(255)
                                    ->placeholder('Dosen Tetap • Manajemen Informatika POLSRI'),
                            ]),

                        Tabs\Tab::make('Metrik Akademik')
                            ->icon('heroicon-o-chart-bar-square')
                            ->schema([
                                Section::make('Google Scholar Metrics')
                                    ->description('Data sitasi dan indeks dari Google Scholar')
                                    ->icon('heroicon-o-academic-cap')
                                    ->schema([
                                        Grid::make(5)->schema([
                                            Forms\Components\TextInput::make('citations')
                                                ->label('Total Sitasi')
                                                ->numeric()
                                                ->default(0)
                                                ->suffix('kali'),
                                            Forms\Components\TextInput::make('h_index')
                                                ->label('h-index')
                                                ->numeric()
                                                ->default(0),
                                            Forms\Components\TextInput::make('i10_index')
                                                ->label('i10-index')
                                                ->numeric()
                                                ->default(0),
                                            Forms\Components\TextInput::make('sinta_score_3yr')
                                                ->label('SINTA Score (3yr)')
                                                ->numeric()
                                                ->step(0.01)
                                                ->default(0),
                                            Forms\Components\TextInput::make('sinta_score_overall')
                                                ->label('SINTA Score (Overall)')
                                                ->numeric()
                                                ->step(0.01)
                                                ->default(0),
                                        ]),
                                    ]),
                            ]),

                        Tabs\Tab::make('Akademik Link')
                            ->icon('heroicon-o-link')
                            ->schema([
                                Section::make('Profil Akademik Online')
                                    ->description('Tautan ke profil akademik resmi')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('google_scholar')
                                            ->label('Google Scholar URL')
                                            ->url()
                                            ->maxLength(500)
                                            ->prefixIcon('heroicon-o-globe-alt'),
                                        Forms\Components\TextInput::make('sinta')
                                            ->label('SINTA URL')
                                            ->url()
                                            ->maxLength(500)
                                            ->prefixIcon('heroicon-o-globe-alt'),
                                        Forms\Components\TextInput::make('scopus')
                                            ->label('Scopus URL')
                                            ->url()
                                            ->maxLength(500)
                                            ->prefixIcon('heroicon-o-globe-alt'),
                                        Forms\Components\TextInput::make('orcid')
                                            ->label('ORCID URL')
                                            ->url()
                                            ->maxLength(500)
                                            ->prefixIcon('heroicon-o-globe-alt'),
                                        Forms\Components\TextInput::make('research_gate')
                                            ->label('ResearchGate URL')
                                            ->url()
                                            ->maxLength(500)
                                            ->prefixIcon('heroicon-o-globe-alt'),
                                    ]),
                            ]),

                        Tabs\Tab::make('Media & Foto')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Section::make('Foto Profil')
                                    ->description('URL gambar untuk avatar dan hero')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('avatar_url')
                                            ->label('Avatar URL (40x40)')
                                            ->url()
                                            ->maxLength(500)
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('hero_image_url')
                                            ->label('Hero Image URL (besar)')
                                            ->url()
                                            ->maxLength(500)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar_url')
                    ->label('Foto')
                    ->circular()
                    ->size(50),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->formatStateUsing(fn ($state, $record) => $record->front_degree ? "{$record->front_degree} {$state}" : $state),
                Tables\Columns\TextColumn::make('degree')
                    ->label('Gelar')
                    ->badge()
                    ->color('amber'),
                Tables\Columns\TextColumn::make('nidn')
                    ->label('NIDN')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('monospace'),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->icon('heroicon-o-envelope'),
                Tables\Columns\TextColumn::make('citations')
                    ->label('Sitasi')
                    ->numeric()
                    ->sortable()
                    ->color('warning')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('h_index')
                    ->label('h-index')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('functional_rank')
                    ->label('Jabatan')
                    ->badge()
                    ->color('info')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->slideOver()
                    ->label('Edit'),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\ProfileResource\Pages\ListProfiles::route('/'),
            'create' => \App\Filament\Resources\ProfileResource\Pages\CreateProfile::route('/create'),
            'edit' => \App\Filament\Resources\ProfileResource\Pages\EditProfile::route('/{record}/edit'),
        ];
    }
}
