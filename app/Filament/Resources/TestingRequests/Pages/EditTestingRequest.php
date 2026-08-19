<?php

namespace App\Filament\Resources\TestingRequests\Pages;

use App\Filament\Resources\TestingRequests\TestingRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTestingRequest extends EditRecord
{
    protected static string $resource = TestingRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
