<?php

namespace App\Filament\Resources\VostUtchetTexts\Pages;

use App\Filament\Resources\VostUtchetTexts\VostUtchetTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVostUtchetText extends EditRecord
{
    protected static string $resource = VostUtchetTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
