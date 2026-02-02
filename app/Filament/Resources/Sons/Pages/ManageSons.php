<?php

namespace App\Filament\Resources\Sons\Pages;

use App\Filament\Resources\Sons\SonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSons extends ManageRecords
{
    protected static string $resource = SonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
