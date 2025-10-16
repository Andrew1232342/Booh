<?php

namespace App\Filament\Resources\NastraivaemTexts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class NastraivaemTextForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('text')
                    ->label('Текст')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('nastraivaem_title_id')
                    ->label('id карточки')
                    ->required()
                    ->numeric(),
            ]);
    }
}
