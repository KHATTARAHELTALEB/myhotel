<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    protected $casts = [
        'permissions' => 'json',
    ];

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
}
