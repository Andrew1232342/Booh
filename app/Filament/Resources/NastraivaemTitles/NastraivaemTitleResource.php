<?php

namespace App\Filament\Resources\NastraivaemTitles;

use App\Filament\Clusters\Tarif\TarifCluster;
use App\Filament\Clusters\Uslugi\UslugiCluster;
use App\Filament\Resources\NastraivaemTitles\Pages\CreateNastraivaemTitle;
use App\Filament\Resources\NastraivaemTitles\Pages\EditNastraivaemTitle;
use App\Filament\Resources\NastraivaemTitles\Pages\ListNastraivaemTitles;
use App\Filament\Resources\NastraivaemTitles\Schemas\NastraivaemTitleForm;
use App\Filament\Resources\NastraivaemTitles\Tables\NastraivaemTitlesTable;
use App\Models\NastraivaemTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class NastraivaemTitleResource extends Resource
{
    protected static ?string $cluster = UslugiCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Настраиваем";

    protected static ?string $model = NastraivaemTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'NastraivaemTitle';

    protected static ?string $modelLabel = 'Название карточек';

    protected static ?string $pluralModelLabel = 'Название карточек';

    public static function form(Schema $schema): Schema
    {
        return NastraivaemTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NastraivaemTitlesTable::configure($table);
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
            'index' => ListNastraivaemTitles::route('/'),
            'create' => CreateNastraivaemTitle::route('/create'),
            'edit' => EditNastraivaemTitle::route('/{record}/edit'),
        ];
    }
}
