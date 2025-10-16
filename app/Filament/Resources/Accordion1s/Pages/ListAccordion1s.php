<?php

namespace App\Filament\Resources\Accordion1s\Pages;

use App\Filament\Resources\Accordion1s\Accordion1Resource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAccordion1s extends ListRecords
{
    protected static string $resource = Accordion1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
