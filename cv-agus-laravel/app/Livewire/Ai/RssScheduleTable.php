<?php

namespace App\Livewire\Ai;

use App\Models\RssSource;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Livewire\Component;

/**
 * Tab "Jadwal": per-RSS-source schedule overrides. This is deliberately a simple
 * enable/disable + optional override-time table per source, rather than a fully independent
 * scheduling system - see the AI Generator report for why (the two schedules under "Pengaturan AI"
 * already drive the actual creation timing; this tab only lets an admin exclude a noisy source or
 * pin it to a specific time-of-day instead of every creation-schedule run).
 */
class RssScheduleTable extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(RssSource::query()->with('category'))
            ->heading('Jadwal per Sumber RSS')
            ->description('Override sederhana per sumber: aktif/nonaktifkan sumber, atau kunci ke satu jam tertentu (di luar itu, sumber mengikuti jadwal pembuatan biasa di tab Pengaturan AI).')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Sumber RSS')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->placeholder('Semua Kategori'),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
                Tables\Columns\TextColumn::make('schedule_override_time')
                    ->label('Jam Override')
                    ->placeholder('Mengikuti jadwal biasa'),
                Tables\Columns\TextColumn::make('last_fetched_at')
                    ->label('Terakhir Diambil')
                    ->since()
                    ->placeholder('Belum pernah'),
            ])
            ->actions([
                Tables\Actions\Action::make('setOverride')
                    ->label('Atur Jam Override')
                    ->icon('heroicon-o-clock')
                    ->color('gray')
                    ->form([
                        TimePicker::make('schedule_override_time')
                            ->label('Jam Override')
                            ->seconds(false)
                            ->helperText('Kosongkan untuk mengikuti jadwal pembuatan biasa.'),
                    ])
                    ->fillForm(fn (RssSource $record) => ['schedule_override_time' => $record->schedule_override_time])
                    ->action(function (RssSource $record, array $data) {
                        $record->update(['schedule_override_time' => $data['schedule_override_time'] ?: null]);
                        Notification::make()->title('Jadwal sumber diperbarui.')->success()->send();
                    }),
            ])
            ->paginated(false);
    }

    public function render()
    {
        return view('livewire.ai.rss-schedule-table');
    }
}
