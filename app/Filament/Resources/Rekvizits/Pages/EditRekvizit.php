<?php

namespace App\Filament\Resources\Rekvizits\Pages;

use App\Filament\Resources\Rekvizits\RekvizitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRekvizit extends EditRecord
{
    protected static string $resource = RekvizitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
