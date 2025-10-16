<?php

namespace App\Filament\Resources\Tarifs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TarifForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Имя')
                    ->required(),
                TextInput::make('phone')
                    ->label('Телефон')
                    ->tel()
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('product')
                    ->label('Продукты')
                    ->required(),
                TextInput::make('message')
                    ->label('Сообщения')
                    ->required(),
                TextInput::make('created_at')
                    ->label('Дата создания')
                    ->required(),
                TextInput::make('updated_at')
                    ->label('Дата обновления')
                    ->required(),
            ]);
    }
}
