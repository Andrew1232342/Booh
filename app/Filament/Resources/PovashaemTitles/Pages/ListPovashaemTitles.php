<?php

namespace App\Filament\Resources\PovashaemTitles\Pages;

use App\Filament\Resources\PovashaemTitles\PovashaemTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPovashaemTitles extends ListRecords
{
    protected static string $resource = PovashaemTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
