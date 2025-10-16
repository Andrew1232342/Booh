<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NastraivaemText extends Model
{
    protected $fillable = ['id', 'nastraivaem_title_id', 'text', 'created_at', 'updated_at'];

    public function NastraivaemTitle() {
        return $this->belongsTo(NastraivaemTitle::class);
    }
}
