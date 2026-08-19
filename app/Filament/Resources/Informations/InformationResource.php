<?php

namespace App\Filament\Resources\Informations;

use App\Filament\Resources\Informations\Pages\CreateInformation;
use App\Filament\Resources\Informations\Pages\EditInformation;
use App\Filament\Resources\Informations\Pages\ListInformations;
use App\Filament\Resources\Informations\Schemas\InformationForm;
use App\Filament\Resources\Informations\Tables\InformationsTable;
use App\Models\Information;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class InformationResource extends Resource
{
    protected static ?string $model = Information::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Informasi & Berita';

    protected static ?string $modelLabel = 'Informasi & Berita';

    protected static ?string $pluralModelLabel = 'Informasi & Berita';

    protected static \UnitEnum|string|null $navigationGroup = 'CMS';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return InformationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InformationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInformations::route('/'),
            'create' => CreateInformation::route('/create'),
            'edit' => EditInformation::route('/{record}/edit'),
        ];
    }
}
