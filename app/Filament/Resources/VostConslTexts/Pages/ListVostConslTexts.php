<?php

namespace App\Filament\Resources\VostConslTexts\Pages;

use App\Filament\Resources\VostConslTexts\VostConslTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVostConslTexts extends ListRecords
{
    protected static string $resource = VostConslTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
