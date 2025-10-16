<?php

namespace App\Filament\Resources\Accordion4s\Pages;

use App\Filament\Resources\Accordion4s\Accordion4Resource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAccordion4 extends EditRecord
{
    protected static string $resource = Accordion4Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
