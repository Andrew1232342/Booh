<?php

namespace App\Filament\Resources\PomogYourTitles;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\PomogYourTitles\Pages\CreatePomogYourTitle;
use App\Filament\Resources\PomogYourTitles\Pages\EditPomogYourTitle;
use App\Filament\Resources\PomogYourTitles\Pages\ListPomogYourTitles;
use App\Filament\Resources\PomogYourTitles\Schemas\PomogYourTitleForm;
use App\Filament\Resources\PomogYourTitles\Tables\PomogYourTitlesTable;
use App\Models\PomogYourTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PomogYourTitleResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Юридические услуги";

    protected static ?string $model = PomogYourTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PomogYourTitle';

    protected static ?string $modelLabel = 'Текст у карточки';

    protected static ?string $pluralModelLabel = 'Текст у карточки';

    public static function form(Schema $schema): Schema
    {
        return PomogYourTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PomogYourTitlesTable::configure($table);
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
            'index' => ListPomogYourTitles::route('/'),
            'create' => CreatePomogYourTitle::route('/create'),
            'edit' => EditPomogYourTitle::route('/{record}/edit'),
        ];
    }
}
