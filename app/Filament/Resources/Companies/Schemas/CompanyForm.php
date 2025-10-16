<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                RichEditor::make('description')
                    ->label('Описание')
                    ->extraInputAttributes(['style' => 'height: 3000px;'])
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
