<?php

namespace App\Filament\Resources\KadrUtchetTexts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KadrUtchetTextForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('text')
                    ->label('Текст под карточкой')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
