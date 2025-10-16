<?php

namespace App\Filament\Resources\PomogaemTitles\Pages;

use App\Filament\Resources\PomogaemTitles\PomogaemTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPomogaemTitles extends ListRecords
{
    protected static string $resource = PomogaemTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
