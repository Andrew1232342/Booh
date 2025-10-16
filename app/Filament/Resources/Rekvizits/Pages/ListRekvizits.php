<?php

namespace App\Filament\Resources\Rekvizits\Pages;

use App\Filament\Resources\Rekvizits\RekvizitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRekvizits extends ListRecords
{
    protected static string $resource = RekvizitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
