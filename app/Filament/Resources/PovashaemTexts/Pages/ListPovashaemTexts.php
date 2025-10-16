<?php

namespace App\Filament\Resources\PovashaemTexts\Pages;

use App\Filament\Resources\PovashaemTexts\PovashaemTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPovashaemTexts extends ListRecords
{
    protected static string $resource = PovashaemTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
