<?php

namespace App\Filament\Resources\VostonavlivaemTexts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VostonavlivaemTextsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('id')
                    ->sortable(),
                TextColumn::make('vostonavlivaem_title_id')
                    ->label('id карточки')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('text')
                    ->label('Текст')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Дата обновления')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
