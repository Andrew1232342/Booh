<?php

namespace App\Filament\Resources\PomogYourTexts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PomogYourTextForm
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
