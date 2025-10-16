<?php

namespace App\Filament\Resources\KadrUtchetTitles;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\KadrUtchetTitles\Pages\CreateKadrUtchetTitle;
use App\Filament\Resources\KadrUtchetTitles\Pages\EditKadrUtchetTitle;
use App\Filament\Resources\KadrUtchetTitles\Pages\ListKadrUtchetTitles;
use App\Filament\Resources\KadrUtchetTitles\Schemas\KadrUtchetTitleForm;
use App\Filament\Resources\KadrUtchetTitles\Tables\KadrUtchetTitlesTable;
use App\Models\KadrUtchetTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KadrUtchetTitleResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Кадровый учет";

    protected static ?string $model = KadrUtchetTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'KadrUtchetTitle';

    protected static ?string $modelLabel = 'Текст у карточки';

    protected static ?string $pluralModelLabel = 'Текст у карточки';

    public static function form(Schema $schema): Schema
    {
        return KadrUtchetTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KadrUtchetTitlesTable::configure($table);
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
            'index' => ListKadrUtchetTitles::route('/'),
            'create' => CreateKadrUtchetTitle::route('/create'),
            'edit' => EditKadrUtchetTitle::route('/{record}/edit'),
        ];
    }
}
