<?php

namespace App\Filament\Resources\TarifMagazs\Pages;

use App\Filament\Resources\TarifMagazs\TarifMagazResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTarifMagaz extends EditRecord
{
    protected static string $resource = TarifMagazResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
