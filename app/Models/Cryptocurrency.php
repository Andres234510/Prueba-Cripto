<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cryptocurrency extends Model
{
    // Autorizamos los campos para el registro
    protected $fillable = ['name', 'symbol', 'cmc_id'];

    public function prices()
    {
        return $this->hasMany(PriceHistory::class);
    }
}