<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdBannerResource\Pages;
use App\Models\AdBanner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;

class AdBannerResource extends Resource
{
    protected static ?string $model = AdBanner::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Banner Iklan';
    protected static ?string $navigationGroup = 'Portal Berita';
    protected static ?string $slug = 'ad-banners';
    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        return auth()->user()?->canModerate() ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('title')->label('Nama Banner')->required()->maxLength(255),
            Select::make('position')->label('Posisi')->options([
                'sidebar' => 'Sidebar',
                'top' => 'Atas',
                'inline' => 'Dalam Artikel',
            ])->default('sidebar'),
            FileUpload::make('image_url')->label('Gambar')->image()->directory('ads'),
            TextInput::make('link_url')->label('Link Tujuan')->url(),
            Textarea::make('html')->label('HTML Kustom (opsional)')->rows(3)->helperText('Jika diisi, kode HTML ini yang ditampilkan.'),
            Toggle::make('is_active')->label('Aktif')->default(true),
            DateTimePicker::make('expires_at')->label('Berakhir Pada'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Nama')->searchable()->sortable()->weight('bold'),
                Tables\Columns\TextColumn::make('position')->label('Posisi')->badge(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
                Tables\Columns\TextColumn::make('impressions')->label('Impresi')->sortable()->alignCenter(),
                Tables\Columns\TextColumn::make('clicks')->label('Klik')->sortable()->alignCenter(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edit'),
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
            'index' => Pages\ListAdBanners::route('/'),
            'create' => Pages\CreateAdBanner::route('/create'),
            'edit' => Pages\EditAdBanner::route('/{record}/edit'),
        ];
    }
}
