<?php

namespace App\Filament\Resources\Consultacias\Pages;

use App\Filament\Resources\Consultacias\ConsultaciaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateConsultacia extends CreateRecord
{
    protected static string $resource = ConsultaciaResource::class;

    protected static ?string $title = 'Новая консультация';
}
