<?php

namespace App\Filament\Resources\Socials\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SocialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('telegram')
                    ->label('Telegram')
                    ->required(),
                TextInput::make('instagram')
                    ->label('Instagram')
                    ->required(),
                TextInput::make('VK')
                    ->label('VK')
                    ->required(),
                TextInput::make('whatsapp')
                    ->label('Whatsapp')
                    ->required(),
            ]);
    }
}
