<?php

namespace App\Filament\Resources\PomogLicTexts;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\PomogLicTexts\Pages\CreatePomogLicText;
use App\Filament\Resources\PomogLicTexts\Pages\EditPomogLicText;
use App\Filament\Resources\PomogLicTexts\Pages\ListPomogLicTexts;
use App\Filament\Resources\PomogLicTexts\Schemas\PomogLicTextForm;
use App\Filament\Resources\PomogLicTexts\Tables\PomogLicTextsTable;
use App\Models\PomogLicText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PomogLicTextResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Ликвидация ООО и ИП";

    protected static ?string $model = PomogLicText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PomogLicText';

    protected static ?string $modelLabel = 'Текст под карточки';

    protected static ?string $pluralModelLabel = 'Текст под карточки';

    public static function form(Schema $schema): Schema
    {
        return PomogLicTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PomogLicTextsTable::configure($table);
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
            'index' => ListPomogLicTexts::route('/'),
            'create' => CreatePomogLicText::route('/create'),
            'edit' => EditPomogLicText::route('/{record}/edit'),
        ];
    }
}
