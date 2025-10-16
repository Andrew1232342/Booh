<?php

namespace App\Filament\Resources\Accordion4s\Pages;

use App\Filament\Resources\Accordion4s\Accordion4Resource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAccordion4s extends ListRecords
{
    protected static string $resource = Accordion4Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
