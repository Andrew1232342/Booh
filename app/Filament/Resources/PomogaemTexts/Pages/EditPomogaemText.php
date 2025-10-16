<?php

namespace App\Filament\Resources\PomogaemTexts\Pages;

use App\Filament\Resources\PomogaemTexts\PomogaemTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPomogaemText extends EditRecord
{
    protected static string $resource = PomogaemTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
