<?php

namespace App\Filament\Clusters\Company;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class CompanyCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheck;

    protected static ?string $navigationLabel = "Компания";

}
