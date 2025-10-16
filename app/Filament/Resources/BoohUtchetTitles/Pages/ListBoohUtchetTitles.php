<?php

namespace App\Filament\Resources\BoohUtchetTitles\Pages;

use App\Filament\Resources\BoohUtchetTitles\BoohUtchetTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBoohUtchetTitles extends ListRecords
{
    protected static string $resource = BoohUtchetTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
