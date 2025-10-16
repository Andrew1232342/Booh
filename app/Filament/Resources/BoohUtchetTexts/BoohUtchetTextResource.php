<?php

namespace App\Filament\Resources\BoohUtchetTexts;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\BoohUtchetTexts\Pages\CreateBoohUtchetText;
use App\Filament\Resources\BoohUtchetTexts\Pages\EditBoohUtchetText;
use App\Filament\Resources\BoohUtchetTexts\Pages\ListBoohUtchetTexts;
use App\Filament\Resources\BoohUtchetTexts\Schemas\BoohUtchetTextForm;
use App\Filament\Resources\BoohUtchetTexts\Tables\BoohUtchetTextsTable;
use App\Models\BoohUtchetText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BoohUtchetTextResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = 'Бухгалтерский учет';

    protected static ?string $model = BoohUtchetText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'BoohUtchetText';

    protected static ?string $modelLabel = 'Текст под карточкой';

    protected static ?string $pluralModelLabel = 'Текст под карточкой';

    public static function form(Schema $schema): Schema
    {
        return BoohUtchetTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BoohUtchetTextsTable::configure($table);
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
            'index' => ListBoohUtchetTexts::route('/'),
            'create' => CreateBoohUtchetText::route('/create'),
            'edit' => EditBoohUtchetText::route('/{record}/edit'),
        ];
    }
}
