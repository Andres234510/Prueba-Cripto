<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceHistory extends Model
{
    // Autorizamos los campos del historial
    protected $fillable = [
        'cryptocurrency_id', 
        'price', 
        'percent_change_24h', 
        'volume_24h'
    ];

    public function cryptocurrency()
    {
        return $this->belongsTo(Cryptocurrency::class);
    }
}