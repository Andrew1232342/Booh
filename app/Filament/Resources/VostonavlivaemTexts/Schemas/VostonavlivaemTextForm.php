<?php

namespace App\Filament\Resources\VostonavlivaemTexts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class VostonavlivaemTextForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('text')
                    ->label('Текст')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('vostonavlivaem_title_id')
                    ->label('id карточки')
                    ->required()
                    ->numeric(),
            ]);
    }
}
