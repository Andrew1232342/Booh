<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rukovodstvo extends Model
{
    protected $fillable = ['id','title','suptitle','description', 'img__name', 'created_at','updated_at'];
}
