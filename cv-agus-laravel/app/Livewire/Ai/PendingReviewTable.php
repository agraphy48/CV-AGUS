<?php

namespace App\Livewire\Ai;

use App\Models\AiGenerationLog;
use App\Models\NewsArticle;
use App\Services\Ai\ArticleGenerationPipeline;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

/**
 * Tab "Menunggu Review": queue of AI-generated articles with status = pending_review, i.e. either
 * the AI Editor is inactive/schedule mode is Draft, or the AI Editor flagged the article as
 * "still uncertain" per the ethics/legal check.
 */
class PendingReviewTable extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                NewsArticle::query()
                    ->with(['category', 'author', 'rssSource'])
                    ->where('status', 'pending_review')
            )
            ->heading('Menunggu Review')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->limit(50)
                    ->weight('bold')
                    ->wrap(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->placeholder('-'),
                Tables\Columns\IconColumn::make('ai_generated')
                    ->label('AI')
                    ->boolean(),
                Tables\Columns\TextColumn::make('rssSource.name')
                    ->label('Sumber RSS')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('ai_notes')
                    ->label('Catatan AI Editor')
                    ->limit(60)
                    ->placeholder('-')
                    ->wrap(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Lihat Draf')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->modalHeading(fn (NewsArticle $record) => $record->title)
                    ->modalContent(fn (NewsArticle $record) => view('filament.pages.partials.article-preview', ['article' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
                Tables\Actions\Action::make('approve')
                    ->label('Setujui & Terbit')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalDescription('Artikel akan diterbitkan (atau dijadwalkan sesuai Jadwal Publish Otomatis jika ada).')
                    ->action(function (NewsArticle $record, ArticleGenerationPipeline $pipeline) {
                        $pipeline->publishOrSchedule($record->fresh());
                        AiGenerationLog::write('publish', 'success', 'Disetujui manual oleh admin dari tab Menunggu Review.', articleId: $record->id);

                        Notification::make()->title('Artikel disetujui.')->success()->send();
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Textarea::make('reason')->label('Alasan Penolakan')->required(),
                    ])
                    ->action(function (NewsArticle $record, array $data) {
                        $record->update(['status' => 'rejected', 'ai_notes' => $data['reason']]);
                        AiGenerationLog::write('publish', 'success', 'Ditolak manual oleh admin dari tab Menunggu Review.', articleId: $record->id, context: ['reason' => $data['reason']]);

                        Notification::make()->title('Artikel ditolak.')->danger()->send();
                    }),
            ])
            ->emptyStateHeading('Tidak ada artikel menunggu review')
            ->emptyStateIcon('heroicon-o-check-badge')
            ->paginated([10, 25, 50]);
    }

    public function render()
    {
        return view('livewire.ai.pending-review-table');
    }
}
