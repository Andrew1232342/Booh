<?php

namespace App\Filament\Resources\Consultacias\Pages;

use App\Filament\Resources\Consultacias\ConsultaciaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConsultacias extends ListRecords
{
    protected static string $resource = ConsultaciaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
