<?php

namespace App\Filament\Resources\PomogYourTexts;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\PomogYourTexts\Pages\CreatePomogYourText;
use App\Filament\Resources\PomogYourTexts\Pages\EditPomogYourText;
use App\Filament\Resources\PomogYourTexts\Pages\ListPomogYourTexts;
use App\Filament\Resources\PomogYourTexts\Schemas\PomogYourTextForm;
use App\Filament\Resources\PomogYourTexts\Tables\PomogYourTextsTable;
use App\Models\PomogYourText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PomogYourTextResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Юридические услуги";

    protected static ?string $model = PomogYourText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PomogYourText';

    protected static ?string $modelLabel = 'Текст под карточки';

    protected static ?string $pluralModelLabel = 'Текст под карточки';

    public static function form(Schema $schema): Schema
    {
        return PomogYourTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PomogYourTextsTable::configure($table);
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
            'index' => ListPomogYourTexts::route('/'),
            'create' => CreatePomogYourText::route('/create'),
            'edit' => EditPomogYourText::route('/{record}/edit'),
        ];
    }
}
