<?php

namespace App\Filament\Resources\PomogLicTitles\Pages;

use App\Filament\Resources\PomogLicTitles\PomogLicTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPomogLicTitles extends ListRecords
{
    protected static string $resource = PomogLicTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
