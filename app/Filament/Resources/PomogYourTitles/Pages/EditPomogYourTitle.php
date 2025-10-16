<?php

namespace App\Filament\Resources\PomogYourTitles\Pages;

use App\Filament\Resources\PomogYourTitles\PomogYourTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPomogYourTitle extends EditRecord
{
    protected static string $resource = PomogYourTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
