<?php

namespace App\Filament\Resources\BoohUtchetTitles;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\BoohUtchetTitles\Pages\CreateBoohUtchetTitle;
use App\Filament\Resources\BoohUtchetTitles\Pages\EditBoohUtchetTitle;
use App\Filament\Resources\BoohUtchetTitles\Pages\ListBoohUtchetTitles;
use App\Filament\Resources\BoohUtchetTitles\Schemas\BoohUtchetTitleForm;
use App\Filament\Resources\BoohUtchetTitles\Tables\BoohUtchetTitlesTable;
use App\Models\BoohUtchetTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BoohUtchetTitleResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = 'Бухгалтерский учет';

    protected static ?string $model = BoohUtchetTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'BoohUtchetTitle';

    protected static ?string $modelLabel = 'Текст у карточки';

    protected static ?string $pluralModelLabel = 'Текст у карточки';

    public static function form(Schema $schema): Schema
    {
        return BoohUtchetTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BoohUtchetTitlesTable::configure($table);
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
            'index' => ListBoohUtchetTitles::route('/'),
            'create' => CreateBoohUtchetTitle::route('/create'),
            'edit' => EditBoohUtchetTitle::route('/{record}/edit'),
        ];
    }
}
