<?php

namespace App\Models;

use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NastraivaemTitle extends Model
{
    protected $fillable = ['id', 'title', 'img__name', 'created_at', 'updated_at'];

    public function text(): HasMany {
        return $this->hasMany(NastraivaemText::class);
    }
}
