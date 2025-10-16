<?php

namespace App\Filament\Resources\PomogLicTitles;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\PomogLicTitles\Pages\CreatePomogLicTitle;
use App\Filament\Resources\PomogLicTitles\Pages\EditPomogLicTitle;
use App\Filament\Resources\PomogLicTitles\Pages\ListPomogLicTitles;
use App\Filament\Resources\PomogLicTitles\Schemas\PomogLicTitleForm;
use App\Filament\Resources\PomogLicTitles\Tables\PomogLicTitlesTable;
use App\Models\PomogLicTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PomogLicTitleResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Ликвидация ООО и ИП";

    protected static ?string $model = PomogLicTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PomogLicTitle';

    protected static ?string $modelLabel = 'Текст у карточки';

    protected static ?string $pluralModelLabel = 'Текст у карточки';

    public static function form(Schema $schema): Schema
    {
        return PomogLicTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PomogLicTitlesTable::configure($table);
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
            'index' => ListPomogLicTitles::route('/'),
            'create' => CreatePomogLicTitle::route('/create'),
            'edit' => EditPomogLicTitle::route('/{record}/edit'),
        ];
    }
}
