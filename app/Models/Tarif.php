<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $fillable = [
        'id',
        'product',
        'message',
        'name',
        'phone',
        'email',
        'created_at',
        'updated_at',
    ];
}
