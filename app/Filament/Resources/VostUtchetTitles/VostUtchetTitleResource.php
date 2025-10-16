<?php

namespace App\Filament\Resources\VostUtchetTitles;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\VostUtchetTitles\Pages\CreateVostUtchetTitle;
use App\Filament\Resources\VostUtchetTitles\Pages\EditVostUtchetTitle;
use App\Filament\Resources\VostUtchetTitles\Pages\ListVostUtchetTitles;
use App\Filament\Resources\VostUtchetTitles\Schemas\VostUtchetTitleForm;
use App\Filament\Resources\VostUtchetTitles\Tables\VostUtchetTitlesTable;
use App\Models\VostUtchetTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VostUtchetTitleResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Восстанавливаем учет";

    protected static ?string $model = VostUtchetTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'VostUtchetTitle';

    protected static ?string $modelLabel = 'Текст под карточкой';

    protected static ?string $pluralModelLabel = 'Текст под карточкой';

    public static function form(Schema $schema): Schema
    {
        return VostUtchetTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VostUtchetTitlesTable::configure($table);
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
            'index' => ListVostUtchetTitles::route('/'),
            'create' => CreateVostUtchetTitle::route('/create'),
            'edit' => EditVostUtchetTitle::route('/{record}/edit'),
        ];
    }
}
