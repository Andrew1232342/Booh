<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VostonavlivaemText extends Model
{
    protected $fillable = ['id', 'vostonavlivaem_title_id', 'text', 'created_at', 'updated_at'];

    public function VostonavlivaemTitle() {
        return $this->belongsTo(VostonavlivaemTitle::class);
    }
}
