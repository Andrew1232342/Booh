<?php

namespace App\Filament\Resources\Consultacias\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ConsultaciaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->columnSpan(1)
                    ->label('Наименование')
                    ->helperText('Поле для Имени')
                    ->hintIcon('heroicon-o-user')
                    ->hintColor('primary')
                    ->type('text')
                    ->required(),
                TextInput::make('phone')->columnSpan(1)
                    ->tel()
                    ->hintIcon('heroicon-o-phone')
                    ->mask('999 999-99-99')
                    ->required(),
                TextInput::make('email')->columnSpan(1)
                    ->label('Email address')
                    ->email()
                    ->hintIcon('heroicon-o-at-symbol')
                    ->required(),
                TextInput::make('message')->columnSpan(3)
                    ->hintIcon('heroicon-o-chat-bubble-bottom-center-text')
                    ->required(),
                TextInput::make('created_at')->columnSpan(3)
                    ->label('Дата создания')
                    ->required(),
                TextInput::make('updated_at')->columnSpan(3)
                    ->label('Дата обновления')
                    ->required(),
            ])->columns(3);
    }
}
