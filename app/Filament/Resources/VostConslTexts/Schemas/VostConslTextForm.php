<?php

namespace App\Filament\Resources\VostConslTexts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class VostConslTextForm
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
