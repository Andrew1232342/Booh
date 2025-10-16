<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PovashaemText extends Model
{
    protected $fillable = ['id', 'povashaem_title_id', 'text', 'created_at', 'updated_at'];

    public function PovashaemTitle() {
        return $this->belongsTo(PovashaemTitle::class);
    }
}
