<?php

namespace App\Filament\Resources\KadrUtchetTitles\Pages;

use App\Filament\Resources\KadrUtchetTitles\KadrUtchetTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKadrUtchetTitles extends ListRecords
{
    protected static string $resource = KadrUtchetTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
