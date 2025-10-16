<?php

namespace App\Filament\Resources\PomogLicTitles\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PomogLicTitleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('text')
                    ->label('Текст у фото')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
