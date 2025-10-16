<?php

namespace App\Filament\Resources\Rekvizits\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RekvizitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Наименование')
                    ->helperText('Поле для Наименование')
                    ->type('text')
                    ->required(),
                TextInput::make('suptitle')
                    ->label('Под наименование')
                    ->helperText('Поле для Поднаименования')
                    ->type('text')
                    ->required(),
            ]);
    }
}
