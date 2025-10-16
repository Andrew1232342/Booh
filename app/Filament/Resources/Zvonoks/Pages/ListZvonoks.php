<?php

namespace App\Filament\Resources\Zvonoks\Pages;

use App\Filament\Resources\Zvonoks\ZvonokResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListZvonoks extends ListRecords
{
    protected static string $resource = ZvonokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
