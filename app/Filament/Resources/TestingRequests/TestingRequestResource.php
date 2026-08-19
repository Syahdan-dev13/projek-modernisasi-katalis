<?php

namespace App\Filament\Resources\TestingRequests;

use App\Filament\Resources\TestingRequests\Pages\CreateTestingRequest;
use App\Filament\Resources\TestingRequests\Pages\EditTestingRequest;
use App\Filament\Resources\TestingRequests\Pages\ListTestingRequests;
use App\Filament\Resources\TestingRequests\Schemas\TestingRequestForm;
use App\Filament\Resources\TestingRequests\Tables\TestingRequestsTable;
use App\Models\TestingRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\TestingRequests\RelationManagers\AnalystTasksRelationManager;

class TestingRequestResource extends Resource
{
    protected static ?string $model = TestingRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'document_no';

    public static function form(Schema $schema): Schema
    {
        return TestingRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestingRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            AnalystTasksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTestingRequests::route('/'),
            'create' => CreateTestingRequest::route('/create'),
            'edit' => EditTestingRequest::route('/{record}/edit'),
        ];
    }
}
