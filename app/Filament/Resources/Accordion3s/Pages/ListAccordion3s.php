<?php

namespace App\Filament\Resources\Accordion3s\Pages;

use App\Filament\Resources\Accordion3s\Accordion3Resource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAccordion3s extends ListRecords
{
    protected static string $resource = Accordion3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
