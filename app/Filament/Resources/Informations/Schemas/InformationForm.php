<?php

namespace App\Filament\Resources\Informations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class InformationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Judul')
                    ->required(),
                Select::make('information_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->required()
                    ->preload()
                    ->searchable(),
                RichEditor::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('file')
                    ->label('Berkas Lampiran')
                    ->directory('informations')
                    ->maxSize(10240),
                TextInput::make('url')
                    ->label('Tautan Luar (Link)')
                    ->url(),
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
