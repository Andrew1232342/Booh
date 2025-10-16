<?php

namespace App\Filament\Resources\VostonavlivaemTitles\Pages;

use App\Filament\Resources\VostonavlivaemTitles\VostonavlivaemTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVostonavlivaemTitles extends ListRecords
{
    protected static string $resource = VostonavlivaemTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
