<?php

namespace App\Filament\Resources\PomogaemTexts\Pages;

use App\Filament\Resources\PomogaemTexts\PomogaemTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPomogaemTexts extends ListRecords
{
    protected static string $resource = PomogaemTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
