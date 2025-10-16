<?php

namespace App\Filament\Resources\BoohUtchetTitles\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BoohUtchetTitleForm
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
