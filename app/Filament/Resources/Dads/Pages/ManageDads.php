<?php

namespace App\Filament\Resources\Dads\Pages;

use App\Filament\Resources\Dads\DadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDads extends ManageRecords
{
    protected static string $resource = DadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
