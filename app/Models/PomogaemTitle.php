<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PomogaemTitle extends Model
{
    protected $fillable = ['id', 'title', 'img__name', 'created_at', 'updated_at'];

    public function text(): HasMany {
        return $this->hasMany(PomogaemText::class);
    }
}
