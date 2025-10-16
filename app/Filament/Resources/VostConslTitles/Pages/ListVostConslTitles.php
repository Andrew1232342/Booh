<?php

namespace App\Filament\Resources\VostConslTitles\Pages;

use App\Filament\Resources\VostConslTitles\VostConslTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVostConslTitles extends ListRecords
{
    protected static string $resource = VostConslTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
