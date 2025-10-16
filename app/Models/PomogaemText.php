<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PomogaemText extends Model
{
    protected $fillable = ['id', 'pomogaem_title_id', 'text', 'created_at', 'updated_at'];

    public function PomogaemTitle() {
        return $this->belongsTo(PomogaemTitle::class);
    }
}
