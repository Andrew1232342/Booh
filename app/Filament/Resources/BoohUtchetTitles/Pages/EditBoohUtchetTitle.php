<?php

namespace App\Filament\Resources\BoohUtchetTitles\Pages;

use App\Filament\Resources\BoohUtchetTitles\BoohUtchetTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBoohUtchetTitle extends EditRecord
{
    protected static string $resource = BoohUtchetTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
