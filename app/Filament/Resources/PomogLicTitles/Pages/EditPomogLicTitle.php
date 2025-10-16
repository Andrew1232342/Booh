<?php

namespace App\Filament\Resources\PomogLicTitles\Pages;

use App\Filament\Resources\PomogLicTitles\PomogLicTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPomogLicTitle extends EditRecord
{
    protected static string $resource = PomogLicTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
