<?php

namespace App\Filament\Resources;

use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Validation\Rule;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Mata Kuliah';
    protected static ?string $navigationGroup = 'Konten Utama';
    protected static ?string $slug = 'courses';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Dasar Mata Kuliah')
                    ->description('Data pokok mata kuliah yang diajar')
                    ->icon('heroicon-o-information-circle')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Kode MK')
                            ->required()
                            ->maxLength(20)
                            ->rule(function (string $operation, ?string $state) {
                                return Rule::unique('courses', 'code')->ignore(request()->route('record'));
                            })
                            ->placeholder('MI203'),
                        Forms\Components\TextInput::make('title')
                            ->label('Nama Mata Kuliah')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('english_title')
                            ->label('Nama (English)')
                            ->required()
                            ->maxLength(255),
                    ]),
                Section::make('Kategori & Semester')
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('semester')
                            ->label('Semester')
                            ->required()
                            ->options(array_combine(range(1, 8), range(1, 8)))
                            ->native(false),
                        Forms\Components\TextInput::make('sks')
                            ->label('SKS')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(6),
                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->required()
                            ->options([
                                'Teori' => 'Teori',
                                'Praktikum' => 'Praktikum',
                                'Teori & Praktikum' => 'Teori & Praktikum',
                            ])
                            ->native(false),
                        Forms\Components\TextInput::make('program')
                            ->label('Program')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('D3 Manajemen Informatika'),
                    ]),
                Section::make('Deskripsi & Silabus')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi MK')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('prerequisites')
                            ->label('Prasyarat')
                            ->rows(2)
                            ->maxLength(255)
                            ->placeholder('MI101 Algoritma Pemrograman'),
                        Forms\Components\TagsInput::make('learning_outcomes')
                            ->label('Capaian Pembelajaran')
                            ->placeholder('Tambah capaian')
                            ->splitKeys(['tab', 'enter'])
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('syllabus')
                            ->label('Silabus (Mingguan)')
                            ->schema([
                                Grid::make(3)->schema([
                                    Forms\Components\TextInput::make('week')
                                        ->label('Minggu')
                                        ->numeric()
                                        ->required(),
                                    Forms\Components\TextInput::make('topic')
                                        ->label('Topik')
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('outcomes')
                                        ->label('Outcome')
                                        ->maxLength(255),
                                ]),
                                Forms\Components\TagsInput::make('sub_topics')
                                    ->label('Sub Topik')
                                    ->placeholder('Tambah sub topik'),
                            ])
                            ->addActionLabel('Tambah Minggu')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['week'] ? "Minggu {$state['week']}" : null)
                            ->columnSpanFull(),
                        TagsInput::make('recommended_textbooks')
                            ->label('Referensi / Buku Ajar')
                            ->placeholder('Tambah referensi')
                            ->splitKeys(['tab', 'enter'])
                            ->columnSpanFull(),
                    ]),
                Section::make('Informasi Tambahan')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('materials_url')
                            ->label('URL Materi')
                            ->url()
                            ->maxLength(500)
                            ->prefixIcon('heroicon-o-link'),
                        Forms\Components\Select::make('icon_name')
                            ->label('Ikon')
                            ->required()
                            ->options([
                                'Globe' => '🌐 Globe',
                                'Database' => '🗄️ Database',
                                'BarChart3' => '📊 Bar Chart',
                                'Code' => '💻 Code',
                                'Server' => '🖥️ Server',
                                'BookOpen' => '📖 Book',
                                'Brain' => '🧠 Brain',
                                'Layers' => '📑 Layers',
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
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->fontFamily('monospace')
                    ->color('amber'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Mata Kuliah')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                Tables\Columns\TextColumn::make('semester')
                    ->label('Sem')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('sks')
                    ->label('SKS')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Teori' => 'primary',
                        'Praktikum' => 'success',
                        'Teori & Praktikum' => 'warning',
                    }),
                Tables\Columns\TextColumn::make('program')
                    ->label('Program')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('semester')
            ->filters([
                SelectFilter::make('semester')
                    ->options(array_combine(range(1, 8), range(1, 8))),
                SelectFilter::make('category')
                    ->options([
                        'Teori' => 'Teori',
                        'Praktikum' => 'Praktikum',
                        'Teori & Praktikum' => 'Teori & Praktikum',
                    ]),
                SelectFilter::make('program')
                    ->options(fn () => Course::distinct()->pluck('program', 'program')->toArray()),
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
            'index' => \App\Filament\Resources\CourseResource\Pages\ListCourses::route('/'),
            'create' => \App\Filament\Resources\CourseResource\Pages\CreateCourse::route('/create'),
            'edit' => \App\Filament\Resources\CourseResource\Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}
