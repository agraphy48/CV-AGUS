<?php

namespace App\Livewire\Ai;

use App\Models\AiGenerationLog;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Livewire\Component;

/**
 * Tab "Log & Riwayat": every step of the AI pipeline (creation/review/publish/error), who/what was
 * involved, and whether it succeeded - filterable and paginated since this table can grow large.
 */
class AiLogTable extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(AiGenerationLog::query()->with(['article', 'providerProfile']))
            ->heading('Log & Riwayat')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'creation' => 'Pembuatan',
                        'review' => 'Review',
                        'publish' => 'Publish',
                        'error' => 'Error',
                        default => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'creation' => 'info',
                        'review' => 'warning',
                        'publish' => 'success',
                        'error' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('role')
                    ->label('Peran AI')
                    ->placeholder('-')
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'writer' => 'AI Writer',
                        'editor' => 'AI Editor',
                        default => $state ?? '-',
                    }),
                Tables\Columns\TextColumn::make('providerProfile.name')
                    ->label('Provider')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('article.title')
                    ->label('Artikel')
                    ->limit(40)
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state) => $state === 'success' ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('message')
                    ->label('Detail')
                    ->limit(80)
                    ->wrap()
                    ->tooltip(fn (AiGenerationLog $record) => $record->message),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'creation' => 'Pembuatan',
                        'review' => 'Review',
                        'publish' => 'Publish',
                        'error' => 'Error',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'success' => 'Success',
                        'failed' => 'Failed',
                    ]),
                Tables\Filters\SelectFilter::make('role')
                    ->label('Peran AI')
                    ->options([
                        'writer' => 'AI Writer',
                        'editor' => 'AI Editor',
                    ]),
            ])
            ->paginated([25, 50, 100])
            ->poll('30s');
    }

    public function render()
    {
        return view('livewire.ai.ai-log-table');
    }
}
