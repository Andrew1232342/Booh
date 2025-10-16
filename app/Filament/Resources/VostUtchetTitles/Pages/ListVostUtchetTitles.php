<?php

namespace App\Filament\Resources\VostUtchetTitles\Pages;

use App\Filament\Resources\VostUtchetTitles\VostUtchetTitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVostUtchetTitles extends ListRecords
{
    protected static string $resource = VostUtchetTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
