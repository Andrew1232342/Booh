<?php

namespace App\Filament\Resources\PomogLicTexts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PomogLicTextForm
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
