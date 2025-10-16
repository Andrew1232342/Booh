<?php

namespace App\Filament\Resources\NastraivaemTitles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class NastraivaemTitleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Название карточки')
                    ->required(),
                FileUpload::make('img__name')
                    ->label('Фото 157*236')
                    ->storeFileNamesIn('file_name')
                    ->preserveFilenames()
                    ->image()
                    ->imageEditor()
                    ->disk('nastraivaem'),
            ]);
    }
}
