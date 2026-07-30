<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfileResource\Pages;
use App\Filament\Resources\ProfileResource\RelationManagers;
use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationGroup = 'Content';

    public static function getNavigationLabel(): string
    {
        return 'Profile';
    }

    public static function getModelLabel(): string
    {
        return 'Profile';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Profile';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identity')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('degree')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('institution')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('department')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('study_program')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Identifiers')
                    ->schema([
                        Forms\Components\TextInput::make('nidn')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('nip')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('functional_rank')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kum_points')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('employment_status')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Contact')
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('office_location')
                            ->required()
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Biography')
                    ->schema([
                        Forms\Components\Textarea::make('bio')
                            ->required()
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Scholar Stats')
                    ->schema([
                        Forms\Components\TextInput::make('citations')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('h_index')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('i10_index')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('sinta_score_3yr')
                            ->numeric()
                            ->default(null),
                        Forms\Components\TextInput::make('sinta_score_overall')
                            ->numeric()
                            ->default(null),
                    ])
                    ->columns(3),
                Forms\Components\Section::make('Social Links')
                    ->schema([
                        Forms\Components\TextInput::make('google_scholar')
                            ->maxLength(255)
                            ->default(null),
                        Forms\Components\TextInput::make('sinta')
                            ->maxLength(255)
                            ->default(null),
                        Forms\Components\TextInput::make('scopus')
                            ->maxLength(255)
                            ->default(null),
                        Forms\Components\TextInput::make('orcid')
                            ->maxLength(255)
                            ->default(null),
                        Forms\Components\TextInput::make('research_gate')
                            ->maxLength(255)
                            ->default(null),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Media')
                    ->schema([
                        Forms\Components\Textarea::make('avatar_url')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('hero_image_url')
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\TextInput::make('status_badge')
                            ->maxLength(255)
                            ->default(null),
                        Forms\Components\TextInput::make('academic_year')
                            ->maxLength(255)
                            ->default(null),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('degree')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('institution')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status_badge')
                    ->searchable(),
                Tables\Columns\TextColumn::make('academic_year')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }
}
