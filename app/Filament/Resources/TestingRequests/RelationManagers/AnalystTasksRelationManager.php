<?php

namespace App\Filament\Resources\TestingRequests\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class AnalystTasksRelationManager extends RelationManager
{
    protected static string $relationship = 'analystTasks';

    protected static ?string $title = 'Tugas Analisis Parameter';

    protected static ?string $modelLabel = 'Tugas Analisis';

    protected static ?string $pluralModelLabel = 'Tugas Analisis';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('parameter')
                    ->label('Parameter Uji')
                    ->required(),
                TextInput::make('metode')
                    ->label('Metode Analisis')
                    ->required(),
                TextInput::make('noik')
                    ->label('No. Instruksi Kerja (IK)')
                    ->required(),
                TextInput::make('harga')
                    ->label('Biaya/Tarif')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->required(),
                Select::make('analyst_id')
                    ->label('Analis Penguji')
                    ->relationship('analyst', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                Select::make('staff_id')
                    ->label('Staf Penerima/Pendamping')
                    ->relationship('staff', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->label('Status Uji')
                    ->options([
                        'Menunggu' => 'Menunggu',
                        'Proses' => 'Proses',
                        'Selesai' => 'Selesai',
                        'Batal' => 'Batal',
                    ])
                    ->required()
                    ->default('Menunggu'),
                FileUpload::make('attachment')
                    ->label('Berkas Lampiran Hasil')
                    ->directory('analyst-tasks')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('parameter')
                    ->label('Parameter')
                    ->searchable(),
                TextColumn::make('metode')
                    ->label('Metode'),
                TextColumn::make('analyst.name')
                    ->label('Analis')
                    ->searchable(),
                TextColumn::make('harga')
                    ->label('Tarif')
                    ->money('IDR'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu' => 'warning',
                        'Proses' => 'primary',
                        'Selesai' => 'success',
                        'Batal' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
