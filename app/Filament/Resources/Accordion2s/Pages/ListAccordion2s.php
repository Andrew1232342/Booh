<?php

namespace App\Filament\Resources\Accordion2s\Pages;

use App\Filament\Resources\Accordion2s\Accordion2Resource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAccordion2s extends ListRecords
{
    protected static string $resource = Accordion2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
