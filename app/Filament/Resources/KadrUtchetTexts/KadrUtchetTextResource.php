<?php

namespace App\Filament\Resources\KadrUtchetTexts;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\KadrUtchetTexts\Pages\CreateKadrUtchetText;
use App\Filament\Resources\KadrUtchetTexts\Pages\EditKadrUtchetText;
use App\Filament\Resources\KadrUtchetTexts\Pages\ListKadrUtchetTexts;
use App\Filament\Resources\KadrUtchetTexts\Schemas\KadrUtchetTextForm;
use App\Filament\Resources\KadrUtchetTexts\Tables\KadrUtchetTextsTable;
use App\Models\KadrUtchetText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KadrUtchetTextResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Кадровый учет";

    protected static ?string $model = KadrUtchetText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'KadrUtchetText';

    protected static ?string $modelLabel = 'Текст под карточкой';

    protected static ?string $pluralModelLabel = 'Текст под карточкой';

    public static function form(Schema $schema): Schema
    {
        return KadrUtchetTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KadrUtchetTextsTable::configure($table);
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
            'index' => ListKadrUtchetTexts::route('/'),
            'create' => CreateKadrUtchetText::route('/create'),
            'edit' => EditKadrUtchetText::route('/{record}/edit'),
        ];
    }
}
