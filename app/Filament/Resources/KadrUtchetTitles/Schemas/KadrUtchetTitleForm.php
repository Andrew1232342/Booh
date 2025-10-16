<?php

namespace App\Filament\Resources\KadrUtchetTitles\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KadrUtchetTitleForm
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
