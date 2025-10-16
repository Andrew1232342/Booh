<?php

namespace App\Filament\Resources\PomogYourTitles\Pages;

use App\Filament\Resources\PomogYourTitles\PomogYourTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPomogYourTitles extends ListRecords
{
    protected static string $resource = PomogYourTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
