<?php

namespace App\Filament\Resources\TestingRequests\Pages;

use App\Filament\Resources\TestingRequests\TestingRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestingRequest extends CreateRecord
{
    protected static string $resource = TestingRequestResource::class;
}
