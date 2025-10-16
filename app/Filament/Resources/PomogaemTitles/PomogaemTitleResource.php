<?php

namespace App\Filament\Resources\PomogaemTitles;

use App\Filament\Clusters\Uslugi\UslugiCluster;
use App\Filament\Resources\PomogaemTitles\Pages\CreatePomogaemTitle;
use App\Filament\Resources\PomogaemTitles\Pages\EditPomogaemTitle;
use App\Filament\Resources\PomogaemTitles\Pages\ListPomogaemTitles;
use App\Filament\Resources\PomogaemTitles\Schemas\PomogaemTitleForm;
use App\Filament\Resources\PomogaemTitles\Tables\PomogaemTitlesTable;
use App\Models\PomogaemTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PomogaemTitleResource extends Resource
{
    protected static ?string $cluster = UslugiCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Помогаем";

    protected static ?string $model = PomogaemTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PomogaemTitle';

    protected static ?string $modelLabel = 'Название карточек';

    protected static ?string $pluralModelLabel = 'Название карточек';

    public static function form(Schema $schema): Schema
    {
        return PomogaemTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PomogaemTitlesTable::configure($table);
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
            'index' => ListPomogaemTitles::route('/'),
            'create' => CreatePomogaemTitle::route('/create'),
            'edit' => EditPomogaemTitle::route('/{record}/edit'),
        ];
    }
}
