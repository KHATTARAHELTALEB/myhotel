<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;


class client extends Authenticatable
{
    protected $fillable= ["nom","prenom","phone","passport_number","check_in_date","check_out_date","room_id"];
    public function room() {
        return $this->belongsTo(Room::class);
    }
    public function orders() {
        return $this->hasMany(order::class);
    }
     public function client()
    {
        return $this->belongsTo(Client::class);
    }
public function reservation()
{
    return $this->hasMany(Reservation::class);
}
public function payments()
{
    return $this->hasMany(Payement::class);
}
 public function reclamations()
{
    return $this->hasMany(Reclamation::class);
}
}
