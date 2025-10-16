<?php

namespace App\Filament\Resources\Accordion1s\Pages;

use App\Filament\Resources\Accordion1s\Accordion1Resource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAccordion1 extends EditRecord
{
    protected static string $resource = Accordion1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
