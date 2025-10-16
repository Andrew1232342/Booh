<?php

namespace App\Filament\Resources\VostUtchetTitles\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class VostUtchetTitleForm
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
