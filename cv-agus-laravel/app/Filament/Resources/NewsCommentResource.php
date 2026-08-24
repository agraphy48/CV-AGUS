<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsCommentResource\Pages;
use App\Models\NewsComment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class NewsCommentResource extends Resource
{
    protected static ?string $model = NewsComment::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationLabel = 'Moderasi Komentar';
    protected static ?string $navigationGroup = 'Portal Berita';
    protected static ?string $slug = 'news-comments';
    protected static ?int $navigationSort = 4;

    public static function canViewAny(): bool
    {
        return auth()->user()?->canModerate() ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['article', 'user']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Textarea::make('body')->label('Isi Komentar')->disabled(),
            Forms\Components\Toggle::make('is_approved')->label('Disetujui'),
            Forms\Components\Toggle::make('is_banned')->label('Banned'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('article.title')->label('Berita')->limit(30)->searchable(),
                Tables\Columns\TextColumn::make('user.name')->label('User')->default(fn ($record) => $record->guest_name)->searchable(),
                Tables\Columns\TextColumn::make('body')->label('Komentar')->limit(50)->searchable(),
                Tables\Columns\IconColumn::make('is_approved')->label('Disetujui')->boolean(),
                Tables\Columns\IconColumn::make('is_banned')->label('Banned')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->label('Waktu')->dateTime('d M Y H:i')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('is_approved')->label('Status')->options([1 => 'Disetujui', 0 => 'Pending']),
                Filter::make('is_banned')->label('Banned')->query(fn (Builder $q) => $q->where('is_banned', true)),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edit'),
                Tables\Actions\Action::make('ban')
                    ->label('Ban User')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->action(fn (NewsComment $record) => $record->update(['is_banned' => true])),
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
            'index' => Pages\ListNewsComments::route('/'),
            'edit' => Pages\EditNewsComment::route('/{record}/edit'),
        ];
    }
}
