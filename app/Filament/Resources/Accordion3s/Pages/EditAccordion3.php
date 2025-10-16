<?php

namespace App\Filament\Resources\Accordion3s\Pages;

use App\Filament\Resources\Accordion3s\Accordion3Resource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAccordion3 extends EditRecord
{
    protected static string $resource = Accordion3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
