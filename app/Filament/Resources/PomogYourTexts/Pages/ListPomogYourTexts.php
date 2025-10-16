<?php

namespace App\Filament\Resources\PomogYourTexts\Pages;

use App\Filament\Resources\PomogYourTexts\PomogYourTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPomogYourTexts extends ListRecords
{
    protected static string $resource = PomogYourTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
