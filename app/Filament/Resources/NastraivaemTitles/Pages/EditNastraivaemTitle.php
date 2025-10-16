<?php

namespace App\Filament\Resources\NastraivaemTitles\Pages;

use App\Filament\Resources\NastraivaemTitles\NastraivaemTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNastraivaemTitle extends EditRecord
{
    protected static string $resource = NastraivaemTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
