<?php

namespace App\Filament\Resources\TarifMagazs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TarifMagazForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('photo')
                    ->label('Фото 157*236')
                    ->storeFileNamesIn('file_name')
                    ->preserveFilenames()
                    ->image()
                    ->imageEditor()
                    ->disk('images'),
                TextInput::make('title')
                    ->required()
                    ->label('Имя товара'),
                TextInput::make('price')
                    ->required()
                    ->label('Цена товара'),
                TextInput::make('file_name')
                    ->label('Имя файла'),
            ]);
    }
}
