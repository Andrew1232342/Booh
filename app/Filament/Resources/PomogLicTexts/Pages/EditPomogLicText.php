<?php

namespace App\Filament\Resources\PomogLicTexts\Pages;

use App\Filament\Resources\PomogLicTexts\PomogLicTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPomogLicText extends EditRecord
{
    protected static string $resource = PomogLicTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
