<?php

namespace App\Filament\Resources\VostConslTitles\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class VostConslTitleForm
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
