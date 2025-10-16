<?php

namespace App\Filament\Resources\BoohUtchetTexts\Pages;

use App\Filament\Resources\BoohUtchetTexts\BoohUtchetTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBoohUtchetTexts extends ListRecords
{
    protected static string $resource = BoohUtchetTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
