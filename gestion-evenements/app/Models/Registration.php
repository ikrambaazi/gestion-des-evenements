<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    // Une inscription appartient à un utilisateur
public function user()
{
    return $this->belongsTo(User::class);
}

// Une inscription concerne un événement
public function event()
{
    return $this->belongsTo(Event::class);
}
}
