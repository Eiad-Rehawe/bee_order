<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'meal_id'
    ];

    // Relations
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function meal() {
        return $this->belongsTo(Menu::class, 'meal_id');
    }
}
