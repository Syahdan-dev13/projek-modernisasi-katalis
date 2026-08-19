<?php

namespace App\Filament\Resources\Parameters\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ParameterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('type')
                    ->label('Kategori Sampel (Tipe)')
                    ->required()
                    ->placeholder('contoh: Tanah, Pupuk Organik, Tanaman'),
                TextInput::make('parameter')
                    ->label('Nama Parameter')
                    ->required(),
                TextInput::make('noik')
                    ->label('No. Instruksi Kerja (IK)')
                    ->required(),
                TextInput::make('price')
                    ->label('Tarif Harga')
                    ->numeric()
                    ->required()
                    ->prefix('Rp')
                    ->default(0),
                Select::make('status')
                    ->options([
                        'Active' => 'Active',
                        'Inactive' => 'Inactive',
                    ])
                    ->required()
                    ->default('Active'),
            ]);
    }
}
