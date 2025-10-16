<?php

namespace App\Filament\Resources\VostConslTexts\Pages;

use App\Filament\Resources\VostConslTexts\VostConslTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVostConslText extends EditRecord
{
    protected static string $resource = VostConslTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
