<?php

namespace App\Filament\Resources\VostonavlivaemTitles;

use App\Filament\Clusters\Uslugi\UslugiCluster;
use App\Filament\Resources\VostonavlivaemTitles\Pages\CreateVostonavlivaemTitle;
use App\Filament\Resources\VostonavlivaemTitles\Pages\EditVostonavlivaemTitle;
use App\Filament\Resources\VostonavlivaemTitles\Pages\ListVostonavlivaemTitles;
use App\Filament\Resources\VostonavlivaemTitles\Schemas\VostonavlivaemTitleForm;
use App\Filament\Resources\VostonavlivaemTitles\Tables\VostonavlivaemTitlesTable;
use App\Models\VostonavlivaemTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VostonavlivaemTitleResource extends Resource
{
    protected static ?string $cluster = UslugiCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Восстанавливаем";

    protected static ?string $model = VostonavlivaemTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'VostonavlivaemTitle';

    protected static ?string $modelLabel = 'Название карточек';

    protected static ?string $pluralModelLabel = 'Название карточек';

    public static function form(Schema $schema): Schema
    {
        return VostonavlivaemTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VostonavlivaemTitlesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVostonavlivaemTitles::route('/'),
            'create' => CreateVostonavlivaemTitle::route('/create'),
            'edit' => EditVostonavlivaemTitle::route('/{record}/edit'),
        ];
    }
}
