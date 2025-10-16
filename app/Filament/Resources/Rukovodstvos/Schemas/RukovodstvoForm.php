<?php

namespace App\Filament\Resources\Rukovodstvos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RukovodstvoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->columnSpan(1)
                    ->label('ФИО сотрудника')
                    ->required(),
                FileUpload::make('img__name')->columnSpan(1)
                    ->label('Фото 157*236')
                    ->storeFileNamesIn('img__name')
                    ->preserveFilenames()
                    ->image()
                    ->imageEditor()
                    ->disk('rukovodstvo'),
                TextInput::make('suptitle')->columnSpan(1)
                    ->label('Должность сотрудника')
                    ->required(),
                RichEditor::make('description')
                    ->label('Описание сотрудника')
                    ->extraInputAttributes(['style' => 'height: 300px;'])
                    ->required()
                    ->columnSpanFull(),
            ])->columns(2);
    }
}
