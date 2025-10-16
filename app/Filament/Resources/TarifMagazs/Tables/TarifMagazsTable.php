<?php

namespace App\Filament\Resources\TarifMagazs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TarifMagazsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('id')
                    ->searchable(),
                ImageColumn::make('photo')
                    ->label('Фото')
                    ->disk('images')
                    ->searchable(),
                TextColumn::make('title')
                    ->label('Имя товара')
                    ->searchable(),
                TextColumn::make('file_name')
                    ->label('Имя файла')
                    ->searchable(),
                TextColumn::make('price')
                    ->label('Цена товара')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_update')
                    ->label('Дата обновления')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
