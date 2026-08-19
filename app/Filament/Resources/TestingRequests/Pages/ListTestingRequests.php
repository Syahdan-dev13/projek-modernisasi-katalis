<?php

namespace App\Filament\Resources\TestingRequests\Pages;

use App\Filament\Resources\TestingRequests\TestingRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestingRequests extends ListRecords
{
    protected static string $resource = TestingRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
