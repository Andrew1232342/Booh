<?php

namespace App\Filament\Resources\NastraivaemTitles\Pages;

use App\Filament\Resources\NastraivaemTitles\NastraivaemTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNastraivaemTitles extends ListRecords
{
    protected static string $resource = NastraivaemTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
