<?php

namespace App\Filament\Resources\VostonavlivaemTitles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VostonavlivaemTitlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('id')
                    ->searchable(),
                imageColumn::make('img__name')
                    ->label('Фото')
                    ->disk('vostonavlivaem'),
                TextColumn::make('title')
                    ->searchable(),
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
