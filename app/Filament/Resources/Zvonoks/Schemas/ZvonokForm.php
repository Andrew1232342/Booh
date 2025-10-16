<?php

namespace App\Filament\Resources\Zvonoks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ZvonokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
            ]);
    }
}
