<?php

namespace App\Filament\Resources\Consultacias\Pages;

use App\Filament\Resources\Consultacias\ConsultaciaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditConsultacia extends EditRecord
{
    protected static string $resource = ConsultaciaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
