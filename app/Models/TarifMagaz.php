<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifMagaz extends Model
{
    protected $fillable = ['id', 'photo', 'title', 'price', 'created_at', 'updated_at', 'file_name'];
}
