<?php

namespace App\Filament\Resources\VostConslTitles\Pages;

use App\Filament\Resources\VostConslTitles\VostConslTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVostConslTitle extends EditRecord
{
    protected static string $resource = VostConslTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
