<?php

namespace App\Filament\Resources\Accordion2s\Pages;

use App\Filament\Resources\Accordion2s\Accordion2Resource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAccordion2 extends EditRecord
{
    protected static string $resource = Accordion2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
