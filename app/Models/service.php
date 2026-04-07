<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class service extends Model
{
    protected $fillable=["name","description","price","available","photo"];
    public function order()
    {
        return $this->hasMany(Order::class);
    }
     public function reservations()
    {
        return $this->belongsToMany(Reservation::class, 'reservation_service')
            ->withPivot('price_at_booking', 'quantity')
            ->withTimestamps();
    }
}
