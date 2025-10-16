<?php

namespace App\Filament\Resources\PovashaemTitles;

use App\Filament\Clusters\Uslugi\UslugiCluster;
use App\Filament\Resources\PovashaemTitles\Pages\CreatePovashaemTitle;
use App\Filament\Resources\PovashaemTitles\Pages\EditPovashaemTitle;
use App\Filament\Resources\PovashaemTitles\Pages\ListPovashaemTitles;
use App\Filament\Resources\PovashaemTitles\Schemas\PovashaemTitleForm;
use App\Filament\Resources\PovashaemTitles\Tables\PovashaemTitlesTable;
use App\Models\PovashaemTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PovashaemTitleResource extends Resource
{
    protected static ?string $cluster = UslugiCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Повышаем эффективность";

    protected static ?string $model = PovashaemTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PovashaemTitle';

    protected static ?string $modelLabel = 'Название карточек';

    protected static ?string $pluralModelLabel = 'Название карточек';

    public static function form(Schema $schema): Schema
    {
        return PovashaemTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PovashaemTitlesTable::configure($table);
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
            'index' => ListPovashaemTitles::route('/'),
            'create' => CreatePovashaemTitle::route('/create'),
            'edit' => EditPovashaemTitle::route('/{record}/edit'),
        ];
    }
}
