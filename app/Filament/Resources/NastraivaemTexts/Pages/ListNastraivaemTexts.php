<?php

namespace App\Filament\Resources\NastraivaemTexts\Pages;

use App\Filament\Resources\NastraivaemTexts\NastraivaemTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNastraivaemTexts extends ListRecords
{
    protected static string $resource = NastraivaemTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
