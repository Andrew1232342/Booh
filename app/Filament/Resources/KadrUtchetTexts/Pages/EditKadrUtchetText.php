<?php

namespace App\Filament\Resources\KadrUtchetTexts\Pages;

use App\Filament\Resources\KadrUtchetTexts\KadrUtchetTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKadrUtchetText extends EditRecord
{
    protected static string $resource = KadrUtchetTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
