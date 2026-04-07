<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payement extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'reservation_id',
        'payment_type',
        'amount',
        'payment_date',
        'notes',
        'status'
    ];

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
