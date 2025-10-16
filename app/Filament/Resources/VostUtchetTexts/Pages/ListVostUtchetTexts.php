<?php

namespace App\Filament\Resources\VostUtchetTexts\Pages;

use App\Filament\Resources\VostUtchetTexts\VostUtchetTextResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVostUtchetTexts extends ListRecords
{
    protected static string $resource = VostUtchetTextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
