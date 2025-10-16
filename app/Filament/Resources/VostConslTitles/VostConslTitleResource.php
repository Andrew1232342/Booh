<?php

namespace App\Filament\Resources\VostConslTitles;

use App\Filament\Clusters\Podrobnie\PodrobnieCluster;
use App\Filament\Resources\VostConslTitles\Pages\CreateVostConslTitle;
use App\Filament\Resources\VostConslTitles\Pages\EditVostConslTitle;
use App\Filament\Resources\VostConslTitles\Pages\ListVostConslTitles;
use App\Filament\Resources\VostConslTitles\Schemas\VostConslTitleForm;
use App\Filament\Resources\VostConslTitles\Tables\VostConslTitlesTable;
use App\Models\VostConslTitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VostConslTitleResource extends Resource
{
    protected static ?string $cluster = PodrobnieCluster::class;

    protected static string | UnitEnum | null $navigationGroup = "Консультация по вопросам налогообложения";

    protected static ?string $model = VostConslTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'VostConslTitle';

    protected static ?string $modelLabel = 'Текст у карточки';

    protected static ?string $pluralModelLabel = 'Текст у карточки';

    public static function form(Schema $schema): Schema
    {
        return VostConslTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VostConslTitlesTable::configure($table);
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
            'index' => ListVostConslTitles::route('/'),
            'create' => CreateVostConslTitle::route('/create'),
            'edit' => EditVostConslTitle::route('/{record}/edit'),
        ];
    }
}
