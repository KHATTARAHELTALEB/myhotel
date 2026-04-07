<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class room extends Model
{
   protected $fillable= ["room_number","type","price_per_night","floor","photo","statu_id"];
   public function client(){
    return $this->hasOne(client::class);
   }
   public function status()
{
    return $this->belongsTo(Statu::class,'statu_id');
}
public function reservations()
{
    return $this->hasMany(Reservation::class);
}
}
