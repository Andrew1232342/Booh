<?php

namespace App\Filament\Resources\PomogYourTexts\Pages;

use App\Filament\Resources\PomogYourTexts\PomogYourTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPomogYourText extends EditRecord
{
    protected static string $resource = PomogYourTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
