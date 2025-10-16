<?php

namespace App\Filament\Resources\Rukovodstvos\Pages;

use App\Filament\Resources\Rukovodstvos\RukovodstvoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRukovodstvos extends ListRecords
{
    protected static string $resource = RukovodstvoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
