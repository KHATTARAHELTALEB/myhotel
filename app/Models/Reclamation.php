<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
   protected $fillable=["client_id","subject","message"];
public function client()
{
    return $this->belongsTo(Client::class);
}

}
