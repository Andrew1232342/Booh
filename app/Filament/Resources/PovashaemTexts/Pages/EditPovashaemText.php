<?php

namespace App\Filament\Resources\PovashaemTexts\Pages;

use App\Filament\Resources\PovashaemTexts\PovashaemTextResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPovashaemText extends EditRecord
{
    protected static string $resource = PovashaemTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
