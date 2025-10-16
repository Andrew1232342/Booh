<?php

namespace App\Filament\Resources\PomogLicTexts\Pages;

use App\Filament\Resources\PomogLicTexts\PomogLicTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPomogLicTexts extends ListRecords
{
    protected static string $resource = PomogLicTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
