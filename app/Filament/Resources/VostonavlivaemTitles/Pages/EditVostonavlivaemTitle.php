<?php

namespace App\Filament\Resources\VostonavlivaemTitles\Pages;

use App\Filament\Resources\VostonavlivaemTitles\VostonavlivaemTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVostonavlivaemTitle extends EditRecord
{
    protected static string $resource = VostonavlivaemTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
