<?php

namespace App\Filament\Resources\PomogaemTitles\Pages;

use App\Filament\Resources\PomogaemTitles\PomogaemTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPomogaemTitle extends EditRecord
{
    protected static string $resource = PomogaemTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
