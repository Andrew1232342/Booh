<?php

namespace App\Filament\Resources\Accordion4s\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class Accordion4Form
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('accordion__name')->columnSpan(1)
                    ->label('Имя аккордеона')
                    ->required(),
                TextInput::make('accordion__flush')->columnSpan(1)
                    ->label('Поле flush')
                    ->required(),
                Textarea::make('accordion__body')->columnSpan(2)
                    ->label('Тело аккордеона')
                    ->extraInputAttributes(['style' => 'min-height: 400px;'])
                    ->maxLength(65535)
                    ->required(),
            ])->columns(2);
    }
}
