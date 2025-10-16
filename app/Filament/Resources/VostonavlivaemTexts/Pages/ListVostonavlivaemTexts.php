<?php

namespace App\Filament\Resources\VostonavlivaemTexts\Pages;

use App\Filament\Resources\VostonavlivaemTexts\VostonavlivaemTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVostonavlivaemTexts extends ListRecords
{
    protected static string $resource = VostonavlivaemTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
