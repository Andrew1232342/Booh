<?php

namespace App\Filament\Resources\VostUtchetTitles\Pages;

use App\Filament\Resources\VostUtchetTitles\VostUtchetTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVostUtchetTitle extends EditRecord
{
    protected static string $resource = VostUtchetTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
