<?php

namespace App\Filament\Resources\TarifMagazs\Pages;

use App\Filament\Resources\TarifMagazs\TarifMagazResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTarifMagazs extends ListRecords
{
    protected static string $resource = TarifMagazResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
