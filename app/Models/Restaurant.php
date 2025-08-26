<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = [
        'id',
        'name',
        'location',
        'longitude',
        'latitude',
        'description'
    ];

    // Relations
    public function menu() {
        return $this->hasMany(Menu::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }
}
