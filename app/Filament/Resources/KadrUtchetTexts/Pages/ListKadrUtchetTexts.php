<?php

namespace App\Filament\Resources\KadrUtchetTexts\Pages;

use App\Filament\Resources\KadrUtchetTexts\KadrUtchetTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKadrUtchetTexts extends ListRecords
{
    protected static string $resource = KadrUtchetTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
