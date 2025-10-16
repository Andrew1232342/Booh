<?php

namespace App\Filament\Resources\PovashaemTitles\Pages;

use App\Filament\Resources\PovashaemTitles\PovashaemTitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPovashaemTitle extends EditRecord
{
    protected static string $resource = PovashaemTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
