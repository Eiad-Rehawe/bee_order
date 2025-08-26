<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'id',
        'restaurant_id',
        'meal_name',
        'meal_descripton',
        'price'
    ];

    // Relaitons
    public function restaurant() {
        return $this->belongsTo(Restaurant::class);
    }
}
