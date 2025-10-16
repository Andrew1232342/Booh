<?php

namespace App\Filament\Resources\PovashaemTexts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PovashaemTextForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('text')
                    ->label('Текст')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('povashaem_title_id')
                    ->label('id карточки')
                    ->required()
                    ->numeric(),
            ]);
    }
}
