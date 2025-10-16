<?php

namespace App\Filament\Resources\VostonavlivaemTexts\Pages;

use App\Filament\Resources\VostonavlivaemTexts\VostonavlivaemTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVostonavlivaemText extends EditRecord
{
    protected static string $resource = VostonavlivaemTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
