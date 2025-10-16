<?php

namespace App\Filament\Resources\NastraivaemTexts;

use App\Filament\Clusters\Tarif\TarifCluster;
use App\Filament\Clusters\Uslugi\UslugiCluster;
use App\Filament\Resources\NastraivaemTexts\Pages\CreateNastraivaemText;
use App\Filament\Resources\NastraivaemTexts\Pages\EditNastraivaemText;
use App\Filament\Resources\NastraivaemTexts\Pages\ListNastraivaemTexts;
use App\Filament\Resources\NastraivaemTexts\Schemas\NastraivaemTextForm;
use App\Filament\Resources\NastraivaemTexts\Tables\NastraivaemTextsTable;
use App\Models\NastraivaemText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class NastraivaemTextResource extends Resource
{
    protected static ?string $cluster = UslugiCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Настраиваем";

    protected static ?string $model = NastraivaemText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'NastraivaemText';

    protected static ?string $modelLabel = 'Текст карточек';

    protected static ?string $pluralModelLabel = 'Текст карточек';

    public static function form(Schema $schema): Schema
    {
        return NastraivaemTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NastraivaemTextsTable::configure($table);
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
            'index' => ListNastraivaemTexts::route('/'),
            'create' => CreateNastraivaemText::route('/create'),
            'edit' => EditNastraivaemText::route('/{record}/edit'),
        ];
    }
}
