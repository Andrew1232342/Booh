<?php

namespace App\Filament\Resources\NastraivaemTexts\Pages;

use App\Filament\Resources\NastraivaemTexts\NastraivaemTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNastraivaemText extends EditRecord
{
    protected static string $resource = NastraivaemTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
