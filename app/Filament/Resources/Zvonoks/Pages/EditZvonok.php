<?php

namespace App\Filament\Resources\Zvonoks\Pages;

use App\Filament\Resources\Zvonoks\ZvonokResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditZvonok extends EditRecord
{
    protected static string $resource = ZvonokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
