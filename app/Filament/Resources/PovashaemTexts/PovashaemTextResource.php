<?php

namespace App\Filament\Resources\PovashaemTexts;

use App\Filament\Clusters\Uslugi\UslugiCluster;
use App\Filament\Resources\PovashaemTexts\Pages\CreatePovashaemText;
use App\Filament\Resources\PovashaemTexts\Pages\EditPovashaemText;
use App\Filament\Resources\PovashaemTexts\Pages\ListPovashaemTexts;
use App\Filament\Resources\PovashaemTexts\Schemas\PovashaemTextForm;
use App\Filament\Resources\PovashaemTexts\Tables\PovashaemTextsTable;
use App\Models\PovashaemText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PovashaemTextResource extends Resource
{
    protected static ?string $cluster = UslugiCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Повышаем эффективность";

    protected static ?string $model = PovashaemText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PovashaemText';

    protected static ?string $modelLabel = 'Текст карточек';

    protected static ?string $pluralModelLabel = 'Текст карточек';

    public static function form(Schema $schema): Schema
    {
        return PovashaemTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PovashaemTextsTable::configure($table);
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
            'index' => ListPovashaemTexts::route('/'),
            'create' => CreatePovashaemText::route('/create'),
            'edit' => EditPovashaemText::route('/{record}/edit'),
        ];
    }
}
