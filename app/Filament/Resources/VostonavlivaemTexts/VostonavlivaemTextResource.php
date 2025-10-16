<?php

namespace App\Filament\Resources\VostonavlivaemTexts;

use App\Filament\Clusters\Uslugi\UslugiCluster;
use App\Filament\Resources\VostonavlivaemTexts\Pages\CreateVostonavlivaemText;
use App\Filament\Resources\VostonavlivaemTexts\Pages\EditVostonavlivaemText;
use App\Filament\Resources\VostonavlivaemTexts\Pages\ListVostonavlivaemTexts;
use App\Filament\Resources\VostonavlivaemTexts\Schemas\VostonavlivaemTextForm;
use App\Filament\Resources\VostonavlivaemTexts\Tables\VostonavlivaemTextsTable;
use App\Models\VostonavlivaemText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VostonavlivaemTextResource extends Resource
{
    protected static ?string $cluster = UslugiCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Восстанавливаем";

    protected static ?string $model = VostonavlivaemText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'VostonavlivaemText';

    protected static ?string $modelLabel = 'Текст карточек';

    protected static ?string $pluralModelLabel = 'Текст карточек';

    public static function form(Schema $schema): Schema
    {
        return VostonavlivaemTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VostonavlivaemTextsTable::configure($table);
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
            'index' => ListVostonavlivaemTexts::route('/'),
            'create' => CreateVostonavlivaemText::route('/create'),
            'edit' => EditVostonavlivaemText::route('/{record}/edit'),
        ];
    }
}
