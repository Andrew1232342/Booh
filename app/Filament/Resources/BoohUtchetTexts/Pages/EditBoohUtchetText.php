<?php

namespace App\Filament\Resources\BoohUtchetTexts\Pages;

use App\Filament\Resources\BoohUtchetTexts\BoohUtchetTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBoohUtchetText extends EditRecord
{
    protected static string $resource = BoohUtchetTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
