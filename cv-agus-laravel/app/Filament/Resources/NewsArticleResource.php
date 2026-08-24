<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsArticleResource\Pages;
use App\Models\NewsArticle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class NewsArticleResource extends Resource
{
    protected static ?string $model = NewsArticle::class;
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'Berita';
    protected static ?string $navigationGroup = 'Portal Berita';
    protected static ?string $slug = 'news';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Grid::make(3)->schema([
                TextInput::make('title')
                    ->label('Judul Berita')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create'
                        ? $set('slug', Str::slug($state) . '-' . Str::random(4))
                        : null)
                    ->columnSpan(2),
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        TextInput::make('slug')->required(),
                    ]),
            ]),
            Textarea::make('excerpt')
                ->label('Ringkasan (Excerpt)')
                ->rows(2)
                ->columnSpanFull(),
            RichEditor::make('content')
                ->label('Isi Berita')
                ->required()
                ->columnSpanFull()
                ->fileAttachmentsDisk('public'),
            Grid::make(3)->schema([
                FileUpload::make('featured_image')
                    ->label('Gambar Utama')
                    ->image()
                    ->directory('news')
                    ->columnSpan(1),
                TextInput::make('video_url')
                    ->label('URL Video (YouTube)')
                    ->url()
                    ->columnSpan(1),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'pending_review' => 'Pending Review',
                        'published' => 'Published',
                        'rejected' => 'Rejected',
                    ])
                    ->default('draft')
                    ->disabled(fn ($record) => $record?->status === 'published')
                    ->columnSpan(1),
            ]),
            Section::make('Penjadwalan')
                ->columns(2)
                ->schema([
                    DateTimePicker::make('published_at')->label('Waktu Terbit'),
                    DateTimePicker::make('scheduled_for')->label('Jadwal Terbit'),
                ]),
            Section::make('SEO Metadata')
                ->columns(3)
                ->schema([
                    TextInput::make('meta_title')->label('SEO Title')->columnSpan(1),
                    TextInput::make('meta_description')->label('SEO Description')->columnSpan(2),
                    TextInput::make('meta_keywords')->label('SEO Keywords')->columnSpan(3),
                ]),
            TextInput::make('pageviews')
                ->label('Jumlah Pageviews')
                ->numeric()
                ->disabled()
                ->dehydrated(false)
                ->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('featured_image')->label('Gambar')->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn ($record) => $record->category?->color ?: 'gray')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('author.name')
                    ->label('Penulis')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'pending_review' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('pageviews')
                    ->label('View')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Terbit')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options([
                    'draft' => 'Draft',
                    'pending_review' => 'Pending Review',
                    'published' => 'Published',
                    'rejected' => 'Rejected',
                ]),
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edit'),
                Tables\Actions\Action::make('submitReview')
                    ->label('Kirim ke Editor')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('info')
                    ->visible(fn (NewsArticle $record) => in_array($record->status, ['draft', 'rejected']))
                    ->requiresConfirmation()
                    ->action(fn (NewsArticle $record) => $record->update(['status' => 'pending_review'])),
                Tables\Actions\Action::make('approve')
                    ->label('Setujui & Terbit')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (NewsArticle $record) => $record->status === 'pending_review')
                    ->requiresConfirmation()
                    ->action(function (NewsArticle $record) {
                        $record->update([
                            'status' => 'published',
                            'editor_id' => auth()->id(),
                            'editor_note' => 'Disetujui oleh editor.',
                            'published_at' => $record->scheduled_for ?? now(),
                        ]);
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Perlu Perbaikan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (NewsArticle $record) => $record->status === 'pending_review')
                    ->form([
                        Textarea::make('editor_note')->label('Catatan untuk Penulis')->required(),
                    ])
                    ->action(function (NewsArticle $record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'editor_id' => auth()->id(),
                            'editor_note' => $data['editor_note'],
                        ]);
                    }),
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
        $query = parent::getEloquentQuery()->with(['category', 'author']);

        // Authors only see their own articles; editors/admins see all.
        if (auth()->check() && auth()->user()->role === 'author') {
            return $query->where('author_id', auth()->id());
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsArticles::route('/'),
            'create' => Pages\CreateNewsArticle::route('/create'),
            'edit' => Pages\EditNewsArticle::route('/{record}/edit'),
        ];
    }
}
