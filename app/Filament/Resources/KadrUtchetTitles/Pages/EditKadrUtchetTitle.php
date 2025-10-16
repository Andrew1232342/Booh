<?php

namespace App\Filament\Resources\KadrUtchetTitles\Pages;

use App\Filament\Resources\KadrUtchetTitles\KadrUtchetTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKadrUtchetTitle extends EditRecord
{
    protected static string $resource = KadrUtchetTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
