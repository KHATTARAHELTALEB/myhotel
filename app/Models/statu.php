<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class statu extends Model
{
 protected $fillable = ["name", "color"];
 
    public function rooms()
{
    return $this->hasMany(Room::class);
}
}

