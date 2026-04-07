<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'client_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'status',
        'price_per_night',
        'total_amount',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'reservation_service')
            ->withPivot('price_at_booking', 'quantity')
            ->withTimestamps();
    }

    public function payments()
    {
        return $this->hasMany(Payement::class);
    }

}
