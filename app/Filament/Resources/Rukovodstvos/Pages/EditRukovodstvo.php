<?php

namespace App\Filament\Resources\Rukovodstvos\Pages;

use App\Filament\Resources\Rukovodstvos\RukovodstvoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRukovodstvo extends EditRecord
{
    protected static string $resource = RukovodstvoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
